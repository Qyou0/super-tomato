-- ============================================
-- 企业官网 + 后台管理系统 数据库
-- 数据库名：youshop
-- ============================================

CREATE DATABASE IF NOT EXISTS `youshop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `youshop`;

-- 管理员表
DROP TABLE IF EXISTS `ys_admin`;
CREATE TABLE `ys_admin` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL DEFAULT '' COMMENT '用户名',
  `password` varchar(255) NOT NULL DEFAULT '' COMMENT '密码',
  `nickname` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
  `avatar` varchar(255) NOT NULL DEFAULT '' COMMENT '头像',
  `email` varchar(100) NOT NULL DEFAULT '' COMMENT '邮箱',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `last_login_time` int unsigned NOT NULL DEFAULT 0 COMMENT '最后登录时间',
  `last_login_ip` varchar(50) NOT NULL DEFAULT '' COMMENT '最后登录IP',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  `delete_time` int unsigned NOT NULL DEFAULT 0 COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';

-- 管理员分组（角色）表
DROP TABLE IF EXISTS `ys_admin_group`;
CREATE TABLE `ys_admin_group` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(50) NOT NULL DEFAULT '' COMMENT '分组名称',
  `rules` text COMMENT '权限规则ID',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员分组表';

-- 管理员分组关联表
DROP TABLE IF EXISTS `ys_admin_group_access`;
CREATE TABLE `ys_admin_group_access` (
  `uid` int unsigned NOT NULL DEFAULT 0 COMMENT '管理员ID',
  `group_id` int unsigned NOT NULL DEFAULT 0 COMMENT '分组ID',
  UNIQUE KEY `uid_group_id` (`uid`,`group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员分组关联表';

-- 权限规则表
DROP TABLE IF EXISTS `ys_admin_rule`;
CREATE TABLE `ys_admin_rule` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `pid` int unsigned NOT NULL DEFAULT 0 COMMENT '父级ID',
  `title` varchar(50) NOT NULL DEFAULT '' COMMENT '规则名称',
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '规则标识(控制器/方法)',
  `icon` varchar(50) NOT NULL DEFAULT '' COMMENT '图标',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `is_menu` tinyint NOT NULL DEFAULT 1 COMMENT '是否菜单 1是 0否',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='权限规则表';

-- 轮播图表
DROP TABLE IF EXISTS `ys_banner`;
CREATE TABLE `ys_banner` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '标题',
  `image` varchar(255) NOT NULL DEFAULT '' COMMENT '图片地址',
  `url` varchar(255) NOT NULL DEFAULT '' COMMENT '跳转链接',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1显示 0隐藏',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  `delete_time` int unsigned NOT NULL DEFAULT 0 COMMENT '删除时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='轮播图表';

-- 新闻分类表
DROP TABLE IF EXISTS `ys_news_category`;
CREATE TABLE `ys_news_category` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '分类名称',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='新闻分类表';

-- 新闻表
DROP TABLE IF EXISTS `ys_news`;
CREATE TABLE `ys_news` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL DEFAULT 0 COMMENT '分类ID',
  `title` varchar(200) NOT NULL DEFAULT '' COMMENT '标题',
  `cover` varchar(255) NOT NULL DEFAULT '' COMMENT '封面图',
  `description` varchar(500) NOT NULL DEFAULT '' COMMENT '摘要',
  `content` longtext COMMENT '内容',
  `author` varchar(50) NOT NULL DEFAULT '' COMMENT '作者',
  `views` int unsigned NOT NULL DEFAULT 0 COMMENT '浏览量',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1显示 0隐藏',
  `is_top` tinyint NOT NULL DEFAULT 0 COMMENT '是否置顶 1是 0否',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  `delete_time` int unsigned NOT NULL DEFAULT 0 COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='新闻表';

-- 产品分类表
DROP TABLE IF EXISTS `ys_product_category`;
CREATE TABLE `ys_product_category` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '分类名称',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='产品分类表';

-- 产品表
DROP TABLE IF EXISTS `ys_product`;
CREATE TABLE `ys_product` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL DEFAULT 0 COMMENT '分类ID',
  `title` varchar(200) NOT NULL DEFAULT '' COMMENT '产品名称',
  `cover` varchar(255) NOT NULL DEFAULT '' COMMENT '封面图',
  `images` text COMMENT '产品图集(JSON)',
  `description` varchar(500) NOT NULL DEFAULT '' COMMENT '简介',
  `content` longtext COMMENT '详细介绍',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '价格',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1显示 0隐藏',
  `is_hot` tinyint NOT NULL DEFAULT 0 COMMENT '是否热门 1是 0否',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  `delete_time` int unsigned NOT NULL DEFAULT 0 COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='产品表';

