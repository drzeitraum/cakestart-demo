<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Product extends Entity
{
    protected array $_accessible = [
        'section_id' => true,
        'title' => true,
        'slug' => true,
        'description' => true,
        'price' => true,
        'image' => true,
        'priority' => false,
        'is_enabled' => true,
        'is_indexable' => true,
        'is_in_sitemap' => true,
        'meta_title' => true,
        'meta_description' => true,
        'sitemap_changefreq' => true,
        'sitemap_priority' => true,
        'created' => false,
        'modified' => false,
    ];
}
