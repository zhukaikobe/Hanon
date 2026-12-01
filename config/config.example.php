<?php
declare(strict_types=1);

/**
 * 配置示例：部署时复制本文件为 config/config.php，并填写真实数据库账号。
 * config/config.php 已被 .gitignore 忽略，不会被提交到仓库。
 */
return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'hanon_site',
        'user'    => 'your_db_user',
        'pass'    => 'your_db_password',
        'charset' => 'utf8mb4',
    ],
    // 站点根路径（部署在子目录时改为 '/subdir/'）
    'base_url' => '/',
    // 后台登录地址（相对 base_url）
    'admin_path' => 'admin/login.php',
    'timezone' => 'Asia/Shanghai',
    // 后台默认账号（仅首次安装时写入数据库，安装后请立即改密）
    'default_admin' => [
        'username' => 'admin',
        'password' => 'ChangeMe@2026',
    ],
    'upload' => [
        'dir' => __DIR__ . '/../public/uploads/',
        'max_size' => 5 * 1024 * 1024,
        'allow_ext' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
    ],
];
