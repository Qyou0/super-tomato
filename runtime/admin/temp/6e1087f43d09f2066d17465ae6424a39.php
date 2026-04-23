<?php /*a:1:{s:59:"D:\phpstudy_pro\WWW\youshop\app\admin\view\index\index.html";i:1776167486;}*/ ?>
﻿﻿<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>后台管理 - 企业官网管理系统</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
    <style>
        .layui-layout-admin .layui-header{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%)}
        .layui-layout-admin .layui-side{background:#2d3a4b}
        .layui-layout-admin .layui-side .layui-nav{background:#2d3a4b}
        .layui-layout-admin .layui-side .layui-nav .layui-nav-item a{color:#b8c7ce}
        .layui-layout-admin .layui-side .layui-nav .layui-nav-item a:hover{color:#fff;background:#374850}
        .layui-layout-admin .layui-side .layui-nav .layui-nav-child dd a{padding-left:50px}
        .layui-layout-admin .layui-side .layui-nav .layui-nav-itemed>a{color:#fff;background:#374850}
        .layui-layout-admin .layui-header .layui-nav .layui-nav-item a{color:#fff}
        .admin-info{float:right}
        .admin-info a{color:#fff!important}
        .layui-logo{cursor:pointer}
    </style>
</head>
<body class="layui-layout-body">
<div class="layui-layout layui-layout-admin">
    <div class="layui-header">
        <div class="layui-logo" onclick="location.href='/admin/index'" style="color:#fff;font-size:18px;width:200px;text-align:center">企业官网管理系统</div>
        <ul class="layui-nav layui-layout-right admin-info">
            <li class="layui-nav-item">
                <a href="javascript:;"><?php echo htmlentities((string) (isset($admin_info['nickname']) && ($admin_info['nickname'] !== '')?$admin_info['nickname']:'管理员')); ?></a>
                <dl class="layui-nav-child">
                    <dd><a href="/admin/login/logout" style="color: black !important;">退出登录</a></dd>
                </dl>
            </li>
        </ul>
    </div>
    <div class="layui-side layui-bg-black">
        <div class="layui-side-scroll">
            <ul class="layui-nav layui-nav-tree">
                <?php if(is_array($menus) || $menus instanceof \think\Collection || $menus instanceof \think\Paginator): $i = 0; $__LIST__ = $menus;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$menu): $mod = ($i % 2 );++$i;?>
                <li class="layui-nav-item">
                    <a href="javascript:;"><i class="layui-icon <?php echo htmlentities((string) $menu['icon']); ?>"></i> <?php echo htmlentities((string) $menu['title']); ?></a>
                    <?php if(!empty($menu['children'])): ?>
                    <dl class="layui-nav-child">
                        <?php if(is_array($menu['children']) || $menu['children'] instanceof \think\Collection || $menu['children'] instanceof \think\Paginator): $i = 0; $__LIST__ = $menu['children'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$child): $mod = ($i % 2 );++$i;?>
                        <dd><a href="/<?php echo htmlentities((string) $child['name']); ?>" target="iframe"><?php echo htmlentities((string) $child['title']); ?></a></dd>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </dl>
                    <?php else: ?>
                    <dl class="layui-nav-child">
                        <dd><a href="/<?php echo htmlentities((string) $menu['name']); ?>" target="iframe"><?php echo htmlentities((string) $menu['title']); ?></a></dd>
                    </dl>
                    <?php endif; ?>
                </li>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </ul>
        </div>
    </div>
    <div class="layui-body">
        <iframe name="iframe" src="/admin/welcome" frameborder="0" style="width:100%;height:100%"></iframe>
    </div>
    <div class="layui-footer" style="text-align:center">
        Copyright © 2026 企业官网管理系统
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/layui.min.js"></script>
<script>
layui.use('element', function(){
    var element = layui.element;
    document.querySelector('.layui-side-scroll').addEventListener('click', function(e){
        var target = e.target.closest('a[target="iframe"]');
        if(target){
            var href = target.getAttribute('href');
            if(href && (href.indexOf('admin/index') !== -1 || href === '/admin/index/index')){
                e.preventDefault();
                e.stopPropagation();
                location.href = '/admin/index';
                return false;
            }
        }
    });
});
</script>
</body>
</html>
