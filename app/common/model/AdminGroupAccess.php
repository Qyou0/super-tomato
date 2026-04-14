<?php

namespace app\common\model;

use think\Model;

/**
 * 管理员-角色组关联模型（中间表）
 * 对应数据表：ys_admin_group_access
 * 不需要时间戳字段
 */
class AdminGroupAccess extends Model
{
    protected $name = 'admin_group_access';

    // 中间表不需要自动时间戳
    protected $autoWriteTimestamp = false;
    public $timestamps = false;
}
