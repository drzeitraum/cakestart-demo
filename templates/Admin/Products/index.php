<div class="d-flex align-items-center mb-3">
    <h3 class="h5 mb-0"><?= __('Products') ?></h3>
    <div class="btn-group ms-auto" role="group">
        <?php if ($collectionActive) { ?>
            <?= $this->element('CakeStart.btn/add') ?>
        <?php } ?>
        <?= $this->element('CakeStart.btn/filter', ['target' => 'productsFilter', 'open' => $filterOpen]) ?>
    </div>
</div>
<hr>

<div class="collapse<?= $filterOpen ? ' show' : '' ?>" id="productsFilter">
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
            <?= $this->Form->control('price_min', ['label' => __('Price from'), 'type' => 'number', 'min' => 0, 'step' => '0.01', 'class' => 'form-control']) ?>
        </div>
        <div class="col">
            <?= $this->Form->control('price_max', ['label' => __('Price to'), 'type' => 'number', 'min' => 0, 'step' => '0.01', 'class' => 'form-control']) ?>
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

<?php if (count($products)) { ?>
    <?= $this->element('CakeStart.paginator_simple') ?>

    <div class="table-responsive">
        <table class="table table-sm table-hover table-bordered align-middle">
            <thead>
            <tr>
                <?php if ($canReorder) { ?><th style="width:32px"></th><?php } ?>
                <th style="width:70px"><?= __('ID') ?></th>
                <th><?= __('Title') ?></th>
                <th><?= __('Slug') ?></th>
                <th class="text-end"><?= __('Price') ?></th>
                <th style="width:110px"></th>
            </tr>
            </thead>
            <tbody<?= $canReorder ? ' data-cs-sortable data-action="' . $this->Url->build(['action' => 'priority', '?' => $collectionQuery]) . '"' : '' ?>>
            <?php foreach ($products as $product) { ?>
                <tr data-id="<?= (int)$product->id ?>" class="<?= !$product->is_enabled ? 'cs-locked' : '' ?>">
                    <?php if ($canReorder) { ?>
                        <td class="text-center"><span class="cs-sort-handle" data-cs-sort-handle title="<?= h(__('Drag to change order')) ?>"><?= $this->Icon->svg('move') ?></span></td>
                    <?php } ?>
                    <td><?= (int)$product->id ?></td>
                    <td>
                        <?php $url = $this->Collection->url($product); ?>
                        <?= $url ? $this->Html->link($product->title, $url, ['target' => '_blank', 'rel' => 'noopener']) : h($product->title) ?>
                    </td>
                    <td class="text-muted"><?= h($product->slug) ?></td>
                    <td class="text-end"><?= $this->Number->currency($product->price, 'USD') ?></td>
                    <td class="actions text-end">
                        <div class="btn-group">
                            <?php if ($collectionActive) { ?>
                                <?= $this->element('CakeStart.btn/switch', ['id' => $product->id, 'is_enabled' => $product->is_enabled, 'url' => ['action' => 'toggle', '?' => $collectionQuery]]) ?>
                            <?php } ?>
                            <?= $this->element('CakeStart.btn/edit', ['url' => [$product->id], 'class' => 'btn-sm']) ?>
                            <?= $this->element('CakeStart.btn/delete', ['url' => [$product->id], 'class' => 'btn-sm']) ?>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <?= $this->element('CakeStart.paginator') ?>
<?php } else { ?>
    <p class="text-muted"><?= $filterActive ? __('No matching products found.') : __('No products yet.') ?></p>
<?php } ?>
