<?php
declare(strict_types=1);

use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Http\ServerRequest;
use Cake\I18n\I18n;
use Cake\I18n\Package;
use Cake\ORM\Entity;
use Cake\ORM\Locator\TableLocator;
use Cake\Routing\Router;
use Cake\View\View;
use CakeStart\Model\Entity\Section;
use CakeStart\Model\Table\SectionsTable;
use CakeStart\View\Helper\CakeStartHelper;

require dirname(__DIR__, 2) . '/vendor/autoload.php';
require dirname(__DIR__, 2) . '/config/paths.php';
require_once CAKE . 'Core/functions_global.php';
require_once CAKE . 'I18n/functions_global.php';

Configure::write('App.encoding', 'UTF-8');
Configure::write('App.namespace', 'App');
Cache::setConfig('_cake_translations_', ['className' => 'Null']);
I18n::setTranslator('default', static fn() => new Package('sprintf', null, ['All {0}' => 'All %s']), 'en');
I18n::setLocale('en');

// Exercise the real Developer API and demo templates without a database connection.
// Asset URLs and formatting are unrelated to the link and metadata contract.
class DemoTemplateHarness
{
    public object $Url;
    public object $Number;
    public object $Text;

    public function __construct(public CakeStartHelper $CakeStart)
    {
        $this->Url = new class {
            public function build(string $url): string { return Router::url($url); }
            public function assetUrl(string $path): string { return Router::url('/assets/' . $path); }
        };
        $this->Number = new class {
            public function currency(mixed $value, string $currency): string { return $currency . ' ' . $value; }
        };
        $this->Text = new class {
            public function truncate(string $text, int $length): string { return substr($text, 0, $length); }
        };
    }

    public function element(string $name, array $data = []): string
    {
        return $this->template('element/' . $name, $data);
    }

    public function template(string $name, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require ROOT . '/templates/' . $name . '.php';
        return ob_get_clean();
    }
}

$makeSection = static fn(int $id, ?int $parent, string $slug, string $name, array $extra = []): Section =>
    new Section($extra + ['id' => $id, 'parent_id' => $parent, 'slug' => $slug, 'name' => $name,
        'priority' => $id, 'is_enabled' => true, 'is_in_menu' => true, 'page_type' => 'regular'], ['guard' => false]);
$home = $makeSection(1, null, 'home', 'Home', ['page_type' => 'home']);
$catalog = $makeSection(3, null, 'catalog', 'Catalog');
$products = $makeSection(4, 3, 'electronics', 'Electronics', ['controller' => 'Products', 'item_suffix' => '.html']);
$news = $makeSection(8, null, 'news', 'News', ['controller' => 'News']);
$error = $makeSection(2, null, '404', '404', ['page_type' => '404', 'is_in_menu' => false, 'title' => 'Page not found']);
$disabled = $makeSection(9, 3, 'archive', 'Archive', ['is_enabled' => false]);
$rows = [1 => $home, 2 => $error, 3 => $catalog, 4 => $products, 8 => $news, 9 => $disabled];
$pages = [];
foreach ([1 => '/', 3 => '/catalog/', 4 => '/catalog/electronics/', 8 => '/news/'] as $id => $url) {
    $pages[$id] = ['section' => $rows[$id], 'url' => $url];
}
$request = (new ServerRequest(['base' => '/site']))->withAttribute('sectionPages', $pages)
    ->withAttribute('sectionAllRows', $rows);
Router::setRequest($request);
Router::fullBaseUrl('https://example.test');
$view = new View($request);
$view->set(['section' => $products, 'sectionLocale' => 'en', 'sectionHome' => ['id' => 1, 'url' => '/'],
    'breadcrumbs' => [['id' => 1, 'title' => 'Home', 'url' => '/'], ['id' => 3, 'title' => 'Catalog', 'url' => '/catalog/'],
        ['id' => 4, 'title' => 'Electronics', 'url' => '/catalog/electronics/']],
    'pageMeta' => ['title' => 'Electronics & Products', 'description' => 'Demo description',
        'canonical' => 'https://example.test/site/catalog/electronics/']]);
