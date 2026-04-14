<?php /*a:1:{s:57:"D:\phpstudy_pro\WWW\youshop\app\admin\view\rule\edit.html";i:1776111371;}*/ ?>
﻿<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>编辑权限规则</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">编辑权限规则</div>
        <div class="layui-card-body">
            <form class="layui-form" action="/admin/rule/edit/<?php echo htmlentities((string) (isset($info['id']) && ($info['id'] !== '')?$info['id']:0)); ?>" method="post">
                <div class="layui-form-item">
                    <label class="layui-form-label">父级</label>
                    <div class="layui-input-block" style="width:400px">
                        <select name="pid">
                            <option value="0">顶级</option>
                            <?php if(is_array($rules) || $rules instanceof \think\Collection || $rules instanceof \think\Paginator): $i = 0; $__LIST__ = $rules;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$rule): $mod = ($i % 2 );++$i;?>
                            <option value="<?php echo htmlentities((string) $rule['id']); ?>" <?php if($info['pid'] == $rule['id']): ?>selected<?php endif; ?>><?php echo htmlentities((string) $rule['title']); ?></option>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </select>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">规则名称</label>
                    <div class="layui-input-block" style="width:400px">
                        <input type="text" name="title" value="<?php echo htmlentities((string) (isset($info['title']) && ($info['title'] !== '')?$info['title']:'')); ?>" placeholder="请输入规则名称" class="layui-input" lay-verify="required">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">规则标识</label>
                    <div class="layui-input-block" style="width:400px">
                        <input type="text" name="name" value="<?php echo htmlentities((string) (isset($info['name']) && ($info['name'] !== '')?$info['name']:'')); ?>" placeholder="如：admin/banner/index" class="layui-input" lay-verify="required">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">图标</label>
                    <div class="layui-input-block" style="width:400px">
                        <input type="text" name="icon" value="<?php echo htmlentities((string) (isset($info['icon']) && ($info['icon'] !== '')?$info['icon']:'')); ?>" placeholder="如：layui-icon-home" class="layui-input">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">排序</label>
                    <div class="layui-input-block" style="width:200px">
                        <input type="number" name="sort" value="<?php echo htmlentities((string) (isset($info['sort']) && ($info['sort'] !== '')?$info['sort']:0)); ?>" class="layui-input">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">是否菜单</label>
                    <div class="layui-input-block">
                        <input type="checkbox" name="is_menu" value="1" lay-skin="switch" lay-text="是|否" <?php if(($info['is_menu'] ?? 1) == 1): ?>checked<?php endif; ?>>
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
                        location.href = res.url || '/admin/rule';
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
