<?php /*a:1:{s:61:"/www/wwwroot/121.196.169.21/app/admin/view/product/index.html";i:1776706541;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>产品列表</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">
            <a href="/admin/product/add" class="layui-btn layui-btn-sm layui-btn-normal"><i class="layui-icon layui-icon-add-1"></i> 添加产品</a>
            <div class="layui-inline" style="margin-left:20px">
                <select id="categoryFilter" lay-filter="categoryFilter">
                    <option value="0">全部分类</option>
                    <?php if(is_array($categories) || $categories instanceof \think\Collection || $categories instanceof \think\Paginator): $i = 0; $__LIST__ = $categories;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$cat): $mod = ($i % 2 );++$i;?>
                    <option value="<?php echo htmlentities((string) $cat['id']); ?>"><?php echo htmlentities((string) $cat['name']); ?></option>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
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
        url: '/admin/product',
        page: true,
        limit: 10,
        cols: [[
            {field:'id', title:'ID', width:80, sort:true},
            {field:'title', title:'产品名称', minWidth:200},
            {field:'category_id', title:'分类', width:100, templet:function(d){
                return d.category ? d.category.name : '-';
            }},
            {field:'price', title:'价格', width:100},
            {field:'is_hot', title:'热门', width:80, templet:function(d){
                return d.is_hot==1 ? '<span class="layui-badge layui-bg-orange">是</span>' : '否';
            }},
            {field:'status', title:'状态', width:80, templet:function(d){
                return d.status==1 ? '<span class="layui-badge layui-bg-green">显示</span>' : '<span class="layui-badge">隐藏</span>';
            }},
            {field:'create_time', title:'创建时间', width:170},
            {fixed:'right', title:'操作', width:150, align:'center', toolbar:'#barTpl'}
        ]]
    });
    table.on('tool(listTable)', function(obj){
        var data = obj.data;
        if(obj.event === 'edit'){
            location.href = '/admin/product/edit/'+data.id;
        } else if(obj.event === 'del'){
            layer.confirm('确定删除该产品？', function(index){
                var loadIndex = layer.load(2);
                $.post('/admin/product/del',{id:data.id},function(res){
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
    form.on('select(categoryFilter)', function(data){
        table.reload('listTable', {where:{category_id:data.value}, page:{curr:1}});
    });
});
</script>
<script type="text/html" id="barTpl">
    <a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
    <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
</script>
</body>
</html>