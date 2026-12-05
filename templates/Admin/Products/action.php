<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title"><?= $product->isNew() ? __('Add product') : __('Edit product') ?></h4>
            <a href="#" class="ms-auto text-dark d-flex" data-bs-dismiss="modal" title="<?= __('Close') ?>"
               aria-label="<?= __('Close') ?>"><?= $this->Icon->svg('x') ?></a>
        </div>

        <?= $this->Form->create($product, ['data-cs-modal-form' => true, 'novalidate' => true]) ?>
        <div class="modal-body">
            <div class="small text-muted mb-3"><?= h($section->name) ?></div>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="product-general-tab" data-bs-toggle="tab" href="#product-general" role="tab" aria-controls="product-general" aria-selected="true"><?= __('General') ?></a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="product-seo-tab" data-bs-toggle="tab" href="#product-seo" role="tab" aria-controls="product-seo" aria-selected="false"><?= __('SEO') ?></a>
                </li>
                <?php if (!$product->isNew()) { ?>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="product-additional-tab" data-bs-toggle="tab" href="#product-additional" role="tab" aria-controls="product-additional" aria-selected="false"><?= __('Additional') ?></a>
                    </li>
                <?php } ?>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="product-general" role="tabpanel" aria-labelledby="product-general-tab">
                    <?= $this->Form->control('title', ['label' => __('Title'), 'class' => 'form-control', 'autofocus' => true]) ?>
                    <div class="row">
                        <div class="col-md-8"><?= $this->Form->control('slug', ['label' => __('Slug'), 'class' => 'form-control']) ?></div>
                        <div class="col-md-4"><?= $this->Form->control('price', ['label' => __('Price'), 'class' => 'form-control', 'step' => '0.01', 'min' => 0]) ?></div>
                    </div>
                    <?= $this->Form->control('description', ['label' => __('Description'), 'type' => 'textarea', 'rows' => 3, 'class' => 'form-control']) ?>
                    <?= $this->Form->control('image', ['label' => __('Image path'), 'class' => 'form-control']) ?>
                </div>

                <div class="tab-pane fade" id="product-seo" role="tabpanel" aria-labelledby="product-seo-tab">
                    <?= $this->element('CakeStart.admin/seo_fields') ?>
                </div>

                <?php if (!$product->isNew()) { ?>
                    <div class="tab-pane fade" id="product-additional" role="tabpanel" aria-labelledby="product-additional-tab">
                        <div class="p-3 mb-3 bg-light border rounded text-secondary small">
                            <div><?= __('ID') ?>: <?= h($product->id) ?></div>
                            <div><?= __('Created') ?>: <?= h($product->created ?? '-') ?></div>
                            <div><?= __('Modified') ?>: <?= h($product->modified ?? '-') ?></div>
                        </div>

                        <?= $this->Form->control('section_id', ['label' => __('Section'), 'options' => $sectionOptions, 'class' => 'form-select']) ?>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="modal-footer">
            <?= $this->Form->button(__('Cancel'), ['class' => 'btn btn-secondary me-2', 'type' => 'button', 'data-bs-dismiss' => 'modal']) ?>
            <?= $this->Form->button(__('Save'), ['class' => 'btn btn-primary btn-lg']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
