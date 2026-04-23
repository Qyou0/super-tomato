<?php /*a:1:{s:61:"/www/wwwroot/121.196.169.21/app/admin/view/message/reply.html";i:1776111159;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>回复留言</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">留言详情</div>
        <div class="layui-card-body">
            <table class="layui-table">
                <tr><td width="100">姓名</td><td><?php echo htmlentities((string) (isset($info['name']) && ($info['name'] !== '')?$info['name']:'')); ?></td></tr>
                <tr><td>电话</td><td><?php echo htmlentities((string) (isset($info['phone']) && ($info['phone'] !== '')?$info['phone']:'')); ?></td></tr>
                <tr><td>邮箱</td><td><?php echo htmlentities((string) (isset($info['email']) && ($info['email'] !== '')?$info['email']:'')); ?></td></tr>
                <tr><td>主题</td><td><?php echo htmlentities((string) (isset($info['title']) && ($info['title'] !== '')?$info['title']:'')); ?></td></tr>
                <tr><td>内容</td><td><?php echo htmlentities((string) (isset($info['content']) && ($info['content'] !== '')?$info['content']:'')); ?></td></tr>
                <tr><td>时间</td><td><?php echo htmlentities((string) (isset($info['create_time']) && ($info['create_time'] !== '')?$info['create_time']:'')); ?></td></tr>
                <tr><td>状态</td><td><?php if($info['status'] == 0): ?><span class="layui-badge">未读</span><?php elseif($info['status'] == 1): ?><span class="layui-badge layui-bg-blue">已读</span><?php else: ?><span class="layui-badge layui-bg-green">已回复</span><?php endif; ?></td></tr>
            </table>
        </div>
    </div>
    <div class="layui-card" style="margin-top:15px">
        <div class="layui-card-header">回复留言</div>
        <div class="layui-card-body">
            <form class="layui-form" action="/admin/message/reply/<?php echo htmlentities((string) (isset($info['id']) && ($info['id'] !== '')?$info['id']:0)); ?>" method="post">
                <div class="layui-form-item">
                    <label class="layui-form-label">回复内容</label>
                    <div class="layui-input-block">
                        <textarea name="reply" placeholder="请输入回复内容" class="layui-textarea" style="height:150px" lay-verify="required"><?php echo htmlentities((string) (isset($info['reply']) && ($info['reply'] !== '')?$info['reply']:'')); ?></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block">
                        <button class="layui-btn" lay-submit lay-filter="submit">提交回复</button>
                        <button type="button" class="layui-btn layui-btn-primary" onclick="history.back()">返回</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/layui.min.js"></script>
<script>
layui.use(['form','layer'], function(){
    var form = layui.form;
    var layer = layui.layer;
    form.on('submit(submit)', function(data){
        $.ajax({
            url: data.form.action,
            type: 'POST',
            data: data.field,
            dataType: 'json',
            success: function(res){
                if(res.code===1){
                    layer.msg(res.msg,{icon:1},function(){
                        location.href = res.url || '/admin/message';
                    });
                } else {
                    layer.msg(res.msg,{icon:2});
                }
            }
        });
        return false;
    });
});
</script>
</body>
</html>
