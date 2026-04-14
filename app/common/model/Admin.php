<?php

namespace app\common\model;

use think\Model;

/**
 * 管理员模型
 * 对应数据表：ys_admin
 * 功能：登录验证、密码加密、角色组关联、权限获取
 */
class Admin extends Model
{
    // 指定表名（不含前缀）
    protected $name = 'admin';

    // 开启自动写入时间戳（create_time、update_time）
    protected $autoWriteTimestamp = true;

    // 软删除字段名
    protected $deleteTime = 'delete_time';

    // 软删除默认值（0表示未删除）
    protected $defaultSoftDelete = 0;

    /**
     * 登录验证
     * 兼容旧的md5密码：如果密码长度为32位说明是md5，验证通过后自动升级为password_hash
     * @param string $username 用户名
     * @param string $password 明文密码
     * @return self|null 成功返回管理员对象，失败返回null
     */
    public static function login(string $username, string $password): ?self
    {
        $admin = self::where('username', $username)->where('status', 1)->find();
        if (!$admin) {
            return null;
        }
        // 兼容旧md5密码：md5结果固定32位
        if (strlen($admin->password) === 32) {
            if (md5($password) !== $admin->password) {
                return null;
            }
            // 自动升级为password_hash
            $admin->password = password_hash($password, PASSWORD_DEFAULT);
        } else {
            // 新密码使用password_verify验证
            if (!password_verify($password, $admin->password)) {
                return null;
            }
        }
        // 更新最后登录信息
        $admin->last_login_time = time();
        $admin->last_login_ip = request()->ip();
        $admin->save();
        return $admin;
    }

    /**
     * 密码加密（使用PHP内置的password_hash）
     * PASSWORD_DEFAULT算法当前是bcrypt，比md5安全得多
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * 管理员-角色组关联（多对多）
     * 通过中间表 ys_admin_group_access 关联
     */
    public function groups()
    {
        return $this->belongsToMany(AdminGroup::class, AdminGroupAccess::class, 'group_id', 'uid');
    }

    /**
     * 获取管理员的所有权限规则ID
     * 如果任一角色组的rules为"*"，返回['*']表示拥有全部权限
     * 否则返回所有角色组的规则ID合并去重后的数组
     */
    public function getRules(): array
    {
        $groups = $this->groups;
        $rules = [];
        foreach ($groups as $group) {
            if ($group->rules === '*' || $group->rules === '') {
                if ($group->rules === '*') {
                    return ['*'];
                }
                continue;
            }
            // rules字段是逗号分隔的ID字符串，如 "1,2,3"
            $rules = array_merge($rules, explode(',', $group->rules));
        }
        return array_unique($rules);
    }
}
