<?php

namespace app\admin\middleware;

use think\facade\Session;

/**
 * 后台登录鉴权中间件
 * 在路由分组中注册，所有需要登录才能访问的后台路由都会经过此中间件
 * 逻辑：检查Session中是否有admin_id，没有则跳转登录页
 * 注意：Login控制器相关的路由不在此中间件保护范围内
 */
class Auth
{
    /**
     * 中间件处理方法
     * @param $request 当前请求对象
     * @param \Closure $next 下一个中间件或控制器方法
     * @return mixed
     */
    public function handle($request, \Closure $next)
    {
        $adminId = Session::get('admin_id', 0);
        if (empty($adminId)) {
            if ($request->isAjax()) {
                // AJAX请求返回JSON
                return json(['code' => 0, 'msg' => '请先登录']);
            }
            // 普通请求重定向到登录页
            return redirect('/admin/login');
        }
        // 已登录，继续执行后续中间件和控制器
        return $next($request);
    }
}
