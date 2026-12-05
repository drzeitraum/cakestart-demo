<?php
$metaTitle = ($pageMeta['title'] ?? null) ?: $section->meta_title ?: $section->title ?: $section->name;
$metaDescription = $pageMeta['description'] ?? null;
$metaKeywords = $pageMeta['keywords'] ?? null;
$canonical = $pageMeta['canonical'] ?? null;
$isHome = $section->slug === 'home' && $section->parent_id === null;
?>
<!doctype html>
<html lang="en" style="scrollbar-gutter: stable;">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($metaTitle) ?></title>
    <?php if ($metaDescription): ?>
        <meta name="description" content="<?= h($metaDescription) ?>">
    <?php endif; ?>
    <?php if ($metaKeywords): ?>
        <meta name="keywords" content="<?= h($metaKeywords) ?>">
    <?php endif; ?>
    <?php if ($canonical): ?>
        <link rel="canonical" href="<?= h($canonical) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= $this->Url->assetUrl('CakeStart.assets/bootstrap/bootstrap.min.css') ?>">
</head>

<body class="d-flex flex-column min-vh-100 overflow-x-hidden">
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container">
        <a class="navbar-brand" href="<?= $this->Url->build('/') ?>">CakeStart Demo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation"
                aria-controls="siteNavigation" aria-expanded="false" aria-label="<?= h(__('Toggle navigation')) ?>">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="siteNavigation">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($navigation as $item): ?>
                    <?php
                    if ($item->parent_id !== null) continue;
                    $url = $item->slug === 'home' ? '/' : '/' . $item->slug . '/';
                    $children = array_values(array_filter($navigation, static fn($child) => $child->parent_id !== null && (int)$child->parent_id === (int)$item->id));
                    $active = (int)$section->id === (int)$item->id;
                    $childActive = (bool)array_filter($children, static fn($child) => (int)$child->id === (int)$section->id);
                    ?>
                    <?php if ($children): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?= $active || $childActive ? ' active' : '' ?>" href="#"
                               role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= h($item->name) ?></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item<?= $active ? ' active' : '' ?>"
                                       href="<?= h($this->Url->build($url)) ?>"><?= h(__('All {0}', $item->name)) ?></a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <?php foreach ($children as $child): ?>
                                    <?php $childUrl = rtrim($url, '/') . '/' . $child->slug . '/'; ?>
                                    <li>
                                        <a class="dropdown-item<?= (int)$section->id === (int)$child->id ? ' active' : '' ?>"
                                           href="<?= h($this->Url->build($childUrl)) ?>"><?= h($child->name) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link<?= $active ? ' active' : '' ?>"
                                                href="<?= h($this->Url->build($url)) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= h($item->name) ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container flex-grow-1 <?= $isHome ? 'pb-4' : 'py-4' ?>">
    <?php if (count($breadcrumbs ?? []) > 1): ?>
        <nav aria-label="<?= h(__('Breadcrumb')) ?>">
            <ol class="breadcrumb mb-3">
                <?php foreach ($breadcrumbs as $i => $crumb): ?>
                    <?php if ($i === array_key_last($breadcrumbs)): ?>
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

<?= $this->element('layouts/footer') ?>

<script src="<?= $this->Url->assetUrl('CakeStart.assets/bootstrap/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
