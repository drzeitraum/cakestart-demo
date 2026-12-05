<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use CakeStart\Controller\Admin\AppController;
use CakeStart\Contract\SectionCollectionInterface;

class NewsController extends AppController implements SectionCollectionInterface
{
    // Table alias used for collection counts in the section tree.
    public const COLLECTION_TABLE = 'News';

    public array $paginate = [
        'limit' => 20,
        'maxLimit' => 100,
        'order' => ['News.published' => 'DESC', 'News.id' => 'DESC'],
    ];

    public function index(): void
    {
        $articles = $this->fetchTable('News')->find()
            ->where(['section_id' => $this->section->id])
            ->where($this->af([
                'id' => $this->q('id', 'int'),
                'title LIKE' => $this->q('title', 'like'),
                'slug LIKE' => $this->q('slug', 'like'),
                'is_enabled' => $this->q('is_enabled', 'bool'),
            ]));

        $articles = $this->paginate($articles);
        $this->set(compact('articles'));
    }

    public function add()
    {
        $table = $this->fetchTable('News');
        $article = $table->newEmptyEntity();
        $article->section_id = $this->section->id;
        $article->published = date('Y-m-d');
        $article->is_enabled = true;
        $article->is_indexable = true;
        $article->is_in_sitemap = true;

        if ($this->request->is('post')) {
            $data = ['section_id' => $this->section->id] + $this->request->getData();
            $article = $table->patchEntity($article, $data, ['accessibleFields' => ['is_enabled' => false]]);

            if ($table->save($article)) {
                $this->Flash->success(__('The article has been added'));
                return $this->Modal->success(['action' => 'index', '?' => $this->request->getQueryParams()]);
            }
            $this->Modal->invalid();
        }

        $this->set(compact('article'));
        $this->render('action');
    }

    public function edit(int $id)
    {
        $table = $this->fetchTable('News');
        $article = $table->find()
            ->where(['id' => $id, 'section_id' => $this->section->id])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $article = $table->patchEntity($article, $this->request->getData(), [
                'accessibleFields' => ['is_enabled' => false, 'section_id' => false],
            ]);
            if ($this->moveCollectionItem($article) && $table->save($article)) {
                $this->Flash->success(__('The article has been saved'));
                return $this->Modal->success($this->collectionReturnUrl((int)$article->section_id !== (int)$this->section->id));
            }
            $this->Modal->invalid();
        }

        $sectionOptions = $this->collectionSectionOptions();
        $this->set(compact('article', 'sectionOptions'));
        $this->render('action');
    }

    public function delete(int $id)
    {
        $table = $this->fetchTable('News');
        $article = $table->find()
            ->where(['id' => $id, 'section_id' => $this->section->id])
            ->firstOrFail();

        if ($this->request->is('post')) {
            if ($table->delete($article)) {
                $this->Flash->success(__('The article has been deleted'));
                return $this->Modal->success($this->collectionReturnUrl(true));
            }
            $this->Flash->error(__('The article could not be deleted'));
            $this->Modal->invalid();
        }

        $this->set(compact('article'));
        $this->render('CakeStart./element/action/delete');
    }

    public function toggle(int $id)
    {
        $this->request->allowMethod(['post']);
        if (!$this->Action->toggle('News', $id, 'is_enabled', ['section_id' => $this->section->id])) {
            return $this->response->withStatus(422);
        }
        return $this->response->withStatus(204);
    }
}
