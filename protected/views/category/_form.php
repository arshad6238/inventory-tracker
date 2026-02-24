<?php
/* @var $this CategoryController */
/* @var $model ProductCategory */
?>

<?php $this->renderPartial('_design'); ?>

<?php $form = $this->beginWidget('CActiveForm', ['enableClientValidation' => true]); ?>

    <div class="wf-page">
        <div class="wf-card">
            <div class="wf-card-bar"></div>
            <div class="wf-card-body">

                <div class="wf-header">
                    <div class="wf-icon-wrap">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </div>
                    <div>
                        <h2 class="wf-title"><?= $model->isNewRecord ? 'Add Category' : 'Edit Category' ?></h2>
                        <p class="wf-subtitle"><?= $model->isNewRecord ? 'Create a new product category' : 'Update category details' ?></p>
                    </div>
                </div>
                <div class="wf-divider"></div>

                <div class="wf-field">
                    <?= $form->label($model, 'name', ['label' => 'Category Name']) ?>
                    <?= $form->textField($model, 'name', [
                        'class'       => 'wf-input',
                        'placeholder' => 'e.g. Electronics',
                    ]) ?>
                    <?= $form->error($model, 'name') ?>
                </div>

                <div class="wf-field">
                    <?= $form->label($model, 'description', ['label' => 'Description']) ?>
                    <?= $form->textArea($model, 'description', [
                        'class'       => 'wf-input',
                        'rows'        => 3,
                        'placeholder' => 'Optional description for this category…',
                    ]) ?>
                    <?= $form->error($model, 'description') ?>
                </div>

                <?php if (!$model->isNewRecord && $model->productCount > 0): ?>
                    <div class="wh-alert wh-alert-info">
                        <div class="wh-alert-title">ℹ Category in use</div>
                        This category has <?= $model->productCount ?> product(s) assigned to it. Renaming will affect all of them.
                    </div>
                <?php endif; ?>

                <div class="wf-actions">
                    <a href="<?= $this->createUrl('index') ?>" class="wf-btn-cancel">Cancel</a>
                    <button type="submit" class="wf-btn-save">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <?= $model->isNewRecord ? 'Create Category' : 'Update Category' ?>
                    </button>
                </div>

            </div>
        </div>
    </div>

<?php $this->endWidget(); ?>