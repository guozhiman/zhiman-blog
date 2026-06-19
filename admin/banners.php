<?php
// ========== 获取搜索和筛选参数 ==========
$searchKeyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$selectedCategory = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

// 使用 $allPosts（已在 index.php 中查询好）
// 如果有搜索或筛选，手动过滤
$filteredPosts = $allPosts;
if ($searchKeyword !== '' || $selectedCategory > 0) {
    $filtered = [];
    foreach ($allPosts as $post) {
        if ($selectedCategory > 0 && $post['category_id'] != $selectedCategory) {
            continue;
        }
        if ($searchKeyword !== '' && stripos($post['title'], $searchKeyword) === false) {
            continue;
        }
        $filtered[] = $post;
    }
    $filteredPosts = $filtered;
}

// 为文章补充分类名称（用于下拉框分组）
$categoryNames = [];
foreach ($categories as $cat) {
    $categoryNames[$cat['id']] = $cat['name'];
}
foreach ($filteredPosts as &$post) {
    $post['category_name'] = $categoryNames[$post['category_id']] ?? '未分类';
}
?>
<div class="toolbar">
    <h3 style="font-size:16px;font-weight:600">首页大图轮播管理</h3>
</div>

<div class="card" style="margin-bottom:20px;background:rgba(59,130,246,0.05);border-color:rgba(59,130,246,0.2)">
    <h4>📖 使用说明</h4>
    <p style="font-size:14px;color:var(--text-muted);line-height:1.8;margin-top:8px">
        选择文章添加到轮播列表，前台首页大图区域会自动轮播展示。<br>
        轮播数量控制前台同时展示的最大轮播数量，超出部分在后台保留但前台不显示。
    </p>
</div>

<!-- 添加轮播 + 数量设置 -->
<div class="card" style="margin-bottom:24px">
    <!-- 搜索和筛选栏 -->
    <div style="margin-bottom:16px;padding:12px;background:var(--bg-secondary);border-radius:8px">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
            <input type="hidden" name="action" value="banners">
            <div class="form-group" style="flex:2;margin-bottom:0">
                <label>搜索文章</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($searchKeyword); ?>" placeholder="输入文章标题关键词..." style="width:100%">
            </div>
            <div class="form-group" style="flex:1;margin-bottom:0">
                <label>按栏目筛选</label>
                <select name="cat">
                    <option value="0">所有栏目</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $selectedCategory == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="flex:0;margin-bottom:0">
                <button type="submit" class="btn btn-primary" style="margin-top:26px">🔍 筛选</button>
                <?php if ($searchKeyword !== '' || $selectedCategory > 0): ?>
                <a href="<?php echo BASE_URL; ?>/admin/?action=banners" class="btn" style="margin-top:26px">清除</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <form method="POST" action="<?php echo BASE_URL; ?>/admin/?action=banners" class="form-row" style="align-items:flex-end;margin-bottom:20px">
        <div class="form-group" style="flex:2">
            <label>选择文章 <span style="color:var(--text-muted);font-weight:normal">（共<?php echo count($filteredPosts); ?>篇，可搜索筛选）</span></label>
            <select name="post_id" required size="8" style="height:auto;min-height:150px">
                <option value="">-- 请选择一篇文章 --</option>
                <?php 
                $currentCat = '';
                foreach ($filteredPosts as $p): 
                    $catName = $p['category_name'];
                    if ($currentCat != $catName) {
                        if ($currentCat !== '') echo '</optgroup>';
                        $currentCat = $catName;
                        echo '<optgroup label="📁 ' . htmlspecialchars($currentCat) . '">';
                    }
                ?>
                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars(mb_substr($p['title'], 0, 80)); ?></option>
                <?php endforeach; ?>
                <?php if ($currentCat !== '') echo '</optgroup>'; ?>
            </select>
        </div>
        <div class="form-group" style="flex:1">
            <label>排序</label>
            <input type="number" name="sort_order" value="0">
        </div>
        <div class="form-group" style="flex:0">
            <button type="submit" class="btn btn-primary">添加</button>
        </div>
    </form>

    <form method="POST" action="<?php echo BASE_URL; ?>/admin/?action=banners" class="form-row" style="align-items:flex-end;border-top:1px solid var(--border);padding-top:16px">
        <input type="hidden" name="banner_count" value="1">
        <div class="form-group" style="flex:1;margin-bottom:0">
            <label>轮播数量（前台显示几个轮播）</label>
            <input type="number" name="banner_count" value="<?php echo $bannerCount; ?>" min="1" max="10">
        </div>
        <div class="form-group" style="flex:0;margin-bottom:0">
            <button type="submit" class="btn btn-primary">保存</button>
        </div>
    </form>
</div>

<div class="card">
    <h4>🎠 轮播列表（共 <?php echo count($banners); ?> 个，前台显示 <?php echo $bannerCount; ?> 个）</h4>
    <table class="data-table">
        <thead>
            <tr><th>排序</th><th>文章标题</th><th>栏目</th><th>状态</th><th>操作</th></tr>
        </thead>
        <tbody>
            <?php foreach ($banners as $i => $b): ?>
            <tr style="<?php echo $i >= $bannerCount ? 'opacity:0.5' : ''; ?>">
                <td><?php echo $b['sort_order']; ?></td>
                <td><a href="<?php echo BASE_URL; ?>/post/<?php echo $b['slug']; ?>" target="_blank" class="table-link"><?php echo htmlspecialchars($b['title']); ?></a></td>
                <td><?php echo htmlspecialchars($b['category_name'] ?? '未分类'); ?></td>
                <td>
                    <?php if ($i < $bannerCount): ?>
                    <span class="badge badge-success">显示</span>
                    <?php else: ?>
                    <span class="badge badge-warning">超出</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?php echo BASE_URL; ?>/admin/?action=banners&delete=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定移除？')">移除</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($banners)): ?>
            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px 0">暂无轮播，请从上方添加</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>