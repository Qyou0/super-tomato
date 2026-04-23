<?php /*a:3:{s:61:"/www/wwwroot/121.196.169.21/app/index/view/news_c/detail.html";i:1776107293;s:61:"/www/wwwroot/121.196.169.21/app/index/view/public/header.html";i:1776594900;s:61:"/www/wwwroot/121.196.169.21/app/index/view/public/footer.html";i:1776594900;}*/ ?>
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
    <div class="container"><h1><?php echo htmlentities((string) $info['title']); ?></h1><p><?php echo htmlentities((string) $info['description']); ?></p></div>
</section>

<section class="section news-detail">
    <div class="container">
        <div class="detail-meta">
            <span>作者：<?php echo htmlentities((string) $info['author']); ?></span>
            <span>时间：<?php echo htmlentities((string) $info['create_time']); ?></span>
            <span>浏览：<?php echo htmlentities((string) $info['views']); ?></span>
        </div>
        <div class="detail-content">
            <?php echo $info['content']; ?>
        </div>
        <div class="detail-nav">
            <?php if($prev): ?><a href="/news/<?php echo htmlentities((string) $prev['id']); ?>" class="prev">上一篇：<?php echo htmlentities((string) $prev['title']); ?></a><?php else: ?><span class="prev">没有了</span><?php endif; if($next): ?><a href="/news/<?php echo htmlentities((string) $next['id']); ?>" class="next">下一篇：<?php echo htmlentities((string) $next['title']); ?></a><?php else: ?><span class="next">没有了</span><?php endif; ?>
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

