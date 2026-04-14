<?php

namespace app\common\model;

use think\Model;

/**
 * 新闻分类模型
 * 对应数据表：ys_news_category
 */
class NewsCategory extends Model
{
    protected $name = 'news_category';

    protected $autoWriteTimestamp = true;

    /**
     * 分类下的新闻（hasMany：一个分类有多条新闻）
     */
    public function news()
    {
        return $this->hasMany(News::class, 'category_id');
    }

    /**
     * 获取所有启用的分类（用于下拉选择）
     */
    public static function getAll(): array
    {
        return self::where('status', 1)
            ->order('sort', 'asc')
            ->select()
            ->toArray();
    }
}
