<article>
    <p class="small text-secondary"><?= h($article->published?->format('Y-m-d')) ?></p>
    <h1><?= h($article->title) ?></h1>
    <p><?= nl2br(h($article->content)) ?></p>
</article>
