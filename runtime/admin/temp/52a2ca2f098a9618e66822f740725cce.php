<?php /*a:1:{s:61:"/www/wwwroot/121.196.169.21/app/admin/view/message/index.html";i:1776614205;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>留言管理</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">
            <div class="layui-inline">
                <select id="statusFilter" lay-filter="statusFilter">
                    <option value="-1">全部状态</option>
                    <option value="0">未读</option>
                    <option value="1">已读</option>
                    <option value="2">已回复</option>
                </select>
            </div>
        </div>
        <div class="layui-card-body">
            <table id="listTable" lay-filter="listTable"></table>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/layui.min.js"></script>
<script>
layui.use(['table','layer','form','jquery'], function(){
    var table = layui.table;
    var layer = layui.layer;
    var form = layui.form;
    var $ = layui.jquery;
    table.render({
        elem: '#listTable',
        url: '/admin/message',
        page: true,
        limit: 10,
        cols: [[
            {field:'id', title:'ID', width:80, sort:true},
            {field:'name', title:'姓名', width:100},
            {field:'phone', title:'电话', width:130},
            {field:'email', title:'邮箱', width:180},
            {field:'content', title:'内容', minWidth:150},
            {field:'status', title:'状态', width:90, templet:function(d){
                if(d.status==0) return '<span class="layui-badge">未读</span>';
                if(d.status==1) return '<span class="layui-badge layui-bg-blue">已读</span>';
                return '<span class="layui-badge layui-bg-green">已回复</span>';
            }},
            {field:'create_time', title:'时间', width:170},
            {fixed:'right', title:'操作', width:200, align:'center', toolbar:'#barTpl'}
        ]]
    });
    table.on('tool(listTable)', function(obj){
        var data = obj.data;
        if(obj.event === 'reply'){
            location.href = '/admin/message/reply/'+data.id;
        } else if(obj.event === 'read'){
            $.post('/admin/message/read',{id:data.id},function(res){
                if(res.code===1){
                    layer.msg(res.msg,{icon:1});
                    table.reload('listTable');
                } else {
                    layer.msg(res.msg,{icon:2});
                }
            });
        } else if(obj.event === 'del'){
            layer.confirm('确定删除该留言？', function(index){
                var loadIndex = layer.load(2);
                $.post('/admin/message/del',{id:data.id},function(res){
                    layer.close(loadIndex);
                    if(res.code===1){
                        layer.msg(res.msg,{icon:1});
                        table.reload('listTable');
                    } else {
                        layer.msg(res.msg,{icon:2});
                    }
                    layer.close(index);
                }).fail(function(){
                    layer.close(loadIndex);
                    layer.msg('网络错误，请稍后重试',{icon:2});
                    layer.close(index);
                });
            });
        }
    });
    form.on('select(statusFilter)', function(data){
        table.reload('listTable', {where:{status:data.value}, page:{curr:1}});
    });
    
    // 30秒自动刷新表格
    setInterval(function(){
        table.reload('listTable');
    }, 30000);
});
</script>
<script type="text/html" id="barTpl">
    <a class="layui-btn layui-btn-xs" lay-event="reply">回复</a>
    <a class="layui-btn layui-btn-xs layui-btn-normal" lay-event="read">已读</a>
    <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
</script>
</body>
</html>
