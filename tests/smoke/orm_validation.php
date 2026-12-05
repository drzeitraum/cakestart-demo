<?php
declare(strict_types=1);

use App\Model\Table\NewsTable;
use App\Model\Table\ProductsTable;
use Cake\Validation\Validator;
use CakeStart\Model\Table\LayoutsTable;
use CakeStart\Model\Table\SectionCellsTable;
use CakeStart\Model\Table\SectionsTable;

$root = dirname(__DIR__, 2);
require $root . '/vendor/autoload.php';
require $root . '/config/bootstrap.php';

// Exercise the real validators without a database. Uniqueness is tested separately in integration tests.
$validators = [];
foreach ([SectionsTable::class, SectionCellsTable::class, LayoutsTable::class, ProductsTable::class, NewsTable::class] as $class) {
    $table = (new ReflectionClass($class))->newInstanceWithoutConstructor();
    $validator = new Validator();
    $validator->setProvider('table', new class {
        public function validateUnique(mixed $value, array $context): bool
        {
            return true;
        }
    });
    $validators[$class] = $table->validationDefault($validator);
}

$cases = [
    [SectionsTable::class, 'name', str_repeat('a', 256), false],
    [SectionsTable::class, 'slug', 'Invalid slug', false],
    [SectionsTable::class, 'slug', 'archive', true],
    [SectionsTable::class, 'layout_id', '', true],
    [SectionsTable::class, 'layout_id', null, true],
    [SectionsTable::class, 'layout_id', '0', false],
    [SectionsTable::class, 'parent_id', '-1', false],
    [SectionsTable::class, 'controller', 'Products', true],
    [SectionsTable::class, 'controller', '', true],
    [SectionsTable::class, 'controller', '../Products', false],
    [SectionsTable::class, 'action', 'viewItem', true],
    [SectionsTable::class, 'action', '_private', false],
    [SectionsTable::class, 'prefix', 'Api/V1', true],
    [SectionsTable::class, 'prefix', '../Admin', false],
    [SectionsTable::class, 'item_suffix', '.aspx', true],
    [SectionsTable::class, 'item_suffix', '/bad', false],
    [SectionsTable::class, 'meta_description', str_repeat('a', 511), false],
    [SectionsTable::class, 'is_indexable', '0', true],
    [SectionsTable::class, 'is_in_sitemap', 'invalid', false],
    [SectionsTable::class, 'priority', '2147483648', false],
    [SectionCellsTable::class, 'section_id', '0', false],
    [SectionCellsTable::class, 'section_id', '9', true],
    [SectionCellsTable::class, 'cell', 'Hero', true],
    [SectionCellsTable::class, 'cell', '../Hero', false],
    [SectionCellsTable::class, 'action', 'display', true],
    [SectionCellsTable::class, 'template', '', true],
    [LayoutsTable::class, 'parent_id', null, true],
    [LayoutsTable::class, 'parent_id', '-1', false],
    [ProductsTable::class, 'price', '0', true],
    [ProductsTable::class, 'price', '899.00', true],
    [ProductsTable::class, 'price', '9999999999.99', true],
    [ProductsTable::class, 'price', '10000000000.00', false],
    [ProductsTable::class, 'price', '-1.00', false],
    [ProductsTable::class, 'price', '1.234', false],
    [ProductsTable::class, 'image', str_repeat('a', 256), false],
    [ProductsTable::class, 'meta_title', '', true],
    [NewsTable::class, 'section_id', '-1', false],
    [NewsTable::class, 'slug', 'news-item', true],
    [NewsTable::class, 'is_enabled', '0', true],
];

foreach ($cases as [$class, $field, $value, $expected]) {
    $errors = $validators[$class]->validate([$field => $value], false);
    if ((!isset($errors[$field])) !== $expected) {
        throw new RuntimeException($class . ': unexpected validation result for ' . $field . ' (' . var_export($value, true) . ')');
    }
}

$errors = $validators[SectionsTable::class]->validate([], true);
if (!isset($errors['name'], $errors['slug'])) {
    throw new RuntimeException('Section creation requires name and slug.');
}

echo 'ORM validation smoke test passed (' . (count($cases) + 1) . " cases).\n";
