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



}