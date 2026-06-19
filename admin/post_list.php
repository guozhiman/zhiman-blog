<?php
?>
<div class="toolbar" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;justify-content:space-between">
    <div style="display:flex;gap:12px;align-items:center">
        <a href="<?php echo BASE_URL; ?>/admin/?action=post_edit" class="btn btn-primary">+ 发布文章</a>

        <!-- 批量删除按钮 -->
        <button type="button" class="btn btn-danger" id="batch-delete-btn" style="display:none" onclick="batchDelete()">批量删除</button>

        <!-- 批量移动分类 -->
        <div id="batch-move-wrap" style="display:none;align-items:center;gap:8px">
            <select id="new-category-select">
                <option value="">选择分类</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="button" id="batch-move-btn" class="btn btn-primary" onclick="batchMove()">批量移动</button>
        </div>
    </div>

    <!-- 搜索和筛选栏 -->
    <form method="GET" action="<?php echo BASE_URL; ?>/admin/" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <input type="hidden" name="action" value="posts">
        <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="搜索文章标题..." style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg);width:200px">
        <select name="cat" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg)">
            <option value="0">所有栏目</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo (($_GET['cat'] ?? 0) == $cat['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
        <select name="status" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg)">
            <option value="">全部状态</option>
            <option value="published" <?php echo (($_GET['status'] ?? '') == 'published') ? 'selected' : ''; ?>>已发布</option>
            <option value="draft" <?php echo (($_GET['status'] ?? '') == 'draft') ? 'selected' : ''; ?>>草稿</option>
        </select>
        <select name="per_page" style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--bg)">
            <option value="10" <?php echo (($_GET['per_page'] ?? 20) == 10) ? 'selected' : ''; ?>>10条/页</option>
            <option value="20" <?php echo (($_GET['per_page'] ?? 20) == 20) ? 'selected' : ''; ?>>20条/页</option>
            <option value="50" <?php echo (($_GET['per_page'] ?? 20) == 50) ? 'selected' : ''; ?>>50条/页</option>
            <option value="100" <?php echo (($_GET['per_page'] ?? 20) == 100) ? 'selected' : ''; ?>>100条/页</option>
        </select>
        <button type="submit" class="btn btn-primary" style="padding:6px 12px">🔍 筛选</button>
        <?php if (!empty($_GET['search']) || !empty($_GET['cat']) || !empty($_GET['status'])): ?>
        <a href="<?php echo BASE_URL; ?>/admin/?action=posts" class="btn" style="padding:6px 12px">清除</a>
        <?php endif; ?>
    </form>
</div>

<!-- 动态提交表单（批量删除/移动共用） -->
<form id="batch-action-form" method="POST" action="<?php echo BASE_URL; ?>/admin/?action=posts" style="display:none">
    <input type="hidden" name="batch_delete" id="batch-delete-flag" value="">
    <input type="hidden" name="batch_move" id="batch-move-flag" value="">
    <input type="hidden" name="new_category_id" id="batch-new-cat-id" value="">
    <div id="batch-ids-container"></div>
</form>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:40px"><input type="checkbox" id="select-all" onclick="toggleSelectAll()"></th>
            <th>标题</th>
            <th>栏目</th>
            <th>浏览</th>
            <th>发布</th>
            <th>操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($posts as $p): ?>
        <tr>
            <td><input type="checkbox" name="batch_ids[]" value="<?php echo $p['id']; ?>" class="post-checkbox" onchange="updateBatchUI()"></td>
            <td>
                <a href="<?php echo BASE_URL; ?>/post/<?php echo $p['slug']; ?>" target="_blank" class="table-link"><?php echo htmlspecialchars($p['title']); ?></a>
                <?php if (!$p['is_published']): ?><span class="badge badge-warning">草稿</span><?php endif; ?>
                <?php if ($p['is_sticky']): ?><span class="badge badge-info">置顶</span><?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($p['category_name'] ?? '未分类'); ?></td>
            <td><?php echo $p['views']; ?></td>
            <td><?php echo formatDate($p['created_at']); ?></td>
            <td>
                <a href="<?php echo BASE_URL; ?>/admin/?action=post_edit&id=<?php echo $p['id']; ?>" class="btn btn-sm">编辑</a>
                <a href="<?php echo BASE_URL; ?>/admin/?action=posts&delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定删除？')">删除</a>
             </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($posts)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px 0">暂无文章，点击上方按钮发布</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<script>
