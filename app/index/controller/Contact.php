<?php

namespace app\index\controller;

use think\facade\View;

class Contact extends BaseIndex
{
    public function index()
    {
        View::assign('page_title', '联系我们');
        return View::fetch();
    }
}
