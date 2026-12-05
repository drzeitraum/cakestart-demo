<?php
declare(strict_types=1);

namespace App\Controller;

class NewsController extends AppController
{
    public function index(): void
    {
        $section = $this->getRequest()->getAttribute('section');
        $articles = $this->fetchTable('News')->find()
            ->where(['section_id' => $section->id, 'is_enabled' => true])
            ->orderBy(['published' => 'DESC', 'id' => 'DESC'])
            ->all()->toArray();

        $this->set(compact('section', 'articles'));
    }

    public function view(string $slug): void
    {
        $section = $this->getRequest()->getAttribute('section');
        $article = $this->fetchTable('News')->find()
            ->where(['section_id' => $section->id, 'slug' => $slug, 'is_enabled' => true])
            ->firstOrFail();

        $this->set('pageBreadcrumb', $article->title);
        $this->set('pageMeta', [
            'title' => $article->meta_title ?: $article->title,
            'description' => $article->meta_description ?: '',
            'is_indexable' => (bool)$article->is_indexable,
        ]);
        $this->set(compact('section', 'article'));
    }
}
