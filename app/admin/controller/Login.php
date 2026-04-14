<?php

namespace app\admin\controller;

use app\BaseController;
use app\common\model\Admin;
use think\facade\Session;
use think\facade\View;

/**
 * 登录控制器
 * 处理管理员的登录、退出操作
 * 注意：此控制器不继承BaseAdmin，因为登录页不需要登录验证
 */
class Login extends BaseController
{
    /**
     * 登录页面
     * GET请求：显示登录表单
     * 如果已经登录则直接跳转后台首页
     */
    public function index()
    {
        // 已登录则跳转后台首页
        if (Session::get('admin_id')) {
            return redirect('/admin/index');
        }
        // 从Session中取出上次登录失败的错误信息（Flash消息，取完即删）
        $error = Session::pull('login_error');
        View::assign('error', $error);
        return View::fetch();
    }

    /**
     * 处理登录提交
     * POST请求：验证用户名密码
     * 成功：写入Session，跳转后台首页
     * 失败：将错误信息存入Session，跳回登录页显示弹窗
     */
    public function doLogin()
    {
        $username = $this->request->post('username', '');
        $password = $this->request->post('password', '');

        // 空值校验
        if (empty($username) || empty($password)) {
            Session::set('login_error', '用户名和密码不能为空');
            return redirect('/admin/login');
        }

        // 调用Admin模型的login方法验证（内部处理md5兼容升级到password_hash）
        $admin = Admin::login($username, $password);
        if (!$admin) {
            Session::set('login_error', '用户名或密码错误');
            return redirect('/admin/login');
        }

        // 登录成功：将管理员信息写入Session
        Session::set('admin_id', $admin->id);
        Session::set('admin_info', [
            'id'       => $admin->id,
            'username' => $admin->username,
            'nickname' => $admin->nickname,
            'avatar'   => $admin->avatar,
        ]);

        // 跳转后台首页
        return redirect('/admin/index');
    }

    /**
     * 退出登录
     * 清除Session中的管理员信息，跳转登录页
     */
    public function logout()
    {
        Session::delete('admin_id');
        Session::delete('admin_info');
        return redirect('/admin/login');
    }
}
