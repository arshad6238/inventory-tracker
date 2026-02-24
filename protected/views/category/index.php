<?php
/* @var $this CategoryController */
/* @var $model ProductCategory */
?>
<?php $this->renderPartial('_design'); ?>
<?php if (Yii::app()->user->hasFlash('success')): ?>
    <div class="wh-flash wh-flash-success">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= Yii::app()->user->getFlash('success') ?>
    </div>
<?php endif; ?>
<?php if (Yii::app()->user->hasFlash('error')): ?>
    <div class="wh-flash wh-flash-error">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        <?= Yii::app()->user->getFlash('error') ?>
    </div>
<?php endif; ?>

<div class="wh-header">
    <div>
        <h2 class="wh-title">Product <span>Categories</span></h2>
        <p class="wh-subtitle">Organise your products into logical groups</p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="<?= $this->createUrl('/product/index') ?>" class="btn-outline-wh">← Products</a>
        <a href="<?= $this->createUrl('create') ?>" class="btn-primary-wh">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Category
        </a>
    </div>
</div>

<div class="wh-table-card">
    <div class="wh-table-head">
        <div>
            <p class="wh-table-title">All Categories</p>
            <p class="wh-table-sub">Categories with product counts</p>
        </div>
    </div>

    <div class="wh-table-wrap">
        <?php $this->widget('zii.widgets.grid.CGridView', [
            'dataProvider' => $model->search(),
            'filter'       => $model,
            'itemsCssClass'=> 'table',
            'summaryText'  => 'Showing {start}–{end} of {count} categories',
            'columns' => [
                [
                    'header'      => '#',
                    'value'       => '$row + 1',
                    'htmlOptions' => ['style' => 'width:44px; color:#9299B0; font-weight:600;'],
                ],
                [
                    'name'   => 'name',
                    'header' => 'Category Name',
                    'value'  => '"<span class=\'badge-pill badge-violet\'>" . CHtml::encode($data->name) . "</span>"',
                    'type'   => 'raw',
                ],
                [
                    'name'   => 'description',
                    'header' => 'Description',
                    'value'  => 'CHtml::encode($data->description) ?: "<span style=\'color:#9299B0;\'>—</span>"',
                    'type'   => 'raw',
                ],
                [
                    // Uses getProductCount() — a direct DB COUNT query.
                    // Avoids the STAT relation which breaks on PHP 7.2+ / Yii 1.1.
                    'header'   => 'Products',
                    'value'    => '
                        $c = $data->getProductCount();
                        "<span class=\"badge-pill badge-cat\">" . $c . " product" . ($c === 1 ? "" : "s") . "</span>"
                    ',
                    'type'     => 'raw',
                    'sortable' => false,
                ],
                [
                    'name'   => 'created_at',
                    'header' => 'Created',
                    'value'  => 'date("d-m-Y", strtotime($data->created_at))',
                ],
                [
                    'header'             => 'Actions',
                    'class'              => 'CButtonColumn',
                    'template'           => '{update}{delete} ',
                    'afterDelete' => 'function(){ location.reload(); }',
//                    'updateButtonUrl'    => 'Yii::app()->createUrl("/category/update", ["id" => $data->id])',
//                    'deleteButtonUrl'    => 'Yii::app()->createUrl("/category/delete", ["id" => $data->id])',
//                    'deleteConfirmation' => 'js:"Delete \""+$data->name+"\"? This cannot be undone."',
                ],
            ],
        ]); ?>
    </div>
</div>