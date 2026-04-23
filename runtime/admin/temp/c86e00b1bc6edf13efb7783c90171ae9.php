<?php /*a:1:{s:59:"/www/wwwroot/121.196.169.21/app/admin/view/login/index.html";i:1776594896;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>后台登录 - 企业官网管理系统</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
    <style>
        body{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:flex;align-items:center;justify-content:center}
        .login-box{background:#fff;border-radius:8px;padding:40px;width:400px;box-shadow:0 10px 40px rgba(0,0,0,.2)}
        .login-box h2{text-align:center;margin-bottom:30px;color:#333;font-size:24px}
        .login-box .layui-form-item{margin-bottom:20px}
        .login-box .layui-btn{width:100%;height:44px;line-height:44px;font-size:16px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);border:none}
        .login-box .layui-btn:hover{opacity:.9}
    </style>
</head>
<body>
<div class="login-box">
    <h2>企业官网管理系统</h2>
    <form class="layui-form" action="/admin/login/doLogin" method="post">
        <div class="layui-form-item">
            <input type="text" name="username" lay-verify="required" placeholder="请输入用户名" autocomplete="off" class="layui-input">
        </div>
        <div class="layui-form-item">
            <input type="password" name="password" lay-verify="required" placeholder="请输入密码" autocomplete="off" class="layui-input">
        </div>
        <div class="layui-form-item">
            <button class="layui-btn" lay-submit lay-filter="login">登 录</button>
        </div>
    </form>
</div>
<script>
if (top !== self) {
    top.location.href = '/admin/login';
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/layui.min.js"></script>
<script>
layui.use(['form','layer'], function(){
    var form = layui.form;
    var layer = layui.layer;
    <?php if($error): ?>
    layer.msg('<?php echo htmlentities((string) $error); ?>', {icon:2});
    <?php endif; ?>
});
</script>
</body>
</html>
