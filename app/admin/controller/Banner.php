<?php

namespace app\admin\controller;


use app\common\model\Banner as BannerModel;
use think\facade\View;

/**
 * 轮播图管理控制器
 * 实现轮播图的增删改查功能
 * 列表页使用layui table组件分页展示
 */
class Banner extends BaseAdmin
{
    /**
     * 轮播图列表
     * AJAX请求：返回分页JSON数据（layui table格式）
     * 普通请求：渲染列表页面
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            $page = $this->request->param('page', 1);       // 当前页码
            $limit = $this->request->param('limit', 10);     // 每页条数
            // 按排序升序、ID降序查询，paginate()自动处理分页
            $list = BannerModel::order('sort', 'asc')->order('id', 'desc')->paginate($limit);
            // layui table要求返回格式：code=0, data=数据, count=总数
            return json(['code' => 0, 'msg' => '', 'data' => $list->items(), 'count' => $list->total()]);
        }
        return View::fetch();
    }

    /**
     * 添加轮播图
     * GET请求：显示添加表单
     * POST请求：接收表单数据，创建记录
     */
    public function add()
    {
        if ($this->request->isPost()) {
            // only()安全取参：只接收指定字段，防止用户注入其他字段
            $data = $this->request->only(['title', 'image', 'url', 'sort', 'status']);
            // checkbox未勾选时不会提交，所以需要手动处理
            $data['status'] = isset($data['status']) ? 1 : 0;
            if (BannerModel::create($data)) {
                return $this->success('添加成功', '/admin/banner');
            }
            return $this->error('添加失败');
        }
        return View::fetch();
    }

    /**
     * 编辑轮播图
     * GET请求：查询当前数据，显示编辑表单
     * POST请求：更新数据
     */
    public function edit()
    {
        $id = $this->request->param('id', 0);
        $info = BannerModel::find($id);
        if (!$info) {
            return $this->error('数据不存在');
        }
        if ($this->request->isPost()) {
            $data = $this->request->only(['title', 'image', 'url', 'sort', 'status']);
            $data['status'] = isset($data['status']) ? 1 : 0;
            // $info是模型实例，save()会自动更新对应数据库记录
            if ($info->save($data)) {
                return $this->success('修改成功', '/admin/banner');
            }
            return $this->error('修改失败');
        }
        // 将当前数据传给视图，用于表单回显
        View::assign('info', $info);
        return View::fetch();
    }

    /**
     * 删除轮播图
     * POST请求：根据ID删除（支持软删除）
     */
    public function del()
    {
        $id = $this->request->param('id', 0);
        $banner = BannerModel::find($id);
        if ($banner && $banner->delete()) {
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }
}
