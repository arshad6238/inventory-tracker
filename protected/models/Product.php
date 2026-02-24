<?php
class Product extends CActiveRecord
{

    const LOW_STOCK_THRESHOLD = 5;
    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }
    public function tableName()
    {
        return 'products';
    }
    public function relations()
    {
        return [
          'category' => [self::BELONGS_TO, 'ProductCategory', 'category_id'],
        ];
    }

    public function rules()
    {
        return [
          ['name,category_id,quantity,unit_price','required'],
          ['category_id,quantity','numerical','integerOnly'=>true],
            ['unit_price,quantity','numerical','min'=>0],
            ['name,sku','length','max'=>100],
            ['sku','unique'],
            ['name,category_id,quantity,unit_price,sku,category_name','safe','on'=>'search'],

        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Product Name',
            'category_id' => 'Category',
            'quantity' => 'Quantity',
            'unit_price' => 'Unit Price',
            'sku'  => 'SKU',
            'created_at' => 'Created',
            'updated_at' => 'Updated',
        ];
    }
    public function scopes()
    {
        return [
            'lowStock' => [
                'condition' => 'quantity < :threshold',
                'params'    => [
                    ':threshold' => self::LOW_STOCK_THRESHOLD,
                ],
                'order'     => 'quantity ASC',
            ],
        ];
    }

    public function getLowStockCount()
    {
        return Yii::app()->db->createCommand()
            ->select('count(*)')
            ->from('products')
            ->where('quantity < 5')
            ->queryScalar();
    }
    public function search()
    {
        $criteria = new CDbCriteria();
        $criteria->with = ['category'];
        $criteria->compare('t.name', $this->name,true);
        $criteria->compare('t.category_id', $this->category_id);
        $criteria->compare('t.quantity', $this->quantity);
        $criteria->compare('t.unit_price', $this->unit_price);
        $criteria->compare('t.sku', $this->sku,true);

        return new CActiveDataProvider($this, [
            'criteria' => $criteria,
            'pagination' => ['pageSize' => 15],
            'sort' => [
                'defaultOrder' => 't.name ASC',
                'attributes' => [
                    'name','quantity','unit_price','sku',
                    'category_id'=>[
                        'asc'=>'category.name ASC',
                        'desc'=>'category.name DESC',
                    ]
                ]
            ],
        ]);
    }
    public function getTotalValue()
    {
        return $this->quantity * $this->unit_price;
    }
    public function getStockStatus()
    {
        if ($this->quantity == 0)
        {
            return 'out';
        }
        if ($this->quantity <5){
            return 'low';
        }
        return 'ok';
    }
    public function isLowStock()
    {
        return $this->quantity < self::LOW_STOCK_THRESHOLD;
    }

}