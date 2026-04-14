<?php /*a:1:{s:60:"D:\phpstudy_pro\WWW\youshop\app\admin\view\config\index.html";i:1776111439;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>基本信息设置</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/css/layui.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/wangeditor5/5.1.23/css/wangeditor.min.css">
</head>
<body>
<div style="padding:15px">
    <div class="layui-card">
        <div class="layui-card-header">基本信息设置</div>
        <div class="layui-card-body">
            <form class="layui-form" action="/admin/config" method="post" style="max-width:600px">
                <div class="layui-tab layui-tab-brief">
                    <ul class="layui-tab-title">
                        <li class="layui-this">基本设置</li>
                        <li>联系方式</li>
                        <li>关于我们</li>
                    </ul>
                    <div class="layui-tab-content">
                        <div class="layui-tab-item layui-show">
                            <?php if(is_array($groups['basic']) || $groups['basic'] instanceof \think\Collection || $groups['basic'] instanceof \think\Paginator): $i = 0; $__LIST__ = $groups['basic'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
                            <div class="layui-form-item">
                                <label class="layui-form-label"><?php echo htmlentities((string) $item['title']); ?></label>
                                <div class="layui-input-block">
                                    <?php if($item['type'] == 'textarea'): ?>
                                    <textarea name="<?php echo htmlentities((string) $item['name']); ?>" class="layui-textarea" style="height:100px"><?php echo htmlentities((string) $item['value']); ?></textarea>
                                    <?php elseif($item['type'] == 'image'): ?>
                                    <input type="text" name="<?php echo htmlentities((string) $item['name']); ?>" id="img_<?php echo htmlentities((string) $item['name']); ?>" value="<?php echo htmlentities((string) $item['value']); ?>" class="layui-input" style="width:calc(100% - 110px);display:inline-block">
                                    <button type="button" class="layui-btn layui-btn-sm" id="upload_<?php echo htmlentities((string) $item['name']); ?>"><i class="layui-icon layui-icon-upload"></i> 上传</button>
                                    <?php else: ?>
                                    <input type="text" name="<?php echo htmlentities((string) $item['name']); ?>" value="<?php echo htmlentities((string) $item['value']); ?>" class="layui-input">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </div>
                        <div class="layui-tab-item">
                            <?php if(is_array($groups['contact']) || $groups['contact'] instanceof \think\Collection || $groups['contact'] instanceof \think\Paginator): $i = 0; $__LIST__ = $groups['contact'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
                            <div class="layui-form-item">
                                <label class="layui-form-label"><?php echo htmlentities((string) $item['title']); ?></label>
                                <div class="layui-input-block">
                                    <input type="text" name="<?php echo htmlentities((string) $item['name']); ?>" value="<?php echo htmlentities((string) $item['value']); ?>" class="layui-input">
                                </div>
                            </div>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </div>
                        <div class="layui-tab-item">
                            <?php if(is_array($groups['about']) || $groups['about'] instanceof \think\Collection || $groups['about'] instanceof \think\Paginator): $i = 0; $__LIST__ = $groups['about'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
                            <div class="layui-form-item">
                                <label class="layui-form-label"><?php echo htmlentities((string) $item['title']); ?></label>
                                <div class="layui-input-block">
                                    <?php if($item['type'] == 'textarea'): ?>
                                    <div id="editor_<?php echo htmlentities((string) $item['name']); ?>" style="height:400px"></div>
                                    <textarea name="<?php echo htmlentities((string) $item['name']); ?>" id="content_<?php echo htmlentities((string) $item['name']); ?>" style="display:none"><?php echo $item['value']; ?></textarea>
                                    <?php else: ?>
                                    <input type="text" name="<?php echo htmlentities((string) $item['name']); ?>" value="<?php echo htmlentities((string) $item['value']); ?>" class="layui-input">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </div>
                    </div>
                </div>
                <div class="layui-form-item" style="margin-top:20px">
                    <div class="layui-input-block">
                        <button class="layui-btn" lay-submit lay-filter="submit">保存设置</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/layui/2.8.18/layui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/wangeditor5/5.1.23/index.min.js"></script>
<script>
var editors = {};
layui.use(['form','layer','upload','element'], function(){
    var form = layui.form;
    var layer = layui.layer;
    var upload = layui.upload;
    var element = layui.element;
    $('button[id^="upload_"]').each(function(){
        var btnId = $(this).attr('id');
        var inputId = btnId.replace('upload_','img_');
        upload.render({
            elem:'#'+btnId,
            url:'/admin/upload/image',
            done:function(res){
                if(res.code===1){$('#'+inputId).val(res.data.src);}
                else{layer.msg(res.msg,{icon:2});}
            }
        });
    });
    $('div[id^="editor_"]').each(function(){
        var divId = $(this).attr('id');
        var nameKey = divId.replace('editor_','content_');
        var initHtml = document.getElementById(nameKey) ? document.getElementById(nameKey).value : '';
        var ed = window.wangEditor.createEditor({selector:'#'+divId, html:initHtml||'<p><br></p>'});
        window.wangEditor.createToolbar({editor:ed, selector:'#'+divId});
        ed.config.uploadImgServer = '/admin/upload/image';
        ed.config.uploadFileName = 'file';
        ed.config.uploadImgHooks = {
            customInsert:function(res,insertFn){
                if(res.code===1) insertFn(res.data.src);
            }
        };
        editors[nameKey] = ed;
    });
    form.on('submit(submit)', function(data){
        for(var key in editors){
            document.getElementById(key).value = editors[key].getHtml();
        }
        $.ajax({
            url:'/admin/config',
            type:'POST',
            data:data.field,
            dataType:'json',
            success:function(res){
                if(res.code===1){layer.msg(res.msg,{icon:1});}
                else{layer.msg(res.msg,{icon:2});}
            }
        });
        return false;
    });
});
</script>
</body>
</html>
