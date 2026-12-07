<?php
/** @var \CakeStart\View\Helper\CakeStartHelper $cms */
$cms = $this->CakeStart;
$section = $cms->section();
$meta = $cms->meta();
$homeUrl = $cms->homeUrl();
$navigation = $cms->navigation();
$breadcrumbs = $cms->breadcrumbs();
$isHome = $section && $homeUrl !== null && $cms->sectionUrl((int)$section->id) === $homeUrl;
?>
<!doctype html>
<html lang="<?= h($cms->locale() ?? 'en') ?>" style="scrollbar-gutter: stable;">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($meta['title'] ?? '') ?></title>
    <?php if (!empty($meta['description'])): ?>
        <meta name="description" content="<?= h($meta['description']) ?>">
    <?php endif; ?>
    <?php if (!empty($meta['keywords'])): ?>
        <meta name="keywords" content="<?= h($meta['keywords']) ?>">
    <?php endif; ?>
    <?php if (!empty($meta['canonical'])): ?>
        <link rel="canonical" href="<?= h($meta['canonical']) ?>">
    <?php endif; ?>
    <?php foreach ($meta['hreflang'] ?? [] as $language => $url): ?>
        <link rel="alternate" hreflang="<?= h($language) ?>" href="<?= h($url) ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="<?= $this->Url->assetUrl('CakeStart.assets/bootstrap/bootstrap.min.css') ?>">
</head>

<body class="d-flex flex-column min-vh-100 overflow-x-hidden">
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container">
        <a class="navbar-brand" href="<?= h($homeUrl ?? $this->Url->build('/')) ?>">CakeStart Demo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation"
                aria-controls="siteNavigation" aria-expanded="false" aria-label="<?= h(__('Toggle navigation')) ?>">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="siteNavigation">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($navigation as $item): ?>
                    <?php $children = $cms->navigation($item['id']); ?>
                    <?php if ($children): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?= $item['active'] ? ' active' : '' ?>" href="#"
                               role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= h($item['name']) ?></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item<?= $item['current'] ? ' active' : '' ?>"
                                       href="<?= h($item['url']) ?>"><?= h(__('All {0}', $item['name'])) ?></a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <?php foreach ($children as $child): ?>
                                    <li>
                                        <a class="dropdown-item<?= $child['active'] ? ' active' : '' ?>"
                                           href="<?= h($child['url']) ?>"><?= h($child['name']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link<?= $item['current'] ? ' active' : '' ?>"
                                                href="<?= h($item['url']) ?>"<?= $item['current'] ? ' aria-current="page"' : '' ?>><?= h($item['name']) ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container flex-grow-1 <?= $isHome ? 'pb-4' : 'py-4' ?>">
    <?php if (count($breadcrumbs) > 1): ?>
        <nav aria-label="<?= h(__('Breadcrumb')) ?>">
            <ol class="breadcrumb mb-3">
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <?php if ($crumb['current']): ?>
                        <li class="breadcrumb-item active" aria-current="page"><?= h($crumb['title']) ?></li>
                    <?php else: ?>
                        <li class="breadcrumb-item"><a href="<?= h($crumb['url']) ?>"><?= h($crumb['title']) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>
    <?php endif; ?>
    <?= $content ?>
</main>

<?= $this->element('layouts/footer', compact('homeUrl', 'navigation')) ?>

<script src="<?= $this->Url->assetUrl('CakeStart.assets/bootstrap/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
