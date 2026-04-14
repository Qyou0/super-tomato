<?php

namespace app\admin\controller;

use app\common\model\AdminRule;
use app\common\model\Config as ConfigModel;
use app\common\model\Message as MessageModel;
use app\common\model\News as NewsModel;
use app\common\model\Product as ProductModel;
use think\facade\View;

/**
 * 后台首页控制器
 * 负责渲染后台框架页面（侧边栏+iframe）和欢迎页（统计数据）
 */
class Index extends BaseAdmin
{
    /**
     * 后台框架页
     * 加载权限菜单树，渲染左侧导航栏+顶部栏+iframe主体区
     */
    public function index()
    {
        // 从数据库获取当前用户可见的菜单（只取status=1且is_menu=1的规则）
        $menus = AdminRule::getMenus();
        View::assign('menus', $menus);
        return View::fetch();
    }

    /**
     * 欢迎页（在iframe中显示）
     * 统计新闻数、产品数、留言数、未读留言数等
     */
    public function welcome()
    {
        $newsCount    = NewsModel::count();                                    // 新闻总数
        $productCount = ProductModel::count();                                 // 产品总数
        $messageCount = MessageModel::count();                                 // 留言总数
        $unreadCount  = MessageModel::where('status', 0)->count();             // 未读留言数
        $siteName     = ConfigModel::getConfig('site_name', '企业官网');        // 网站名称

        View::assign([
            'news_count'    => $newsCount,
            'product_count' => $productCount,
            'message_count' => $messageCount,
            'unread_count'  => $unreadCount,
            'site_name'     => $siteName,
        ]);
        return View::fetch();
    }
}
