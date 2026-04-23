-- 修复后台管理系统菜单路由问题
-- 数据库中的 name 字段与实际路由不匹配，需要统一修复

-- 修复新闻分类（点号改为斜杠）
UPDATE `ys_admin_rule` 
SET `name` = 'admin/news/category' 
WHERE `id` = 11;

-- 修复新闻列表（去掉多余的 /index）
UPDATE `ys_admin_rule` 
SET `name` = 'admin/news' 
WHERE `id` = 12;

-- 修复产品分类（点号改为斜杠）
UPDATE `ys_admin_rule` 
SET `name` = 'admin/product/category' 
WHERE `id` = 21;

-- 修复产品列表（去掉多余的 /index）
UPDATE `ys_admin_rule` 
SET `name` = 'admin/product' 
WHERE `id` = 22;

-- 修复轮播图列表（去掉多余的 /index）
UPDATE `ys_admin_rule` 
SET `name` = 'admin/banner' 
WHERE `id` = 3;

-- 修复留言列表（去掉多余的 /index）
UPDATE `ys_admin_rule` 
SET `name` = 'admin/message' 
WHERE `id` = 31;

-- 查看修复后的结果
SELECT id, pid, title, name, icon, sort, status, is_menu 
FROM `ys_admin_rule` 
WHERE id IN (3, 11, 12, 21, 22, 31)
ORDER BY id;
