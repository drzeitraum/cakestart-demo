<?php
declare(strict_types=1);

namespace App\Controller;

class ProductsController extends AppController
{
    public function index(): void
    {
        $section = $this->getRequest()->getAttribute('section');
        $products = $this->fetchTable('Products')->find()
            ->where(['section_id' => $section->id, 'is_enabled' => true])
            ->orderBy(['priority' => 'ASC', 'id' => 'ASC'])
            ->all()->toArray();

        $this->set(compact('section', 'products'));
    }

    public function view(string $slug): void
    {
        $section = $this->getRequest()->getAttribute('section');
        $product = $this->fetchTable('Products')->find()
            ->where(['section_id' => $section->id, 'slug' => $slug, 'is_enabled' => true])
            ->firstOrFail();

        $this->set('pageBreadcrumb', $product->title);
        $this->set('pageMeta', [
            'title' => $product->meta_title ?: $product->title,
            'description' => $product->meta_description ?: '',
            'is_indexable' => (bool)$product->is_indexable,
        ]);
        $this->set(compact('section', 'product'));
    }
}
