<?php
declare(strict_types=1);

use Cake\Core\Plugin;
use Cake\Http\ServerRequest;
use Cake\Routing\Router;
use Cake\View\Helper\UrlHelper;
use CakeStart\CakeStartPlugin;

require getcwd() . '/vendor/autoload.php';
require getcwd() . '/config/paths.php';
require CAKE . 'Core/functions_global.php';
// Translation is not part of this routing test.
if (!function_exists('__')) {
    function __(string $message, mixed ...$args): string { return $message; }
}

// Exercise actual application routes, UrlHelper and the workspace template.
Router::reload();
Plugin::getCollection()->add(new CakeStartPlugin());
(require CONFIG . 'routes.php')(Router::createRouteBuilder('/'));
Router::setRequest(new ServerRequest([
    'url' => '/admin/sections',
    'params' => ['plugin' => 'CakeStart', 'prefix' => 'Admin', 'controller' => 'Sections', 'action' => 'index'],
]));

$view = new class {
    public UrlHelper $Url;
    public object $Permission;

    public function __construct()
    {
        $this->Url = (new ReflectionClass(UrlHelper::class))->newInstanceWithoutConstructor();
        $this->Permission = new class {
            public function canRoute(array $url): bool { return false; }
        };
    }

    public function assign(string $name, string $value): void {}

    public function workspace(array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require Plugin::path('CakeStart') . 'templates/element/admin/section_workspace.php';
        return ob_get_clean();
    }
};

$selectedSection = new class {
    public int $id = 5;
    public string $name = 'Computers';
    public string $public_url = '/catalog/computers/';
    public function isSystem(): bool { return false; }
};
$collectionTabs = [];
foreach (['News' => true, 'Products' => false] as $controller => $active) {
    $collectionTabs[$controller] = [
        'url' => ['plugin' => null, 'prefix' => 'Admin', 'controller' => $controller, 'action' => 'index',
            '?' => ['section_id' => 5, 'from' => 'sections']],
        'count' => $active ? 0 : 6,
        'active' => $active,
    ];
}
$html = $view->workspace([
    'treeChildren' => [], 'expandedIds' => [], 'selectedId' => 5, 'selectedSection' => $selectedSection,
    'tab' => 'settings', 'cellCounts' => [], 'collectionCounts' => [5 => 6], 'inactiveCollections' => [5 => true],
    'canViewCells' => true, 'collectionTabs' => $collectionTabs, 'workspaceContent' => '',
]);

preg_match_all('/href="([^"]+)"/', $html, $matches);
$expected = [
    'News' => ['section_id' => '5', 'from' => 'sections'],
    'Products' => ['section_id' => '5', 'from' => 'sections'],
    'settings' => ['section_id' => '5', 'tab' => 'settings'],
    'cells' => ['section_id' => '5', 'tab' => 'cells'],
    'seo' => ['section_id' => '5', 'tab' => 'seo'],
];
foreach ($matches[1] as $href) {
    // Decode the HTML attribute once, as a browser does.
    $url = html_entity_decode($href, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $path = parse_url($url, PHP_URL_PATH);
    if (!str_starts_with($path, '/admin/')) {
        continue;
    }
    parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $query);
    $params = Router::parseRequest(new ServerRequest(['url' => $url]));
    $key = $params['controller'] === 'Sections' ? ($query['tab'] ?? '') : $params['controller'];
    if (!isset($expected[$key]) || $expected[$key] !== $query || ($params['prefix'] ?? null) !== 'Admin'
        || ($params['action'] ?? null) !== 'index'
        || ($params['plugin'] ?? null) !== ($params['controller'] === 'Sections' ? 'CakeStart' : null)) {
        throw new RuntimeException('Invalid workspace tab URL: ' . $url);
    }
    unset($expected[$key]);
}
if ($expected) {
    throw new RuntimeException('Missing tabs: ' . implode(', ', array_keys($expected)));
}
echo "Collection workspace link smoke test passed (5 tabs).\n";
