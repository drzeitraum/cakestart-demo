<article>
    <h1><?= h($product->title) ?></h1>

    <?php if ($product->description) { ?>
        <p><?= nl2br(h($product->description)) ?></p>
    <?php } ?>

    <p class="fs-4 fw-semibold"><?= $this->Number->currency($product->price, 'USD') ?></p>
    <button class="btn btn-primary" type="button" disabled><?= h(__('Add to Cart')) ?></button>
</article>
