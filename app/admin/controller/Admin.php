<?php

namespace app\admin\controller;

use app\common\model\Admin as AdminModel;
use app\common\model\AdminGroup;
use app\common\model\AdminGroupAccess;
use think\facade\View;

/**
 * 管理员管理控制器
 * 实现管理员的增删改查，包括角色组分配
 * 密码使用password_hash加密，超级管理员(ID=1)不可删除
 */
class Admin extends BaseAdmin
{
    /**
     * 管理员列表
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            $page = $this->request->param('page', 1);
            $limit = $this->request->param('limit', 10);
            $list = AdminModel::order('id', 'desc')->paginate($limit);
            return json(['code' => 0, 'msg' => '', 'data' => $list->items(), 'count' => $list->total()]);
        }
        return View::fetch();
    }

    /**
     * 添加管理员
     * 创建管理员记录后，还要写入管理员-角色组关联表(ys_admin_group_access)
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $data = $this->request->only(['username', 'password', 'nickname', 'email', 'status']);
            if (empty($data['username']) || empty($data['password'])) {
                return $this->error('用户名和密码不能为空');
            }
            if (mb_strlen($data['password']) < 6) {
                return $this->error('密码长度不能少于6位');
            }
            // 检查用户名是否已存在
            if (AdminModel::where('username', $data['username'])->find()) {
                return $this->error('用户名已存在');
            }
            // 使用password_hash加密密码（不是md5）
            $data['password'] = AdminModel::hashPassword($data['password']);
            $data['status'] = isset($data['status']) ? 1 : 0;
            // 角色组ID数组，如 [1, 2]
            $groupIds = $this->request->post('group_ids', []);
            $admin = AdminModel::create($data);
            if ($admin) {
                // 写入管理员-角色组关联表
                foreach ($groupIds as $groupId) {
                    AdminGroupAccess::create(['uid' => $admin->id, 'group_id' => $groupId]);
                }
                return $this->success('添加成功', '/admin/admin');
            }
            return $this->error('添加失败');
        }
        // 获取所有启用的角色组，用于表单中的复选框
        $groups = AdminGroup::where('status', 1)->select();
        View::assign('groups', $groups);
        View::assign('admin_groups', []);
        return View::fetch();
    }

    /**
     * 编辑管理员
     * 密码字段：留空表示不修改，填写则更新
     * 角色组：先删除旧关联，再重新写入
     */
    public function edit()
    {
        $id = $this->request->param('id', 0);
        $info = AdminModel::find($id);
        if (!$info) {
            return $this->error('数据不存在');
        }
        if ($this->request->isPost()) {
            $data = $this->request->only(['nickname', 'email', 'status']);
            $password = $this->request->post('password', '');
            if (!empty($password)) {
                if (mb_strlen($password) < 6) {
                    return $this->error('密码长度不能少于6位');
                }
                $data['password'] = AdminModel::hashPassword($password);
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            $groupIds = $this->request->post('group_ids', []);
            if ($info->save($data)) {
                // 先删除旧的角色组关联，再重新写入
                AdminGroupAccess::where('uid', $info->id)->delete();
                foreach ($groupIds as $groupId) {
                    AdminGroupAccess::create(['uid' => $info->id, 'group_id' => $groupId]);
                }
                return $this->success('修改成功', '/admin/admin');
            }
            return $this->error('修改失败');
        }
        $groups = AdminGroup::where('status', 1)->select();
        // 查询当前管理员已有的角色组ID列表，用于表单回显勾选
        $adminGroups = AdminGroupAccess::where('uid', $id)->column('group_id');
        View::assign('info', $info);
        View::assign('groups', $groups);
        View::assign('admin_groups', $adminGroups ?: []);
        return View::fetch();
    }

    /**
     * 删除管理员
     * 超级管理员(ID=1)不可删除
     * 同时删除管理员-角色组关联记录
     */
    public function del()
    {
        $id = $this->request->param('id', 0);
        if ($id == 1) {
            return $this->error('超级管理员不能删除');
        }
        $admin = AdminModel::find($id);
        if ($admin && $admin->delete()) {
            AdminGroupAccess::where('uid', $id)->delete();
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }
}
