<?php

namespace app\index\controller;

use app\common\model\Banner;
use app\common\model\News;
use app\common\model\Product;
use think\facade\View;

class Index extends BaseIndex
{
    public function index()
    {
        $banners = Banner::getBanners(5);
        $hotProducts = Product::getHot(4);
        $latestNews = News::getLatest(4);

        View::assign('banners', $banners);
        View::assign('hot_products', $hotProducts);
        View::assign('latest_news', $latestNews);
        View::assign('page_title', '首页');
        return View::fetch();
    }
}
