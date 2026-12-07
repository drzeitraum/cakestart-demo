<h1><?= h($this->CakeStart->section()?->name ?? '') ?></h1>

<?php if (!$products) { ?>
    <p class="text-muted"><?= h(__('No products in this category yet.')) ?></p>
<?php } else { ?>
    <div class="row row-cols-1 row-cols-md-3 g-3">
        <?php foreach ($products as $product) { ?>
            <?php $url = $this->CakeStart->itemUrl($product); ?>
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">
                            <?php if ($url): ?>
                                <a href="<?= h($url) ?>"><?= h($product->title) ?></a>
                            <?php else: ?>
                                <?= h($product->title) ?>
                            <?php endif; ?>
                        </h2>
                        <p class="card-text"><?= $this->Number->currency($product->price, 'USD') ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>
