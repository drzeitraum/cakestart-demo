<?php $homeUrl = $this->CakeStart->homeUrl(); ?>
<div class="row justify-content-center py-5">
    <div class="col-12 col-lg-8 text-center">
        <div class="display-1 fw-bold text-secondary mb-3" aria-hidden="true">404</div>
        <h1 class="h2 mb-3"><?= h($this->CakeStart->section()?->title ?: __('Page not found')) ?></h1>
        <div class="lead text-secondary mb-4">
            <?= $content ?: '<p>' . h(__('The requested page could not be found.')) . '</p>' ?>
        </div>
        <a href="<?= h($homeUrl ?? $this->Url->build('/')) ?>" class="btn btn-primary"><?= h(__('Back to Home')) ?></a>
    </div>
</div>
