<?php

namespace app\common\model;

use think\Model;

/**
 * 产品分类模型
 * 对应数据表：ys_product_category
 */
class ProductCategory extends Model
{
    protected $name = 'product_category';

    protected $autoWriteTimestamp = true;

    /**
     * 分类下的产品
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    /**
     * 获取所有启用的分类
     */
    public static function getAll(): array
    {
        return self::where('status', 1)
            ->order('sort', 'asc')
            ->select()
            ->toArray();
    }
}
