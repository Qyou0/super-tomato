<?php

namespace app\index\controller;

use app\common\model\Message;
use think\facade\View;

class MessageC extends BaseIndex
{
    public function index()
    {
        View::assign('page_title', '留言板');
        return View::fetch();
    }

    public function submit()
    {
        $data = $this->request->only(['name', 'phone', 'email', 'title', 'content']);
        if (empty($data['name']) || empty($data['content'])) {
            return $this->error('姓名和留言内容不能为空');
        }
        if (empty($data['phone']) && empty($data['email'])) {
            return $this->error('请填写电话或邮箱');
        }
        if (Message::create($data)) {
            return $this->success('留言成功，我们会尽快回复您！');
        }
        return $this->error('留言失败，请稍后再试');
    }
}
