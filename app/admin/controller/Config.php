<?php

namespace app\admin\controller;

use app\common\model\Config as ConfigModel;
use think\facade\View;

/**
 * 网站配置控制器
 * 管理网站的基本设置（站点名称、关键词、描述等）
 * 配置项按分组存储：basic(基本设置)、contact(联系方式)、about(关于我们)
 * GET请求：显示配置表单
 * POST请求：批量保存配置项
 */
class Config extends BaseAdmin
{
    /**
     * 配置页面/保存配置
     * GET：从数据库读取所有配置项，按group分组后传给视图
     * POST：遍历提交的数据，逐项调用setConfig更新
     */
    public function index()
    {
        if ($this->request->isPost()) {
            $data = $this->request->post();
            // 移除CSRF令牌字段（如果有的话）
            unset($data['_token']);
            // 遍历每个配置项，按name查找并更新value
            foreach ($data as $name => $value) {
                ConfigModel::setConfig($name, $value);
            }
            return $this->success('保存成功');
        }
        // 获取所有配置项并按group分组：['basic'=>[...], 'contact'=>[...], 'about'=>[...]]
        $groups = ConfigModel::getAllGrouped();
        View::assign('groups', $groups);
        return View::fetch();
    }
}
