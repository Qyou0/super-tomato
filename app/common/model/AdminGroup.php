<?php

namespace app\common\model;

use think\Model;

/**
 * 管理员分组（角色组）模型
 * 对应数据表：ys_admin_group
 * rules字段存储逗号分隔的权限规则ID，"*"表示全部权限
 */
class AdminGroup extends Model
{
    protected $name = 'admin_group';

    protected $autoWriteTimestamp = true;

    /**
     * 角色组-管理员关联（多对多）
     * 通过中间表 ys_admin_group_access 关联
     */
    public function admins()
    {
        return $this->belongsToMany(Admin::class, AdminGroupAccess::class, 'uid', 'group_id');
    }
}
