<?php

use think\facade\Route;

// ==================== 登录相关路由（不需要登录验证） ====================

// 登录页面（GET）
Route::rule('login', 'Login/index', 'GET');
// 登录提交（POST）
Route::post('login/doLogin', 'Login/doLogin');
// 退出登录（GET）
Route::get('login/logout', 'Login/logout');

// ==================== 后台业务路由（需要登录验证） ====================
// 以下所有路由都经过Auth中间件，未登录会跳转到登录页
Route::group(function () {

    // 后台首页框架
    Route::get('index', 'Index/index');
    // 欢迎页（在iframe中加载）
    Route::get('welcome', 'Index/welcome');

    // ---------- 轮播图管理 ----------
    Route::get('banner', 'Banner/index');                            // 列表
    Route::rule('banner/add', 'Banner/add', 'GET|POST');             // 添加
    Route::rule('banner/edit/:id', 'Banner/edit', 'GET|POST');       // 编辑（:id为路径参数）
    Route::post('banner/del', 'Banner/del');                         // 删除

    // ---------- 新闻管理 ----------
    Route::get('news', 'News/index');                                 // 新闻列表
    Route::rule('news/add', 'News/add', 'GET|POST');                 // 添加新闻
    Route::rule('news/edit/:id', 'News/edit', 'GET|POST');           // 编辑新闻
    Route::post('news/del', 'News/del');                             // 删除新闻
    Route::get('news/category', 'News/category');                    // 新闻分类列表
    Route::rule('news/categoryAdd', 'News/categoryAdd', 'GET|POST'); // 添加分类
    Route::rule('news/categoryEdit/:id', 'News/categoryEdit', 'GET|POST'); // 编辑分类
    Route::post('news/categoryDel', 'News/categoryDel');             // 删除分类

    // ---------- 产品管理 ----------
    Route::get('product', 'Product/index');                           // 产品列表
    Route::rule('product/add', 'Product/add', 'GET|POST');           // 添加产品
    Route::rule('product/edit/:id', 'Product/edit', 'GET|POST');     // 编辑产品
    Route::post('product/del', 'Product/del');                       // 删除产品
    Route::get('product/category', 'Product/category');              // 产品分类列表
    Route::rule('product/categoryAdd', 'Product/categoryAdd', 'GET|POST');     // 添加分类
    Route::rule('product/categoryEdit/:id', 'Product/categoryEdit', 'GET|POST'); // 编辑分类
    Route::post('product/categoryDel', 'Product/categoryDel');       // 删除分类

    // ---------- 留言管理 ----------
    Route::get('message', 'Message/index');                           // 留言列表
    Route::rule('message/reply/:id', 'Message/reply', 'GET|POST');   // 回复留言
    Route::post('message/read', 'Message/read');                     // 标记已读
    Route::post('message/del', 'Message/del');                       // 删除留言

    // ---------- 管理员管理 ----------
    Route::get('admin', 'Admin/index');                               // 管理员列表
    Route::rule('admin/add', 'Admin/add', 'GET|POST');               // 添加管理员
    Route::rule('admin/edit/:id', 'Admin/edit', 'GET|POST');         // 编辑管理员
    Route::post('admin/del', 'Admin/del');                           // 删除管理员

    // ---------- 角色组管理 ----------
    Route::get('group', 'Group/index');                               // 角色组列表
    Route::rule('group/add', 'Group/add', 'GET|POST');               // 添加角色组
    Route::rule('group/edit/:id', 'Group/edit', 'GET|POST');         // 编辑角色组
    Route::post('group/del', 'Group/del');                           // 删除角色组

    // ---------- 权限规则管理 ----------
    Route::get('rule', 'Rule/index');                                 // 权限规则列表
    Route::rule('rule/add', 'Rule/add', 'GET|POST');                 // 添加规则
    Route::rule('rule/edit/:id', 'Rule/edit', 'GET|POST');           // 编辑规则
    Route::post('rule/del', 'Rule/del');                             // 删除规则

    // ---------- 网站配置 ----------
    // GET显示配置页，POST保存配置
    Route::rule('config', 'Config/index', 'GET|POST');

    // ---------- 文件上传 ----------
    Route::post('upload/image', 'Upload/image');                     // 图片上传接口

})->middleware(\app\admin\middleware\Auth::class);  // 绑定Auth中间件
