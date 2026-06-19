<?php
require_once __DIR__ . '/config.php';

function getDB() {
    static $db = null;
    if ($db === null) {
        $dbDir = dirname(DB_PATH);
        if (!is_dir($dbDir)) {
            $created = @mkdir($dbDir, 0755, true);
            if (!$created) {
                die('无法创建数据库目录：' . $dbDir . ' 请手动创建data文件夹并设755权限');
            }
        }
        if (!is_writable($dbDir)) {
            @chmod($dbDir, 0755);
        }
        $isNew = !file_exists(DB_PATH);
        try {
            $db = new PDO('sqlite:' . DB_PATH);
        } catch (PDOException $e) {
            die('数据库连接失败：' . $e->getMessage());
        }
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec("PRAGMA foreign_keys = ON");
        if ($isNew) initDB();
        checkMissingTables();
        checkMissingColumns();
    }
    return $db;
}

function initDB() {
    $db = getDB();
    $db->exec("CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        slug TEXT UNIQUE NOT NULL,
        description TEXT,
        parent_id INTEGER DEFAULT 0,
        sort_order INTEGER DEFAULT 0,
        seo_title TEXT,
        seo_keywords TEXT,
        seo_description TEXT
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS posts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        slug TEXT UNIQUE NOT NULL,
        content TEXT,
        summary TEXT,
        category_id INTEGER,
        is_published INTEGER DEFAULT 1,
        created_at TEXT,
        updated_at TEXT,
        views INTEGER DEFAULT 0,
        seo_title TEXT,
        seo_keywords TEXT,
        seo_description TEXT,
        download_url TEXT,
        download_name TEXT,
        is_sticky INTEGER DEFAULT 0,
        sticky_order INTEGER DEFAULT 0
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS pages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        slug TEXT UNIQUE NOT NULL,
        content TEXT,
        sort_order INTEGER DEFAULT 0,
        is_show INTEGER DEFAULT 1,
        seo_title TEXT,
        seo_keywords TEXT,
        seo_description TEXT
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS settings (
        key TEXT PRIMARY KEY,
        value TEXT
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS tags (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        slug TEXT UNIQUE NOT NULL
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS post_tags (
        post_id INTEGER,
        tag_id INTEGER,
        PRIMARY KEY(post_id, tag_id)
    )");
    $cats = [
        ['技术教程', 'tech', '各类技术教程文章', 1],
        ['Docker', 'docker', 'Docker容器技术', 2],
        ['安全工具', 'security', '网络安全与渗透工具', 3],
        ['系统镜像', 'os', '操作系统镜像下载', 4],
        ['开源软件', 'open-source', '开源软件推荐', 5],
        ['服务器运维', 'server', '服务器运维技术', 6],
        ['虚拟机', 'vm', '虚拟化技术', 7],
        ['NAS', 'nas', 'NAS与存储', 8]
    ];
    foreach ($cats as $c) {
        $stmt = $db->prepare("INSERT OR IGNORE INTO categories (name, slug, description, sort_order) VALUES (?,?,?,?)");
        $stmt->execute($c);
    }
    $defaults = [
        'site_name' => '郭智满博客',
        'site_description' => '专注IT/互联网领域',
        'site_keywords' => 'IT,互联网,技术博客,Docker,开源',
        'seo_global_title' => '{title} - {site_name}',
        'footer_code' => ''
    ];
    foreach ($defaults as $k => $v) {
        $stmt = $db->prepare("INSERT OR IGNORE INTO settings (key, value) VALUES (?,?)");
        $stmt->execute([$k, $v]);
    }
    $stmt = $db->prepare("INSERT OR IGNORE INTO pages (title, slug, content, sort_order, is_show, seo_title, seo_keywords, seo_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $aboutContent = '<p>大家好，我是郭智满，一名专注于IT/互联网领域的技术博主。</p>
<p>本站主要分享技术教程、Docker容器技术、NAS存储方案、安全工具、开源软件推荐、服务器运维经验、虚拟化技术以及软路由等相关内容。</p>
<p>如果您对我的文章有任何疑问或建议，欢迎通过以下方式联系我：</p>
<ul>
<li>邮箱：guozhiman@hotmail.com</li>
</ul>
<p>感谢您的访问与支持！</p>';
    $stmt->execute(['关于站长', 'about', $aboutContent, 1, 1, '关于站长 - 郭智满博客', '郭智满,IT博客,技术博主', '郭智满的个人博客，专注IT/互联网领域技术分享']);
    $db->exec("CREATE TABLE IF NOT EXISTS banners (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        post_id INTEGER NOT NULL,
        sort_order INTEGER DEFAULT 0,
        is_show INTEGER DEFAULT 1,
        created_at TEXT
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS ads (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        url TEXT,
        icon TEXT,
        sort_order INTEGER DEFAULT 0,
        is_show INTEGER DEFAULT 1,
        created_at TEXT
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS featured (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        post_id INTEGER NOT NULL,
        type TEXT DEFAULT 'hot',
        sort_order INTEGER DEFAULT 0,
        created_at TEXT
    )");
    $defaultAds = [
        ['D盾_防火墙', '专为IIS设计的一个主动防御的保护软件，防止网站和服务器给入侵，让服务器更安全！', 'https://www.d99net.net/', '盾', 1],
        ['护卫神防入侵软件', '新一代主机防火墙，在黑客入侵的每一个环节进行拦截，一站式解决安全威胁', 'https://www.hws.com/', '护', 2],
        ['深信服', '集成IPS泛化检测引擎、SAVE安全智能引擎、WISE语义分析引擎三大智能安全检测引擎', 'https://www.sangfor.com.cn/', '信', 3],
        ['360-WEB应用防火墙', '防御各类常见Web服务器漏洞攻击、路径穿越、扫描防护等多重动态防御。', 'https://saas.360.cn/', '防', 4],
    ];
    $now = date('Y-m-d H:i:s');
    foreach ($defaultAds as $a) {
        $stmt = $db->prepare("INSERT OR IGNORE INTO ads (title, description, url, icon, sort_order, is_show, created_at) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$a[0], $a[1], $a[2], $a[3], $a[4], 1, $now]);
    }
}

function checkMissingTables() {
    $db = getDB();
    $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='banners'")->fetchAll();
    if (empty($tables)) {
        $db->exec("CREATE TABLE banners (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            post_id INTEGER NOT NULL,
            sort_order INTEGER DEFAULT 0,
            is_show INTEGER DEFAULT 1,
            created_at TEXT
        )");
    }
    $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='ads'")->fetchAll();
    if (empty($tables)) {
        $db->exec("CREATE TABLE ads (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            url TEXT,
            icon TEXT,
            sort_order INTEGER DEFAULT 0,
            is_show INTEGER DEFAULT 1,
            created_at TEXT
        )");
    }
    $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='featured'")->fetchAll();
    if (empty($tables)) {
        $db->exec("CREATE TABLE featured (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            post_id INTEGER NOT NULL,
            type TEXT DEFAULT 'hot',
            sort_order INTEGER DEFAULT 0,
            created_at TEXT
        )");
    }
}

function checkMissingColumns() {
    $db = getDB();
    try {
        $db->query("SELECT is_sticky FROM posts LIMIT 1");
    } catch (PDOException $e) {
        $db->exec("ALTER TABLE posts ADD COLUMN is_sticky INTEGER DEFAULT 0");
    }
    try {
        $db->query("SELECT sticky_order FROM posts LIMIT 1");
    } catch (PDOException $e) {
        $db->exec("ALTER TABLE posts ADD COLUMN sticky_order INTEGER DEFAULT 0");
    }
}

function getSetting($key, $default = '') {
    $db = getDB();
    $stmt = $db->prepare("SELECT value FROM settings WHERE key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['value'] : $default;
}

function setSetting($key, $value) {
    $db = getDB();
    $stmt = $db->prepare("INSERT OR REPLACE INTO settings (key, value) VALUES (?,?)");
    $stmt->execute([$key, $value]);
}

function slugify($text) {
    $hasLatin = preg_match('/[a-zA-Z0-9]/', $text);
    if (!$hasLatin) {
        return base_convert(uniqid(), 16, 36) . substr(time(), -4);
    }
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) return base_convert(uniqid(), 16, 36) . substr(time(), -4);
    return $text;
}

function deletePostImages($content) {
    if (empty($content)) {
        error_log("deletePostImages: content is empty");
        return;
    }
    
    preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $matches);
    $urls = $matches[1] ?? [];
    preg_match_all('/<img[^>]+src=([^\s">]+)/i', $content, $matches2);
    $urls = array_merge($urls, $matches2[1] ?? []);
    
    // 使用当前文件所在目录作为根目录（自动适配任何主机）
    $rootDir = __DIR__;
    $allowedPrefix = rtrim($rootDir, '/') . '/';
    
    foreach ($urls as $url) {
        $url = trim($url, '"\'');
        
        // 跳过网络图片
        if (preg_match('/^https?:\/\//', $url)) {
            continue;
        }
        
        // 构建完整文件路径
        if (strpos($url, '/') === 0) {
            $filepath = $rootDir . $url;
        } else {
            $filepath = $rootDir . '/' . $url;
        }
        
        // 标准化路径
        $filepath = realpath($filepath);
        if ($filepath === false) {
            continue;
        }
        
        // 安全检查：确保文件路径在网站根目录内
        if (strpos($filepath, $allowedPrefix) !== 0) {
            continue;
        }
        
        // 检查并删除文件
        if (file_exists($filepath) && is_file($filepath)) {
            @unlink($filepath);
        }
    }
}

function getCategories($parentId = 0) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE parent_id = ? ORDER BY sort_order ASC, id ASC");
    $stmt->execute([$parentId]);
    return $stmt->fetchAll();
}

function getAllCategories() {
    $db = getDB();
    return $db->query("SELECT * FROM categories ORDER BY parent_id ASC, sort_order ASC, id ASC")->fetchAll();
}

function getCategoryChildren($parentId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE parent_id = ? ORDER BY sort_order ASC, id ASC");
    $stmt->execute([$parentId]);
    return $stmt->fetchAll();
}

function getCategoryBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getCategoryById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getCategoryFamilyIds($categoryId) {
    $ids = [$categoryId];
    $children = getCategoryChildren($categoryId);
    foreach ($children as $child) {
        $ids[] = $child['id'];
    }
    return $ids;
}

function getPosts($categoryId = null, $limit = 12, $offset = 0, $search = '', $isHomepage = false) {
    $db = getDB();
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_published = 1";
    $params = [];
    if ($categoryId) {
        $catIds = is_array($categoryId) ? $categoryId : [$categoryId];
        $placeholders = implode(',', array_fill(0, count($catIds), '?'));
        $sql .= " AND p.category_id IN ($placeholders)";
        $params = array_merge($params, $catIds);
    }
    if ($search) {
        $sql .= " AND (p.title LIKE ? OR p.content LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    // 修改排序逻辑：首页不用置顶排序，分类页才用
    if ($isHomepage) {
        $sql .= " ORDER BY p.created_at DESC";
    } else {
        $sql .= " ORDER BY p.is_sticky DESC, p.sticky_order ASC, p.created_at DESC";
    }
    $sql .= " LIMIT ? OFFSET ?";
    $params[] = (int)$limit;
    $params[] = (int)$offset;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getPostCount($categoryId = null, $search = '') {
    $db = getDB();
    $sql = "SELECT COUNT(*) FROM posts WHERE is_published = 1";
    $params = [];
    if ($categoryId) {
        $catIds = is_array($categoryId) ? $categoryId : [$categoryId];
        $placeholders = implode(',', array_fill(0, count($catIds), '?'));
        $sql .= " AND category_id IN ($placeholders)";
        $params = array_merge($params, $catIds);
    }
    if ($search) {
        $sql .= " AND (title LIKE ? OR content LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function getPostBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.is_published = 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getPostById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getPages($showOnly = true) {
    $db = getDB();
    $sql = "SELECT * FROM pages";
    if ($showOnly) $sql .= " WHERE is_show = 1";
    $sql .= " ORDER BY sort_order ASC";
    return $db->query($sql)->fetchAll();
}

function getPageBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM pages WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function updateViews($postId) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE posts SET views = views + 1 WHERE id = ?");
    $stmt->execute([$postId]);
}

function getHotPosts($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.id, p.title, p.slug, p.views, p.created_at, p.summary, p.content, p.category_id, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_published = 1 ORDER BY p.views DESC LIMIT ?");
    $stmt->execute([(int)$limit]);
    return $stmt->fetchAll();
}

function getRecentPosts($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.id, p.title, p.slug, p.created_at, p.summary, p.content, p.category_id, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_published = 1 ORDER BY p.created_at DESC LIMIT ?");
    $stmt->execute([(int)$limit]);
    return $stmt->fetchAll();
}

function getPrevNext($postId, $createdAt) {
    $db = getDB();
    $prev = $db->prepare("SELECT title, slug FROM posts WHERE is_published = 1 AND created_at < ? ORDER BY created_at DESC LIMIT 1");
    $prev->execute([$createdAt]);
    $next = $db->prepare("SELECT title, slug FROM posts WHERE is_published = 1 AND created_at > ? ORDER BY created_at ASC LIMIT 1");
    $next->execute([$createdAt]);
    return ['prev' => $prev->fetch(), 'next' => $next->fetch()];
}

function downloadRemoteImage($url) {
    if (!preg_match('/^https?:\/\//', $url)) return $url;
    $uploadDir = UPLOAD_DIR . 'images/' . date('Y/m') . '/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
    if (!in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp','bmp'])) $ext = 'jpg';
    $filename = date('Ymd_His') . '_' . uniqid() . '.' . $ext;
    $filepath = $uploadDir . $filename;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $data = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($httpCode == 200 && $data) {
        file_put_contents($filepath, $data);
        return str_replace(__DIR__, '', $filepath);
    }
    return $url;
}

function processContentImages($content) {
    preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $matches);
    $urls = $matches[1] ?? [];
    preg_match_all('/<img[^>]+src=([^\s">]+)/i', $content, $matches2);
    $urls = array_merge($urls, $matches2[1] ?? []);
    $processed = [];
    foreach ($urls as $url) {
        $url = trim($url, '"\'');
        if (empty($url) || isset($processed[$url])) continue;
        $processed[$url] = true;
        if (!preg_match('/^https?:\/\//', $url)) continue;
        $local = downloadRemoteImage($url);
        if ($local != $url) {
            $content = str_replace($url, $local, $content);
        }
    }
    return $content;
}

function removeExternalLinks($content) {
    if (empty($content)) return $content;
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $host = preg_replace('/:\d+$/', '', $host);
    $content = preg_replace_callback('/<a\b[^>]*href=["\']([^"\']*)["\'][^>]*>(.*?)<\/a>/is', function($matches) use ($host) {
        $href = trim($matches[1]);
        $text = $matches[2];
        if (empty($href) || $href === '#' || strpos($href, 'javascript:') === 0) {
            return $text;
        }
        if (preg_match('/^https?:\/\//', $href)) {
            $hrefHost = parse_url($href, PHP_URL_HOST);
            if ($hrefHost && $hrefHost !== $host) {
                return $text;
            }
        }
        return $matches[0];
    }, $content);
    return $content;
}

function seoTitle($title = '') {
    $template = getSetting('seo_global_title', '{title} - {site_name}');
    $siteName = getSetting('site_name', '郭智满博客');
    if ($title) {
        return str_replace(['{title}', '{site_name}'], [$title, $siteName], $template);
    }
    return $siteName;
}

function isAdmin() {
    return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . '/admin/');
        exit;
    }
}

function formatDate($date) {
    return date('Y-m-d', strtotime($date));
}

function truncate($text, $len = 120) {
    $text = strip_tags($text);
    if (mb_strlen($text) <= $len) return $text;
    return mb_substr($text, 0, $len) . '...';
}

function getAds($showOnly = true) {
    $db = getDB();
    $sql = "SELECT * FROM ads";
    if ($showOnly) $sql .= " WHERE is_show = 1";
    $sql .= " ORDER BY sort_order ASC, id ASC";
    return $db->query($sql)->fetchAll();
}

function getAdById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM ads WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getFeaturedPosts($type = 'hot', $limit = 10) {
    $db = getDB();
    $stmt = $db->prepare("SELECT f.*, p.title, p.slug, p.summary, p.content, p.category_id, p.created_at, p.views, c.name as category_name, c.slug as category_slug FROM featured f LEFT JOIN posts p ON f.post_id = p.id LEFT JOIN categories c ON p.category_id = c.id WHERE f.type = ? AND p.is_published = 1 ORDER BY f.sort_order ASC, f.id ASC LIMIT ?");
    $stmt->execute([$type, (int)$limit]);
    return $stmt->fetchAll();
}

function getFeaturedByPostId($postId, $type = 'hot') {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM featured WHERE post_id = ? AND type = ?");
    $stmt->execute([$postId, $type]);
    return $stmt->fetch();
}

function getAllFeatured($type = null) {
    $db = getDB();
    $sql = "SELECT f.*, p.title, p.slug, p.category_id, c.name as category_name FROM featured f LEFT JOIN posts p ON f.post_id = p.id LEFT JOIN categories c ON p.category_id = c.id";
    $params = [];
    if ($type) {
        $sql .= " WHERE f.type = ?";
        $params[] = $type;
    }
    $sql .= " ORDER BY f.sort_order ASC, f.id ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getBanners($showOnly = true, $limit = 5) {
    $db = getDB();
    $sql = "SELECT b.*, p.title, p.slug, p.summary, p.content, p.created_at, p.views, p.category_id, c.name as category_name, c.slug as category_slug FROM banners b LEFT JOIN posts p ON b.post_id = p.id LEFT JOIN categories c ON p.category_id = c.id";
    if ($showOnly) $sql .= " WHERE b.is_show = 1 AND p.is_published = 1";
    $sql .= " ORDER BY b.sort_order ASC, b.id ASC LIMIT ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([(int)$limit]);
    return $stmt->fetchAll();
}

function getAllBanners() {
    $db = getDB();
    $stmt = $db->query("SELECT b.*, p.title, p.slug, p.category_id, c.name as category_name FROM banners b LEFT JOIN posts p ON b.post_id = p.id LEFT JOIN categories c ON p.category_id = c.id ORDER BY b.sort_order ASC, b.id ASC");
    return $stmt->fetchAll();
}

function getBannerById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM banners WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function parseDownloads($json) {
    if (empty($json)) return [];
    $data = json_decode($json, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
        return $data;
    }
    return [['name' => '立即下载', 'url' => $json]];
}