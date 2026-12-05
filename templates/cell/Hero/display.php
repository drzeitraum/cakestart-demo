<section id="hero" class="bg-dark text-white mb-5" style="margin-inline: calc(50% - 50vw);">
    <div class="container py-5">
        <div class="py-3 py-md-4">
            <div class="small fw-semibold text-uppercase text-white-50 mb-3"><?= h(__('CMS for CakePHP')) ?></div>
            <?php if ($title !== ''): ?>
                <h1 class="display-4 fw-bold mb-3"><?= h($title) ?></h1>
            <?php endif; ?>
            <?php if ($text !== ''): ?>
                <p class="lead text-white-50 mb-4"><?= h($text) ?></p>
            <?php endif; ?>
            <?php if ($button_text !== '' && $button_url !== ''): ?>
                <a class="btn btn-primary btn-lg px-4" href="<?= h($button_url) ?>"><?= h($button_text) ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>
