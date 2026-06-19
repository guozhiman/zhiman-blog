<?php
?>
<div class="toolbar" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
    <a href="<?php echo BASE_URL; ?>/admin/?action=page_edit" class="btn btn-primary">+ 新建页面</a>
</div>

<div class="card" style="margin-bottom:20px;background:rgba(59,130,246,0.05);border-color:rgba(59,130,246,0.2)">
    <h4>📖 页面管理使用说明</h4>
    <p style="font-size:14px;color:var(--text-muted);line-height:1.8;margin-top:8px">
        页面是独立的内容页面，不归属于任何栏目。创建后可通过 <strong style="color:var(--accent)">/page/别名</strong> 访问。<br>
        例如：创建一个标题为"关于站长"、别名为"about"的页面，访问地址为：<strong style="color:var(--accent)"><?php echo BASE_URL; ?>/page/about</strong><br>
        勾选"显示在导航"后，页面链接会自动显示在网站底部导航中。
    </p>
</div>

<table class="data-table">
    <thead>
        <tr><th>标题</th><th>访问地址</th><th>排序</th><th>导航</th><th>操作</th></tr>
    </thead>
    <tbody>
        <?php foreach ($pages as $p): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars($p['title']); ?></strong></td>
            <td><a href="<?php echo BASE_URL; ?>/page/<?php echo $p['slug']; ?>" target="_blank" style="color:var(--accent);font-size:13px"><?php echo BASE_URL; ?>/page/<?php echo $p['slug']; ?></a></td>
            <td><?php echo $p['sort_order']; ?></td>
            <td><?php echo $p['is_show'] ? '<span class="badge badge-success">显示</span>' : '<span class="badge badge-warning">隐藏</span>'; ?></td>
            <td>
                <a href="<?php echo BASE_URL; ?>/admin/?action=page_edit&id=<?php echo $p['id']; ?>" class="btn btn-sm">编辑</a>
                <a href="<?php echo BASE_URL; ?>/admin/?action=pages&delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定删除？')">删除</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($pages)): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:40px 0">暂无页面，点击上方按钮创建</td></tr>
        <?php endif; ?>
    </tbody>
</table>
