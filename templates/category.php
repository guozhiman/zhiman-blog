<?php
$currentNav = 'category';
$currentCategory = $category['slug'];
$seoTitle = $category['seo_title'] ?? $category['name'];
$seoDescription = $category['seo_description'] ?? $category['description'] ?? '';
$seoKeywords = $category['seo_keywords'] ?? '';
$pageTitle = $category['name'];
include __DIR__ . '/header.php';
?>
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo BASE_URL; ?>/">首页</a>
        <span>›</span>
        <span><?php echo htmlspecialchars($category['name']); ?></span>
    </div>
    <h1><?php echo htmlspecialchars($category['name']); ?></h1>
    <?php if ($category['description']): ?>
    <p class="page-desc"><?php echo htmlspecialchars($category['description']); ?></p>
    <?php endif; ?>
</div>

<div class="post-list">
    <?php foreach ($posts as $post): 
        preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $post['content'], $m);
        $thumb = $m[1] ?? '';
    ?>
    <div class="post-item">
        <a href="<?php echo BASE_URL; ?>/post/<?php echo $post['slug']; ?>" class="post-thumb-wrap">
            <?php if ($thumb): ?>
            <img src="<?php echo $thumb; ?>" alt="" class="post-thumb">
            <?php else: ?>
            <div class="post-thumb" style="background:linear-gradient(135deg,var(--accent),#a78bfa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px">
                <?php echo htmlspecialchars(mb_substr($post['category_name'] ?? '文章', 0, 4)); ?>
            </div>
            <?php endif; ?>
            <span class="post-thumb-tag"><?php echo htmlspecialchars($category['name']); ?></span>
        </a>
        <div class="post-body">
            <h3 class="post-title">
                <?php if ($post['is_sticky'] == 1): ?>
                <span class="sticky-tag">📌 置顶</span>
                <?php endif; ?>
                <a href="<?php echo BASE_URL; ?>/post/<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
            </h3>
            <p class="post-excerpt"><?php echo htmlspecialchars(truncate(strip_tags($post['content']), 160)); ?></p>
            <div class="post-meta-line">
                <span style="width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#a78bfa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:10px;font-weight:700">Z</span>
                <span>郭智满</span>
                <span>·</span>
                <span><?php echo formatDate($post['created_at']); ?></span>
                <span>·</span>
                <span>👁️ <?php echo $post['views']; ?></span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($posts)): ?>
<div class="empty-state">
    <p style="font-size:18px;margin-bottom:16px">该栏目暂无文章</p>
</div>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($page > 1): ?>
    <a href="<?php echo BASE_URL; ?>/category/<?php echo $category['slug']; ?>?page=<?php echo $page - 1; ?>">上一页</a>
    <?php endif; ?>
    <span>第 <?php echo $page; ?> / <?php echo $totalPages; ?> 页</span>
    <?php if ($page < $totalPages): ?>
    <a href="<?php echo BASE_URL; ?>/category/<?php echo $category['slug']; ?>?page=<?php echo $page + 1; ?>">下一页</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>