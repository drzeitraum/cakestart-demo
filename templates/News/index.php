<h1><?= h($this->CakeStart->section()?->name ?? '') ?></h1>

<?php foreach ($articles as $article) { ?>
    <article class="border-bottom py-3">
        <p class="small text-secondary mb-1"><?= h($article->published?->format('Y-m-d')) ?></p>
        <h2 class="h4">
            <?php $url = $this->CakeStart->itemUrl($article); ?>
            <?php if ($url): ?>
                <a href="<?= h($url) ?>"><?= h($article->title) ?></a>
            <?php else: ?>
                <?= h($article->title) ?>
            <?php endif; ?>
        </h2>
        <p class="mb-0"><?= h($this->Text->truncate((string)$article->content, 180)) ?></p>
    </article>
<?php } ?>

<?php if (!$articles) { ?>
    <p class="text-muted"><?= __('No news yet.') ?></p>
<?php } ?>
