<?php /*a:3:{s:59:"D:\phpstudy_pro\WWW\youshop\app\index\view\index\index.html";i:1776107274;s:61:"D:\phpstudy_pro\WWW\youshop\app\index\view\public\header.html";i:1776107245;s:61:"D:\phpstudy_pro\WWW\youshop\app\index\view\public\footer.html";i:1776107252;}*/ ?>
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


<section class="banner">
    <div class="banner-wrapper">
        <?php if(is_array($banners) || $banners instanceof \think\Collection || $banners instanceof \think\Paginator): $i = 0; $__LIST__ = $banners;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$banner): $mod = ($i % 2 );++$i;?>
        <div class="banner-item" style="background-image:url(<?php echo htmlentities((string) $banner['image']); ?>)">
            <div class="container">
                <h2><?php echo htmlentities((string) $banner['title']); ?></h2>
                <?php if($banner['url']): ?><a href="<?php echo htmlentities((string) $banner['url']); ?>" class="btn">了解更多</a><?php endif; ?>
            </div>
        </div>
        <?php endforeach; endif; else: echo "" ;endif; ?>
    </div>
    <div class="banner-dots"></div>
</section>

<section class="section hot-products">
    <div class="container">
        <div class="section-header">
            <h2>热门产品</h2>
            <p>为您提供专业的科技产品与解决方案</p>
        </div>
        <div class="product-grid">
            <?php if(is_array($hot_products) || $hot_products instanceof \think\Collection || $hot_products instanceof \think\Paginator): $i = 0; $__LIST__ = $hot_products;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$product): $mod = ($i % 2 );++$i;?>
            <div class="product-card">
                <div class="product-img">
                    <?php if($product['cover']): ?><img src="<?php echo htmlentities((string) $product['cover']); ?>" alt="<?php echo htmlentities((string) $product['title']); ?>"><?php else: ?><div class="product-img-placeholder"><?php echo htmlentities((string) mb_substr($product['title'],0,1)); ?></div><?php endif; ?>
                </div>
                <div class="product-info">
                    <h3><a href="/product/<?php echo htmlentities((string) $product['id']); ?>"><?php echo htmlentities((string) $product['title']); ?></a></h3>
                    <p><?php echo htmlentities((string) mb_substr($product['description'],0,60)); ?></p>
                    <?php if($product['price'] > 0): ?><span class="price">￥<?php echo htmlentities((string) $product['price']); ?></span><?php else: ?><span class="price">面议</span><?php endif; ?>
                </div>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </div>
        <div class="section-more"><a href="/product" class="btn btn-outline">查看全部产品</a></div>
    </div>
</section>

<section class="section latest-news">
    <div class="container">
        <div class="section-header">
            <h2>新闻资讯</h2>
            <p>了解最新行业动态与公司新闻</p>
        </div>
        <div class="news-grid">
            <?php if(is_array($latest_news) || $latest_news instanceof \think\Collection || $latest_news instanceof \think\Paginator): $i = 0; $__LIST__ = $latest_news;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$news): $mod = ($i % 2 );++$i;?>
            <div class="news-card">
                <div class="news-date">
                    <span class="day"><?php echo htmlentities((string) date('d',!is_numeric($news['create_time'])? strtotime($news['create_time']) : $news['create_time'])); ?></span>
                    <span class="month"><?php echo htmlentities((string) date('Y-m',!is_numeric($news['create_time'])? strtotime($news['create_time']) : $news['create_time'])); ?></span>
                </div>
                <div class="news-info">
                    <h3><a href="/news/<?php echo htmlentities((string) $news['id']); ?>"><?php echo htmlentities((string) $news['title']); ?></a></h3>
                    <p><?php echo htmlentities((string) mb_substr($news['description'],0,80)); ?></p>
                </div>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </div>
        <div class="section-more"><a href="/news" class="btn btn-outline">查看全部新闻</a></div>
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

