<?php
class CategoryController extends Controller
{
    public function filters()
    {
        return ['accessControl'];
    }
    public function actionIndex()
    {
        $model = new ProductCategory('search');
        $model->unsetAttributes();

        if (isset($_GET['ProductCategory'])) {
            $model->attributes = $_GET['ProductCategory'];
        }

        $this->render('index', ['model' => $model]);
    }
    public function actionCreate()
    {
        $model = new ProductCategory();
        if (isset($_POST['ProductCategory'])) {
            $model->attributes = $_POST['ProductCategory'];
            if ($model->save())
            {
                Yii::app()->user->setFlash('success',"Category \"{$model->name}\" has been created");
                $this->redirect(['index']);
            }
        }
        $this->render('_form', ['model' => $model]);
    }
    public function actionUpdate($id)
    {
        $model = ProductCategory::model()->findByPk($id);;
        if (isset($_POST['ProductCategory'])) {
            $model->attributes = $_POST['ProductCategory'];
            if ($model->save())
            {
                Yii::app()->user->setFlash('success',"Category \"{$model->name}\" has been updated");
                return redirect(['index']);
            }
        }
        $this->render('_form', ['model' => $model]);
    }

    public function actionDelete($id)
    {

        if(Yii::app()->request->isPostRequest)
        {
            $model = ProductCategory::model()->findByPk($id);
            if ($model !== null) {
                $model->delete();
            }
        }
        if (!isset($_GET['ajax']))
        {
            $this->redirect(['index']);
        }
    }

}