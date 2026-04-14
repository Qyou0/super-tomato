<?php

namespace app\common\model;

use think\Model;

/**
 * 产品模型
 * 对应数据表：ys_product
 * images字段存储JSON数组，通过$json属性自动转换
 */
class Product extends Model
{
    protected $name = 'product';

    protected $autoWriteTimestamp = true;

    // 软删除
    protected $deleteTime = 'delete_time';
    protected $defaultSoftDelete = 0;

    // images字段自动JSON编解码
    // 数据库存 ["url1","url2"]，PHP中直接当数组用
    protected $json = ['images'];

    /**
     * 产品所属分类
     */
    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    /**
     * 前台获取产品列表（分页）
     * 热门产品排在前面，然后按排序和创建时间倒序
     */
    public static function getList(int $categoryId = 0, int $limit = 12)
    {
        $query = self::where('status', 1);
        if ($categoryId > 0) {
            $query = $query->where('category_id', $categoryId);
        }
        return $query->order('is_hot', 'desc')
            ->order('sort', 'asc')
            ->order('create_time', 'desc')
            ->paginate($limit);
    }

    /**
     * 获取热门产品（用于首页展示）
     */
    public static function getHot(int $limit = 4): array
    {
        return self::where('status', 1)
            ->where('is_hot', 1)
            ->order('sort', 'asc')
            ->limit($limit)
            ->select()
            ->toArray();
    }
}
