<?php /*a:1:{s:58:"D:\phpstudy_pro\WWW\youshop\app\admin\view\rule\index.html";i:1776111336;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>权限管理</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">
            <a href="/admin/rule/add" class="layui-btn layui-btn-sm layui-btn-normal"><i class="layui-icon layui-icon-add-1"></i> 添加规则</a>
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
        url: '/admin/rule',
        page: false,
        cols: [[
            {field:'id', title:'ID', width:80, sort:true},
            {field:'title', title:'规则名称', width:150},
            {field:'name', title:'规则标识', width:200},
            {field:'icon', title:'图标', width:100},
            {field:'sort', title:'排序', width:80},
            {field:'is_menu', title:'菜单', width:80, templet:function(d){
                return d.is_menu==1 ? '<span class="layui-badge layui-bg-green">是</span>' : '否';
            }},
            {field:'status', title:'状态', width:80, templet:function(d){
                return d.status==1 ? '<span class="layui-badge layui-bg-green">启用</span>' : '<span class="layui-badge">禁用</span>';
            }},
            {fixed:'right', title:'操作', width:200, align:'center', toolbar:'#barTpl'}
        ]],
        parseData: function(res){
            var flatList = [];
            function flatten(items, level){
                for(var i=0;i<items.length;i++){
                    var item = items[i];
                    item.title = (level>0?'└ '.repeat(level):'') + item.title;
                    flatList.push(item);
                    if(item.children && item.children.length>0){
                        flatten(item.children, level+1);
                    }
                }
            }
            flatten(res.data || [], 0);
            return {code:res.code, msg:res.msg, data:flatList, count:flatList.length};
        }
    });
    table.on('tool(listTable)', function(obj){
        var data = obj.data;
        if(obj.event === 'add'){
            location.href = '/admin/rule/add?pid='+data.id;
        } else if(obj.event === 'edit'){
            location.href = '/admin/rule/edit/'+data.id;
        } else if(obj.event === 'del'){
            layer.confirm('确定删除该规则？', function(index){
                $.post('/admin/rule/del',{id:data.id},function(res){
                    if(res.code===1){
                        layer.msg(res.msg,{icon:1});
                        table.reload('listTable');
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
    <a class="layui-btn layui-btn-xs layui-btn-normal" lay-event="add">添加子级</a>
    <a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
    <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
</script>
</body>
</html>
