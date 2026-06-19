<?php
$currentNav = '';

// 强制 SEO（无视后台统一设置）
$seoTitle = ($post['seo_title'] ?? '') ?: $post['title'] . ' - 郭智满博客 | Docker NAS 开源技术';
$seoDescription = ($post['seo_description'] ?? '') ?: mb_substr(strip_tags($post['content']), 0, 150) . ' - 郭智满原创技术文章';
$seoKeywords = ($post['seo_keywords'] ?? '') ?: '郭智满,郭智满博客,' . str_replace(' ', ',', $post['title']);

$pageTitle = $post['title'];

include __DIR__ . '/header.php';
?>

<div class="post-detail">

    <!-- 面包屑 -->
    <div class="post-breadcrumb">
        <a href="<?php echo BASE_URL; ?>/">首页</a>
        <span>›</span>
        <?php if ($post['category_name']): ?>
        <a href="<?php echo BASE_URL; ?>/category/<?php echo $post['category_slug']; ?>">
            <?php echo htmlspecialchars($post['category_name']); ?>
        </a>
        <span>›</span>
        <?php endif; ?>
        <span><?php echo htmlspecialchars($post['title']); ?></span>
    </div>

    <!-- 文章头部 -->
    <div class="post-header-detail">
        <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="post-meta-bar">
            <?php if ($post['category_name']): ?>
            <span class="meta-tag"><?php echo htmlspecialchars($post['category_name']); ?></span>
            <?php endif; ?>
            <span>✍️ 郭智满</span>
            <span>📅 <?php echo formatDate($post['created_at']); ?></span>
            <span>👁️ <?php echo $post['views']; ?> 阅读</span>
        </div>
    </div>

    <!-- 文章正文（修复图片间距） -->
    <div class="post-content">
        <?php 
        $content = $post['content'];

        // 强制给所有图片添加内联样式，缩小间距
        $content = preg_replace('/<img(.*?)>/i', '<img style="max-width:100%; height:auto; margin:6px 0; display:block; border-radius:8px;" $1>', $content);

        echo $content;
        ?>
    </div>

    <!-- 👇 作者信息块（放在文章正文下方） -->
    <div style="background:#f5f6f8; padding:14px 18px; border-radius:10px; margin:24px 0 16px 0; border-left:4px solid #4f8cff; font-size:14px; line-height:1.6;">
        <div style="font-weight:600; margin-bottom:6px;">✍️ 作者：郭智满</div>
        <div>本文首发于 <strong>郭智满博客</strong>（<a href="<?php echo BASE_URL; ?>" style="color:#4f8cff; text-decoration:none;">www.zhiman.vip</a>）</div>
        <div style="color:#666; margin-top:4px;">📌 转载无需授权，请保留原文出处。</div>
    </div>

    <!-- 下载区域（如果有） -->
    <?php 
    $downloads = parseDownloads($post['download_url']);
    if (!empty($downloads)): 
    ?>
    <div class="download-box">
        <h4>📦 资源下载</h4>
        <?php foreach ($downloads as $dl): ?>
        <a href="<?php echo htmlspecialchars($dl['url']); ?>" class="btn-download" target="_blank" rel="nofollow">
            ⬇️ <?php echo htmlspecialchars($dl['name']); ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- 上下篇导航 -->
    <div class="post-nav">
        <?php if ($prevNext['prev']): ?>
        <a href="<?php echo BASE_URL; ?>/post/<?php echo $prevNext['prev']['slug']; ?>">
            <span>上一篇</span>
            <strong><?php echo htmlspecialchars($prevNext['prev']['title']); ?></strong>
        </a>
        <?php else: ?>
        <a href="<?php echo BASE_URL; ?>/">
            <span>返回首页</span>
            <strong>郭智满博客</strong>
        </a>
        <?php endif; ?>
        
        <?php if ($prevNext['next']): ?>
        <a href="<?php echo BASE_URL; ?>/post/<?php echo $prevNext['next']['slug']; ?>">
            <span>下一篇</span>
            <strong><?php echo htmlspecialchars($prevNext['next']['title']); ?></strong>
        </a>
        <?php else: ?>
        <a href="<?php echo BASE_URL; ?>/">
            <span>返回首页</span>
            <strong>郭智满博客</strong>
        </a>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . '/footer.php'; ?>