$api = $view->loadHelper('CakeStart.CakeStart');
$collection = $view->loadHelper('CakeStart.Collection');
$locator = new TableLocator();
$locator->set('CakeStart.Sections', (new ReflectionClass(SectionsTable::class))->newInstanceWithoutConstructor());
$collection->setTableLocator($locator);
$harness = new DemoTemplateHarness($api);
$count = 0;
$check = static function (bool $ok, string $message) use (&$count): void {
    if (!$ok) {
        throw new RuntimeException($message);
    }
    $count++;
};
$html = $harness->element('layouts/default', ['content' => '<article>Example</article>']);
$check(str_contains($html, '<html lang="en"'), 'Effective locale');
$check(str_contains($html, '<title>Electronics &amp; Products</title>'), 'Escaped metadata');
$check(str_contains($html, 'href="https://example.test/site/catalog/electronics/"'), 'Canonical');
$check(str_contains($html, 'name="description" content="Demo description"'), 'Description');
$check(str_contains($html, 'href="/site/"'), 'Home with mount');
$check(str_contains($html, 'nav-link dropdown-toggle active'), 'Active parent');
$check(str_contains($html, 'href="/site/catalog/electronics/"'), 'Nested navigation');
$check(str_contains($html, 'breadcrumb-item active" aria-current="page">Electronics'), 'Current breadcrumb');
$check(str_contains($html, '<article>Example</article>'), 'Layout content');
$check(!str_contains($html, '/site/site/') && !str_contains($html, 'Archive'), 'No duplicated base or disabled menu');
$check(str_contains($html, 'href="/site/catalog/">Catalog</a>'), 'Footer catalog URL');
$view->set('breadcrumbs', [...$view->get('breadcrumbs'), ['id' => null, 'title' => 'Smart Watch',
    'url' => '/catalog/electronics/smart-watch.html']]);
$html = $harness->element('layouts/default', ['content' => 'Product detail']);
$check(str_contains($html, 'breadcrumb-item active" aria-current="page">Smart Watch')
    && str_contains($html, 'href="/site/catalog/electronics/">Electronics</a>'), 'Detail breadcrumb');
$view->set('pageMeta', ['title' => 'Translated page', 'hreflang' => ['de' => 'https://example.test/site/de/catalog/']]);
$html = $harness->element('layouts/default', ['content' => 'Translated page']);
$check(str_contains($html, 'rel="alternate" hreflang="de" href="https://example.test/site/de/catalog/"'), 'Hreflang output');
$catalog->set('is_in_menu', false);
$html = $harness->element('layouts/default', ['content' => 'Hidden catalog']);
$check(!str_contains(substr($html, strpos($html, '<footer')), 'href="/site/catalog/"'), 'Hidden catalog omitted from footer');
$catalog->set('is_in_menu', true);
$item = new Entity(['id' => 1, 'section_id' => 4, 'slug' => 'smart-watch', 'title' => '<Smart Watch>',
    'price' => '249', 'is_enabled' => true], ['source' => 'Products', 'markNew' => false]);
$html = $harness->template('Products/index', ['products' => [$item]]);
$check(str_contains($html, 'href="/site/catalog/electronics/smart-watch.html">&lt;Smart Watch&gt;</a>'), 'Product URL and title');
$products->set('item_suffix', '.php');
$html = $harness->template('Products/index', ['products' => [$item]]);
$check(str_contains($html, '/site/catalog/electronics/smart-watch.php'), 'PHP suffix');
$products->set('item_suffix', '.aspx');
$html = $harness->template('Products/index', ['products' => [$item]]);
$check(str_contains($html, '/site/catalog/electronics/smart-watch.aspx'), 'ASPX suffix');
$item->set('is_enabled', false);
$html = $harness->template('Products/index', ['products' => [$item]]);
$check(!str_contains($html, '<a href=') && str_contains($html, '&lt;Smart Watch&gt;'), 'Unavailable item is plain text');
$view->set('section', $news);
$article = new Entity(['id' => 2, 'section_id' => 8, 'slug' => 'welcome', 'title' => 'Welcome',
    'published' => null, 'content' => 'Example', 'is_enabled' => true], ['source' => 'News', 'markNew' => false]);
$html = $harness->template('News/index', ['articles' => [$article]]);
$check(str_contains($html, 'href="/site/news/welcome">Welcome</a>'), 'News URL');
$view->set(['section' => $home, 'breadcrumbs' => [['id' => 1, 'title' => 'Home', 'url' => '/']], 'pageMeta' => []]);
$html = $harness->element('layouts/default', ['content' => 'Home']);
$check(str_contains($html, 'flex-grow-1 pb-4') && !str_contains($html, 'class="breadcrumb mb-3"'), 'Home layout');
$view->set(['section' => $error, 'pageMeta' => ['title' => 'Not found'], 'breadcrumbs' => []]);
$html = $harness->element('layouts/error404', ['content' => 'Not found']);
$check(str_contains($html, 'href="/site/"') && str_contains($html, 'Page not found'), '404 home link');
$html = $harness->element('layouts/default', ['content' => $html]);
$check(!str_contains($html, 'rel="canonical"') && !str_contains($html, 'rel="alternate"'), '404 SEO tags');
echo "Demo Developer API templates: $count checks passed.\n";
