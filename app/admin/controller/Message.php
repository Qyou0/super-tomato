<?php

namespace app\admin\controller;

use app\common\model\Message as MessageModel;
use think\facade\View;

/**
 * 留言管理控制器
 * 实现留言的查看、标记已读、回复、删除功能
 * 留言状态：0未读 → 1已读 → 2已回复
 */
class Message extends BaseAdmin
{
    /**
     * 留言列表
     * AJAX请求：返回分页数据，支持按status筛选
     * 普通请求：渲染列表页
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            $page = $this->request->param('page', 1);
            $limit = $this->request->param('limit', 10);
            $status = $this->request->param('status', -1);
            $query = MessageModel::order('create_time', 'desc');
            // -1表示全部，0/1/2分别对应未读/已读/已回复
            if ($status >= 0) {
                $query = $query->where('status', $status);
            }
            $list = $query->paginate($limit);
            return json(['code' => 0, 'msg' => '', 'data' => $list->items(), 'count' => $list->total()]);
        }
        return View::fetch();
    }

    /**
     * 回复留言
     * GET请求：显示留言详情+回复表单
     * POST请求：保存回复内容，状态改为"已回复"
     */
    public function reply()
    {
        $id = $this->request->param('id', 0);
        $info = MessageModel::find($id);
        if (!$info) {
            return $this->error('数据不存在');
        }
        if ($this->request->isPost()) {
            $reply = $this->request->post('reply', '');
            if (empty($reply)) {
                return $this->error('回复内容不能为空');
            }
            $info->reply = $reply;
            // 使用模型中定义的状态常量，避免硬编码数字
            $info->status = MessageModel::STATUS_REPLIED;
            if ($info->save()) {
                return $this->success('回复成功', '/admin/message');
            }
            return $this->error('回复失败');
        }
        View::assign('info', $info);
        return View::fetch();
    }

    /**
     * 标记为已读
     * 只有未读状态(0)的留言才能标记已读
     */
    public function read()
    {
        $id = $this->request->param('id', 0);
        $info = MessageModel::find($id);
        if ($info && $info->status == MessageModel::STATUS_UNREAD) {
            $info->status = MessageModel::STATUS_READ;
            $info->save();
        }
        return $this->success('操作成功');
    }

    /**
     * 删除留言
     */
    public function del()
    {
        $id = $this->request->param('id', 0);
        $message = MessageModel::find($id);
        if ($message && $message->delete()) {
            return $this->success('删除成功');
        }
        return $this->error('删除失败');
    }
}
