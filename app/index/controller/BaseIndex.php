<?php

namespace app\index\controller;

use app\BaseController;
use app\common\model\Config;
use app\common\model\NewsCategory;
use app\common\model\ProductCategory;
use think\facade\View;

class BaseIndex extends BaseController
{
    protected function initialize()
    {
        $siteConfig = Config::getGroup('basic');
        $contactConfig = Config::getGroup('contact');
        View::assign('site', $siteConfig);
        View::assign('contact', $contactConfig);
        View::assign('nav_list', [
            ['name' => '首页', 'url' => '/'],
            ['name' => '关于我们', 'url' => '/about'],
            ['name' => '新闻资讯', 'url' => '/news'],
            ['name' => '产品中心', 'url' => '/product'],
            ['name' => '联系我们', 'url' => '/contact'],
            ['name' => '留言板', 'url' => '/message'],
        ]);
    }

    protected function success($msg = '操作成功', $url = '')
    {
        return json(['code' => 1, 'msg' => $msg, 'url' => $url]);
    }

    protected function error($msg = '操作失败')
    {
        return json(['code' => 0, 'msg' => $msg]);
    }
}
