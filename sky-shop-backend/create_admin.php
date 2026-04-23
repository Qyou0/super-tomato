<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=skyshop', 'root', 'root', [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS `sp_admin` (
        `id` int unsigned NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL DEFAULT '',
        `password` varchar(255) NOT NULL DEFAULT '',
        `nickname` varchar(50) DEFAULT '',
        `last_login_time` int unsigned DEFAULT NULL,
        `status` tinyint NOT NULL DEFAULT 1,
        `create_time` int unsigned DEFAULT NULL,
        `update_time` int unsigned DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uk_username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表'");

    $now = time();
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO sp_admin (id,username,password,nickname,status,create_time,update_time) VALUES (1,'admin','$hash','超级管理员',1,$now,$now)");

    echo "Admin table created, default account: admin / admin123\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
