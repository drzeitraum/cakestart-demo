<?php
declare(strict_types=1);

use App\Controller\Admin\ProductsController;
use Cake\Controller\Controller;
use Cake\Core\Configure;
use Cake\Database\Connection;
use Cake\Database\ExpressionInterface;
use Cake\Datasource\EntityInterface;
use Cake\Datasource\ResultSetInterface;
use Cake\Event\Event;
use Cake\Http\ServerRequest;
use Cake\ORM\Association;
use Cake\ORM\Entity;
use Cake\ORM\Locator\TableLocator;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\ResultSet;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use CakeStart\Controller\Admin\AppController;
use CakeStart\Controller\Component\SectionWorkspaceComponent;
use CakeStart\Model\Entity\Section;
use CakeStart\Model\Table\SectionsTable;

require getcwd() . '/vendor/autoload.php';
require getcwd() . '/config/paths.php';
Configure::write('App.namespace', 'App');

// Exercise the real discovery, workspace and cascade logic without touching a database.
class CollectionSmokeQuery extends SelectQuery
{
    private bool $aggregate = false;
    private bool $hydrated = true;
    private bool $distinctParents = false;

    public function __construct(private array $rows) {}

    public function select(ExpressionInterface|Table|Association|Closure|array|string|float|int $fields = [], bool $overwrite = false)
    {
        return $this;
    }

    public function groupBy(ExpressionInterface|array|string $fields, bool $overwrite = false)
    {
        $this->aggregate = true;
        return $this;
    }

    public function disableHydration()
    {
        $this->hydrated = false;
        return $this;
    }

    public function orderBy(ExpressionInterface|Closure|array|string $fields, bool $overwrite = false)
    {
        // Section fixtures are already in priority/id order.
        return $this;
    }

    public function distinct(ExpressionInterface|array|string|bool $on = [], bool $overwrite = false)
    {
        if ($on !== ['parent_id']) {
            throw new RuntimeException('Unexpected distinct fields.');
        }
        $this->distinctParents = true;
        return $this;
    }

    public function first(): mixed
    {
        return $this->all()->first();
    }

    private static function matches(object $row, array $conditions, bool $any = false): bool
    {
        foreach ($conditions as $field => $value) {
            $match = match ($field) {
                'id', 'section_id', 'parent_id' => $row->{$field} === $value,
                'parent_id IS' => $value === null && $row->parent_id === null,
                'parent_id IN' => in_array($row->parent_id, $value, true),
                'section_id IN' => in_array($row->section_id, $value, true),
                'OR' => self::matches($row, $value, true),
                default => throw new RuntimeException('Unexpected query condition: ' . $field),
            };
            if ($match === $any) {
                return $any;
            }
        }
        return !$any;
    }

    public function where(ExpressionInterface|Closure|array|string|null $conditions = null, array $types = [], bool $overwrite = false)
    {
        $this->rows = array_filter($this->rows, static fn($row) => self::matches($row, $conditions));
        return $this;
    }

    public function all(): ResultSetInterface
    {
        if (!$this->aggregate) {
            if ($this->distinctParents) {
                $parents = [];
                foreach ($this->rows as $row) {
                    $parents[$row->parent_id] = ['parent_id' => $row->parent_id];
                }
                return new ResultSet(array_values($parents));
            }
            return new ResultSet($this->hydrated ? $this->rows : array_map(static fn($row) => $row->toArray(), $this->rows));
        }
        $counts = [];
        foreach ($this->rows as $row) {
            $counts[$row->section_id] = ($counts[$row->section_id] ?? 0) + 1;
        }
        $rows = [];
        foreach ($counts as $id => $count) {
            $rows[] = ['section_id' => $id, 'total' => $count];
        }
        return new ResultSet($rows);
    }
}

class CollectionSmokeTable extends Table
{
    public array $records = [];
    public array $deleted = [];

    public function find(string $type = 'all', mixed ...$args): SelectQuery
    {
        return new CollectionSmokeQuery($this->records);
    }

    public function deleteOrFail(EntityInterface $entity, array $options = []): bool
    {
        if (($options['atomic'] ?? true) !== false) {
            throw new RuntimeException('Cascade must use the outer transaction.');
        }
        $this->deleted[] = $entity->id;
        return true;
    }
}

class CollectionSmokeSections extends SectionsTable
{
    public array $records = [];

    public function find(string $type = 'all', mixed ...$args): SelectQuery
    {
        return new CollectionSmokeQuery($this->records);
    }
}

class CollectionSmokeWorkspace extends SectionWorkspaceComponent
{
    public array $sections = [];
    public array $allowed = ['News', 'Products'];
    public Controller $host;

    public function getController(): Controller { return $this->host; }
    public function sections(): array { return $this->sections; }
    public function canRoute(array $url): bool { return in_array($url['controller'] ?? 'Products', $this->allowed, true); }
}

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$connection = (new ReflectionClass(Connection::class))->newInstanceWithoutConstructor();
$sections = (new ReflectionClass(CollectionSmokeSections::class))->newInstanceWithoutConstructor();
$sections->setConnection($connection);
$classes = $sections->collectionClasses();
check(($classes['Products'] ?? null) === ProductsController::class, 'Products discovery failed.');
check(isset($classes['News']), 'News discovery failed.');

