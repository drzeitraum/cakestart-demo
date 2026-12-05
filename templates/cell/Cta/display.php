<section id="cta" class="bg-dark text-white rounded-4 p-4 p-md-5 mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <div class="small fw-semibold text-uppercase text-white-50 mb-2"><?= h(__('Explore the live demo')) ?></div>
            <?php if ($title !== ''): ?><h2 class="display-6 fw-bold mb-3"><?= h($title) ?></h2><?php endif; ?>
            <?php if ($text !== ''): ?><p class="lead mb-0 text-white-50"><?= h($text) ?></p><?php endif; ?>
        </div>
        <?php if ($button_text !== '' && $button_url !== ''): ?>
            <div class="col-lg-4 text-lg-end">
                <a class="btn btn-primary btn-lg fw-semibold px-4 py-3" href="<?= h($button_url) ?>"><?= h($button_text) ?> <span aria-hidden="true">→</span></a>
            </div>
        <?php endif; ?>
    </div>
</section>
