<?php
// $pageTitle 已在 index.php 中设置，无需重复包含 header/footer
?>

<div style="margin-bottom: 20px; text-align: right;">
    <a href="<?php echo BASE_URL; ?>/admin/?action=category_edit" class="btn btn-primary">+ 新增栏目</a>
</div>

<?php
// 获取所有分类
$catResult = $db->query("SELECT * FROM categories ORDER BY parent_id ASC, sort_order ASC, id ASC");
$categories = $catResult ? $catResult->fetchAll() : [];

$catMap = [];
$depthMap = [];
foreach ($categories as $c) {
    $catMap[$c['id']] = $c;
}

foreach ($categories as $c) {
    $depth = 0;
    $pid = $c['parent_id'];
    while ($pid > 0 && isset($catMap[$pid])) {
        $depth++;
        $pid = $catMap[$pid]['parent_id'];
    }
    $depthMap[$c['id']] = $depth;
}

function buildTree($categories, $parentId = 0) {
    $result = [];
    foreach ($categories as $cat) {
        if ($cat['parent_id'] == $parentId) {
            $result[] = $cat;
            $children = buildTree($categories, $cat['id']);
            foreach ($children as $child) {
                $result[] = $child;
            }
        }
    }
    return $result;
}

$sortedCats = buildTree($categories);
?>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:60px">排序</th>
            <th>栏目名称</th>
            <th style="width:100px">层级</th>
            <th>别名</th>
            <th style="width:80px">文章数</th>
            <th style="width:140px">操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($sortedCats as $cat): 
            $stmt2 = $db->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
            $stmt2->execute([$cat['id']]);
            $postCount = $stmt2->fetchColumn();
            
            $depth = $depthMap[$cat['id']] ?? 0;
            $isChild = $depth > 0;
            $parentName = ($isChild && isset($catMap[$cat['parent_id']])) ? $catMap[$cat['parent_id']]['name'] : '';
        ?>
        <tr>
            <td style="text-align:center"><?php echo $cat['sort_order']; ?></td>
            <td style="padding-left: <?php echo 12 + $depth * 24; ?>px;">
                <?php if ($isChild): ?>
                <span style="color:#6b7280;margin-right:4px;">└─</span>
                <?php endif; ?>
                <strong><?php echo htmlspecialchars($cat['name']); ?></strong>
            </td>
            <td style="text-align:center">
                <?php if ($isChild): ?>
                <span class="badge badge-success"><?php echo htmlspecialchars($parentName); ?></span>
                <?php else: ?>
                <span class="badge badge-warning">一级栏目</span>
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($cat['slug']); ?></td>
            <td style="text-align:center"><?php echo $postCount; ?></td>
            <td style="text-align:center;white-space:nowrap;">
                <a href="<?php echo BASE_URL; ?>/admin/?action=category_edit&id=<?php echo $cat['id']; ?>" class="btn btn-sm">编辑</a>
                <a href="<?php echo BASE_URL; ?>/admin/?action=categories&delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定删除？')">删除</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>