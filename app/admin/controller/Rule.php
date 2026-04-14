<?php

namespace app\admin\controller;

use app\common\model\AdminRule;
use think\facade\View;

/**
 * 权限规则管理控制器
 * 管理后台菜单和操作权限
 * 规则支持树形结构（pid字段），is_menu=1的规则会显示在侧边栏菜单中
 */
class Rule extends BaseAdmin
{
    /**
     * 权限规则列表
     * AJAX请求：返回树形结构的JSON数据
     * 普通请求：渲染列表页
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            $list = AdminRule::order('sort', 'asc')->order('id', 'asc')->select();
            $list = $this->buildTree($list->toArray());
            return json(['code' => 0, 'msg' => '', 'data' => $list]);
        }
        return View::fetch();
    }

    /**
     * 添加权限规则
     * 支持通过URL参数pid预选父级（从列表页"添加子级"按钮跳转）
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $data = $this->request->only(['pid', 'title', 'name', 'icon', 'sort', 'status', 'is_menu']);
            $data['status'] = isset($data['status']) ? 1 : 0;
            $data['is_menu'] = isset($data['is_menu']) ? 1 : 0;
            if (AdminRule::create($data)) {
                return $this->success('添加成功', '/admin/rule');
            }
            return $this->error('添加失败');
        }
        // 获取顶级规则作为父级下拉选项
        $pid = $this->request->param('pid', 0);
        $rules = AdminRule::where('pid', 0)->where('status', 1)->select();
        View::assign('pid', $pid);
        View::assign('rules', $rules);
        return View::fetch();
    }

    /**
     * 编辑权限规则
     * 父级下拉排除自身（防止把自己设为自己的子级）
     */
    public function edit()
    {
        $id = $this->request->param('id', 0);
        $info = AdminRule::find($id);
        if (!$info) {
            return $this->error('数据不存在');
        }
        if ($this->request->isPost()) {
            $data = $this->request->only(['pid', 'title', 'name', 'icon', 'sort', 'status', 'is_menu']);
            $data['status'] = isset($data['status']) ? 1 : 0;
            $data['is_menu'] = isset($data['is_menu']) ? 1 : 0;
            if ($info->save($data)) {
                return $this->success('修改成功', '/admin/rule');
            }
            return $this->error('修改失败');
        }
        // 排除自身，防止循环引用
        $rules = AdminRule::where('pid', 0)->where('status', 1)->where('id', '<>', $id)->select();
        View::assign('info', $info);
        View::assign('rules', $rules);
        return View::fetch();
    }

    /**
     * 删除权限规则
     * 安全检查：如果存在子级规则则不允许删除
     */
    public function del()
    {
        $id = $this->request->param('id', 0);
        $children = AdminRule::where('pid', $id)->count();
        if ($children > 0) {
            return $this->error('存在子级规则，无法删除');
        }
        $rule = AdminRule::find($id);
        if ($rule && $rule->delete()) {
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }

    /**
     * 构建树形结构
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
