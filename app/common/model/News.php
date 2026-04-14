<?php

namespace app\common\model;

use think\Model;

/**
 * 新闻模型
 * 对应数据表：ys_news
 * 支持软删除，与NewsCategory通过category_id关联
 */
class News extends Model
{
    protected $name = 'news';

    protected $autoWriteTimestamp = true;

    // 软删除
    protected $deleteTime = 'delete_time';
    protected $defaultSoftDelete = 0;

    /**
     * 新闻所属分类（belongsTo：一条新闻属于一个分类）
     * 使用方法：$news->category->name 获取分类名
     */
    public function category()
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    /**
     * 前台获取新闻列表（分页）
     * 置顶新闻排在前面，然后按创建时间倒序
     * @param int $categoryId 分类ID，0表示全部
     * @param int $limit 每页条数
     */
    public static function getList(int $categoryId = 0, int $limit = 10)
    {
        $query = self::where('status', 1);
        if ($categoryId > 0) {
            $query = $query->where('category_id', $categoryId);
        }
        return $query->order('is_top', 'desc')
            ->order('create_time', 'desc')
            ->paginate($limit);
    }

    /**
     * 获取最新新闻（用于首页展示）
     */
    public static function getLatest(int $limit = 5): array
    {
        return self::where('status', 1)
            ->order('create_time', 'desc')
            ->limit($limit)
            ->select()
            ->toArray();
    }
}