function toggleSelectAll() {
    var all = document.getElementById('select-all');
    var boxes = document.querySelectorAll('.post-checkbox');
    boxes.forEach(function(b) { b.checked = all.checked; });
    updateBatchUI();
}

function getSelectedIds() {
    var checked = document.querySelectorAll('.post-checkbox:checked');
    var ids = [];
    checked.forEach(function(cb) { ids.push(cb.value); });
    return ids;
}

function updateBatchUI() {
    var ids = getSelectedIds();
    var count = ids.length;

    // 批量删除按钮
    var delBtn = document.getElementById('batch-delete-btn');
    delBtn.style.display = count > 0 ? 'inline-flex' : 'none';
    delBtn.textContent = '批量删除 (' + count + ')';

    // 批量移动UI
    var moveWrap = document.getElementById('batch-move-wrap');
    moveWrap.style.display = count > 0 ? 'inline-flex' : 'none';
}

function fillBatchForm(ids) {
    var container = document.getElementById('batch-ids-container');
    var html = '';
    ids.forEach(function(id) {
        html += '<input type="hidden" name="batch_ids[]" value="' + id + '">';
    });
    container.innerHTML = html;
}

function batchDelete() {
    var ids = getSelectedIds();
    if (ids.length === 0) return;
    if (!confirm('确定删除选中的 ' + ids.length + ' 篇文章？此操作不可恢复！')) return;

    document.getElementById('batch-delete-flag').value = '1';
    document.getElementById('batch-move-flag').value = '';
    document.getElementById('batch-new-cat-id').value = '';
    fillBatchForm(ids);
    document.getElementById('batch-action-form').submit();
}

function batchMove() {
    var ids = getSelectedIds();
    if (ids.length === 0) return;

    var select = document.getElementById('new-category-select');
    var newCatId = select.value;
    if (!newCatId) {
        alert('请选择要移动到的分类');
        return;
    }
    if (!confirm('确定将选中的 ' + ids.length + ' 篇文章移动到该分类吗？')) return;

    document.getElementById('batch-delete-flag').value = '';
    document.getElementById('batch-move-flag').value = '1';
    document.getElementById('batch-new-cat-id').value = newCatId;
    fillBatchForm(ids);
    document.getElementById('batch-action-form').submit();
}

// 页面加载时初始化
document.addEventListener('DOMContentLoaded', function() {
    updateBatchUI();
});
</script>

<?php if ($totalPages > 1): ?>
<div class="pagination" style="margin-top:20px;display:flex;gap:10px;align-items:center;justify-content:center">
    <?php if ($page > 1): ?>
    <a href="<?php echo BASE_URL; ?>/admin/?action=posts&page=<?php echo $page - 1; ?>&search=<?php echo urlencode($_GET['search'] ?? ''); ?>&cat=<?php echo $_GET['cat'] ?? 0; ?>&status=<?php echo $_GET['status'] ?? ''; ?>&per_page=<?php echo $perPage; ?>" class="btn btn-sm">上一页</a>
    <?php endif; ?>
    <span style="color:var(--text-muted);font-size:13px">第 <?php echo $page; ?> / <?php echo $totalPages; ?> 页 (共 <?php echo $total; ?> 篇)</span>
    <?php if ($page < $totalPages): ?>
    <a href="<?php echo BASE_URL; ?>/admin/?action=posts&page=<?php echo $page + 1; ?>&search=<?php echo urlencode($_GET['search'] ?? ''); ?>&cat=<?php echo $_GET['cat'] ?? 0; ?>&status=<?php echo $_GET['status'] ?? ''; ?>&per_page=<?php echo $perPage; ?>" class="btn btn-sm">下一页</a>
    <?php endif; ?>
</div>
<?php endif; ?>