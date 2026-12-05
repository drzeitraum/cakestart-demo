<h1><?= h($section->name) ?></h1>

<?php if (!$products) { ?>
    <p class="text-muted"><?= h(__('No products in this category yet.')) ?></p>
<?php } else { ?>
    <div class="row row-cols-1 row-cols-md-3 g-3">
        <?php foreach ($products as $product) { ?>
            <?php $url = $this->Collection->url($product); ?>
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title"><?= $url ? $this->Html->link($product->title, $url) : h($product->title) ?></h2>
                        <p class="card-text"><?= $this->Number->currency($product->price, 'USD') ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>
