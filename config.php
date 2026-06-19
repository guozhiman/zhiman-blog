<?php
// 项目根目录
$rootDir = dirname(__FILE__);
// 数据库路径（绝对路径）
define('DB_PATH', $rootDir . '/data/data.db');
// 网站根目录 - 根目录部署直接设空
// 如果是子目录部署，改成 '/子目录名'
define('BASE_URL', '');
// 管理员账号（默认 admin / admin123）
define('ADMIN_USER', 'admin');
define('ADMIN_PASS_HASH', '$2b$10$Vcb6M4r9pVVCFc8Uju4zBeAPrqq2/1RmXHgIVu/XPIZ24muDvUmTO'); // admin123
// 上传目录
define('UPLOAD_DIR', $rootDir . '/static/uploads/');
// 时区
date_default_timezone_set('Asia/Shanghai');
?>
