<section id="categories" class="mb-5" aria-label="<?= h(__('Product categories')) ?>">
    <div class="mb-4">

        <h2 class="display-6 fw-bold mb-0"><?= h(__('Categories')) ?></h2>
    </div>

    <?php if ($categories): ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($categories as $index => $category): ?>
                <div class="col">
                    <a href="<?= h($this->Url->build('/' . trim($parentSlug, '/') . '/' . $category->slug . '/')) ?>"
                       class="card h-100 bg-body-tertiary border-0 rounded-4 text-body text-decoration-none"
                       style="min-height: 290px;">
                        <div class="card-body d-flex flex-column justify-content-between p-4 p-lg-5">
                            <span class="fw-bold text-secondary"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <h3 class="h4 fw-semibold mb-0"><?= h($category->name) ?></h3>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted mb-0"><?= h(__('No categories yet.')) ?></p>
    <?php endif; ?>
</section>
