<section id="features" class="mb-5">
    <div class="small fw-semibold text-uppercase text-secondary mb-2"><?= h(__('Built to extend')) ?></div>
    <?php if ($title !== ''): ?>
        <h2 class="display-6 fw-bold pb-3 border-bottom mb-4"><?= h($title) ?></h2>
    <?php endif; ?>
    <?php if ($items): ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($items as $item): ?>
                <div class="col">
                    <div class="d-inline-flex align-items-center justify-content-center text-bg-primary bg-gradient rounded-3 mb-3 p-3">
                        <svg width="24" height="24" fill="currentColor" aria-hidden="true"><use href="<?= h($this->Url->assetUrl('CakeStart.assets/open-iconic/sprite.min.svg') . '#' . $item['icon']) ?>"></use></svg>
                    </div>
                    <h3 class="h4 fw-semibold mb-2"><?= h($item['title']) ?></h3>
                    <?php if ($item['description'] !== ''): ?>
                        <p class="text-body-secondary mb-0"><?= h($item['description']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
