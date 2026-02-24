<?php
/* @var $this ProductController */
/* @var $model Product */
?>

<?php $this->renderPartial('_design'); ?>

<div class="wh-header">
    <div>
        <h2 class="wh-title">Product <span>Detail</span></h2>
        <p class="wh-subtitle">Full details for <?= CHtml::encode($model->name) ?></p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="<?= $this->createUrl('index') ?>" class="btn-outline-wh">← Back</a>
        <a href="<?= $this->createUrl('update', ['id' => $model->id]) ?>" class="btn-primary-wh">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit Product
        </a>
    </div>
</div>

<?php if ($model->isLowStock()): ?>
    <div class="wh-alert wh-alert-warning">
        <div class="wh-alert-title">⚠ <?= $model->quantity === 0 ? 'Out of Stock' : 'Low Stock Alert' ?></div>
        <?= $model->quantity === 0
            ? 'This product is completely out of stock. Please restock immediately.'
            : "Only {$model->quantity} unit(s) remaining — below the threshold of " . Product::LOW_STOCK_THRESHOLD . "." ?>
    </div>
<?php endif; ?>

<div style="display:flex; justify-content:center;">
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; max-width:720px; width:100%;">

    <!-- Info card -->
    <div style="background:#fff; border-radius:var(--card-r); padding:24px; box-shadow:var(--shadow-md); grid-column: 1 / -1;">
        <p style="font-family:var(--font-head); font-size:14px; font-weight:700; color:var(--ink-2); margin:0 0 18px; text-transform:uppercase; letter-spacing:.5px;">Product Info</p>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
            <?php
            $rows = [
                ['Name', CHtml::encode($model->name)],
                ['SKU', '<span style="font-family:monospace; background:#F1F5F9; padding:2px 8px; border-radius:6px; font-size:13px;">' . (CHtml::encode($model->sku) ?: '—') . '</span>'],
                ['Category', '<span class="badge-pill badge-cat">' . ($model->category ? CHtml::encode($model->category->name) : '—') . '</span>'],
                ['Stock Status','<span class="badge-pill badge-' . $model->getStockStatus() . '">' . strtoupper($model->getStockStatus()) . '</span>'],
                ['Quantity', '<strong style="font-size:18px; font-family:var(--font-head);">' . $model->quantity . '</strong>'],
                ['Unit Price', '<strong>₹' . number_format($model->unit_price, 2) . '</strong>'],
                ['Total Value', '<strong style="color:var(--green);">₹' . number_format($model->getTotalValue(), 2) . '</strong>'],
                ['Created', date('d-m-Y H:i', strtotime($model->created_at))],
                ['Updated', date('d-m-Y H:i', strtotime($model->updated_at))],
            ];
            foreach ($rows as [$label, $value]):
                ?>
                <div>
                    <p style="font-size:10.5px; font-weight:700; letter-spacing:.6px; text-transform:uppercase; color:var(--ink-3); margin:0 0 4px;"><?= $label ?></p>
                    <p style="margin:0; font-size:14px; color:var(--ink-1);"><?= $value ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</div>


<!--<div style="margin-top:20px; max-width:720px; display:flex; gap:10px;">-->
<!--    <a href="--><?php //= $this->createUrl('update', ['id' => $model->id]) ?><!--" class="btn-primary-wh">Edit</a>-->
<!--    --><?php //= CHtml::link('Delete', $this->createUrl('delete', ['id' => $model->id]), [
//        'class' => 'btn-danger-wh',
//        'confirm' => "Delete \"{$model->name}\"? This cannot be undone.",
//        'csrf'   => true,
//    ]) ?>
<!--</div>-->