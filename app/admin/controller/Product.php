<?php

namespace app\admin\controller;

use app\common\model\Product as ProductModel;
use app\common\model\ProductCategory;
use think\facade\View;

/**
 * 产品管理控制器
 * 包含产品的增删改查 + 产品分类的增删改查
 * 产品列表支持按分类筛选，价格字段转浮点，images字段支持JSON存储
 */
class Product extends BaseAdmin
{
    /**
     * 产品列表
     * AJAX请求：返回分页数据，支持按category_id筛选
     * 普通请求：渲染列表页，传递分类下拉数据
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            $page = $this->request->param('page', 1);
            $limit = $this->request->param('limit', 10);
            $categoryId = $this->request->param('category_id', 0);
            $query = ProductModel::with(['category']);
            if ($categoryId > 0) {
                $query = $query->where('category_id', $categoryId);
            }
            $list = $query->order('create_time', 'desc')->paginate($limit);
            return json(['code' => 0, 'msg' => '', 'data' => $list->items(), 'count' => $list->total()]);
        }
        $categories = ProductCategory::getAll();
        View::assign('categories', $categories);
        return View::fetch();
    }

    /**
     * 添加产品
     * 字段：分类、名称、封面图、简介、详细介绍(富文本)、价格、排序、状态、热门
     * images字段：前端传逗号分隔的URL字符串，后端转JSON数组存储
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $data = $this->request->only(['category_id', 'title', 'cover', 'images', 'description', 'content', 'price', 'sort', 'status', 'is_hot']);
            if (empty($data['title'])) {
                return $this->error('产品名称不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            $data['is_hot'] = isset($data['is_hot']) ? 1 : 0;
            $data['price'] = floatval($data['price'] ?? 0);
            // 将逗号分隔的图片URL转为JSON数组存入数据库
            if (!empty($data['images']) && is_string($data['images'])) {
                $data['images'] = json_encode(explode(',', $data['images']));
            }
            if (ProductModel::create($data)) {
                return $this->success('添加成功', '/admin/product');
            }
            return $this->error('添加失败');
        }
        $categories = ProductCategory::getAll();
        View::assign('categories', $categories);
        return View::fetch();
    }

    /**
     * 编辑产品
     */
    public function edit()
    {
        $id = $this->request->param('id', 0);
        $info = ProductModel::find($id);
        if (!$info) {
            return $this->error('数据不存在');
        }
        if ($this->request->isPost()) {
            $data = $this->request->only(['category_id', 'title', 'cover', 'images', 'description', 'content', 'price', 'sort', 'status', 'is_hot']);
            if (empty($data['title'])) {
                return $this->error('产品名称不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            $data['is_hot'] = isset($data['is_hot']) ? 1 : 0;
            $data['price'] = floatval($data['price'] ?? 0);
            if (!empty($data['images']) && is_string($data['images'])) {
                $data['images'] = json_encode(explode(',', $data['images']));
            }
            if ($info->save($data)) {
                return $this->success('修改成功', '/admin/product');
            }
            return $this->error('修改失败');
        }
        $categories = ProductCategory::getAll();
        View::assign('info', $info);
        View::assign('categories', $categories);
        return View::fetch();
    }

    /**
     * 删除产品（软删除）
     */
    public function del()
    {
        $id = $this->request->param('id', 0);
        $product = ProductModel::find($id);
        if ($product && $product->delete()) {
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }

    // ==================== 产品分类管理 ====================

    /**
     * 产品分类列表
     */
    public function category()
    {
        if ($this->request->isAjax()) {
            $list = ProductCategory::order('sort', 'asc')->select();
            return json(['code' => 0, 'msg' => '', 'data' => $list, 'count' => count($list)]);
        }
        return View::fetch('category');
    }

    /**
     * 添加产品分类
     */
    public function categoryAdd()
    {
        if ($this->request->isPost()) {
            $data = $this->request->only(['name', 'sort', 'status']);
            if (empty($data['name'])) {
                return $this->error('分类名称不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            if (ProductCategory::create($data)) {
                return $this->success('添加成功', '/admin/product/category');
            }
            return $this->error('添加失败');
        }
        return View::fetch('category_add');
    }

    /**
     * 编辑产品分类
     */
    public function categoryEdit()
    {
        $id = $this->request->param('id', 0);
        $info = ProductCategory::find($id);
        if (!$info) {
            return $this->error('数据不存在');
        }
        if ($this->request->isPost()) {
            $data = $this->request->only(['name', 'sort', 'status']);
            if (empty($data['name'])) {
                return $this->error('分类名称不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            if ($info->save($data)) {
                return $this->success('修改成功', '/admin/product/category');
            }
            return $this->error('修改失败');
        }
        View::assign('info', $info);
        return View::fetch('category_edit');
    }

    /**
     * 删除产品分类
     * 安全检查：如果分类下有产品则不允许删除
     */
    public function categoryDel()
    {
        $id = $this->request->param('id', 0);
        $category = ProductCategory::find($id);
        if ($category) {
            if ($category->products()->count() > 0) {
                return $this->error('该分类下有产品，无法删除');
            }
            $category->delete();
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }
}
