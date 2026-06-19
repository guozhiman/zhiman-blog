<?php
http_response_code(404);
$pageTitle = '页面未找到';
include __DIR__ . '/header.php';
?>
<div class="empty-state">
    <h1>404</h1>
    <p style="font-size:18px;margin-bottom:24px">页面未找到</p>
    <a href="<?php echo BASE_URL; ?>/" style="display:inline-block;padding:10px 24px;background:var(--accent);color:#fff;border-radius:8px;text-decoration:none">返回首页</a>
</div>
<?php include __DIR__ . '/footer.php'; ?>
