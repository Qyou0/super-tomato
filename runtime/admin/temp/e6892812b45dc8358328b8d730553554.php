<?php /*a:1:{s:60:"/www/wwwroot/121.196.169.21/app/admin/view/product/edit.html";i:1776150788;}*/ ?>
﻿<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>编辑产品</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/wangeditor5/5.1.23/css/wangeditor.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">编辑产品</div>
        <div class="layui-card-body">
            <form class="layui-form" action="/admin/product/edit/<?php echo htmlentities((string) (isset($info['id']) && ($info['id'] !== '')?$info['id']:0)); ?>" method="post">
                <div class="layui-form-item">
                    <label class="layui-form-label">分类</label>
                    <div class="layui-input-block" style="width:300px">
                        <select name="category_id" lay-verify="required">
                            <option value="">请选择分类</option>
                            <?php if(is_array($categories) || $categories instanceof \think\Collection || $categories instanceof \think\Paginator): $i = 0; $__LIST__ = $categories;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$cat): $mod = ($i % 2 );++$i;?>
                            <option value="<?php echo htmlentities((string) $cat['id']); ?>" <?php if($info['category_id'] == $cat['id']): ?>selected<?php endif; ?>><?php echo htmlentities((string) $cat['name']); ?></option>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </select>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">产品名称</label>
                    <div class="layui-input-block">
                        <input type="text" name="title" value="<?php echo htmlentities((string) (isset($info['title']) && ($info['title'] !== '')?$info['title']:'')); ?>" placeholder="请输入产品名称" class="layui-input" lay-verify="required">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">封面图</label>
                    <div class="layui-input-block">
                        <input type="text" name="cover" id="cover" value="<?php echo htmlentities((string) (isset($info['cover']) && ($info['cover'] !== '')?$info['cover']:'')); ?>" placeholder="请上传封面图" class="layui-input" style="width:calc(100% - 110px);display:inline-block">
                        <button type="button" class="layui-btn layui-btn-sm" id="uploadBtn"><i class="layui-icon layui-icon-upload"></i> 上传</button>
                        <div id="preview" style="margin-top:10px"><?php if(($info['cover'] ?? '')): ?><img src="<?php echo htmlentities((string) $info['cover']); ?>" style="max-height:80px"><?php endif; ?></div>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">简介</label>
                    <div class="layui-input-block">
                        <textarea name="description" placeholder="请输入简介" class="layui-textarea" style="height:80px"><?php echo htmlentities((string) (isset($info['description']) && ($info['description'] !== '')?$info['description']:'')); ?></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">详细介绍</label>
                    <div class="layui-input-block">
                        <div id="editor" style="height:400px"></div>
                        <textarea name="content" id="contentArea" style="display:none"><?php echo (isset($info['content']) && ($info['content'] !== '')?$info['content']:''); ?></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">价格</label>
                    <div class="layui-input-block" style="width:200px">
                        <input type="number" name="price" value="<?php echo htmlentities((string) (isset($info['price']) && ($info['price'] !== '')?$info['price']:0)); ?>" step="0.01" class="layui-input">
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
                        <input type="checkbox" name="status" value="1" lay-skin="switch" lay-text="显示|隐藏" <?php if(($info['status'] ?? 1) == 1): ?>checked<?php endif; ?>>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">热门</label>
                    <div class="layui-input-block">
                        <input type="checkbox" name="is_hot" value="1" lay-skin="switch" lay-text="是|否" <?php if(($info['is_hot'] ?? 0) == 1): ?>checked<?php endif; ?>>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/wangeditor5/5.1.23/index.min.js"></script>
<script>
var editor = null;
layui.use(['form','upload','layer'], function(){
    var form = layui.form;
    var upload = layui.upload;
    var layer = layui.layer;
    form.render();
    var initContent = document.getElementById('contentArea').value;
    editor = window.wangEditor.createEditor({selector:'#editor',html:initContent||'<p><br></p>'});
    // var upConfig = window.wangEditor.createToolbar({editor:editor,selector:'#editor'});
    editor.config.uploadImgServer = '/admin/upload/image';
    editor.config.uploadFileName = 'file';
    editor.config.uploadImgHooks = {
        customInsert:function(res,insertFn){
            if(res.code===1) insertFn(res.data.src);
        }
    };
    upload.render({
        elem: '#uploadBtn',
        url: '/admin/upload/image',
        accept: 'images',
        done: function(res){
            if(res.code===1){
                document.getElementById('cover').value = res.data.src;
                document.getElementById('preview').innerHTML = '<img src="'+res.data.src+'" style="max-height:80px">';
            } else {
                layer.msg(res.msg,{icon:2});
            }
        }
    });
    form.on('submit(submit)', function(data){
        document.getElementById('contentArea').value = editor.getHtml();
        $.ajax({
            url: data.form.action,
            type: 'POST',
            data: data.field,
            dataType: 'json',
            success: function(res){
                if(res.code===1){
                    layer.msg(res.msg,{icon:1},function(){
                        location.href = res.url || '/admin/product';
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
