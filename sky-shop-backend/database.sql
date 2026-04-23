-- ============================================
-- skyshop 电商商城 - 数据库初始化脚本
-- 包含建表语句和测试数据
-- ============================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ========== 建表语句 ==========

CREATE TABLE IF NOT EXISTS `sp_user` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL DEFAULT '' COMMENT '用户名',
  `password` varchar(255) NOT NULL DEFAULT '' COMMENT '密码',
  `nickname` varchar(50) DEFAULT '' COMMENT '昵称',
  `avatar` varchar(255) DEFAULT '' COMMENT '头像',
  `phone` varchar(20) DEFAULT '' COMMENT '手机号',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '1正常 0禁用',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户表';

CREATE TABLE IF NOT EXISTS `sp_admin` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL DEFAULT '' COMMENT '用户名',
  `password` varchar(255) NOT NULL DEFAULT '' COMMENT '密码',
  `nickname` varchar(50) DEFAULT '' COMMENT '昵称',
  `last_login_time` int unsigned DEFAULT NULL COMMENT '最后登录时间',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '1正常 0禁用',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';

CREATE TABLE IF NOT EXISTS `sp_category` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned NOT NULL DEFAULT 0 COMMENT '父分类ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '分类名',
  `icon` varchar(255) DEFAULT '' COMMENT '图标',
  `emoji` varchar(10) DEFAULT '' COMMENT 'emoji图标',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '1显示 0隐藏',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='商品分类';

CREATE TABLE IF NOT EXISTS `sp_goods` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL DEFAULT 0 COMMENT '分类ID',
  `name` varchar(200) NOT NULL DEFAULT '' COMMENT '商品名',
  `description` varchar(500) DEFAULT '' COMMENT '简介',
  `image` varchar(255) DEFAULT '' COMMENT '主图',
  `images` text COMMENT '图片集JSON',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '售价',
  `original_price` decimal(10,2) DEFAULT 0.00 COMMENT '原价',
  `stock` int NOT NULL DEFAULT 0 COMMENT '总库存',
  `sales` int NOT NULL DEFAULT 0 COMMENT '销量',
  `content` longtext COMMENT '详情富文本',
  `is_hot` tinyint NOT NULL DEFAULT 0 COMMENT '1爆款 0否',
  `is_recommend` tinyint NOT NULL DEFAULT 0 COMMENT '1推荐 0否',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '1上架 0下架',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='商品表';

CREATE TABLE IF NOT EXISTS `sp_goods_spec` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `goods_id` int unsigned NOT NULL DEFAULT 0 COMMENT '商品ID',
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '规格名',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '价格',
  `stock` int NOT NULL DEFAULT 0 COMMENT '库存',
  `sku` varchar(100) DEFAULT '' COMMENT 'SKU编码',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_goods` (`goods_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='商品规格';

CREATE TABLE IF NOT EXISTS `sp_goods_comment` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `goods_id` int unsigned NOT NULL DEFAULT 0 COMMENT '商品ID',
  `user_id` int unsigned NOT NULL DEFAULT 0 COMMENT '用户ID',
  `nickname` varchar(50) DEFAULT '' COMMENT '昵称',
  `avatar` varchar(255) DEFAULT '' COMMENT '头像',
  `rating` tinyint NOT NULL DEFAULT 5 COMMENT '评分1-5',
  `content` text COMMENT '评价内容',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_goods` (`goods_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='商品评价';

CREATE TABLE IF NOT EXISTS `sp_cart` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT 0 COMMENT '用户ID',
  `goods_id` int unsigned NOT NULL DEFAULT 0 COMMENT '商品ID',
  `spec_id` int unsigned NOT NULL DEFAULT 0 COMMENT '规格ID',
  `quantity` int NOT NULL DEFAULT 1 COMMENT '数量',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='购物车';