$products = new CollectionSmokeTable(['alias' => 'Products', 'table' => 'products', 'connection' => $connection]);
$news = new CollectionSmokeTable(['alias' => 'News', 'table' => 'news', 'connection' => $connection]);
$products->records = [new Entity(['id' => 1, 'section_id' => 5]), new Entity(['id' => 2, 'section_id' => 6])];
$news->records = [new Entity(['id' => 3, 'section_id' => 5])];
$locator = new TableLocator();
$locator->set('CakeStart.Sections', $sections);
$locator->set('Products', $products);
$locator->set('News', $news);
TableRegistry::setTableLocator($locator);

$makeSection = static fn(int $id, string $name, ?string $controller) => new Section([
    'id' => $id, 'name' => $name, 'slug' => strtolower($name), 'parent_id' => null, 'controller' => $controller, 'prefix' => null,
    'priority' => 0, 'is_enabled' => true, 'locale' => null, 'page_type' => 'regular', 'translation_parent_id' => null,
], ['markNew' => false, 'markClean' => true]);
$source = $makeSection(5, 'Computers', 'News');
$destination = $makeSection(6, 'Accessories', 'Products');
$host = (new ReflectionClass(ProductsController::class))->newInstanceWithoutConstructor();
$host->setTableLocator($locator);
$workspace = (new ReflectionClass(CollectionSmokeWorkspace::class))->newInstanceWithoutConstructor();
$workspace->host = $host;
$workspace->sections = [5 => $source, 6 => $destination];
$sections->records = $workspace->sections;
$host->components()->set('SectionWorkspace', $workspace);

$data = $workspace->treeData($source, 'collection:Products');
check($data['selectedId'] === 5 && $data['expandedIds'] === [5 => true], 'Selected section state incorrect.');
check($source->public_url === '/computers/', 'Selected section URL incorrect.');
check(array_keys($data['collectionTabs']) === ['News', 'Products'], 'Active tab must come first.');
check($data['collectionTabs']['News']['active'] && !$data['collectionTabs']['Products']['active'], 'Active state incorrect.');
check($data['collectionCounts'][5] === 2 && isset($data['inactiveCollections'][5]), 'Combined count incorrect.');
check($data['collectionTabs']['Products']['count'] === 1, 'Inactive count incorrect.');
$newsRows = $news->records;
$news->records = [];
$data = $workspace->treeData($source, 'settings');
check($data['collectionTabs']['News']['count'] === 0 && $data['collectionTabs']['News']['active'], 'Empty active collection disappeared.');
$news->records = $newsRows;
$plainSection = $makeSection(5, 'Computers', null);
$sections->records[5] = $plainSection;
$data = $workspace->treeData($plainSection, 'settings');
$sections->records[5] = $source;
check(count($data['collectionTabs']) === 2 && !$data['collectionTabs']['News']['active'] && !$data['collectionTabs']['Products']['active'], 'Collections lost when the controller is removed.');
$workspace->allowed = ['News'];
$data = $workspace->treeData($source, 'settings');
check(!isset($data['collectionTabs']['Products']) && $data['collectionCounts'][5] === 1, 'Restricted collection disclosed.');
$workspace->allowed = ['News', 'Products'];

// A collapsed branch must not contribute collection counts until it is loaded.
$child = $makeSection(7, 'Laptops', 'Products');
$child->parent_id = 6;
$sections->records[7] = $child;
$products->records[] = new Entity(['id' => 4, 'section_id' => 7]);
$data = $workspace->treeData($source, 'settings');
check(isset($data['hasChildren'][6]) && !isset($data['collectionCounts'][7]), 'Collapsed branch was loaded eagerly.');
$data = $workspace->treeData($destination, 'settings', 6);
check($data['collectionCounts'][7] === 1 && $data['treeChildren'][6][0]->id === 7, 'Branch collection count incorrect.');
unset($sections->records[7]);
array_pop($products->records);

(new ReflectionProperty(AppController::class, 'section'))->setValue($host, $source);
$options = new ReflectionMethod(AppController::class, 'collectionSectionOptions');
check(array_keys($options->invoke($host)) === [5, 6], 'Move destinations incorrect.');
$host->setRequest(new ServerRequest(['post' => ['section_id' => '6']]));
$item = new Entity(['id' => 1, 'section_id' => 5]);
$move = new ReflectionMethod(AppController::class, 'moveCollectionItem');
check($move->invoke($host, $item) && $item->section_id === 6, 'Valid move failed.');

$productRows = $products->records;
$products->records = [$productRows[1]];
$data = $workspace->treeData($source, 'settings');
check(!isset($data['collectionTabs']['Products']), 'Empty inactive collection still visible.');
$products->records = $productRows;

$sections->beforeDelete(new Event('Model.beforeDelete'), $source, new ArrayObject());
check($products->deleted === [1] && $news->deleted === [3], 'Cascade must delete both collections only in the selected section.');

echo "Collection discovery, tabs, permissions, move and cascade smoke test passed.\n";
