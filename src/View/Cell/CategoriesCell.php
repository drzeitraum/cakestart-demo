<?php
declare(strict_types=1);

namespace App\View\Cell;

use Cake\ORM\TableRegistry;
use Cake\View\Cell;

class CategoriesCell extends Cell
{
    public function display(string $parentSlug = 'catalog'): void
    {
        $sections = TableRegistry::getTableLocator()->get('CakeStart.Sections');
        $parent = $sections->find()
            ->select(['id', 'slug'])
            ->where(['slug' => $parentSlug, 'parent_id IS' => null, 'is_enabled' => true])
            ->first();

        $categories = $parent ? $sections->find()
            ->select(['id', 'name', 'slug'])
            ->where(['parent_id' => $parent->id, 'is_enabled' => true])
            ->orderBy(['priority' => 'ASC', 'id' => 'ASC'])
            ->all()->toArray() : [];

        $this->set(compact('categories', 'parentSlug'));
    }
}
