<?php

namespace app\common\model;

use think\Model;

/**
 * 轮播图模型
 * 对应数据表：ys_banner
 * 支持软删除，前台获取轮播图时只取status=1的
 */
class Banner extends Model
{
    protected $name = 'banner';

    protected $autoWriteTimestamp = true;

    // 软删除
    protected $deleteTime = 'delete_time';
    protected $defaultSoftDelete = 0;

    /**
     * 前台获取轮播图列表
     * @param int $limit 数量限制，默认5张
     * @return array
     */
    public static function getBanners(int $limit = 5): array
    {
        return self::where('status', 1)
            ->order('sort', 'asc')
            ->limit($limit)
            ->select()
            ->toArray();
    }
}
