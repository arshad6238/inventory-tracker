<?php


class ProductCategory extends CActiveRecord
{
    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }
    public function tableName()
    {
        return 'product_categories';
    }

//    public function
    public function rules()
    {
        return [
          ['name', 'required'],
            ['name', 'length', 'max'=>100],
//            ['name', 'match', 'pattern' => '/^[a-zA-Z0-9_-]+$/'],
            ['name', 'unique'],
            ['description', 'safe'],
            ['description', 'length', 'max'=>500],
            ['name,description','safe', 'on'=>'search'],
        ];
    }
    public function attributeLabels()
    {
        return [
          'id' => 'ID',
          'name' => 'Name',
          'description' => 'Description',
          'created_at' => 'Created At',
        ];
    }
    public function getProductCount()
    {
        return (int) Yii::app()->db->createCommand()
            ->select('count(*)')
            ->from('products')
            ->where('category_id = :category_id',[':category_id'=>$this->id])
            ->queryScalar();
    }
    public function search()
    {
        $criteria = new CDbCriteria();
        $criteria->compare('name',$this->name,true);
        $criteria->compare('description',$this->description,true);

        return new CActiveDataProvider($this, [
            'criteria'=>$criteria,
            'pagination'=>['pageSize'=>10],
            'sort'=>['defaultOrder'=>'id DESC'],
        ]);
    }
    public function beforeDelete()
    {
        $count = $this->getProductCount();

        if ($count > 0) {
            Yii::app()->user->setFlash('error',
                "Cannot delete \"{$this->name}\" — it has {$count} product(s) assigned.");
            return false;
        }

        return parent::beforeDelete();
    }
}