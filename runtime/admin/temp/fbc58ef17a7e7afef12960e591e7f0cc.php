<?php /*a:1:{s:58:"D:\phpstudy_pro\WWW\youshop\app\admin\view\banner\add.html";i:1776110624;}*/ ?>
﻿<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php if($info??0): ?>编辑轮播图<?php else: ?>添加轮播图<?php endif; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header"><?php if($info??0): ?>编辑轮播图<?php else: ?>添加轮播图<?php endif; ?></div>
        <div class="layui-card-body">
            <form class="layui-form" action="<?php if($info??0): ?>/admin/banner/edit/<?php echo htmlentities((string) $info['id']); else: ?>/admin/banner/add<?php endif; ?>" method="post">
                <div class="layui-form-item">
                    <label class="layui-form-label">标题</label>
                    <div class="layui-input-block">
                        <input type="text" name="title" value="<?php echo htmlentities((string) (isset($info['title']) && ($info['title'] !== '')?$info['title']:'')); ?>" placeholder="请输入标题" class="layui-input">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">图片</label>
                    <div class="layui-input-block">
                        <input type="text" name="image" id="image" value="<?php echo htmlentities((string) (isset($info['image']) && ($info['image'] !== '')?$info['image']:'')); ?>" placeholder="请上传图片" class="layui-input" style="width:calc(100% - 110px);display:inline-block">
                        <button type="button" class="layui-btn layui-btn-sm" id="uploadBtn"><i class="layui-icon layui-icon-upload"></i> 上传</button>
                        <div id="preview" style="margin-top:10px"><?php if(($info['image'] ?? '')): ?><img src="<?php echo htmlentities((string) $info['image']); ?>" style="max-height:80px"><?php endif; ?></div>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">跳转链接</label>
                    <div class="layui-input-block">
                        <input type="text" name="url" value="<?php echo htmlentities((string) (isset($info['url']) && ($info['url'] !== '')?$info['url']:'')); ?>" placeholder="请输入跳转链接" class="layui-input">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">排序</label>
                    <div class="layui-input-block">
                        <input type="number" name="sort" value="<?php echo htmlentities((string) (isset($info['sort']) && ($info['sort'] !== '')?$info['sort']:0)); ?>" class="layui-input" style="width:200px">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                        <input type="checkbox" name="status" value="1" lay-skin="switch" lay-text="显示|隐藏" <?php if(($info['status'] ?? 1) == 1): ?>checked<?php endif; ?>>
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
layui.use(['form','upload','layer'], function(){
    var form = layui.form;
    var upload = layui.upload;
    var layer = layui.layer;
    form.render();
    var uploadInst = upload.render({
        elem: '#uploadBtn',
        url: '/admin/upload/image',
        accept: 'images',
        done: function(res){
            if(res.code===1){
                document.getElementById('image').value = res.data.src;
                document.getElementById('preview').innerHTML = '<img src="'+res.data.src+'" style="max-height:80px">';
            } else {
                layer.msg(res.msg,{icon:2});
            }
        }
    });
    form.on('submit(submit)', function(data){
        $.ajax({
            url: data.form.action,
            type: 'POST',
            data: data.field,
            dataType: 'json',
            success: function(res){
                if(res.code===1){
                    layer.msg(res.msg,{icon:1},function(){
                        location.href = res.url || '/admin/banner';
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
