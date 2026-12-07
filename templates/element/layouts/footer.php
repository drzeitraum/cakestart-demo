<footer class="border-top bg-light mt-5 py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <div>© <?= date('Y') ?> CakeStart Demo</div>
        <div class="d-flex gap-3">
            <?php if ($homeUrl !== null): ?>
                <a href="<?= h($homeUrl) ?>"><?= h(__('Home')) ?></a>
            <?php endif; ?>
            <?php foreach ($navigation as $item): ?>
                <?php if ($item['section']->slug === 'catalog'): ?>
                    <a href="<?= h($item['url']) ?>"><?= h($item['name']) ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
            <a href="https://cakephp.org/" target="_blank" rel="noopener noreferrer">CakePHP</a>
        </div>
    </div>
</footer>
