<?php /*a:1:{s:69:"/www/wwwroot/121.196.169.21/app/admin/view/product/category_edit.html";i:1776111106;}*/ ?>
﻿<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>编辑产品分类</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">编辑产品分类</div>
        <div class="layui-card-body">
            <form class="layui-form" action="/admin/product/categoryEdit/<?php echo htmlentities((string) (isset($info['id']) && ($info['id'] !== '')?$info['id']:0)); ?>" method="post">
                <div class="layui-form-item">
                    <label class="layui-form-label">分类名称</label>
                    <div class="layui-input-block" style="width:400px">
                        <input type="text" name="name" value="<?php echo htmlentities((string) (isset($info['name']) && ($info['name'] !== '')?$info['name']:'')); ?>" placeholder="请输入分类名称" class="layui-input" lay-verify="required">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">排序</label>
                    <div class="layui-input-block" style="width:200px">
                        <input type="number" name="sort" value="<?php echo htmlentities((string) (isset($info['sort']) && ($info['sort'] !== '')?$info['sort']:0)); ?>" class="layui-input">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                        <input type="checkbox" name="status" value="1" lay-skin="switch" lay-text="启用|禁用" <?php if(($info['status'] ?? 1) == 1): ?>checked<?php endif; ?>>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block">
                        <button class="layui-btn" lay-submit lay-filter="submit">提交</button>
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
    form.render();
    form.on('submit(submit)', function(data){
        $.ajax({
            url: data.form.action,
            type: 'POST',
            data: data.field,
            dataType: 'json',
            success: function(res){
                if(res.code===1){
                    layer.msg(res.msg,{icon:1},function(){
                        location.href = res.url || '/admin/product/category';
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
