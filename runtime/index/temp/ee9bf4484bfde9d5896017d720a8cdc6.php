<?php /*a:3:{s:61:"/www/wwwroot/121.196.169.21/app/index/view/contact/index.html";i:1776594900;s:61:"/www/wwwroot/121.196.169.21/app/index/view/public/header.html";i:1776594900;s:61:"/www/wwwroot/121.196.169.21/app/index/view/public/footer.html";i:1776594900;}*/ ?>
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
    <div class="container"><h1>联系我们</h1><p>期待与您的合作</p></div>
</section>

<section class="section contact-page">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>联系方式</h2>
                <div class="contact-item">
                    <h4>公司名称</h4>
                    <p><?php echo htmlentities((string) (isset($contact['company_name']) && ($contact['company_name'] !== '')?$contact['company_name']:'')); ?></p>
                </div>
                <div class="contact-item">
                    <h4>联系电话</h4>
                    <p><?php echo htmlentities((string) (isset($contact['company_phone']) && ($contact['company_phone'] !== '')?$contact['company_phone']:'')); ?></p>
                </div>
                <div class="contact-item">
                    <h4>联系邮箱</h4>
                    <p><?php echo htmlentities((string) (isset($contact['company_email']) && ($contact['company_email'] !== '')?$contact['company_email']:'')); ?></p>
                </div>
                <div class="contact-item">
                    <h4>传真号码</h4>
                    <p><?php echo htmlentities((string) (isset($contact['company_fax']) && ($contact['company_fax'] !== '')?$contact['company_fax']:'')); ?></p>
                </div>
                <div class="contact-item">
                    <h4>公司地址</h4>
                    <p><?php echo htmlentities((string) (isset($contact['company_address']) && ($contact['company_address'] !== '')?$contact['company_address']:'')); ?></p>
                </div>
            </div>
            <div class="contact-form">
                <h2>在线咨询</h2>
                <p>如有任何问题，请给我们留言，我们会尽快回复您！</p>
                <a href="/message" class="btn">前往留言板</a>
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

