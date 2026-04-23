<?php /*a:1:{s:58:"/www/wwwroot/121.196.169.21/app/admin/view/news/index.html";i:1776614245;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>新闻列表</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">
            <a href="/admin/news/add" class="layui-btn layui-btn-sm layui-btn-normal"><i class="layui-icon layui-icon-add-1"></i> 添加新闻</a>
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
layui.use(['table','layer','form'], function(){
    var table = layui.table;
    var layer = layui.layer;
    var form = layui.form;
    table.render({
        elem: '#listTable',
        url: '/admin/news',
        page: true,
        limit: 10,
        cols: [[
            {field:'id', title:'ID', width:80, sort:true},
            {field:'title', title:'标题', minWidth:200},
            {field:'category_id', title:'分类', width:100, templet:function(d){
                return d.category ? d.category.name : '-';
            }},
            {field:'author', title:'作者', width:100},
            {field:'views', title:'浏览量', width:90},
            {field:'is_top', title:'置顶', width:80, templet:function(d){
                return d.is_top==1 ? '<span class="layui-badge layui-bg-orange">是</span>' : '否';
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
            location.href = '/admin/news/edit/'+data.id;
        } else if(obj.event === 'del'){
            layer.confirm('确定删除该新闻？', function(index){
                $.post('/admin/news/del',{id:data.id},function(res){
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
