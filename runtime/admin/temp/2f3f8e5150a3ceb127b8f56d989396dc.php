<?php /*a:1:{s:60:"/www/wwwroot/121.196.169.21/app/admin/view/banner/index.html";i:1776614242;}*/ ?>
﻿<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>轮播图管理</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">
            <a href="/admin/banner/add" class="layui-btn layui-btn-sm layui-btn-normal"><i class="layui-icon layui-icon-add-1"></i> 添加轮播图</a>
        </div>
        <div class="layui-card-body">
            <table id="listTable" lay-filter="listTable"></table>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/layui.min.js"></script>
<script>
layui.use(['table','layer','jquery'], function(){
    var table = layui.table;
    var layer = layui.layer;
    var $ = layui.jquery;
    table.render({
        elem: '#listTable',
        url: '/admin/banner',
        page: true,
        limit: 10,
        cols: [[
            {field:'id', title:'ID', width:80, sort:true},
            {field:'title', title:'标题'},
            {field:'image', title:'图片', width:120, templet:function(d){
                return d.image ? '<img src="'+d.image+'" style="max-height:40px;max-width:100px" onerror="this.style.display=\'none\'">' : '';
            }},
            {field:'url', title:'跳转链接', width:200},
            {field:'sort', title:'排序', width:80},
            {field:'status', title:'状态', width:100, templet:function(d){
                return d.status==1 ? '<span class="layui-badge layui-bg-green">显示</span>' : '<span class="layui-badge">隐藏</span>';
            }},
            {field:'create_time', title:'创建时间', width:170},
            {fixed:'right', title:'操作', width:150, align:'center', toolbar:'#barTpl'}
        ]]
    });
    table.on('tool(listTable)', function(obj){
        var data = obj.data;
        if(obj.event === 'edit'){
            location.href = '/admin/banner/edit/'+data.id;
        } else if(obj.event === 'del'){
            layer.confirm('确定删除该轮播图？', function(index){
                $.post('/admin/banner/del',{id:data.id},function(res){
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
