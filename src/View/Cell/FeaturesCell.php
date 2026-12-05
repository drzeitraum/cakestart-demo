<?php
declare(strict_types=1);

namespace App\View\Cell;

use Cake\View\Cell;

class FeaturesCell extends Cell
{
    public function display(string $title = '', string $item_1 = '', string $item_2 = '', string $item_3 = '', string $description_1 = '', string $description_2 = '', string $description_3 = ''): void
    {
        $items = array_filter([
            ['title' => $item_1, 'description' => $description_1, 'icon' => 'fork'],
            ['title' => $item_2, 'description' => $description_2, 'icon' => 'layers'],
            ['title' => $item_3, 'description' => $description_3, 'icon' => 'puzzle-piece'],
        ], static fn(array $item): bool => trim($item['title']) !== '');
        $this->set(compact('title', 'items'));
    }
}