CREATE TABLE IF NOT EXISTS `sp_order` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_no` varchar(32) NOT NULL DEFAULT '' COMMENT '订单号',
  `user_id` int unsigned NOT NULL DEFAULT 0 COMMENT '用户ID',
  `address_id` int unsigned NOT NULL DEFAULT 0 COMMENT '地址ID',
  `address_snapshot` json COMMENT '地址快照',
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '订单总额',
  `goods_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '商品金额',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '优惠金额',
  `coupon_id` int unsigned DEFAULT 0 COMMENT '优惠券ID',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '0待付款 1待发货 2待收货 3已完成 4已取消 5退款中 6已退款',
  `remark` varchar(500) DEFAULT '' COMMENT '备注',
  `pay_time` int unsigned DEFAULT NULL COMMENT '支付时间',
  `ship_time` int unsigned DEFAULT NULL COMMENT '发货时间',
  `finish_time` int unsigned DEFAULT NULL COMMENT '完成时间',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order_no` (`order_no`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='订单';

CREATE TABLE IF NOT EXISTS `sp_order_item` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL DEFAULT 0 COMMENT '订单ID',
  `goods_id` int unsigned NOT NULL DEFAULT 0 COMMENT '商品ID',
  `spec_id` int unsigned NOT NULL DEFAULT 0 COMMENT '规格ID',
  `goods_name` varchar(200) DEFAULT '' COMMENT '商品名快照',
  `goods_image` varchar(255) DEFAULT '' COMMENT '商品图快照',
  `spec_name` varchar(100) DEFAULT '' COMMENT '规格名快照',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '单价快照',
  `quantity` int NOT NULL DEFAULT 1 COMMENT '数量',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='订单商品';

CREATE TABLE IF NOT EXISTS `sp_address` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT 0 COMMENT '用户ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '收货人',
  `phone` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
  `province` varchar(50) DEFAULT '' COMMENT '省',
  `city` varchar(50) DEFAULT '' COMMENT '市',
  `district` varchar(50) DEFAULT '' COMMENT '区',
  `detail` varchar(200) DEFAULT '' COMMENT '详细地址',
  `is_default` tinyint NOT NULL DEFAULT 0 COMMENT '1默认 0否',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='收货地址';

CREATE TABLE IF NOT EXISTS `sp_favorite` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT 0 COMMENT '用户ID',
  `goods_id` int unsigned NOT NULL DEFAULT 0 COMMENT '商品ID',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_goods` (`user_id`, `goods_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='收藏';

CREATE TABLE IF NOT EXISTS `sp_coupon` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '优惠券名',
  `type` varchar(20) NOT NULL DEFAULT 'fixed' COMMENT 'fixed满减 percent折扣',
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '金额',
  `discount` int NOT NULL DEFAULT 0 COMMENT '折扣百分比',
  `min_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT '最低消费',
  `total` int NOT NULL DEFAULT 0 COMMENT '发放总量',
  `received` int NOT NULL DEFAULT 0 COMMENT '已领取',
  `start_time` int unsigned DEFAULT NULL COMMENT '开始时间',
  `end_time` int unsigned DEFAULT NULL COMMENT '结束时间',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '1启用 0禁用',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='优惠券';

CREATE TABLE IF NOT EXISTS `sp_user_coupon` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT 0 COMMENT '用户ID',
  `coupon_id` int unsigned NOT NULL DEFAULT 0 COMMENT '优惠券ID',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '0未使用 1已使用 2已过期',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户优惠券';

CREATE TABLE IF NOT EXISTS `sp_banner` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL DEFAULT '' COMMENT '图片',
  `title` varchar(100) DEFAULT '' COMMENT '标题',
  `goods_id` int unsigned DEFAULT 0 COMMENT '关联商品',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '1显示 0隐藏',
  `create_time` int unsigned DEFAULT NULL,
  `update_time` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='轮播图';

-- ========== 测试数据 ==========

-- 管理员 (密码: admin123)
INSERT INTO `sp_admin` (`id`, `username`, `password`, `nickname`, `status`, `create_time`, `update_time`) VALUES
(1, 'admin', '$2y$10$T8Fxowh66.Vr0ssVqwO9WujObdSfXY8H8sNbgvaVWp8ur/mljJCba', '超级管理员', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 用户 (密码与用户名相同)
INSERT INTO `sp_user` (`id`, `username`, `password`, `nickname`, `status`, `create_time`, `update_time`) VALUES
(1, 'admin', '$2y$10$xbLU9Boru.sPbYtr0BrlEeB9y.lwMnLKhaO5vda4wO.iXJd3AhTba', '管理员', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, 'you', '$2y$10$vWc5o4wwZgus3a9oazw2leQKkkjdGF59AgJA3KByQVzIzyNKx7S4m', 'niko', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 分类 (10个顶级 + 5个子级)
INSERT INTO `sp_category` (`id`, `parent_id`, `name`, `emoji`, `sort`, `status`, `create_time`, `update_time`) VALUES
(1,  0, '手机数码', '📱', 0, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2,  0, '电脑办公', '💻', 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3,  0, '家用电器', '🏠', 2, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(4,  0, '服饰鞋包', '👗', 3, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(5,  0, '食品生鲜', '🍎', 4, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(6,  0, '美妆护肤', '💄', 5, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(7,  0, '运动户外', '⚽', 6, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(8,  0, '图书文具', '📚', 7, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(9,  0, '家居家装', '🛋️', 8, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(10, 0, '母婴玩具', '🧸', 9, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(11, 1, '手机',   '📱', 0,  1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(12, 1, '平板',   '📱', 1,  1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(13, 2, '笔记本', '💻', 0,  1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(14, 2, '台式机', '🖥️', 1,  1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(15, 3, '空调',   '❄️', 0,  1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 商品 (10件)
INSERT INTO `sp_goods` (`id`, `category_id`, `name`, `description`, `image`, `images`, `price`, `original_price`, `stock`, `sales`, `is_hot`, `is_recommend`, `status`, `sort`, `create_time`, `update_time`) VALUES
(1,  1, 'iPhone 15 Pro Max 256GB',   '苹果最新旗舰手机，A17 Pro芯片，钛金属设计',           '/storage/goods/iphone15.jpg', '["/storage/goods/iphone15.jpg"]', 9999.00, 10999.00, 100, 523, 1, 1, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2,  1, '华为 Mate 60 Pro',          '麒麟芯片回归，卫星通信，昆仑玻璃',                    '/storage/goods/mate60.jpg',   '["/storage/goods/mate60.jpg"]',   6999.00, 7999.00,  80, 312, 1, 1, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3,  2, 'MacBook Pro 14英寸 M3',     'M3芯片，Liquid Retina XDR显示屏',                     '/storage/goods/macbook.jpg',  '["/storage/goods/macbook.jpg"]',  12999.00, 14999.00, 50, 186, 1, 1, 1, 2, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(4,  2, '联想 ThinkPad X1 Carbon',   '商务轻薄本，14英寸2.8K OLED屏',                       '/storage/goods/thinkpad.jpg', '["/storage/goods/thinkpad.jpg"]', 8999.00, 9999.00,  60, 95,  0, 1, 1, 3, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(5,  3, '戴森 V15 Detect',           '激光探测吸尘器，强劲吸力',                            '/storage/goods/dyson.jpg',    '["/storage/goods/dyson.jpg"]',    4990.00, 5490.00,  120, 267, 1, 1, 1, 4, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(6,  4, 'Nike Air Max 270',          '经典气垫运动鞋，舒适透气',                            '/storage/goods/nike.jpg',     '["/storage/goods/nike.jpg"]',     899.00,  1199.00,  200, 445, 1, 1, 1, 5, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(7,  5, '智利车厘子 2斤装',          'JJ级大果，鲜甜多汁',                                  '/storage/goods/cherry.jpg',   '["/storage/goods/cherry.jpg"]',   89.00,   129.00,   500, 832, 1, 1, 1, 6, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(8,  6, 'SK-II 神仙水 230ml',        '经典护肤精华，改善肌肤',                              '/storage/goods/skii.jpg',     '["/storage/goods/skii.jpg"]',     1190.00, 1540.00,  80, 198, 0, 1, 1, 7, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(9,  7, 'Yonex 天斧100ZZ',           '专业羽毛球拍，进攻利器',                              '/storage/goods/yonex.jpg',    '["/storage/goods/yonex.jpg"]',    1899.00, 2199.00,  40, 76,  0, 1, 1, 8, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(10, 8, '人类简史',                   '尤瓦尔·赫拉利经典著作',                              '/storage/goods/book.jpg',     '["/storage/goods/book.jpg"]',     39.00,   68.00,    300, 1024, 0, 1, 1, 9, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 商品规格
INSERT INTO `sp_goods_spec` (`id`, `goods_id`, `name`, `price`, `stock`, `create_time`, `update_time`) VALUES
(1,  1, '256GB 原色钛金属',   9999.00,  30, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2,  1, '256GB 蓝色钛金属',   9999.00,  25, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3,  1, '512GB 原色钛金属',   11499.00, 20, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(4,  2, '12GB+512GB 雅丹黑',  6999.00,  30, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(5,  2, '12GB+512GB 南糯紫',  6999.00,  25, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(6,  3, '16GB+512GB 深空黑',  12999.00, 20, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(7,  3, '16GB+1TB 深空黑',    15999.00, 15, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(8,  6, '42码 黑白',          899.00,   50, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(9,  6, '43码 黑白',          899.00,   50, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(10, 6, '44码 黑白',          899.00,   40, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 轮播图
INSERT INTO `sp_banner` (`id`, `image`, `title`, `goods_id`, `sort`, `status`, `create_time`, `update_time`) VALUES
(1, '/storage/banner/banner1.jpg', '新品上市', 0, 0, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, '/storage/banner/banner2.jpg', '限时特惠', 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3, '/storage/banner/banner3.jpg', '爆款推荐', 0, 2, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 优惠券
INSERT INTO `sp_coupon` (`id`, `name`, `type`, `amount`, `discount`, `min_amount`, `total`, `received`, `start_time`, `end_time`, `status`, `create_time`, `update_time`) VALUES
(1, '新人满100减20', 'fixed',   20.00, 0,  100.00, 1000, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()+2592000, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, '满500减50',     'fixed',   50.00, 0,  500.00, 500,  0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()+864000,   1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3, '全场9折券',     'percent', 0.00,  10, 0.00,   300,  0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()+604800,   1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 收货地址
INSERT INTO `sp_address` (`id`, `user_id`, `name`, `phone`, `province`, `city`, `district`, `detail`, `is_default`, `create_time`, `update_time`) VALUES
(1, 1, '张三',   '13800138000', '北京市', '北京市', '东城区', '某某路123号',       1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, 2, '周润发', '12312',       '湖北省', '北京市', '东城区', '啊我i多久啊我i电脑', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

SET FOREIGN_KEY_CHECKS = 1;
