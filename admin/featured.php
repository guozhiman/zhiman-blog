<?php
// 处理添加推荐
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['post_id']) && !empty($_POST['ftype'])) {
    $pid = intval($_POST['post_id']);
    $ftype = in_array($_POST['ftype'], ['hot', 'pick']) ? $_POST['ftype'] : 'hot';
    $sortOrder = intval($_POST['sort_order'] ?? 0);
    // 检查是否已存在
    $exists = $db->prepare("SELECT COUNT(*) FROM featured WHERE post_id = ? AND type = ?");
    $exists->execute([$pid, $ftype]);
    if ($exists->fetchColumn() == 0) {
        $db->prepare("INSERT INTO featured (post_id, type, sort_order, created_at) VALUES (?,?,?,?)")
            ->execute([$pid, $ftype, $sortOrder, date('Y-m-d H:i:s')]);
    }
    header('Location: ' . BASE_URL . '/admin/?action=featured');
    exit;
}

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
    <h3 style="font-size:16px;font-weight:600">添加推荐文章</h3>
</div>

<div class="card" style="margin-bottom:24px">
    <!-- 搜索和筛选栏 -->
    <div style="margin-bottom:16px;padding:12px;background:var(--bg-secondary);border-radius:8px">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
            <input type="hidden" name="action" value="featured">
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
                <a href="<?php echo BASE_URL; ?>/admin/?action=featured" class="btn" style="margin-top:26px">清除</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <form method="POST" action="<?php echo BASE_URL; ?>/admin/?action=featured" class="form-row" style="align-items:flex-end">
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
            <small style="color:var(--text-muted)">💡 提示：点击选择一篇文章</small>
        </div>
        <div class="form-group" style="flex:1">
            <label>推荐类型</label>
            <select name="ftype">
                <option value="hot">🔥 热点推荐（首页大图）</option>
                <option value="pick">📋 今日精选（侧边栏）</option>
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
</div>

<div class="form-layout">
    <!-- 热点推荐 -->
    <div class="form-main">
        <div class="card">
            <h4>🔥 热点推荐（首页大图区域）</h4>
            <table class="data-table">
                <thead><tr><th>排序</th><th>文章标题</th><th>栏目</th><th>操作</th></tr></thead>
                <tbody>
                    <?php foreach ($featuredHot as $f): ?>
                    <tr>
                        <td><?php echo $f['sort_order']; ?></td>
                        <td><a href="<?php echo BASE_URL; ?>/post/<?php echo $f['slug']; ?>" target="_blank" class="table-link"><?php echo htmlspecialchars($f['title']); ?></a></td>
                        <td><?php echo htmlspecialchars($f['category_name'] ?? '未分类'); ?></td>
                        <td><a href="<?php echo BASE_URL; ?>/admin/?action=featured&delete=<?php echo $f['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定移除？')">移除</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($featuredHot)): ?>
                    <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:24px 0">暂无热点推荐文章</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- 今日精选 -->
    <div class="form-sidebar" style="width:420px">
        <div class="card">
            <h4>📋 今日精选（首页侧边栏）</h4>
            <table class="data-table">
                <thead><tr><th>排序</th><th>文章标题</th><th>操作</th></tr></thead>
                <tbody>
                    <?php foreach ($featuredPick as $f): ?>
                    <tr>
                        <td><?php echo $f['sort_order']; ?></td>
                        <td><a href="<?php echo BASE_URL; ?>/post/<?php echo $f['slug']; ?>" target="_blank" class="table-link"><?php echo htmlspecialchars(mb_substr($f['title'], 0, 30)); ?>...</a></td>
                        <td><a href="<?php echo BASE_URL; ?>/admin/?action=featured&delete=<?php echo $f['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定移除？')">移除</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($featuredPick)): ?>
                    <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:24px 0">暂无今日精选文章</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>