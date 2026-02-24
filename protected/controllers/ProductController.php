<?php

class ProductController extends Controller
{

    public function filters()
    {
        return ['accessControl'];
    }

    public function actionIndex()
    {
        $model = new Product('search');
        $model->unsetAttributes();
        if (isset($_GET['Product']))
        {
            $model->attributes = $_GET['Product'];
        }
        $lowStockCount = Product::getLowStockCount();
        $totalProducts = Product::model()->count();
        $totalValue = Yii::app()->db->createCommand()
            ->select('SUM(quantity * unit_price)')
            ->from('products')
            ->queryScalar();
        $categoryCount = ProductCategory::model()->count();

        $this->render('index', [
            'model' => $model,
            'lowStockCount' => $lowStockCount,
            'totalProducts' => $totalProducts,
            'totalValue' => $totalValue,
            'categoryCount' => $categoryCount,
        ]);
    }

    public function actionCreate()
    {
        $model = new Product();
        if (isset($_POST['Product'])) {
            $model->attributes = $_POST['Product'];
            if ($model->save()) {
                Yii::app()->user->setFlash('success', "Product \"{$model->name}\" added successfully.");
                $this->redirect(['index']);
            }
        }
        $this->render('_form', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = Product::model()->findByPk($id);
        if (isset($_POST['Product'])) {
            $model->attributes = $_POST['Product'];
            if ($model->save()) {
                Yii::app()->user->setFlash('success', "Product \"{$model->name}\" updated successfully.");
                $this->redirect(['index']);
            }
        }
        $this->render('_form', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        if(Yii::app()->request->isPostRequest)
        {
            $model = Product::model()->findByPk($id);
            $name = $model->name;
            $model->delete();
            Yii::app()->user->setFlash('success', "Product \"{$name}\" deleted.");

        }
        if (!isset($_GET['ajax']))
        {
            $this->redirect(['index']);
        }
    }

    public function actionView($id)
    {
        $model = Product::model()->findByPk($id);
        $this->render('view', ['model' => $model]);

    }
    public function actionLowStock()
    {
        $dataProvider = new CActiveDataProvider(
            Product::model()->lowStock(),
            [
                'pagination' => ['pageSize' => 20],
            ]
        );

        $this->render('low_stock', ['dataProvider' => $dataProvider]);
    }

    public function actionBulkStock()
    {
        if (Yii::app()->request->isPostRequest && isset($_POST['stock'])) {

            $stock = $_POST['stock'];
            $ids   = [];
            $cases = [];

            foreach ($stock as $id => $qty) {
                if (!is_numeric($qty) || $qty < 0) {
                    continue;
                }

                $ids[]   = (int)$id;
                $cases[] = "WHEN {$id} THEN " . (int)$qty;
            }

            if (empty($ids)) {
                Yii::app()->user->setFlash('warning', 'No valid stock values provided.');
                $this->redirect(['index']);
            }

            $sql = "
            UPDATE products
            SET
                quantity = CASE id
                    " . implode("\n", $cases) . "
                END,
                updated_at = :updated_at
            WHERE id IN (" . implode(',', $ids) . ")
        ";

            $tx = Yii::app()->db->beginTransaction();

            try {
                $rows = Yii::app()->db->createCommand($sql)->execute([
                    ':updated_at' => date('Y-m-d H:i:s'),
                ]);

                $tx->commit();

                Yii::app()->user->setFlash(
                    'success',
                    "{$rows} product(s) stock updated."
                );

                $this->redirect(['index']);

            } catch (Exception $e) {
                $tx->rollback();

                Yii::log($e->getMessage(), CLogger::LEVEL_ERROR);

                Yii::app()->user->setFlash(
                    'error',
                    'Bulk stock update failed.'
                );

                $this->redirect(['index']);
            }
        }

        $products = Product::model()
            ->with(['category'])
            ->findAll(['order' => 'category_id, t.name']);

        $this->render('bulk_stock', ['products' => $products]);
    }

    public function actionExportCsv()
    {
        $products = Product::model()->with(['category'])->findAll();
        header('Content-type: application/csv');
        header('Content-Disposition: attachment; filename=product_'.date('Y-m-d').'csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['SI NO', 'SKU', 'Name', 'Category', 'Quantity', 'Unit Price','Total Value','Created At']);
        $si = 1;
        foreach ($products as $product) {
            fputcsv($output, [
                $si++,
                $product->sku,
                $product->name,
                $product->category ?$product->category->name:'',
                $product->quantity,
                number_format($product->unit_price,2),
                number_format($product->getTotalValue(),2),
                $product->created_at,
            ]);
        }
        fclose($output);
        Yii::app()->end();
    }
    public function actionImportCsv()
    {
        $errors = [];
        $success = 0;
        if(isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
            $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
            $header = fgetcsv($handle);

            $categories = CHtml::listData(
              ProductCategory::model()->findAll(),'name','id'
            );
            $row = 1;
            while(($data = fgetcsv($handle))!==false) {
                $row++;
                if (count($data) < 4){
                    $errors[] = "Row {$row}: not enough columns.";
                    continue;
                }
                [$name, $categoryName, $quantity, $unitPrice, $sku] = array_pad($data, 5,'');

              if (!isset($categories[$categoryName])) {
                  $errors[] = "Row {$row}: category \"{$categoryName}\" not found.";
                  continue;
              }

              $product = Product::model()->findByAttributes(['sku' => $sku]) ?? new Product();
              $product->name = trim($name);
              $product->category_id = $categories[$categoryName];
              $product->quantity = $quantity;
              $product->unit_price = $unitPrice;
              $product->sku = trim($sku);
              if ($product->save)
              {
                  $success++;
              }else{
                  $errors[] = "Row {$row}: " . implode(', ', $product->getFirstErrors());
              }
            }
            fclose($handle);
            Yii::app()->user->setFlash('import_success',$success);
            if ($errors){
                Yii::app()->user->setFlash('import_errors',implode('<br>', $errors));
            }
        }
        $this->render('import', ['errors' => $errors, 'success' => $success]);

    }


}