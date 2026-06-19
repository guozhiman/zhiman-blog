<?php
if (!function_exists('getSetting')) require_once __DIR__ . '/../functions.php';
$siteName = getSetting('site_name', '郭智满博客');
$siteDesc = getSetting('site_description', '专注IT/互联网领域');
$seoGlobalTitle = getSetting('seo_global_title', '{title} - {site_name}');

$seoTitle = $seoTitle ?? '';
$pageTitle = $pageTitle ?? '';
$finalTitle = $seoTitle ?: ($pageTitle ? str_replace(['{title}', '{site_name}'], [$pageTitle, $siteName], $seoGlobalTitle) : $siteName);

$seoDescription = $seoDescription ?? getSetting('site_description', '');
$seoKeywords = $seoKeywords ?? getSetting('site_keywords', '');

$navCats = getCategories(0);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?php echo htmlspecialchars($finalTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($seoDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($seoKeywords); ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/static/css/style.css?v=<?php echo time(); ?>">
    <style>
        .nav-item-wrap { position: relative; }
        .nav-item-wrap .nav-link::after {
            content: '';
            display: inline-block;
            width: 0; height: 0;
            margin-left: 4px;
            vertical-align: middle;
            border-top: 4px solid var(--text-secondary);
            border-right: 4px solid transparent;
            border-left: 4px solid transparent;
            transition: transform .2s;
        }
        .nav-item-wrap:hover .nav-link::after {
            transform: rotate(180deg);
            border-top-color: var(--accent);
        }
        .sub-nav {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 160px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            padding: 6px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-4px);
            transition: all .2s;
            z-index: 200;
        }
        .nav-item-wrap:hover .sub-nav {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .sub-nav a {
            display: block;
            padding: 8px 16px;
            font-size: 14px;
            color: var(--text);
            white-space: nowrap;
            transition: all .15s;
        }
        .sub-nav a:hover {
            background: rgba(79,140,255,0.08);
            color: var(--accent);
        }

        .mobile-menu-btn {
            display: none;
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                width: 28px;
                height: 22px;
                background: none;
                border: none;
                cursor: pointer;
                padding: 0;
            }
            .mobile-menu-btn span {
                display: block;
                width: 100%;
                height: 3px;
                background-color: #333;
                border-radius: 3px;
                transition: all 0.3s;
            }
            .mobile-menu-btn.active span:nth-child(1) {
                transform: translateY(9px) rotate(45deg);
            }
            .mobile-menu-btn.active span:nth-child(2) {
                opacity: 0;
            }
            .mobile-menu-btn.active span:nth-child(3) {
                transform: translateY(-9px) rotate(-45deg);
            }
            
            .main-nav {
                position: fixed;
                top: 0;
                left: -280px;
                width: 280px;
                height: 100vh;
                background: #fff;
                flex-direction: column;
                padding: 70px 20px 20px;
                box-shadow: 2px 0 12px rgba(0,0,0,0.15);
                transition: left 0.3s ease;
                z-index: 1000;
                overflow-y: auto;
                display: flex !important;
            }
            .main-nav.active {
                left: 0;
            }
            .main-nav a,
            .main-nav .nav-item-wrap {
                display: block;
                width: 100%;
                padding: 12px 0;
                border-bottom: 1px solid #eee;
            }
            .main-nav .nav-link {
                display: block;
                padding: 0;
                font-size: 16px;
            }
            .main-nav .nav-item-wrap {
                position: static;
            }
            .main-nav .sub-nav {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                border: none;
                padding-left: 16px;
                background: #f8f9fa;
                display: block !important;
                margin-top: 8px;
            }
            .main-nav .nav-item-wrap .nav-link {
                display: flex;
                justify-content: space-between;
                cursor: default;
            }
            .main-nav .nav-item-wrap .nav-link::after {
                display: none;
            }
            
            .mobile-search {
                display: block;
                padding-bottom: 16px;
                margin-bottom: 8px;
                border-bottom: 1px solid #eee;
            }
            .mobile-search form {
                display: flex;
                gap: 8px;
            }
            .mobile-search input {
                flex: 1;
                padding: 10px 12px;
                border: 1px solid var(--border);
                border-radius: 20px;
                font-size: 14px;
            }
            .mobile-search button {
                padding: 0 16px;
                background: var(--accent);
                border: none;
                border-radius: 20px;
                color: white;
            }
            
            .header-right {
                display: none;
            }
            .logo {
                margin: 0 auto;
            }
            .header-container {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none !important;
            }
            .mobile-search {
                display: none !important;
            }
        }
    </style>
    <?php echo getSetting('analytics_code', ''); ?>
</head>
<body>
<header class="site-header">
    <div class="header-container">
        <a href="<?php echo BASE_URL; ?>/" class="logo">
            <span class="logo-icon">Z</span>
            <span><?php echo htmlspecialchars(getSetting('logo_text', '郭智满的BLOG')); ?></span>
        </a>
        
        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="菜单">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
        <nav class="main-nav">
            <div class="mobile-search">
                <form action="<?php echo BASE_URL; ?>/search" method="get">
                    <input type="text" name="q" placeholder="搜索文章...">
                    <button type="submit">🔍</button>
                </form>
            </div>
            <a href="<?php echo BASE_URL; ?>/" class="nav-link <?php echo ($currentNav ?? '') === 'home' ? 'active' : ''; ?>">首页</a>
            <?php foreach ($navCats as $cat): 
                $children = getCategoryChildren($cat['id']);
            ?>
            <?php if (!empty($children)): ?>
            <div class="nav-item-wrap">
                <a href="<?php echo BASE_URL; ?>/category/<?php echo $cat['slug']; ?>" class="nav-link <?php echo ($currentCategory ?? '') === $cat['slug'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
                <div class="sub-nav">
                    <?php foreach ($children as $child): ?>
                    <a href="<?php echo BASE_URL; ?>/category/<?php echo $child['slug']; ?>">
                        <?php echo htmlspecialchars($child['name']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
            <a href="<?php echo BASE_URL; ?>/category/<?php echo $cat['slug']; ?>" class="nav-link <?php echo ($currentCategory ?? '') === $cat['slug'] ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($cat['name']); ?>
            </a>
            <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        
        <div class="header-right">
            <form action="<?php echo BASE_URL; ?>/search" method="get" class="search-form-header">
                <input type="text" name="q" placeholder="搜索..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                <button type="submit">🔍</button>
            </form>
        </div>
    </div>
</header>

<script>
(function() {
    var menuBtn = document.getElementById('mobileMenuBtn');
    var mainNav = document.querySelector('.main-nav');
    
    function isMobile() {
        return window.innerWidth <= 768;
    }
    
    if (menuBtn && mainNav) {
        function closeMenu() {
            if (!isMobile()) return;
            mainNav.classList.remove('active');
            menuBtn.classList.remove('active');
            document.body.style.overflow = '';
        }
        
        function openMenu() {
            if (!isMobile()) return;
            mainNav.classList.add('active');
            menuBtn.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        menuBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (mainNav.classList.contains('active')) {
                closeMenu();
            } else {
                openMenu();
            }
        });
        
        var links = mainNav.querySelectorAll('a');
        links.forEach(function(link) {
            link.addEventListener('click', function() {
                if (isMobile()) {
                    closeMenu();
                }
            });
        });
        
        window.addEventListener('resize', function() {
            if (!isMobile()) {
                closeMenu();
            }
        });
    }
})();
</script>

<main class="main-content">