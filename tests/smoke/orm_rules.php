<?php
declare(strict_types=1); //

use App\Application;
use Cake\Datasource\EntityInterface;
use Cake\Datasource\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;

$root = dirname(__DIR__, 2);
require $root . '/vendor/autoload.php';

$app = new Application($root . '/config');
$app->bootstrap();
$app->pluginBootstrap();

$locator = TableRegistry::getTableLocator();
$sections = $locator->get('CakeStart.Sections');
$cells = $locator->get('CakeStart.SectionCells');
$layouts = $locator->get('CakeStart.Layouts');
$products = $locator->get('Products');
$news = $locator->get('News');

// Check real database rules without persisting any entities.
$count = 0;
$check = static function (Table $table, EntityInterface $entity, string $operation, string $label, bool $expected, ?string $field = null, ?string $rule = null) use (&$count): void {
    $actual = $table->checkRules($entity, $operation);
    $errors = $field === null ? [] : $entity->getError($field);

    if ($actual !== $expected || ($field !== null && !$errors) || ($rule !== null && !isset($errors[$rule]))) {
        throw new RuntimeException($label . ': unexpected result; errors: ' . json_encode($entity->getErrors(), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    $count++;
    echo 'PASS: ' . $label . PHP_EOL;
};

$new = static function (Table $table, array $fields): EntityInterface {
    return $table->newEmptyEntity()->patch($fields, ['guard' => false]);
};

$missingId = static function (Table $table): int {
    $id = 2147483647;
    while ($table->exists(['id' => $id])) {
        $id--;
    }
    return $id;
};

$rootSection = $sections->find()->where(['parent_id IS' => null])->firstOrFail();
$childSection = $sections->find()->where(['parent_id IS NOT' => null])->firstOrFail();
$assignedSection = $sections->find()->where(['layout_id IS NOT' => null])->firstOrFail();
$assignedLayout = $layouts->get($assignedSection->layout_id);
$childLayout = $layouts->find()->where(['parent_id IS NOT' => null])->firstOrFail();
$parentLayout = $layouts->get($childLayout->parent_id);
$missingSection = $missingId($sections);
$missingLayout = $missingId($layouts);
$slug = 'orm-check-' . bin2hex(random_bytes(8));

$sectionFields = ['slug' => $slug, 'parent_id' => null, 'layout_id' => null];
$check($sections, $new($sections, $sectionFields), RulesChecker::CREATE, 'Section with nullable links', true);
$check($sections, $new($sections, array_replace($sectionFields, ['slug' => $rootSection->slug])), RulesChecker::CREATE, 'Duplicate root section slug', false, 'slug');
$check($sections, $new($sections, array_replace($sectionFields, ['slug' => $childSection->slug, 'parent_id' => $childSection->parent_id])), RulesChecker::CREATE, 'Duplicate sibling slug', false, 'slug');
$check($sections, $new($sections, array_replace($sectionFields, ['slug' => $rootSection->slug, 'parent_id' => $rootSection->id])), RulesChecker::CREATE, 'Same slug under a different parent', !$sections->exists(['slug' => $rootSection->slug, 'parent_id' => $rootSection->id]));
$check($sections, $new($sections, array_replace($sectionFields, ['layout_id' => $missingLayout])), RulesChecker::CREATE, 'Missing section layout', false, 'layout_id');
$check($sections, $new($sections, array_replace($sectionFields, ['parent_id' => $missingSection])), RulesChecker::CREATE, 'Missing parent section', false, 'parent_id');
$section = clone $childSection;
$section->set('parent_id', $section->id);
$check($sections, $section, RulesChecker::UPDATE, 'Section cannot parent itself', false, 'parent_id');

$check($cells, $new($cells, ['section_id' => $rootSection->id]), RulesChecker::CREATE, 'Cell with existing section', true);
$check($cells, $new($cells, ['section_id' => $missingSection]), RulesChecker::CREATE, 'Cell with missing section', false, 'section_id');

$check($layouts, $new($layouts, ['parent_id' => null, 'template' => 'default']), RulesChecker::CREATE, 'Root layout', true);
$check($layouts, $new($layouts, ['parent_id' => $missingLayout, 'template' => 'default']), RulesChecker::CREATE, 'Missing parent layout', false, 'parent_id');
$check($layouts, clone $assignedLayout, RulesChecker::DELETE, 'Cannot delete assigned layout', false, 'id', 'noAssignedSections');
$check($layouts, clone $parentLayout, RulesChecker::DELETE, 'Cannot delete layout with children', false, 'id', 'noChildLayouts');

foreach ([$products, $news] as $table) {
    $record = $table->find()->firstOrFail();
    $alias = $table->getAlias();
    $fields = ['section_id' => $record->section_id, 'slug' => $slug];

    $check($table, $new($table, $fields), RulesChecker::CREATE, $alias . ': unique slug', true);
    $check($table, $new($table, array_replace($fields, ['slug' => $record->slug])), RulesChecker::CREATE, $alias . ': duplicate slug', false, 'slug');
    $check($table, $new($table, array_replace($fields, ['section_id' => $missingSection])), RulesChecker::CREATE, $alias . ': missing section', false, 'section_id');

    $unchanged = clone $record;
    $unchanged->setDirty('slug', true);
    $check($table, $unchanged, RulesChecker::UPDATE, $alias . ': existing record keeps own slug', true);
}

echo 'ORM rules smoke test passed (' . $count . " cases). No database records changed.\n";
