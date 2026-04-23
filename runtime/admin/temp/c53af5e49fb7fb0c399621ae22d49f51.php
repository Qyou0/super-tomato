<?php /*a:1:{s:64:"/www/wwwroot/121.196.169.21/app/admin/view/product/category.html";i:1776111084;}*/ ?>
﻿<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>产品分类管理</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">
            <a href="/admin/product/categoryAdd" class="layui-btn layui-btn-sm layui-btn-normal"><i class="layui-icon layui-icon-add-1"></i> 添加分类</a>
        </div>
        <div class="layui-card-body">
            <table id="listTable" lay-filter="listTable"></table>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/layui.min.js"></script>
<script>
layui.use(['table','layer'], function(){
    var table = layui.table;
    var layer = layui.layer;
    table.render({
        elem: '#listTable',
        url: '/admin/product/category',
        cols: [[
            {field:'id', title:'ID', width:80, sort:true},
            {field:'name', title:'分类名称'},
            {field:'sort', title:'排序', width:100},
            {field:'status', title:'状态', width:100, templet:function(d){
                return d.status==1 ? '<span class="layui-badge layui-bg-green">启用</span>' : '<span class="layui-badge">禁用</span>';
            }},
            {fixed:'right', title:'操作', width:150, align:'center', toolbar:'#barTpl'}
        ]]
    });
    table.on('tool(listTable)', function(obj){
        var data = obj.data;
        if(obj.event === 'edit'){
            location.href = '/admin/product/categoryEdit/'+data.id;
        } else if(obj.event === 'del'){
            layer.confirm('确定删除该分类？', function(index){
                $.post('/admin/product/categoryDel',{id:data.id},function(res){
                    if(res.code===1){
                        layer.msg(res.msg,{icon:1});
                        obj.del();
                    } else {
                        layer.msg(res.msg,{icon:2});
                    }
                    layer.close(index);
                });
            });
        }
    });
});
</script>
<script type="text/html" id="barTpl">
    <a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
    <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
</script>
</body>
</html>
