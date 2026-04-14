<?php

namespace app\common\model;

use think\Model;

/**
 * 留言模型
 * 对应数据表：ys_message
 * 留言状态流转：0未读 → 1已读 → 2已回复
 */
class Message extends Model
{
    protected $name = 'message';

    protected $autoWriteTimestamp = true;

    // 状态常量，避免代码中硬编码数字
    const STATUS_UNREAD  = 0;  // 未读
    const STATUS_READ    = 1;  // 已读
    const STATUS_REPLIED = 2;  // 已回复

    /**
     * 获取状态列表（可用于下拉选择等）
     */
    public static function getStatusList(): array
    {
        return [
            self::STATUS_UNREAD  => '未读',
            self::STATUS_READ    => '已读',
            self::STATUS_REPLIED => '已回复',
        ];
    }
}
