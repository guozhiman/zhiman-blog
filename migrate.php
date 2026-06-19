<?php
require_once __DIR__ . '/functions.php';

if (!file_exists(DB_PATH)) initDB();

$xmlFile = __DIR__ . '/wordpress.xml';
if (!file_exists($xmlFile)) {
    die('找不到 wordpress.xml，请把WP导出的XML文件放到项目根目录并命名为 wordpress.xml');
}

libxml_use_internal_errors(true);
$xml = simplexml_load_file($xmlFile);
if (!$xml) {
    die('XML解析失败');
}

$ns = $xml->getNamespaces(true);
$channel = $xml->channel;
$db = getDB();
$migrated = 0;
$failedImages = [];

// 导入分类
$catMap = [];
$wpCategories = $channel->xpath('//wp:category');
if (!empty($wpCategories)) {
    foreach ($wpCategories as $cat) {
        $catNames = $cat->xpath('wp:cat_name');
        $catSlugs = $cat->xpath('wp:category_nicename');
        $name = !empty($catNames) ? (string)$catNames[0] : '';
        $slug = !empty($catSlugs) ? (string)$catSlugs[0] : '';
        if (empty($name) || empty($slug)) continue;
        $stmt = $db->prepare("INSERT OR IGNORE INTO categories (name, slug, description, sort_order) VALUES (?, ?, '', 0)");
        $stmt->execute([$name, $slug]);
        $stmt = $db->prepare("SELECT id FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        $catMap[$slug] = $stmt->fetchColumn();
    }
}

// 导入文章
foreach ($channel->item as $item) {
    $wpNs = $item->children('wp', true);
    $contentNs = $item->children('content', true);
    
    $postType = (string)$wpNs->post_type;
    $status = (string)$wpNs->status;
    if ($postType !== 'post' || $status !== 'publish') continue;
    
    $title = (string)$item->title;
    $slug = (string)$wpNs->post_name;
    if (empty($slug)) $slug = slugify($title);
    $content = (string)$contentNs->encoded;
    $date = date('Y-m-d H:i:s', strtotime((string)$item->pubDate));
    
    // 获取分类 - 遍历文章的所有category，找到匹配的分类
    $catId = 0; // 0表示未分类
    foreach ($item->category as $cat) {
        // 尝试多种方式获取分类slug
        $catSlug = '';
        $catName = '';
        
        // 方式1: nicename属性
        if (isset($cat['nicename'])) {
            $catSlug = (string)$cat['nicename'];
        }
        // 方式2: 分类的domain属性
        if (empty($catSlug) && isset($cat['domain']) && (string)$cat['domain'] === 'category') {
            $catSlug = slugify((string)$cat);
        }
        // 方式3: 直接用分类名转slug
        if (empty($catSlug)) {
            $catSlug = slugify((string)$cat);
        }
        
        if (!empty($catSlug) && isset($catMap[$catSlug])) {
            $catId = $catMap[$catSlug];
            break;
        }
        // 也尝试用分类名匹配
        $catName = (string)$cat;
        $nameSlug = slugify($catName);
        if (isset($catMap[$nameSlug])) {
            $catId = $catMap[$nameSlug];
            break;
        }
    }
    
    // 如果还是没找到分类，尝试通过category元素的文本内容匹配
    if ($catId == 0) {
        foreach ($item->category as $cat) {
            $catName = trim((string)$cat);
            if (!empty($catName)) {
                // 尝试查找已导入的分类中是否有匹配的
                $stmt = $db->prepare("SELECT id FROM categories WHERE name = ? OR slug = ?");
                $stmt->execute([$catName, slugify($catName)]);
                $foundId = $stmt->fetchColumn();
                if ($foundId) {
                    $catId = $foundId;
                    break;
                }
            }
        }
    }
    
    // 下载远程图片
    preg_match_all('/<img[^>]+src=["\'](https?:\/\/[^"\']+)["\'][^>]*>/i', $content, $matches);
    if (!empty($matches[1])) {
        foreach ($matches[1] as $url) {
            $local = downloadRemoteImage($url);
            if ($local != $url) {
                $content = str_replace($url, $local, $content);
            } else {
                $failedImages[] = $url;
            }
        }
    }
    
    $summary = mb_substr(strip_tags($content), 0, 200) . '...';
    $stmt = $db->prepare("INSERT OR IGNORE INTO posts (title, slug, content, summary, category_id, is_published, created_at, updated_at, views) VALUES (?, ?, ?, ?, ?, 1, ?, ?, 0)");
    $stmt->execute([$title, $slug, $content, $summary, $catId, $date, $date]);
    if ($stmt->rowCount() > 0) $migrated++;
}

echo "<h2>迁移完成！</h2>";
echo "<p>共导入 {$migrated} 篇文章</p>";
if ($failedImages) {
    echo "<p>图片下载失败 " . count($failedImages) . " 个：</p>";
    foreach ($failedImages as $url) echo htmlspecialchars($url) . "<br>";
}
echo "<p><a href='" . BASE_URL . "/admin/'>进入后台</a> | 默认账号 admin / admin123</p>";
