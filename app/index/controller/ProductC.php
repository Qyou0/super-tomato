<?php

namespace app\index\controller;

use app\common\model\Product;
use app\common\model\ProductCategory;
use think\facade\View;

class ProductC extends BaseIndex
{
    public function index()
    {
        $categoryId = $this->request->param('category_id', 0);
        $categories = ProductCategory::getAll();
        $list = Product::getList($categoryId, 9);

        View::assign('categories', $categories);
        View::assign('list', $list);
        View::assign('category_id', $categoryId);
        View::assign('page_title', '产品中心');
        return View::fetch();
    }

    public function detail()
    {
        $id = $this->request->param('id', 0);
        $info = Product::with(['category'])->find($id);
        if (!$info) {
            abort(404, '产品不存在');
        }

        $related = Product::where('category_id', $info->category_id)
            ->where('id', '<>', $id)
            ->where('status', 1)
            ->limit(4)
            ->select();

        View::assign('info', $info);
        View::assign('related', $related);
        View::assign('page_title', $info->title);
        return View::fetch();
    }
}
