<?php
/* @var $this ProductController */
/* @var $dataProvider CActiveDataProvider */
?>

<?php $this->renderPartial('_design'); ?>

<div class="wh-header">
    <div>
        <h2 class="wh-title">Low <span>Stock Alert</span></h2>
        <p class="wh-subtitle">Products below <?= Product::LOW_STOCK_THRESHOLD ?> units — needs immediate attention</p>
    </div>
    <a href="<?= $this->createUrl('index') ?>" class="btn-outline-wh">← All Products</a>
</div>

<div class="wh-alert wh-alert-warning" style="max-width:100%;">
    <div class="wh-alert-title">⚠ Stock Alert Active</div>
    The following products have fallen below the minimum stock threshold of <?= Product::LOW_STOCK_THRESHOLD ?> units.
    Consider restocking or adjusting the <a href="<?= $this->createUrl('bulkStock') ?>" style="color:inherit; font-weight:700;">bulk stock update</a>.
</div>

<div class="wh-table-card">
    <div class="wh-table-head">
        <div>
            <p class="wh-table-title">Low Stock Products</p>
<!--            <p class="wh-table-sub">Sorted by quantity ascending</p>-->
        </div>
        <div class="wh-table-actions">
            <a href="<?= $this->createUrl('bulkStock') ?>" class="btn-amber-wh" style="font-size:12px; padding:7px 14px;">
                Update Stock Levels
            </a>
        </div>
    </div>

    <div class="wh-table-wrap">
        <?php $this->widget('zii.widgets.grid.CGridView', [
            'dataProvider'   => $dataProvider,
            'itemsCssClass'  => 'table',
            'summaryText'    => 'Showing {start}–{end} of {count} low-stock products',
            'rowCssClassExpression' => '$data->quantity === 0 ? "row-out-stock" : "row-low-stock"',
            'columns' => [
                ['header' => '#', 'value' => '$row + 1', 'htmlOptions' => ['style' => 'width:44px; color:#9299B0; font-weight:600;']],
                ['name' => 'sku',  'header' => 'SKU', 'value' => '$data->sku ?: "—"', 'htmlOptions' => ['style' => 'font-family:monospace; font-size:12.5px;']],
                ['name' => 'name', 'header' => 'Product Name'],
                [
                    'header' => 'Category',
                    'value'  => '"<span class=\'badge-pill badge-cat\'>" . ($data->category ? $data->category->name : "—") . "</span>"',
                    'type'   => 'raw',
                ],
                [
                    'name'   => 'quantity',
                    'header' => 'Qty',
                    'type'   => 'raw',
                    'value'  => '
                                    "<span class=\"badge-pill " .
                                    ($data->quantity == 0 ? "badge-out" : "badge-low") .
                                    "\">" .
                                    " " . $data->quantity .
                                    "</span>"
                                ',
                ],
                ['name' => 'unit_price', 'header' => 'Unit Price', 'value' => '"₹" . number_format($data->unit_price, 2)'],
                [
                    'header' => 'Actions',
                    'class'  => 'CButtonColumn',
                    'template'   => '{update}',
                    'updateButtonUrl' => 'Yii::app()->createUrl("/product/update", ["id" => $data->id])',
                    'updateButtonLabel' => 'Restock',
                ],
            ],
        ]); ?>
    </div>
</div>