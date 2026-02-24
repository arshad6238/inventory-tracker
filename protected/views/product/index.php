<?php
/* @var $this ProductController */
/* @var $model Product */
/* @var $lowStockCount int */
/* @var $totalProducts int */
/* @var $totalValue float */
/* @var $categoryCount int */
?>

<?php $this->renderPartial('_design'); ?>

<!-- Flash messages -->
<?php if (Yii::app()->user->hasFlash('success')): ?>
    <div class="wh-flash wh-flash-success">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= Yii::app()->user->getFlash('success') ?>
    </div>
<?php endif; ?>

<!-- ===== HEADER ===== -->
<div class="wh-header">
    <div>
        <h2 class="wh-title">Product <span>Inventory</span></h2>
        <p class="wh-subtitle">Manage your warehouse stock and product catalogue</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="<?= $this->createUrl('lowStock') ?>" class="btn-amber-wh">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Low Stock (<?= $lowStockCount ?>)
        </a>
        <a href="<?= $this->createUrl('bulkStock') ?>" class="btn-outline-wh">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            Bulk Stock
        </a>
        <a href="<?= $this->createUrl('importCsv') ?>" class="btn-outline-wh">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
            Import CSV
        </a>
        <a href="<?= $this->createUrl('exportCsv') ?>" class="btn-outline-wh">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export CSV
        </a>
        <a href="<?= $this->createUrl('create') ?>" class="btn-primary-wh">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Product
        </a>
    </div>
</div>

<!-- ===== STATS ===== -->
<div class="wh-stats">
    <div class="stat-card sc-blue">
        <div class="sc-top">
            <div class="sc-label">Total Products</div>
            <div class="sc-icon"><svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div>
        </div>
        <div class="sc-value"><?= $totalProducts ?></div>
        <p class="sc-meta">SKUs in catalogue</p>
    </div>
    <div class="stat-card sc-green">
        <div class="sc-top">
            <div class="sc-label">Inventory Value</div>
            <div class="sc-icon"><svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        </div>
        <div class="sc-value" style="font-size:20px;">₹<?= number_format($totalValue, 0) ?></div>
        <p class="sc-meta">Total stock value</p>
    </div>
    <div class="stat-card sc-amber">
        <div class="sc-top">
            <div class="sc-label">Low Stock</div>
            <div class="sc-icon"><svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
        </div>
        <div class="sc-value"><?= $lowStockCount ?></div>
        <p class="sc-meta">Items need restocking</p>
    </div>
    <div class="stat-card sc-violet">
        <div class="sc-top">
            <div class="sc-label">Categories</div>
            <div class="sc-icon"><svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></div>
        </div>
        <div class="sc-value"><?= $categoryCount ?></div>
        <p class="sc-meta">Product categories</p>
    </div>
</div>

<!-- ===== TABLE ===== -->
<div class="wh-table-card">
    <div class="wh-table-head">
        <div>
            <p class="wh-table-title">All Products</p>
            <p class="wh-table-sub">Browse, filter and manage your product catalogue</p>
        </div>
        <div class="wh-table-actions">
            <a href="<?= $this->createUrl('/category/index') ?>" class="btn-outline-wh" style="font-size:12px; padding:7px 14px;">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Manage Categories
            </a>
        </div>
    </div>

    <div class="wh-table-wrap">
        <?php $this->widget('zii.widgets.grid.CGridView', [
            'dataProvider' => $model->search(),
            'filter'       => $model,
            'itemsCssClass'=> 'table',
            'summaryText'  => 'Showing {start}–{end} of {count} products',
            'rowCssClassExpression' => '
                $data->quantity == 0 ? "row-out-stock" :
                ($data->quantity < ' . Product::LOW_STOCK_THRESHOLD . ' ? "row-low-stock" : "")
            ',
            'columns' => [
                [
                    'header'      => '#',
                    'value'       => '$row + 1',
                    'htmlOptions' => ['style' => 'width:44px; color:#9299B0; font-weight:600;'],
                ],
                [
                    'name'   => 'sku',
                    'header' => 'SKU',
                    'value'  => '$data->sku ?: "—"',
                    'htmlOptions' => ['style' => 'font-family:monospace; font-size:12.5px; color:#4A5066;'],
                ],
                [
                    'name' => 'name',
                    'header' => 'Product Name',
                ],
                [
                    'name'   => 'category_id',
                    'header' => 'Category',
                    'value'  => '"<span class=\'badge-pill badge-cat\'>" . ($data->category ? $data->category->name : "—") . "</span>"',
                    'type'   => 'raw',
                    'filter' => array_merge(
                        ['' => 'All'],
                        CHtml::listData(ProductCategory::model()->findAll(['order' => 'name']), 'id', 'name')
                    ),
                ],
                [
                    'name'   => 'quantity',
                    'header' => 'Qty',
                    'value'  => '$data->quantity',
                    'type'   => 'raw',
                ],
                [
                    'name'   => 'unit_price',
                    'header' => 'Unit Price',
                    'value'  => '"₹" . number_format($data->unit_price, 2)',
                    'htmlOptions' => ['style' => 'font-weight:600; color:#0D1117;'],
                ],
                [
                    'header'      => 'Stock Value',
                    'value'       => '"₹" . number_format($data->getTotalValue(), 2)',
                    'sortable'    => false,
                    'htmlOptions' => ['style' => 'font-weight:600; color:#059669;'],
                ],
                [
                    'header' => 'Actions',
                    'class'  => 'CButtonColumn',
                    'template'   => '{view} {update} {delete}',
                    'viewButtonUrl'   => 'Yii::app()->createUrl("/product/view",   ["id"=>$data->id])',
                    'updateButtonUrl' => 'Yii::app()->createUrl("/product/update", ["id"=>$data->id])',
                    'deleteButtonUrl' => 'Yii::app()->createUrl("/product/delete", ["id"=>$data->id])',
                ],
            ],
        ]); ?>
    </div>
</div>

<!-- Legend -->
<div style="display:flex; gap:14px; margin-top:14px; flex-wrap:wrap;">
    <span style="font-size:12px; color:var(--ink-3); display:flex; align-items:center; gap:5px;">
        <span style="width:12px; height:12px; border-radius:3px; background:#FFF8F0; border:1px solid #FDE68A; display:inline-block;"></span>
        Low stock (&lt; <?= Product::LOW_STOCK_THRESHOLD ?> units)
    </span>
    <span style="font-size:12px; color:var(--ink-3); display:flex; align-items:center; gap:5px;">
        <span style="width:12px; height:12px; border-radius:3px; background:#FFF1F1; border:1px solid #FECACA; display:inline-block;"></span>
        Out of stock (0 units)
    </span>
</div>