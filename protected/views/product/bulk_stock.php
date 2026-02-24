<?php
/* @var $this ProductController */
/* @var $products Product[] */
?>

<?php $this->renderPartial('_design'); ?>

<?php if (Yii::app()->user->hasFlash('success')): ?>
    <div class="wh-flash wh-flash-success">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= Yii::app()->user->getFlash('success') ?>
    </div>
<?php endif; ?>

<div class="wh-header">
    <div>
        <h2 class="wh-title">Bulk <span>Stock Update</span></h2>
        <p class="wh-subtitle">Update quantities for multiple products at once</p>
    </div>
    <a href="<?= $this->createUrl('index') ?>" class="btn-outline-wh">← Back</a>
</div>

<div class="wh-alert wh-alert-info">
    <div class="wh-alert-title">ℹ How it works</div>
    Adjust the quantity fields below and click <strong>Save All Changes</strong>. Only changed values will be updated.
    Rows highlighted in amber/red are currently low or out of stock.
</div>

<form method="post" action="<?= $this->createUrl('bulkStock') ?>">
    <?= CHtml::hiddenField(Yii::app()->request->csrfTokenName, Yii::app()->request->csrfToken) ?>

    <div class="wh-table-card">
        <div class="wh-table-head">
            <div>
                <p class="wh-table-title">All Products</p>
                <p class="wh-table-sub"><?= count($products) ?> products — grouped by category</p>
            </div>
            <button type="submit" class="btn-green-wh">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save All Changes
            </button>
        </div>

        <div class="wh-table-wrap">
            <table class="table">
                <thead>
                <tr>
                    <th style="width:44px;">#</th>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Current Qty</th>
                    <th style="width:140px;">New Qty</th>
                    <th>Unit Price</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $currentCategory = null;
                $i = 0;
                foreach ($products as $p):
                    $i++;
                    $rowClass = $p->quantity == 0 ? 'row-out-stock' : ($p->isLowStock() ? 'row-low-stock' : '');
                    $status   = $p->getStockStatus();
                    $bdgCls   = $status === 'out' ? 'badge-out' : ($status === 'low' ? 'badge-low' : 'badge-ok');
                    $bdgTxt   = $status === 'out' ? '● Out' : ($status === 'low' ? '▲ Low' : '● OK');
                    ?>
                    <?php if ($p->category && $p->category->name !== $currentCategory): ?>
                    <?php $currentCategory = $p->category->name; ?>
                    <tr>
                        <td colspan="8" style="background:#F7F9FC; padding:8px 16px; border-top:2px solid var(--border);">
                            <span style="font-family:var(--font-head); font-size:11px; font-weight:700; letter-spacing:.6px; text-transform:uppercase; color:var(--ink-3);">
                                <?= CHtml::encode($currentCategory) ?>
                            </span>
                        </td>
                    </tr>
                <?php endif; ?>
                    <tr class="<?= $rowClass ?>">
                        <td style="color:#9299B0; font-weight:600;"><?= $i ?></td>
                        <td style="font-family:monospace; font-size:12.5px; color:#4A5066;"><?= CHtml::encode($p->sku) ?: '—' ?></td>
                        <td style="font-weight:500;"><?= CHtml::encode($p->name) ?></td>
                        <td><span class="badge-pill badge-cat"><?= $p->category ? CHtml::encode($p->category->name) : '—' ?></span></td>
                        <td style="font-weight:700; font-family:var(--font-head);"><?= $p->quantity ?></td>
                        <td>
                            <input
                                type="number"
                                name="stock[<?= $p->id ?>]"
                                value="<?= $p->quantity ?>"
                                min="0"
                                style="width:100px; height:36px; font-family:var(--font-head); font-weight:700; text-align:center; border:1.5px solid var(--border); border-radius:8px; outline:none; font-size:14px;"
                                onfocus="this.style.borderColor='var(--accent)'; this.style.boxShadow='0 0 0 3px rgba(37,99,235,.10)';"
                                onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none';"
                            >
                        </td>
                        <td>₹<?= number_format($p->unit_price, 2) ?></td>
                        <td><span class="badge-pill <?= $bdgCls ?>"><?= $bdgTxt ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="padding:16px 20px; border-top:1px solid var(--border); background:#F7F9FC; display:flex; justify-content:flex-end; gap:10px;">
            <a href="<?= $this->createUrl('index') ?>" class="btn-outline-wh">Cancel</a>
            <button type="submit" class="btn-green-wh">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save All Changes
            </button>
        </div>
    </div>
</form>