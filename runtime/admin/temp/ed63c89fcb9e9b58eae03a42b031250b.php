<?php /*a:1:{s:61:"D:\phpstudy_pro\WWW\youshop\app\admin\view\index\welcome.html";i:1776111459;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>控制台</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
    <style>
        .stat-card{background:#fff;border-radius:8px;padding:25px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,.08);transition:transform .2s}
        .stat-card:hover{transform:translateY(-3px)}
        .stat-card .num{font-size:36px;font-weight:700;margin:10px 0}
        .stat-card .label{color:#999;font-size:14px}
        .stat-card.news{border-top:3px solid #667eea}
        .stat-card.news .num{color:#667eea}
        .stat-card.product{border-top:3px solid #764ba2}
        .stat-card.product .num{color:#764ba2}
        .stat-card.message{border-top:3px solid #f093fb}
        .stat-card.message .num{color:#f093fb}
        .stat-card.unread{border-top:3px solid #f5576c}
        .stat-card.unread .num{color:#f5576c}
        .welcome-title{font-size:20px;margin-bottom:20px;color:#333}
    </style>
</head>
<body>
<div style="padding:20px">
    <div class="welcome-title">欢迎回来，<?php echo htmlentities((string) (isset($admin_info['nickname']) && ($admin_info['nickname'] !== '')?$admin_info['nickname']:'管理员')); ?>！</div>
    <div class="layui-row layui-col-space15">
        <div class="layui-col-md3">
            <div class="stat-card news">
                <div class="label">新闻总数</div>
                <div class="num"><?php echo htmlentities((string) $news_count); ?></div>
            </div>
        </div>
        <div class="layui-col-md3">
            <div class="stat-card product">
                <div class="label">产品总数</div>
                <div class="num"><?php echo htmlentities((string) $product_count); ?></div>
            </div>
        </div>
        <div class="layui-col-md3">
            <div class="stat-card message">
                <div class="label">留言总数</div>
                <div class="num"><?php echo htmlentities((string) $message_count); ?></div>
            </div>
        </div>
        <div class="layui-col-md3">
            <div class="stat-card unread">
                <div class="label">未读留言</div>
                <div class="num"><?php echo htmlentities((string) $unread_count); ?></div>
            </div>
        </div>
    </div>
    <div class="layui-row layui-col-space15" style="margin-top:15px">
        <div class="layui-col-md6">
            <div class="layui-card">
                <div class="layui-card-header">快捷操作</div>
                <div class="layui-card-body">
                    <a href="/admin/banner/add" class="layui-btn layui-btn-sm">添加轮播图</a>
                    <a href="/admin/news/add" class="layui-btn layui-btn-sm layui-btn-normal">添加新闻</a>
                    <a href="/admin/product/add" class="layui-btn layui-btn-sm layui-btn-warm">添加产品</a>
                    <a href="/admin/message" class="layui-btn layui-btn-sm layui-btn-danger">查看留言<?php if($unread_count > 0): ?>(<?php echo htmlentities((string) $unread_count); ?>)<?php endif; ?></a>
                    <a href="/admin/config" class="layui-btn layui-btn-sm layui-btn-primary">站点设置</a>
                </div>
            </div>
        </div>
        <div class="layui-col-md6">
            <div class="layui-card">
                <div class="layui-card-header">系统信息</div>
                <div class="layui-card-body">
                    <table class="layui-table" lay-size="sm">
                        <tr><td width="100">网站名称</td><td><?php echo htmlentities((string) $site_name); ?></td></tr>
                        <tr><td>框架版本</td><td>ThinkPHP 8</td></tr>
                        <tr><td>后台UI</td><td>Layui 2.8.18</td></tr>
                        <tr><td>富文本</td><td>wangEditor 5</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
