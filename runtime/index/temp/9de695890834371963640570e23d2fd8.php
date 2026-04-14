<?php /*a:3:{s:59:"D:\phpstudy_pro\WWW\youshop\app\index\view\about\index.html";i:1776107280;s:61:"D:\phpstudy_pro\WWW\youshop\app\index\view\public\header.html";i:1776107245;s:61:"D:\phpstudy_pro\WWW\youshop\app\index\view\public\footer.html";i:1776107252;}*/ ?>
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
    <div class="container"><h1>关于我们</h1><p>了解我们的故事与使命</p></div>
</section>

<section class="section about-content">
    <div class="container">
        <div class="about-text">
            <?php echo $about_content; ?>
        </div>
        <div class="about-info">
            <div class="info-card">
                <h3>公司名称</h3>
                <p><?php echo htmlentities((string) (isset($contact['company_name']) && ($contact['company_name'] !== '')?$contact['company_name']:'')); ?></p>
            </div>
            <div class="info-card">
                <h3>联系电话</h3>
                <p><?php echo htmlentities((string) (isset($contact['company_phone']) && ($contact['company_phone'] !== '')?$contact['company_phone']:'')); ?></p>
            </div>
            <div class="info-card">
                <h3>联系邮箱</h3>
                <p><?php echo htmlentities((string) (isset($contact['company_email']) && ($contact['company_email'] !== '')?$contact['company_email']:'')); ?></p>
            </div>
            <div class="info-card">
                <h3>公司地址</h3>
                <p><?php echo htmlentities((string) (isset($contact['company_address']) && ($contact['company_address'] !== '')?$contact['company_address']:'')); ?></p>
            </div>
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

