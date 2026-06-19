<?php
?>
<div class="toolbar">
    <a href="<?php echo BASE_URL; ?>/admin/?action=ad_edit" class="btn btn-primary">+ 新增广告</a>
</div>

<style>
/* 广告管理表格专用样式 */
.ads-table {
    width: 100%;
    border-collapse: collapse;
}

.ads-table th,
.ads-table td {
    padding: 12px 12px;
    text-align: left;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}

.ads-table th {
    background: rgba(255, 255, 255, 0.03);
    font-weight: 600;
    color: #9ca3af;
    font-size: 13px;
}

.ads-table td {
    color: #e5e7eb;
}

/* 固定列宽 */
.ads-table th:nth-child(1),
.ads-table td:nth-child(1) {
    width: 60px;
    text-align: center;
}

.ads-table th:nth-child(2),
.ads-table td:nth-child(2) {
    width: 160px;
}

.ads-table th:nth-child(3),
.ads-table td:nth-child(3) {
    width: auto;
}

.ads-table th:nth-child(4),
.ads-table td:nth-child(4) {
    width: 80px;
    text-align: center;
}

.ads-table th:nth-child(5),
.ads-table td:nth-child(5) {
    width: 60px;
    text-align: center;
}

.ads-table th:nth-child(6),
.ads-table td:nth-child(6) {
    width: 70px;
    text-align: center;
}

.ads-table th:nth-child(7),
.ads-table td:nth-child(7) {
    width: 130px;
    text-align: center;
    white-space: nowrap;
}

/* 广告图标样式 */
.ad-icon {
    display: inline-flex;
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, var(--accent), #8b5cf6);
    border-radius: 8px;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
}

/* 描述文字截断 */
.ad-desc {
    display: block;
    max-width: 280px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #9ca3af;
    font-size: 13px;
}

/* 链接按钮 */
.ad-link {
    color: #60a5fa;
    text-decoration: none;
    padding: 4px 8px;
    border-radius: 4px;
    background: rgba(96, 165, 250, 0.1);
    display: inline-block;
}

.ad-link:hover {
    background: rgba(96, 165, 250, 0.2);
    color: #93c5fd;
}

/* 操作按钮 */
.action-btns {
    display: flex;
    gap: 6px;
    justify-content: center;
}
</style>

<table class="ads-table">
    <thead>
        <tr>
            <th>排序</th>
            <th>标题</th>
            <th>描述</th>
            <th>链接</th>
            <th>图标</th>
            <th>显示</th>
            <th>操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($ads as $ad): ?>
        <tr>
            <td style="text-align:center"><?php echo $ad['sort_order']; ?></td>
            <td><strong style="color:#f3f4f6;"><?php echo htmlspecialchars($ad['title']); ?></strong></td>
            <td>
                <span class="ad-desc" title="<?php echo htmlspecialchars($ad['description'] ?? ''); ?>">
                    <?php 
                    $desc = htmlspecialchars($ad['description'] ?? '');
                    echo mb_strlen($desc) > 35 ? mb_substr($desc, 0, 35) . '...' : $desc;
                    ?>
                </span>
            </td>
            <td style="text-align:center">
                <?php if (!empty($ad['url'])): ?>
                <a href="<?php echo htmlspecialchars($ad['url']); ?>" target="_blank" class="ad-link">查看</a>
                <?php else: ?>
                <span style="color:#6b7280;">-</span>
                <?php endif; ?>
            </td>
            <td style="text-align:center">
                <div class="ad-icon">
                    <?php echo htmlspecialchars(mb_substr($ad['icon'] ?? '广', 0, 2)); ?>
                </div>
            </td>
            <td style="text-align:center">
                <?php echo $ad['is_show'] ? '<span class="badge badge-success">显示</span>' : '<span class="badge badge-warning">隐藏</span>'; ?>
            </td>
            <td style="text-align:center">
                <div class="action-btns">
                    <a href="<?php echo BASE_URL; ?>/admin/?action=ad_edit&id=<?php echo $ad['id']; ?>" class="btn btn-sm" style="background:rgba(59,130,246,0.15);color:#60a5fa;">编辑</a>
                    <a href="<?php echo BASE_URL; ?>/admin/?action=ads&delete=<?php echo $ad['id']; ?>" class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:#f87171;" onclick="return confirm('确定删除？')">删除</a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($ads)): ?>
        <tr><td colspan="7" style="text-align:center;color:#6b7280;padding:40px 0">暂无广告，点击上方按钮添加</td></tr>
        <?php endif; ?>
    </tbody>
</table>