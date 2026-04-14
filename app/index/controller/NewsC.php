<?php

namespace app\index\controller;

use app\common\model\News;
use app\common\model\NewsCategory;
use think\facade\View;

class NewsC extends BaseIndex
{
    public function index()
    {
        $categoryId = $this->request->param('category_id', 0);
        $categories = NewsCategory::getAll();
        $list = News::getList($categoryId, 8);

        View::assign('categories', $categories);
        View::assign('list', $list);
        View::assign('category_id', $categoryId);
        View::assign('page_title', '新闻资讯');
        return View::fetch();
    }

    public function detail()
    {
        $id = $this->request->param('id', 0);
        $info = News::with(['category'])->find($id);
        if (!$info) {
            abort(404, '新闻不存在');
        }
        $info->views += 1;
        $info->save();

        $prev = News::where('id', '<', $id)->where('status', 1)->order('id', 'desc')->find();
        $next = News::where('id', '>', $id)->where('status', 1)->order('id', 'asc')->find();

        View::assign('info', $info);
        View::assign('prev', $prev);
        View::assign('next', $next);
        View::assign('page_title', $info->title);
        return View::fetch();
    }
}
