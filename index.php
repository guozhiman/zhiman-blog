<?php
require_once __DIR__ . '/functions.php';

session_start();

// 获取请求路径
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

// 移除查询字符串
$path = parse_url($requestUri, PHP_URL_PATH);

// 如果项目在子目录，移除子目录前缀
$basePath = rtrim(dirname($scriptName), '/');
if ($basePath && strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}

$path = trim($path, '/');

// 调试信息（开发时可用）
// error_log("DEBUG: requestUri=$requestUri, path=$path");

// 路由分发
try {
    // 后台路由
    if ($path === 'admin' || strpos($path, 'admin/') === 0) {
        require __DIR__ . '/admin/index.php';
        exit;
    }

    // 迁移脚本
    if ($path === 'migrate') {
        require __DIR__ . '/migrate.php';
        exit;
    }

    // API / 上传接口
    if ($path === 'upload') {
        header('Content-Type: application/json');
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }
        // 处理文件上传
        if (!empty($_FILES['file'])) {
            $file = $_FILES['file'];
            $uploadDir = UPLOAD_DIR . 'images/' . date('Y/m') . '/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp','bmp'])) {
                echo json_encode(['error' => '不支持的文件格式']);
                exit;
            }
            $filename = date('Ymd_His') . '_' . uniqid() . '.' . $ext;
            $filepath = $uploadDir . $filename;
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $url = str_replace(__DIR__, '', $filepath);
                echo json_encode(['location' => $url]);
            } else {
                echo json_encode(['error' => '上传失败']);
            }
        } else {
            echo json_encode(['error' => '没有文件']);
        }
        exit;
    }

    // 搜索页
    if ($path === 'search') {
        $keyword = $_GET['q'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;
        $posts = getPosts(null, $perPage, $offset, $keyword);
        $total = getPostCount(null, $keyword);
        $totalPages = max(1, ceil($total / $perPage));
        $siteName = getSetting('site_name', '郭智满博客');
        include __DIR__ . '/templates/search.php';
        exit;
    }

    // 分类页 /category/{slug}
    if (preg_match('/^category\/([^\/]+)$/', $path, $matches)) {
        $slug = $matches[1];
        $category = getCategoryBySlug($slug);
        if (!$category) {
            http_response_code(404);
            include __DIR__ . '/templates/404.php';
            exit;
        }
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;
        // 查询包含子分类的文章
        $catFamilyIds = getCategoryFamilyIds($category['id']);
        $posts = getPosts($catFamilyIds, $perPage, $offset);
        $total = getPostCount($catFamilyIds);
        $totalPages = max(1, ceil($total / $perPage));
        $siteName = getSetting('site_name', '郭智满博客');
        include __DIR__ . '/templates/category.php';
        exit;
    }

    // 单页面 /page/{slug}
    if (preg_match('/^page\/([^\/]+)$/', $path, $matches)) {
        $slug = $matches[1];
        $page = getPageBySlug($slug);
        if (!$page) {
            http_response_code(404);
            include __DIR__ . '/templates/404.php';
            exit;
        }
        $siteName = getSetting('site_name', '郭智满博客');
        include __DIR__ . '/templates/page.php';
        exit;
    }

    // 文章详情页 /post/{slug}
    if (preg_match('/^post\/([^\/]+)$/', $path, $matches)) {
        $slug = $matches[1];
        $post = getPostBySlug($slug);
        if (!$post) {
            http_response_code(404);
            include __DIR__ . '/templates/404.php';
            exit;
        }
        updateViews($post['id']);
        $prevNext = getPrevNext($post['id'], $post['created_at']);
        $siteName = getSetting('site_name', '郭智满博客');
        include __DIR__ . '/templates/post.php';
        exit;
    }

    // 首页（默认）
    $page = max(1, intval($_GET['page'] ?? 1));
    $perPage = 12;
    $offset = ($page - 1) * $perPage;
    $posts = getPosts(null, $perPage, $offset, '', true);
    $total = getPostCount();
    $totalPages = max(1, ceil($total / $perPage));
    $categories = getCategories();
    $siteName = getSetting('site_name', '郭智满博客');
    include __DIR__ . '/templates/index.php';
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo '<h1>系统错误</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    error_log($e->getMessage());
}