<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-icon">📝</div>
        <div>
            <div class="stat-num"><?php echo $postCount; ?></div>
            <div class="stat-label">文章</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📁</div>
        <div>
            <div class="stat-num"><?php echo $catCount; ?></div>
            <div class="stat-label">栏目</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📄</div>
        <div>
            <div class="stat-num"><?php echo $pageCount; ?></div>
            <div class="stat-label">页面</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👁️</div>
        <div>
            <div class="stat-num"><?php echo number_format($viewCount); ?></div>
            <div class="stat-label">总浏览</div>
        </div>
    </div>
</div>

<div class="form-layout">
    <div class="form-main">
        <div class="card">
            <h4>📋 最新文章</h4>
            <table class="data-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th>标题</th>
                        <th style="width: 100px;">日期</th>
                        <th style="width: 80px;">操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPosts as $p): ?>
                    <tr>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/admin/?action=post_edit&id=<?php echo $p['id']; ?>" class="table-link" style="display: inline-block; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?php 
                                $title = htmlspecialchars($p['title']);
                                if (mb_strlen($title) > 30) {
                                    echo mb_substr($title, 0, 30) . '...';
                                } else {
                                    echo $title;
                                }
                                ?>
                            </a>
                        </td>
                        <td style="white-space: nowrap;"><?php echo formatDate($p['created_at']); ?></td>
                        <td style="white-space: nowrap;">
                            <a href="<?php echo BASE_URL; ?>/admin/?action=post_edit&id=<?php echo $p['id']; ?>" class="btn btn-sm">编辑</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentPosts)): ?>
                    <tr>
                        <td colspan="3" style="text-align:center;color:var(--text-muted);padding: 40px 0;">暂无文章</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="form-sidebar" style="width:320px">
        <div class="sidebar-section">
            <h4>🔥 热门文章</h4>
            <?php foreach ($hotPosts as $p): ?>
            <div style="padding: 12px 0; border-bottom: 1px solid var(--border);">
                <a href="<?php echo BASE_URL; ?>/admin/?action=post_edit&id=<?php echo $p['id']; ?>" class="table-link" style="font-size: 13px; font-weight: 500; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <?php 
                    $title = htmlspecialchars($p['title']);
                    if (mb_strlen($title) > 28) {
                        echo mb_substr($title, 0, 28) . '...';
                    } else {
                        echo $title;
                    }
                    ?>
                </a>
                <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">
                    <?php echo number_format($p['views']); ?> 次阅读
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($hotPosts)): ?>
            <div style="text-align:center;color:var(--text-muted);padding: 24px 0;">暂无数据</div>
            <?php endif; ?>
        </div>
    </div>
</div>