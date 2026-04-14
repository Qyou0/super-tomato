<?php

namespace app\common\model;

use think\Model;

/**
 * 权限规则模型
 * 对应数据表：ys_admin_rule
 * 支持树形结构（pid字段），is_menu=1的规则显示在侧边栏菜单
 * name字段格式如：admin/banner、admin/news/category
 */
class AdminRule extends Model
{
    protected $name = 'admin_rule';

    protected $autoWriteTimestamp = true;

    /**
     * 获取后台侧边栏菜单
     * 递归查询：先查顶级菜单(pid=0)，再递归查子菜单
     * 只返回status=1且is_menu=1的规则
     * @param int $pid 父级ID，默认0（顶级）
     * @return array 菜单树
     */
    public static function getMenus(int $pid = 0): array
    {
        $list = self::where('pid', $pid)
            ->where('status', 1)
            ->where('is_menu', 1)
            ->order('sort', 'asc')
            ->select();
        $menus = [];
        foreach ($list as $item) {
            $menu = $item->toArray();
            // 递归获取子菜单
            $menu['children'] = self::getMenus($item->id);
            $menus[] = $menu;
        }
        return $menus;
    }
}
