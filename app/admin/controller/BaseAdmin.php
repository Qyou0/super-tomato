<?php

namespace app\admin\controller;

use app\BaseController;
use think\facade\Session;
use think\facade\View;
use think\exception\HttpResponseException;

/**
 * 后台基础控制器
 * 所有后台控制器都继承此类，用于：
 * 1. 检查管理员是否登录（未登录则跳转登录页）
 * 2. 将管理员信息传递给视图
 * 3. 提供统一的 success/error JSON响应方法
 */
class BaseAdmin extends BaseController
{
    // 当前登录的管理员ID
    protected $adminId = 0;

    // 当前登录的管理员信息（用户名、昵称等）
    protected $adminInfo = [];

    /**
     * 初始化方法，在每个请求处理前自动执行
     * ThinkPHP的 initialize() 类似于构造函数，在控制器方法执行前调用
     */
    protected function initialize()
    {
        // 从Session中获取管理员ID和信息
        $this->adminId = Session::get('admin_id', 0);
        $this->adminInfo = Session::get('admin_info', []);

        // 如果管理员ID为空，说明未登录
        if (empty($this->adminId)) {
            if ($this->request->isAjax()) {
                // AJAX请求：返回JSON提示（前端弹窗用）
                throw new HttpResponseException(json(['code' => 0, 'msg' => '请先登录']));
            }
            // 普通请求：重定向到登录页
            throw new HttpResponseException(redirect('/admin/login'));
        }

        // 将管理员信息分配给所有视图，方便模板中显示昵称等
        View::assign('admin_info', $this->adminInfo);
    }

    /**
     * 成功响应（返回JSON）
     * @param string $msg 提示消息
     * @param string $url 跳转地址（可选）
     * @param array  $data 额外数据
     */
    protected function success($msg = '操作成功', $url = '', $data = [])
    {
        $result = ['code' => 1, 'msg' => $msg, 'data' => $data];
        if ($url) {
            $result['url'] = $url;
        }
        return json($result);
    }

    /**
     * 失败响应（返回JSON）
     * @param string $msg 错误消息
     * @param array  $data 额外数据
     */
    protected function error($msg = '操作失败', $data = [])
    {
        return json(['code' => 0, 'msg' => $msg, 'data' => $data]);
    }
}
