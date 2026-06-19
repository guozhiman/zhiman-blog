<?php
$seoTitle = $page['seo_title'] ?? $page['title'];
$seoDescription = $page['seo_description'] ?? '';
$seoKeywords = $page['seo_keywords'] ?? '';
$pageTitle = $page['title'];
include __DIR__ . '/header.php';
?>
<div class="page-detail">
    <div class="breadcrumb">
        <a href="<?php echo BASE_URL; ?>/">首页</a>
        <span>›</span>
        <span><?php echo htmlspecialchars($page['title']); ?></span>
    </div>
    <h1 class="page-title"><?php echo htmlspecialchars($page['title']); ?></h1>
    <div class="page-content">
        <?php echo $page['content']; ?>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
