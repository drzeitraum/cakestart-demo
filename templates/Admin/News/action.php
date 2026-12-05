<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title"><?= $article->isNew() ? __('Add article') : __('Edit article') ?></h4>
            <a href="#" class="ms-auto text-dark d-flex" data-bs-dismiss="modal" title="<?= __('Close') ?>"
               aria-label="<?= __('Close') ?>"><?= $this->Icon->svg('x') ?></a>
        </div>

        <?= $this->Form->create($article, ['data-cs-modal-form' => true, 'novalidate' => true]) ?>
        <div class="modal-body">
            <div class="small text-muted mb-3"><?= h($section->name) ?></div>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="article-general-tab" data-bs-toggle="tab" href="#article-general" role="tab" aria-controls="article-general" aria-selected="true"><?= __('General') ?></a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="article-seo-tab" data-bs-toggle="tab" href="#article-seo" role="tab" aria-controls="article-seo" aria-selected="false"><?= __('SEO') ?></a>
                </li>
                <?php if (!$article->isNew()) { ?>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="article-additional-tab" data-bs-toggle="tab" href="#article-additional" role="tab" aria-controls="article-additional" aria-selected="false"><?= __('Additional') ?></a>
                    </li>
                <?php } ?>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="article-general" role="tabpanel" aria-labelledby="article-general-tab">
                    <?= $this->Form->control('title', ['label' => __('Title'), 'class' => 'form-control', 'autofocus' => true]) ?>
                    <div class="row">
                        <div class="col-md-8">
                            <?= $this->Form->control('slug', ['label' => __('Slug'), 'class' => 'form-control']) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $this->Form->control('published', ['label' => __('Publication date'), 'type' => 'date', 'class' => 'form-control']) ?>
                        </div>
                    </div>
                    <?= $this->Form->control('content', ['label' => __('Content'), 'type' => 'textarea', 'rows' => 6, 'class' => 'form-control']) ?>
                </div>

                <div class="tab-pane fade" id="article-seo" role="tabpanel" aria-labelledby="article-seo-tab">
                    <?= $this->element('CakeStart.admin/seo_fields') ?>
                </div>

                <?php if (!$article->isNew()) { ?>
                    <div class="tab-pane fade" id="article-additional" role="tabpanel" aria-labelledby="article-additional-tab">
                        <div class="p-3 mb-3 bg-light border rounded text-secondary small">
                            <div><?= __('ID') ?>: <?= h($article->id) ?></div>
                            <div><?= __('Created') ?>: <?= h($article->created ?? '-') ?></div>
                            <div><?= __('Modified') ?>: <?= h($article->modified ?? '-') ?></div>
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