-- 留言表
DROP TABLE IF EXISTS `ys_message`;
CREATE TABLE `ys_message` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '姓名',
  `phone` varchar(20) NOT NULL DEFAULT '' COMMENT '电话',
  `email` varchar(100) NOT NULL DEFAULT '' COMMENT '邮箱',
  `title` varchar(200) NOT NULL DEFAULT '' COMMENT '主题',
  `content` text COMMENT '留言内容',
  `reply` text COMMENT '回复内容',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '状态 0未读 1已读 2已回复',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='留言表';

-- 网站配置表
DROP TABLE IF EXISTS `ys_config`;
CREATE TABLE `ys_config` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(30) NOT NULL DEFAULT 'basic' COMMENT '配置分组',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '配置名称',
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '配置标题',
  `value` text COMMENT '配置值',
  `type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '类型:text,textarea,image,number',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `create_time` int unsigned NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int unsigned NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='网站配置表';

-- ============================================
-- 初始数据
-- ============================================

-- 默认管理员 (密码: admin123, md5加密)
INSERT INTO `ys_admin` (`id`, `username`, `password`, `nickname`, `status`, `create_time`, `update_time`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', '超级管理员', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 默认管理员分组
INSERT INTO `ys_admin_group` (`id`, `title`, `rules`, `status`, `create_time`, `update_time`) VALUES
(1, '超级管理员', '*', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 管理员分组关联
INSERT INTO `ys_admin_group_access` (`uid`, `group_id`) VALUES (1, 1);

-- 权限规则初始数据
INSERT INTO `ys_admin_rule` (`id`, `pid`, `title`, `name`, `icon`, `sort`, `status`, `is_menu`, `create_time`, `update_time`) VALUES
(1, 0, '后台首页', 'admin/index/index', 'layui-icon-home', 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, 0, '轮播图管理', 'admin/banner', 'layui-icon-picture', 1, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3, 2, '轮播图列表', 'admin/banner/index', '', 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(4, 2, '添加轮播图', 'admin/banner/add', '', 1, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(5, 2, '编辑轮播图', 'admin/banner/edit', '', 2, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(6, 2, '删除轮播图', 'admin/banner/del', '', 3, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(10, 0, '新闻管理', 'admin/news', 'layui-icon-read', 2, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(11, 10, '新闻分类', 'admin/news.category', '', 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(12, 10, '新闻列表', 'admin/news/index', '', 1, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(13, 10, '添加新闻', 'admin/news/add', '', 2, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(14, 10, '编辑新闻', 'admin/news/edit', '', 3, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(15, 10, '删除新闻', 'admin/news/del', '', 4, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(20, 0, '产品管理', 'admin/product', 'layui-icon-component', 3, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(21, 20, '产品分类', 'admin/product.category', '', 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(22, 20, '产品列表', 'admin/product/index', '', 1, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(23, 20, '添加产品', 'admin/product/add', '', 2, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(24, 20, '编辑产品', 'admin/product/edit', '', 3, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(25, 20, '删除产品', 'admin/product/del', '', 4, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(30, 0, '留言管理', 'admin/message', 'layui-icon-dialogue', 4, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(31, 30, '留言列表', 'admin/message/index', '', 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(32, 30, '回复留言', 'admin/message/reply', '', 1, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(33, 30, '删除留言', 'admin/message/del', '', 2, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(40, 0, '系统管理', 'admin/system', 'layui-icon-set', 5, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(41, 40, '管理员管理', 'admin/admin', '', 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(42, 40, '角色组管理', 'admin/group', '', 1, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(43, 40, '权限管理', 'admin/rule', '', 2, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(44, 40, '基本信息', 'admin/config', '', 3, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 网站配置初始数据
INSERT INTO `ys_config` (`group`, `name`, `title`, `value`, `type`, `sort`, `create_time`, `update_time`) VALUES
('basic', 'site_name', '网站名称', '优购科技', 'text', 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('basic', 'site_logo', '网站Logo', '', 'image', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('basic', 'site_keywords', '网站关键词', '企业官网,科技公司,产品中心', 'text', 2, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('basic', 'site_description', '网站描述', '优购科技-专业的科技解决方案提供商', 'textarea', 3, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('basic', 'site_icp', '备案号', '', 'text', 4, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('basic', 'site_copyright', '版权信息', 'Copyright © 2026 优购科技 All Rights Reserved', 'text', 5, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('contact', 'company_name', '公司名称', '优购科技有限公司', 'text', 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('contact', 'company_address', '公司地址', '北京市朝阳区科技大厦18层', 'text', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('contact', 'company_phone', '联系电话', '400-888-8888', 'text', 2, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('contact', 'company_email', '联系邮箱', 'contact@youshop.com', 'text', 3, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('contact', 'company_fax', '传真号码', '010-88888888', 'text', 4, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('contact', 'company_qq', 'QQ号码', '88888888', 'text', 5, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('contact', 'company_wechat', '微信号', 'youshop_wechat', 'text', 6, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('about', 'about_content', '关于我们', '<p>优购科技有限公司成立于2010年，是一家专注于互联网技术研发与服务的国家高新技术企业。公司秉承"创新驱动发展，科技服务社会"的理念，致力于为客户提供全方位的数字化解决方案。</p><p>公司拥有一支经验丰富、技术精湛的研发团队，在云计算、大数据、人工智能等领域具有深厚的技术积累。经过多年发展，已服务超过1000家企业客户，覆盖金融、教育、医疗、制造等多个行业。</p>', 'textarea', 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 新闻分类初始数据
INSERT INTO `ys_news_category` (`name`, `sort`, `status`, `create_time`, `update_time`) VALUES
('公司动态', 0, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('行业资讯', 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('技术分享', 2, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 产品分类初始数据
INSERT INTO `ys_product_category` (`name`, `sort`, `status`, `create_time`, `update_time`) VALUES
('智能硬件', 0, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('软件系统', 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('解决方案', 2, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 示例新闻
INSERT INTO `ys_news` (`category_id`, `title`, `cover`, `description`, `content`, `author`, `views`, `sort`, `status`, `is_top`, `create_time`, `update_time`) VALUES
(1, '优购科技荣获2025年度最佳创新企业奖', '', '近日，优购科技在2025年度科技创新大会上荣获最佳创新企业奖，这是对公司多年来持续创新的肯定。', '<p>近日，优购科技在2025年度科技创新大会上荣获最佳创新企业奖，这是对公司多年来持续创新的肯定。</p><p>公司CEO表示，将继续加大研发投入，推动技术创新，为客户提供更优质的产品和服务。</p>', '管理员', 128, 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, '2026年数字化转型趋势分析', '', '随着人工智能和云计算的快速发展，2026年企业数字化转型将呈现新的趋势。', '<p>随着人工智能和云计算的快速发展，2026年企业数字化转型将呈现新的趋势。</p><p>业内专家指出，企业需要积极拥抱新技术，加快数字化转型步伐，才能在激烈的市场竞争中保持优势。</p>', '管理员', 86, 0, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3, 'ThinkPHP 8 开发最佳实践', '', '本文总结了ThinkPHP 8框架开发中的最佳实践，帮助开发者提高开发效率。', '<p>ThinkPHP 8是目前最流行的PHP框架之一，本文总结了在实际项目开发中的最佳实践。</p><p>包括路由设计、数据库操作、中间件使用等方面的经验分享。</p>', '管理员', 256, 0, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 示例产品
INSERT INTO `ys_product` (`category_id`, `title`, `cover`, `description`, `content`, `price`, `sort`, `status`, `is_hot`, `create_time`, `update_time`) VALUES
(1, '智能网关 Pro', '', '新一代智能网关设备，支持多种协议接入，性能强劲。', '<p>新一代智能网关设备，支持MQTT、CoAP、HTTP等多种协议接入。</p><p>采用高性能处理器，支持并发连接数超过10000，适用于大规模物联网部署。</p>', 2999.00, 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, '企业管理系统 V3.0', '', '一站式企业管理解决方案，涵盖人事、财务、项目等核心模块。', '<p>一站式企业管理解决方案，涵盖人事、财务、项目等核心模块。</p><p>支持多租户架构，灵活的权限管理，丰富的数据报表，助力企业高效运营。</p>', 59999.00, 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3, '智慧园区解决方案', '', '基于物联网和AI技术的智慧园区整体解决方案。', '<p>基于物联网和AI技术的智慧园区整体解决方案。</p><p>包含智能安防、能源管理、环境监测、停车管理等子系统，实现园区智能化管理。</p>', 0.00, 0, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());
