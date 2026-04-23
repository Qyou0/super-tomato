<?php /*a:3:{s:63:"D:\phpstudy_pro\WWW\youshop\app\index\view\message_c\index.html";i:1776107325;s:61:"D:\phpstudy_pro\WWW\youshop\app\index\view\public\header.html";i:1776167428;s:61:"D:\phpstudy_pro\WWW\youshop\app\index\view\public\footer.html";i:1776167428;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlentities((string) (isset($page_title) && ($page_title !== '')?$page_title:'首页')); ?> - <?php echo htmlentities((string) (isset($site['site_name']) && ($site['site_name'] !== '')?$site['site_name']:'企业官网')); ?></title>
    <meta name="keywords" content="<?php echo htmlentities((string) (isset($site['site_keywords']) && ($site['site_keywords'] !== '')?$site['site_keywords']:'')); ?>">
    <meta name="description" content="<?php echo htmlentities((string) (isset($site['site_description']) && ($site['site_description'] !== '')?$site['site_description']:'')); ?>">
    <link rel="stylesheet" href="/static/index/css/style.css">
</head>
<body>
<header class="header">
    <div class="container">
        <div class="logo">
            <a href="/"><?php echo htmlentities((string) (isset($site['site_name']) && ($site['site_name'] !== '')?$site['site_name']:'企业官网')); ?></a>
        </div>
        <nav class="nav">
            <?php if(is_array($nav_list) || $nav_list instanceof \think\Collection || $nav_list instanceof \think\Paginator): $i = 0; $__LIST__ = $nav_list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;?>
            <a href="<?php echo htmlentities((string) $nav['url']); ?>" class="nav-link <?php if($page_title == $nav['name']): ?>active<?php endif; ?>"><?php echo htmlentities((string) $nav['name']); ?></a>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </nav>
        <div class="mobile-menu-btn" onclick="document.querySelector('.nav').classList.toggle('show')">
            <span></span><span></span><span></span>
        </div>
    </div>
</header>
<main class="main">


<section class="page-banner">
    <div class="container"><h1>留言板</h1><p>我们期待听到您的声音</p></div>
</section>

<section class="section message-page">
    <div class="container">
        <div class="message-form-wrap">
            <form id="messageForm" class="message-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>姓名 <span class="required">*</span></label>
                        <input type="text" name="name" placeholder="请输入您的姓名" required>
                    </div>
                    <div class="form-group">
                        <label>电话</label>
                        <input type="text" name="phone" placeholder="请输入联系电话">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>邮箱</label>
                        <input type="email" name="email" placeholder="请输入邮箱地址">
                    </div>
                    <div class="form-group">
                        <label>主题</label>
                        <input type="text" name="title" placeholder="请输入留言主题">
                    </div>
                </div>
                <div class="form-group">
                    <label>留言内容 <span class="required">*</span></label>
                    <textarea name="content" rows="6" placeholder="请输入留言内容" required></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn">提交留言</button>
                </div>
            </form>
        </div>
    </div>
</section>

</main>
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-col">
                <h3><?php echo htmlentities((string) (isset($site['site_name']) && ($site['site_name'] !== '')?$site['site_name']:'企业官网')); ?></h3>
                <p><?php echo htmlentities((string) (isset($site['site_description']) && ($site['site_description'] !== '')?$site['site_description']:'')); ?></p>
            </div>
            <div class="footer-col">
                <h3>快速导航</h3>
                <?php if(is_array($nav_list) || $nav_list instanceof \think\Collection || $nav_list instanceof \think\Paginator): $i = 0; $__LIST__ = $nav_list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;?>
                <p><a href="<?php echo htmlentities((string) $nav['url']); ?>"><?php echo htmlentities((string) $nav['name']); ?></a></p>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </div>
            <div class="footer-col">
                <h3>联系方式</h3>
                <p>电话：<?php echo htmlentities((string) (isset($contact['company_phone']) && ($contact['company_phone'] !== '')?$contact['company_phone']:'')); ?></p>
                <p>邮箱：<?php echo htmlentities((string) (isset($contact['company_email']) && ($contact['company_email'] !== '')?$contact['company_email']:'')); ?></p>
                <p>地址：<?php echo htmlentities((string) (isset($contact['company_address']) && ($contact['company_address'] !== '')?$contact['company_address']:'')); ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?php echo htmlentities((string) (isset($site['site_copyright']) && ($site['site_copyright'] !== '')?$site['site_copyright']:'')); ?></p>
            <?php if($site['site_icp'] ?? ''): ?><p>备案号：<?php echo htmlentities((string) $site['site_icp']); ?></p><?php endif; ?>
        </div>
    </div>
</footer>
<script src="/static/index/js/main.js"></script>
</body>
</html>

<script>
document.getElementById('messageForm').addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    fetch('/message/submit', {
        method: 'POST',
        body: formData
    }).then(res => res.json()).then(data => {
        if(data.code === 1){
            alert(data.msg);
            document.getElementById('messageForm').reset();
        } else {
            alert(data.msg);
        }
    }).catch(() => { alert('提交失败，请稍后再试'); });
});
</script>
