<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use CakeStart\Controller\Admin\AppController;
use CakeStart\Contract\SectionCollectionInterface;

class ProductsController extends AppController implements SectionCollectionInterface
{
    // Table alias used for collection counts in the section tree.
    public const COLLECTION_TABLE = 'Products';

    public array $paginate = [
        'limit' => 20,
        'maxLimit' => 100,
        'order' => ['Products.priority' => 'ASC', 'Products.id' => 'ASC'],
    ];

    public function index(): void
    {
        $products = $this->fetchTable('Products')->find()
            ->where(['section_id' => $this->section->id])
            ->where($this->af([
                'id' => $this->q('id', 'int'),
                'title LIKE' => $this->q('title', 'like'),
                'slug LIKE' => $this->q('slug', 'like'),
                'is_enabled' => $this->q('is_enabled', 'bool'),
                'price >=' => $this->q('price_min', 'number'),
                'price <=' => $this->q('price_max', 'number'),
            ]));

        $products = $this->paginate($products);
        $this->set(compact('products'));
    }

    public function add()
    {
        $table = $this->fetchTable('Products');
        $product = $table->newEmptyEntity();
        $product->section_id = $this->section->id;
        $product->is_enabled = true;
        $product->is_indexable = true;
        $product->is_in_sitemap = true;

        if ($this->request->is('post')) {
            $data = ['section_id' => $this->section->id] + $this->request->getData();
            $product = $table->patchEntity($product, $data, ['accessibleFields' => ['is_enabled' => false]]);

            if ($table->save($product)) {
                $this->Flash->success(__('The product has been added'));
                return $this->Modal->success(['action' => 'index', '?' => $this->request->getQueryParams()]);
            }
            $this->Modal->invalid();
        }

        $this->set(compact('product'));
        $this->render('action');
    }

    public function edit(int $id)
    {
        $table = $this->fetchTable('Products');
        $product = $table->find()
            ->where(['id' => $id, 'section_id' => $this->section->id])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $product = $table->patchEntity($product, $this->request->getData(), [
                'accessibleFields' => ['is_enabled' => false, 'section_id' => false],
            ]);
            if ($this->moveCollectionItem($product) && $table->save($product)) {
                $this->Flash->success(__('The product has been saved'));
                return $this->Modal->success($this->collectionReturnUrl((int)$product->section_id !== (int)$this->section->id));
            }
            $this->Modal->invalid();
        }

        $sectionOptions = $this->collectionSectionOptions();
        $this->set(compact('product', 'sectionOptions'));
        $this->render('action');
    }

    public function delete(int $id)
    {
        $table = $this->fetchTable('Products');
        $product = $table->find()
            ->where(['id' => $id, 'section_id' => $this->section->id])
            ->firstOrFail();

        if ($this->request->is('post')) {
            if ($table->delete($product)) {
                $this->Flash->success(__('The product has been deleted'));
                return $this->Modal->success($this->collectionReturnUrl(true));
            }
            $this->Flash->error(__('The product could not be deleted'));
            $this->Modal->invalid();
        }

        $this->set(compact('product'));
        $this->render('CakeStart./element/action/delete');
    }

    public function toggle(int $id)
    {
        $this->request->allowMethod(['post']);
        if (!$this->Action->toggle('Products', $id, 'is_enabled', ['section_id' => $this->section->id])) {
            return $this->response->withStatus(422);
        }
        return $this->response->withStatus(204);
    }

    public function priority()
    {
        $this->request->allowMethod(['post']);
        if (!$this->Action->priority('Products', ['section_id' => $this->section->id])) {
            return $this->response->withStatus(422);
        }
        return $this->response->withStatus(204);
    }
}
