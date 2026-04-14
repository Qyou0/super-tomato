<?php

namespace app\index\controller;

use app\common\model\Config;
use think\facade\View;

class About extends BaseIndex
{
    public function index()
    {
        $aboutContent = Config::getConfig('about_content', '');
        View::assign('about_content', $aboutContent);
        View::assign('page_title', '关于我们');
        return View::fetch();
    }
}
