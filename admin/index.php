<?php
require_once __DIR__ . '/../functions.php';
session_start();

$action = $_GET['action'] ?? 'dashboard';

if ($action === 'login') {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        if ($username === ADMIN_USER && password_verify($password, ADMIN_PASS_HASH)) {
            $_SESSION['admin'] = true;
            header('Location: ' . BASE_URL . '/admin/');
            exit;
        } else {
            $error = '用户名或密码错误';
        }
    }
    include __DIR__ . '/login.php';
    exit;
}

if ($action === 'logout') {
    session_destroy();
    header('Location: ' . BASE_URL . '/admin/');
    exit;
}

if (!isAdmin()) {
    header('Location: ' . BASE_URL . '/admin/?action=login');
    exit;
}

$db = getDB();
$configs = [];
$stmt = $db->query("SELECT * FROM settings");
foreach ($stmt->fetchAll() as $row) {
    $configs[$row['key']] = $row['value'];
}

switch ($action) {
    case 'dashboard':
    default:
        $postCount = $db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
        $catCount = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        $pageCount = $db->query("SELECT COUNT(*) FROM pages")->fetchColumn();
        $viewCount = $db->query("SELECT SUM(views) FROM posts")->fetchColumn() ?: 0;
        $recentPosts = getRecentPosts(5);
        $hotPosts = getHotPosts(5);
        $pageTitle = '仪表盘';
        include __DIR__ . '/header.php';
        include __DIR__ . '/dashboard.php';
        include __DIR__ . '/footer.php';
        break;

    case 'posts':
        // 批量删除
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['batch_delete'])) {
            $ids = array_map('intval', (array)$_POST['batch_ids']);
            if (!empty($ids)) {
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $stmt = $db->prepare("SELECT content FROM posts WHERE id IN ($placeholders)");
                $stmt->execute($ids);
                foreach ($stmt->fetchAll() as $row) {
                    deletePostImages($row['content']);
                }
                $db->prepare("DELETE FROM posts WHERE id IN ($placeholders)")->execute($ids);
            }
            header('Location: ' . BASE_URL . '/admin/?action=posts');
            exit;
        }
        
        // 批量移动分类
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['batch_move']) && !empty($_POST['batch_ids'])) {
            $ids = array_map('intval', (array)$_POST['batch_ids']);
            $newCategory = intval($_POST['new_category_id']);
            if (!empty($ids) && $newCategory > 0) {
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $stmt = $db->prepare("UPDATE posts SET category_id = ? WHERE id IN ($placeholders)");
                $params = array_merge([$newCategory], $ids);
                $stmt->execute($params);
            }
            header('Location: ' . BASE_URL . '/admin/?action=posts');
            exit;
        }
        
        // 单个删除
        if (!empty($_GET['delete'])) {
            $id = intval($_GET['delete']);
            $stmt = $db->prepare("SELECT content FROM posts WHERE id = ?");
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) deletePostImages($row['content']);
            $db->prepare("DELETE FROM posts WHERE id = ?")->execute([$id]);
            header('Location: ' . BASE_URL . '/admin/?action=posts');
            exit;
        }
        
        // 获取搜索、筛选、分页参数
        $searchKeyword = isset($_GET['search']) ? trim($_GET['search']) : '';
        $selectedCategory = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        $perPage = isset($_GET['per_page']) ? intval($_GET['per_page']) : 20;
        if (!in_array($perPage, [10, 20, 50, 100])) $perPage = 20;
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $offset = ($page - 1) * $perPage;
        
        // 构建 WHERE 条件
        $where = [];
        if ($searchKeyword !== '') {
            $safeKeyword = SQLite3::escapeString($searchKeyword);
            $where[] = "p.title LIKE '%{$safeKeyword}%'";
        }
        if ($selectedCategory > 0) {
            $where[] = "p.category_id = {$selectedCategory}";
        }
        if ($status === 'draft') {
            $where[] = "p.is_published = 0";
        } elseif ($status === 'published') {
            $where[] = "p.is_published = 1";
        }
        
        $whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        // 查询总数
        $countSql = "SELECT COUNT(*) FROM posts p {$whereSql}";
        $countResult = $db->query($countSql);
        $total = $countResult ? $countResult->fetchColumn() : 0;
        $totalPages = ceil($total / $perPage);
        
        // 查询文章列表
        $sql = "SELECT p.*, c.name as category_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                {$whereSql} 
                ORDER BY p.is_sticky DESC, p.sticky_order ASC, p.created_at DESC 
                LIMIT {$perPage} OFFSET {$offset}";
        $result = $db->query($sql);
        $posts = $result ? $result->fetchAll() : [];
        
        // 获取所有分类
        $categories = [];
        $catResult = $db->query("SELECT id, name FROM categories ORDER BY id");
        if ($catResult) {
            $categories = $catResult->fetchAll();
        }
        
        $pageTitle = '文章管理';
        include __DIR__ . '/header.php';
        include __DIR__ . '/post_list.php';
        include __DIR__ . '/footer.php';
        break;

    case 'post_edit':
        $post = null;
        if (!empty($_GET['id'])) {
            $post = getPostById(intval($_GET['id']));
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $slug = $_POST['slug'] ?? '';
            $content = $_POST['content'] ?? '';
            $categoryId = intval($_POST['category_id'] ?? 0);
            $summary = $_POST['summary'] ?? '';
            $isPublished = isset($_POST['is_published']) ? 1 : 0;
            $isSticky = isset($_POST['is_sticky']) ? 1 : 0;
            $stickyOrder = intval($_POST['sticky_order'] ?? 0);
            $seoTitle = $_POST['seo_title'] ?? '';
            $seoKeywords = $_POST['seo_keywords'] ?? '';
            $seoDescription = $_POST['seo_description'] ?? '';

            $dlNames = $_POST['download_names'] ?? [];
            $dlUrls = $_POST['download_urls'] ?? [];
            $downloads = [];
            for ($i = 0; $i < count($dlUrls); $i++) {
                if (!empty(trim($dlUrls[$i]))) {
                    $downloads[] = [
                        'name' => !empty($dlNames[$i]) ? trim($dlNames[$i]) : '下载链接' . ($i + 1),
                        'url' => trim($dlUrls[$i])
                    ];
                }
            }
            $downloadJson = !empty($downloads) ? json_encode($downloads, JSON_UNESCAPED_UNICODE) : '';

            if (empty($slug)) $slug = slugify($title);

            // 检查 slug 是否重复
            $checkSql = "SELECT id FROM posts WHERE slug = ?" . ($post ? " AND id != ?" : "");
            $checkStmt = $db->prepare($checkSql);
            $checkParams = [$slug];
            if ($post) $checkParams[] = $post['id'];
            $checkStmt->execute($checkParams);
            if ($checkStmt->fetch()) {
                $slug .= '-' . substr(uniqid(), -4) . substr(time(), -4);
            }

            if (empty($summary)) $summary = mb_substr(strip_tags($content), 0, 200) . '...';

            if (!empty($_POST['auto_download'])) {
                $content = processContentImages($content);
            }

            $content = removeExternalLinks($content);

            $now = date('Y-m-d H:i:s');
            if ($post) {
                $stmt = $db->prepare("UPDATE posts SET title=?, slug=?, content=?, summary=?, category_id=?, is_published=?, updated_at=?, seo_title=?, seo_keywords=?, seo_description=?, download_url=?, download_name=?, is_sticky=?, sticky_order=? WHERE id=?");
                $stmt->execute([$title, $slug, $content, $summary, $categoryId, $isPublished, $now, $seoTitle, $seoKeywords, $seoDescription, $downloadJson, '', $isSticky, $stickyOrder, $post['id']]);
            } else {
                $stmt = $db->prepare("INSERT INTO posts (title, slug, content, summary, category_id, is_published, created_at, updated_at, views, seo_title, seo_keywords, seo_description, download_url, download_name, is_sticky, sticky_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $content, $summary, $categoryId, $isPublished, $now, $now, $seoTitle, $seoKeywords, $seoDescription, $downloadJson, '', $isSticky, $stickyOrder]);
            }
            header('Location: ' . BASE_URL . '/admin/?action=posts');
            exit;
        }
        $categories = getCategories();
        $pageTitle = ($post ? '编辑' : '发布') . '文章';
        include __DIR__ . '/header.php';
        include __DIR__ . '/post_edit.php';
        include __DIR__ . '/footer.php';
        break;

    case 'categories':
        // 删除栏目（包含子栏目）
        if (!empty($_GET['delete'])) {
            $id = intval($_GET['delete']);
            $childIds = [];
            $children = $db->prepare("SELECT id FROM categories WHERE parent_id = ?");
            $children->execute([$id]);
            foreach ($children->fetchAll() as $child) {
                $childIds[] = $child['id'];
            }
            $allIds = array_merge([$id], $childIds);
            $placeholders = implode(',', array_fill(0, count($allIds), '?'));
            $db->prepare("UPDATE posts SET category_id = 0 WHERE category_id IN ($placeholders)")->execute($allIds);
            foreach ($childIds as $cid) {
                $db->prepare("DELETE FROM categories WHERE id = ?")->execute([$cid]);
            }
            $db->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
            header('Location: ' . BASE_URL . '/admin/?action=categories');
            exit;
        }
        
        $pageTitle = '栏目管理';
        include __DIR__ . '/header.php';
        include __DIR__ . '/category_list.php';
        include __DIR__ . '/footer.php';
        break;

    case 'category_edit':
        $category = null;
        if (!empty($_GET['id'])) {
            $category = getCategoryById(intval($_GET['id']));
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $slug = $_POST['slug'] ?? '';
            $description = $_POST['description'] ?? '';
            $parentId = intval($_POST['parent_id'] ?? 0);
            $sortOrder = intval($_POST['sort_order'] ?? 0);
            $seoTitle = $_POST['seo_title'] ?? '';
            $seoKeywords = $_POST['seo_keywords'] ?? '';
            $seoDescription = $_POST['seo_description'] ?? '';
            if ($category && $parentId == $category['id']) {
                $parentId = 0;
            }
            if (empty($slug)) $slug = slugify($name);
            if ($category) {
                $stmt = $db->prepare("UPDATE categories SET name=?, slug=?, description=?, parent_id=?, sort_order=?, seo_title=?, seo_keywords=?, seo_description=? WHERE id=?");
                $stmt->execute([$name, $slug, $description, $parentId, $sortOrder, $seoTitle, $seoKeywords, $seoDescription, $category['id']]);
            } else {
                $stmt = $db->prepare("INSERT INTO categories (name, slug, description, parent_id, sort_order, seo_title, seo_keywords, seo_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $slug, $description, $parentId, $sortOrder, $seoTitle, $seoKeywords, $seoDescription]);
            }
            header('Location: ' . BASE_URL . '/admin/?action=categories');
            exit;
        }
        $pageTitle = ($category ? '编辑' : '新增') . '栏目';
        include __DIR__ . '/header.php';
        include __DIR__ . '/category_edit.php';
        include __DIR__ . '/footer.php';
        break;

    case 'pages':
        if (!empty($_GET['delete'])) {
            $id = intval($_GET['delete']);
            $db->prepare("DELETE FROM pages WHERE id = ?")->execute([$id]);
            header('Location: ' . BASE_URL . '/admin/?action=pages');
            exit;
        }
        $pages = [];
        $stmt = $db->query("SELECT * FROM pages ORDER BY sort_order ASC");
        $pages = $stmt->fetchAll();
        $pageTitle = '页面管理';
        include __DIR__ . '/header.php';
        include __DIR__ . '/page_list.php';
        include __DIR__ . '/footer.php';
        break;

    case 'page_edit':
        $page = null;
        if (!empty($_GET['id'])) {
            $stmt = $db->prepare("SELECT * FROM pages WHERE id = ?");
            $stmt->execute([intval($_GET['id'])]);
            $page = $stmt->fetch();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $slug = $_POST['slug'] ?? '';
            $content = $_POST['content'] ?? '';
            $sortOrder = intval($_POST['sort_order'] ?? 0);
            $isShow = isset($_POST['is_show']) ? 1 : 0;
            $seoTitle = $_POST['seo_title'] ?? '';
            $seoKeywords = $_POST['seo_keywords'] ?? '';
            $seoDescription = $_POST['seo_description'] ?? '';
            if ($page) {
                $stmt = $db->prepare("UPDATE pages SET title=?, slug=?, content=?, sort_order=?, is_show=?, seo_title=?, seo_keywords=?, seo_description=? WHERE id=?");
                $stmt->execute([$title, $slug, $content, $sortOrder, $isShow, $seoTitle, $seoKeywords, $seoDescription, $page['id']]);
            } else {
                $stmt = $db->prepare("INSERT INTO pages (title, slug, content, sort_order, is_show, seo_title, seo_keywords, seo_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $content, $sortOrder, $isShow, $seoTitle, $seoKeywords, $seoDescription]);
            }
            header('Location: ' . BASE_URL . '/admin/?action=pages');
            exit;
        }
        $pageTitle = ($page ? '编辑' : '新建') . '页面';
        include __DIR__ . '/header.php';
        include __DIR__ . '/page_edit.php';
        include __DIR__ . '/footer.php';
        break;

    case 'settings':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $settings = ['site_name', 'site_description', 'site_keywords', 'site_icp', 'logo_text', 'contact_email', 'friend_links', 'footer_disclaimer', 'footer_copyright', 'footer_theme', 'footer_contact_line', 'footer_code', 'seo_global_title', 'seo_global_keywords', 'seo_global_description', 'analytics_code'];
            foreach ($settings as $key) {
                setSetting($key, $_POST[$key] ?? '');
            }
            $success = '设置已保存';
        }
        $stmt = $db->query("SELECT * FROM settings");
        $configs = [];
        foreach ($stmt->fetchAll() as $row) {
            $configs[$row['key']] = $row['value'];
        }
        $pageTitle = '系统设置';
        include __DIR__ . '/header.php';
        include __DIR__ . '/settings.php';
        include __DIR__ . '/footer.php';
        break;

    case 'ads':
        if (!empty($_GET['delete'])) {
            $db->prepare("DELETE FROM ads WHERE id = ?")->execute([intval($_GET['delete'])]);
            header('Location: ' . BASE_URL . '/admin/?action=ads');
            exit;
        }
        $ads = getAds(false);
        $pageTitle = '广告管理';
        include __DIR__ . '/header.php';
        include __DIR__ . '/ads.php';
        include __DIR__ . '/footer.php';
        break;

    case 'ad_edit':
        $ad = null;
        if (!empty($_GET['id'])) {
            $ad = getAdById(intval($_GET['id']));
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $url = $_POST['url'] ?? '';
            $icon = $_POST['icon'] ?? '';
            $sortOrder = intval($_POST['sort_order'] ?? 0);
            $isShow = isset($_POST['is_show']) ? 1 : 0;
            $now = date('Y-m-d H:i:s');
            if ($ad) {
                $stmt = $db->prepare("UPDATE ads SET title=?, description=?, url=?, icon=?, sort_order=?, is_show=? WHERE id=?");
                $stmt->execute([$title, $description, $url, $icon, $sortOrder, $isShow, $ad['id']]);
            } else {
                $stmt = $db->prepare("INSERT INTO ads (title, description, url, icon, sort_order, is_show, created_at) VALUES (?,?,?,?,?,?,?)");
                $stmt->execute([$title, $description, $url, $icon, $sortOrder, $isShow, $now]);
            }
            header('Location: ' . BASE_URL . '/admin/?action=ads');
            exit;
        }
        $pageTitle = ($ad ? '编辑' : '新增') . '广告';
        include __DIR__ . '/header.php';
        include __DIR__ . '/ad_edit.php';
        include __DIR__ . '/footer.php';
        break;

    case 'featured':
        if (!empty($_GET['delete'])) {
            $db->prepare("DELETE FROM featured WHERE id = ?")->execute([intval($_GET['delete'])]);
            header('Location: ' . BASE_URL . '/admin/?action=featured');
            exit;
        }
        $featuredHot = getAllFeatured('hot');
        $featuredPick = getAllFeatured('pick');
        // 获取所有文章（用于下拉框）
        $allPostsRaw = $db->query("SELECT id, title, slug, category_id FROM posts WHERE is_published = 1 ORDER BY created_at DESC LIMIT 300");
        $allPosts = $allPostsRaw ? $allPostsRaw->fetchAll() : [];
        // 获取分类用于分组
        $categories = [];
        $catResult = $db->query("SELECT id, name FROM categories ORDER BY id");
        if ($catResult) {
            $categories = $catResult->fetchAll();
        }
        $pageTitle = '推荐管理';
        include __DIR__ . '/header.php';
        include __DIR__ . '/featured.php';
        include __DIR__ . '/footer.php';
        break;

    case 'banners':
        if (!empty($_GET['delete'])) {
            $db->prepare("DELETE FROM banners WHERE id = ?")->execute([intval($_GET['delete'])]);
            header('Location: ' . BASE_URL . '/admin/?action=banners');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['banner_count'])) {
            setSetting('banner_count', intval($_POST['banner_count']));
            $success = '设置已保存';
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['post_id']) && empty($_POST['banner_count'])) {
            $pid = intval($_POST['post_id']);
            $sortOrder = intval($_POST['sort_order'] ?? 0);
            $exists = $db->prepare("SELECT COUNT(*) FROM banners WHERE post_id = ?");
            $exists->execute([$pid]);
            if ($exists->fetchColumn() == 0) {
                $db->prepare("INSERT INTO banners (post_id, sort_order, is_show, created_at) VALUES (?,?,1,?)")
                    ->execute([$pid, $sortOrder, date('Y-m-d H:i:s')]);
            }
            header('Location: ' . BASE_URL . '/admin/?action=banners');
            exit;
        }
        $banners = getAllBanners();
        // 获取所有文章（用于下拉框）
        $allPostsRaw = $db->query("SELECT id, title, slug, category_id FROM posts WHERE is_published = 1 ORDER BY created_at DESC LIMIT 300");
        $allPosts = $allPostsRaw ? $allPostsRaw->fetchAll() : [];
        // 获取分类用于分组
        $categories = [];
        $catResult = $db->query("SELECT id, name FROM categories ORDER BY id");
        if ($catResult) {
            $categories = $catResult->fetchAll();
        }
        $bannerCount = intval(getSetting('banner_count', '5'));
        $pageTitle = '轮播管理';
        include __DIR__ . '/header.php';
        include __DIR__ . '/banners.php';
        include __DIR__ . '/footer.php';
        break;

    case 'password':
        $success = '';
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST['old_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            if (!password_verify($old, ADMIN_PASS_HASH)) {
                $error = '原密码错误';
            } elseif (strlen($new) < 6) {
                $error = '新密码至少6位';
            } else {
                $error = '密码修改功能需要在config.php中手动更新ADMIN_PASS_HASH';
                $success = '新密码哈希（请更新config.php）：' . password_hash($new, PASSWORD_DEFAULT);
            }
        }
        $pageTitle = '修改密码';
        include __DIR__ . '/header.php';
        include __DIR__ . '/change_password.php';
        include __DIR__ . '/footer.php';
        break;
}