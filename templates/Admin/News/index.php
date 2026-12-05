<div class="d-flex align-items-center mb-3">
    <h3 class="h5 mb-0"><?= __('News') ?></h3>
    <div class="btn-group ms-auto" role="group">
        <?php if ($collectionActive) { ?>
            <?= $this->element('CakeStart.btn/add') ?>
        <?php } ?>
        <?= $this->element('CakeStart.btn/filter', ['target' => 'newsFilter', 'open' => $filterOpen]) ?>
    </div>
</div>
<hr>

<div class="collapse<?= $filterOpen ? ' show' : '' ?>" id="newsFilter">
    <?= $this->Form->create(null, [
        'type' => 'get',
        'valueSources' => ['query'],
        'url' => ['action' => 'index'],
        'class' => 'mb-4',
    ]) ?>
    <?= $this->Form->hidden('filter', ['value' => 1]) ?>

    <?= $this->Form->hidden('section_id') ?>
    <?= $this->Form->hidden('from') ?>

    <?php foreach (['sort', 'direction'] as $field) { ?>
        <?php if ($this->getRequest()->getQuery($field)) { ?>
            <?= $this->Form->hidden($field) ?>
        <?php } ?>
    <?php } ?>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">
        <div class="col">
            <?= $this->Form->control('id', ['label' => __('ID'), 'type' => 'number', 'min' => 1, 'class' => 'form-control']) ?>
        </div>
        <div class="col">
            <?= $this->Form->control('title', ['label' => __('Title'), 'class' => 'form-control']) ?>
        </div>
        <div class="col">
            <?= $this->Form->control('is_enabled', [
                'label' => __('Status'),
                'options' => [1 => __('Enabled'), 0 => __('Disabled')],
                'empty' => __('Any status'),
                'class' => 'form-select',
            ]) ?>
        </div>
        <div class="col">
            <?= $this->Form->control('slug', ['label' => __('Slug'), 'class' => 'form-control']) ?>
        </div>
        <div class="col">
            <?= $this->Form->control('limit', [
                'label' => __('Per page'),
                'options' => [20 => 20, 50 => 50, 100 => 100],
                'default' => 20,
                'class' => 'form-select',
            ]) ?>
        </div>
    </div>
    <?= $this->element('CakeStart.admin/filter_actions', ['url' => ['action' => 'index', '?' => $collectionQuery]]) ?>
    <?= $this->Form->end() ?>
</div>

<?php if (count($articles)) { ?>
    <?= $this->element('CakeStart.paginator_simple') ?>

    <div class="table-responsive">
        <table class="table table-sm table-hover table-bordered align-middle">
            <thead>
            <tr>
                <th style="width:70px"><?= __('ID') ?></th>
                <th><?= __('Title') ?></th>
                <th><?= __('Slug') ?></th>
                <th><?= __('Published') ?></th>
                <th style="width:110px"></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($articles as $article) { ?>
                <tr data-id="<?= (int)$article->id ?>" class="<?= !$article->is_enabled ? 'cs-locked' : '' ?>">
                    <td><?= (int)$article->id ?></td>
                    <td>
                        <?php $url = $this->Collection->url($article); ?>
                        <?= $url ? $this->Html->link($article->title, $url, ['target' => '_blank', 'rel' => 'noopener']) : h($article->title) ?>
                    </td>
                    <td class="text-muted"><?= h($article->slug) ?></td>
                    <td><?= h($article->published?->format('Y-m-d')) ?></td>
                    <td class="actions text-end">
                        <div class="btn-group">
                            <?php if ($collectionActive) { ?>
                                <?= $this->element('CakeStart.btn/switch', ['id' => $article->id, 'is_enabled' => $article->is_enabled, 'url' => ['action' => 'toggle', '?' => $collectionQuery]]) ?>
                            <?php } ?>
                            <?= $this->element('CakeStart.btn/edit', ['url' => [$article->id], 'class' => 'btn-sm']) ?>
                            <?= $this->element('CakeStart.btn/delete', ['url' => [$article->id], 'class' => 'btn-sm']) ?>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <?= $this->element('CakeStart.paginator') ?>
<?php } else { ?>
    <p class="text-muted"><?= $filterActive ? __('No matching articles found.') : __('No news yet.') ?></p>
<?php } ?>
