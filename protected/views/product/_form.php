<?php
/* @var $this ProductController */
/* @var $model Product */
?>

<?php $this->renderPartial('_design'); ?>

<?php $form = $this->beginWidget('CActiveForm', ['enableClientValidation' => true]); ?>

    <div class="wf-page">
        <div class="wf-card">
            <div class="wf-card-bar"></div>
            <div class="wf-card-body">

                <!-- Header -->
                <div class="wf-header">
                    <div class="wf-icon-wrap">
                        <?php if ($model->isNewRecord): ?>
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        <?php else: ?>
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h2 class="wf-title"><?= $model->isNewRecord ? 'Add Product' : 'Edit Product' ?></h2>
                        <p class="wf-subtitle"><?= $model->isNewRecord ? 'Add a new product to inventory' : 'Update product details and stock' ?></p>
                    </div>
                </div>
                <div class="wf-divider"></div>

                <!-- Product Name + SKU -->
                <div class="wf-row">
                    <div class="wf-field" style="grid-column: 1 / -1;">
                        <?= $form->label($model, 'name', ['label' => 'Product Name']) ?>
                        <?= $form->textField($model, 'name', [
                            'class'       => 'wf-input',
                            'placeholder' => 'e.g. Wireless Mouse',
                        ]) ?>
                        <?= $form->error($model, 'name') ?>
                    </div>
                </div>

                <!-- SKU + Category -->
                <div class="wf-row">
                    <div class="wf-field">
                        <?= $form->label($model, 'sku', ['label' => 'SKU']) ?>
                        <?= $form->textField($model, 'sku', [
                            'class'       => 'wf-input',
                            'placeholder' => 'e.g. WM-001',
                            'style'       => 'font-family: monospace; letter-spacing:.5px;',
                        ]) ?>
                        <?= $form->error($model, 'sku') ?>
                    </div>
                    <div class="wf-field">
                        <?= $form->label($model, 'category_id', ['label' => 'Category']) ?>
                        <div class="wf-select-wrap">
                            <?= $form->dropDownList(
                                $model, 'category_id',
                                CHtml::listData(ProductCategory::model()->findAll(['order' => 'name']), 'id', 'name'),
                                ['class' => 'wf-input', 'prompt' => 'Select category…']
                            ) ?>
                        </div>
                        <?= $form->error($model, 'category_id') ?>
                    </div>
                </div>

                <!-- Quantity + Unit Price -->
                <div class="wf-row">
                    <div class="wf-field">
                        <?= $form->label($model, 'quantity', ['label' => 'Quantity']) ?>
                        <?= $form->textField($model, 'quantity', [
                            'class'       => 'wf-input',
                            'placeholder' => '0',
                            'type'        => 'number',
                            'min'         => '0',
                        ]) ?>
                        <?= $form->error($model, 'quantity') ?>
                    </div>
                    <div class="wf-field">
                        <?= $form->label($model, 'unit_price', ['label' => 'Unit Price (₹)']) ?>
                        <div class="wf-prefix-wrap">
                            <span class="wf-prefix">₹</span>
                            <?= $form->textField($model, 'unit_price', [
                                'class'       => 'wf-input',
                                'placeholder' => '0.00',
                                'type'        => 'number',
                                'step'        => '0.01',
                                'min'         => '0',
                            ]) ?>
                        </div>
                        <?= $form->error($model, 'unit_price') ?>
                    </div>
                </div>

                <?php if ($model->quantity !== null && $model->quantity < Product::LOW_STOCK_THRESHOLD && !$model->isNewRecord): ?>
                    <div class="wh-alert wh-alert-warning" style="margin-bottom:16px;">
                        <div class="wh-alert-title">⚠ Low Stock Warning</div>
                        Current quantity (<?= $model->quantity ?>) is below the threshold of <?= Product::LOW_STOCK_THRESHOLD ?> units.
                    </div>
                <?php endif; ?>

                <!-- Actions -->
                <div class="wf-actions">
                    <a href="<?= $this->createUrl('index') ?>" class="wf-btn-cancel">Cancel</a>
                    <button type="submit" class="wf-btn-save">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <?= $model->isNewRecord ? 'Save Product' : 'Update Product' ?>
                    </button>
                </div>

            </div>
        </div>
    </div>

<?php $this->endWidget(); ?>