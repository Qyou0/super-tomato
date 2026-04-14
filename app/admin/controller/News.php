<?php

namespace app\admin\controller;

use app\common\model\News as NewsModel;
use app\common\model\NewsCategory;
use think\facade\View;

/**
 * 新闻管理控制器
 * 包含新闻的增删改查 + 新闻分类的增删改查
 * 新闻列表支持按分类筛选，使用layui table分页
 */
class News extends BaseAdmin
{
    /**
     * 新闻列表
     * AJAX请求：返回分页数据，支持按category_id筛选
     * 普通请求：渲染列表页，传递分类下拉数据
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            $page = $this->request->param('page', 1);
            $limit = $this->request->param('limit', 10);
            $categoryId = $this->request->param('category_id', 0);
            // with(['category'])预加载关联，避免N+1查询问题
            $query = NewsModel::with(['category']);
            if ($categoryId > 0) {
                $query = $query->where('category_id', $categoryId);
            }
            $list = $query->order('create_time', 'desc')->paginate($limit);
            return json(['code' => 0, 'msg' => '', 'data' => $list->items(), 'count' => $list->total()]);
        }
        // 获取所有启用的分类，用于页面上的分类筛选下拉框
        $categories = NewsCategory::getAll();
        View::assign('categories', $categories);
        return View::fetch();
    }

    /**
     * 添加新闻
     * 字段：分类、标题、封面图、摘要、内容(富文本)、作者、排序、状态、置顶
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $data = $this->request->only(['category_id', 'title', 'cover', 'description', 'content', 'author', 'sort', 'status', 'is_top']);
            if (empty($data['title'])) {
                return $this->error('标题不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            $data['is_top'] = isset($data['is_top']) ? 1 : 0;
            if (NewsModel::create($data)) {
                return $this->success('添加成功', '/admin/news');
            }
            return $this->error('添加失败');
        }
        $categories = NewsCategory::getAll();
        View::assign('categories', $categories);
        return View::fetch();
    }

    /**
     * 编辑新闻
     */
    public function edit()
    {
        $id = $this->request->param('id', 0);
        $info = NewsModel::find($id);
        if (!$info) {
            return $this->error('数据不存在');
        }
        if ($this->request->isPost()) {
            $data = $this->request->only(['category_id', 'title', 'cover', 'description', 'content', 'author', 'sort', 'status', 'is_top']);
            if (empty($data['title'])) {
                return $this->error('标题不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            $data['is_top'] = isset($data['is_top']) ? 1 : 0;
            if ($info->save($data)) {
                return $this->success('修改成功', '/admin/news');
            }
            return $this->error('修改失败');
        }
        $categories = NewsCategory::getAll();
        View::assign('info', $info);
        View::assign('categories', $categories);
        return View::fetch();
    }

    /**
     * 删除新闻（软删除）
     */
    public function del()
    {
        $id = $this->request->param('id', 0);
        $news = NewsModel::find($id);
        if ($news && $news->delete()) {
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }

    // ==================== 新闻分类管理 ====================

    /**
     * 新闻分类列表
     */
    public function category()
    {
        if ($this->request->isAjax()) {
            $list = NewsCategory::order('sort', 'asc')->select();
            return json(['code' => 0, 'msg' => '', 'data' => $list, 'count' => count($list)]);
        }
        return View::fetch('category');
    }

    /**
     * 添加新闻分类
     */
    public function categoryAdd()
    {
        if ($this->request->isPost()) {
            $data = $this->request->only(['name', 'sort', 'status']);
            if (empty($data['name'])) {
                return $this->error('分类名称不能为空');
            }
            $data['status'] = isset($data['status']) ? 1 : 0;
            if (NewsCategory::create($data)) {
                return $this->success('添加成功', '/admin/news/category');
            }
            return $this->error('添加失败');
        }
        return View::fetch('category_add');
    }

    /**
     * 编辑新闻分类
     */
    public function categoryEdit()
    {
        $id = $this->request->param('id', 0);
        $info = NewsCategory::find($id);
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
                return $this->success('修改成功', '/admin/news/category');
            }
            return $this->error('修改失败');
        }
        View::assign('info', $info);
        return View::fetch('category_edit');
    }

    /**
     * 删除新闻分类
     * 安全检查：如果分类下有新闻则不允许删除
     */
    public function categoryDel()
    {
        $id = $this->request->param('id', 0);
        $category = NewsCategory::find($id);
        if ($category) {
            // 通过模型关联查询该分类下的新闻数量
            if ($category->news()->count() > 0) {
                return $this->error('该分类下有新闻，无法删除');
            }
            $category->delete();
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }
}
