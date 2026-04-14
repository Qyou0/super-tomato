<?php

namespace app\admin\controller;

use app\common\model\AdminGroup;
use app\common\model\AdminGroupAccess;
use app\common\model\AdminRule;
use think\facade\View;

/**
 * 角色组管理控制器
 * 实现角色组的增删改查，以及权限规则分配
 * 权限规则以逗号分隔的ID字符串存储在rules字段中
 * 超级管理员组(ID=1)的rules字段为"*"，表示拥有全部权限
 */
class Group extends BaseAdmin
{
    /**
     * 角色组列表
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            $list = AdminGroup::order('id', 'asc')->select();
            return json(['code' => 0, 'msg' => '', 'data' => $list, 'count' => count($list)]);
        }
        return View::fetch();
    }

    /**
     * 添加角色组
     * 表单中展示权限规则树（复选框），提交后将勾选的规则ID用逗号拼接存入rules字段
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $data = $this->request->only(['title', 'status']);
            if (empty($data['title'])) {
                return $this->error('分组名称不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            // rules是复选框数组，如 [1,2,3]，转为逗号分隔字符串 "1,2,3"
            $rules = $this->request->post('rules', []);
            $data['rules'] = $rules ? implode(',', $rules) : '';
            if (AdminGroup::create($data)) {
                return $this->success('添加成功', '/admin/group');
            }
            return $this->error('添加失败');
        }
        // 获取所有启用的权限规则，构建树形结构供视图渲染复选框
        $rules = AdminRule::where('status', 1)->order('sort', 'asc')->order('id', 'asc')->select();
        View::assign('rules', $this->buildTree($rules->toArray()));
        return View::fetch();
    }

    /**
     * 编辑角色组
     * 回显时需要将当前角色组已有的规则ID传给视图，用于复选框勾选
     */
    public function edit()
    {
        $id = $this->request->param('id', 0);
        $info = AdminGroup::find($id);
        if (!$info) {
            return $this->error('数据不存在');
        }
        if ($this->request->isPost()) {
            $data = $this->request->only(['title', 'status']);
            if (empty($data['title'])) {
                return $this->error('分组名称不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            $rules = $this->request->post('rules', []);
            $data['rules'] = $rules ? implode(',', $rules) : '';
            if ($info->save($data)) {
                return $this->success('修改成功', '/admin/group');
            }
            return $this->error('修改失败');
        }
        $rules = AdminRule::where('status', 1)->order('sort', 'asc')->order('id', 'asc')->select();
        // 将rules字段（逗号分隔字符串）转为数组，供视图判断复选框是否勾选
        $groupRules = $info->rules === '*' ? [] : explode(',', $info->rules);
        View::assign('info', $info);
        View::assign('rules', $this->buildTree($rules->toArray()));
        View::assign('group_rules', $groupRules);
        return View::fetch();
    }

    /**
     * 删除角色组
     * 超级管理员组(ID=1)不可删除
     * 如果该组下有管理员也不可删除
     */
    public function del()
    {
        $id = $this->request->param('id', 0);
        if ($id == 1) {
            return $this->error('超级管理员组不能删除');
        }
        $group = AdminGroup::find($id);
        if ($group) {
            // 检查该组下是否还有管理员
            if (AdminGroupAccess::where('group_id', $id)->count() > 0) {
                return $this->error('该分组下有管理员，无法删除');
            }
            $group->delete();
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }

    /**
     * 将扁平的规则列表构建为树形结构
     * 递归实现：遍历列表，找到pid=指定值的项目，再递归查找其子项
     * @param array $list 扁平列表
     * @param int   $pid  父级ID
     * @return array 树形结构
     */
    private function buildTree(array $list, int $pid = 0): array
    {
        $tree = [];
        foreach ($list as $item) {
            if ($item['pid'] == $pid) {
                $item['children'] = $this->buildTree($list, $item['id']);
                $tree[] = $item;
            }
        }
        return $tree;
    }
}
