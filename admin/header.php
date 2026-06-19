<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? '后台'); ?> - <?php echo htmlspecialchars($configs['site_name'] ?? '郭智满博客'); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/static/css/admin.css">
    <?php echo $extraHead ?? ''; ?>
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <div class="logo-icon">Z</div>
            <span class="logo-text">郭智满博客</span>
        </div>
        <nav class="sidebar-nav">
            <a href="<?php echo BASE_URL; ?>/admin/" class="nav-item <?php echo ($action ?? '') === 'dashboard' ? 'active' : ''; ?>">
                <span class="nav-icon">📊</span> 仪表盘
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/?action=posts" class="nav-item <?php echo ($action ?? '') === 'posts' || ($action ?? '') === 'post_edit' ? 'active' : ''; ?>">
                <span class="nav-icon">📝</span> 文章管理
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/?action=categories" class="nav-item <?php echo ($action ?? '') === 'categories' || ($action ?? '') === 'category_edit' ? 'active' : ''; ?>">
                <span class="nav-icon">📁</span> 栏目管理
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/?action=pages" class="nav-item <?php echo ($action ?? '') === 'pages' || ($action ?? '') === 'page_edit' ? 'active' : ''; ?>">
                <span class="nav-icon">📄</span> 页面管理
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/?action=ads" class="nav-item <?php echo ($action ?? '') === 'ads' || ($action ?? '') === 'ad_edit' ? 'active' : ''; ?>">
                <span class="nav-icon">🎯</span> 广告管理
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/?action=featured" class="nav-item <?php echo ($action ?? '') === 'featured' ? 'active' : ''; ?>">
                <span class="nav-icon">⭐</span> 推荐管理
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/?action=banners" class="nav-item <?php echo ($action ?? '') === 'banners' ? 'active' : ''; ?>">
                <span class="nav-icon">🎠</span> 轮播管理
            </a>
            <div class="nav-divider"></div>
            <a href="<?php echo BASE_URL; ?>/admin/?action=settings" class="nav-item <?php echo ($action ?? '') === 'settings' ? 'active' : ''; ?>">
                <span class="nav-icon">⚙️</span> 系统设置
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/?action=password" class="nav-item <?php echo ($action ?? '') === 'password' ? 'active' : ''; ?>">
                <span class="nav-icon">🔑</span> 修改密码
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/?action=logout" class="nav-item">
                <span class="nav-icon">🚪</span> 退出登录
            </a>
            <div class="nav-divider"></div>
            <a href="<?php echo BASE_URL; ?>/" target="_blank" class="nav-item">
                <span class="nav-icon">🌐</span> 访问前台
            </a>
        </nav>
    </aside>
    <main class="admin-main">
        <header class="admin-header">
            <h1><?php echo htmlspecialchars($pageTitle ?? ''); ?></h1>
            <div class="header-user"><?php echo htmlspecialchars(ADMIN_USER); ?></div>
        </header>
        <div class="admin-content">
