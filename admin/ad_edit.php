<?php
?>
<form method="POST" action="<?php echo BASE_URL; ?>/admin/?action=ad_edit<?php echo $ad ? '&id=' . $ad['id'] : ''; ?>">
    <div class="form-layout">
        <div class="form-main">
            <div class="card">
                <h4>广告信息</h4>
                <div class="form-group">
                    <label>广告标题 *</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($ad['title'] ?? ''); ?>" required class="input-lg" placeholder="如：D盾_防火墙">
                </div>
                <div class="form-group">
                    <label>广告描述</label>
                    <textarea name="description" rows="3" placeholder="简短描述"><?php echo htmlspecialchars($ad['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group" style="flex:1">
                        <label>链接地址</label>
                        <input type="url" name="url" value="<?php echo htmlspecialchars($ad['url'] ?? ''); ?>" placeholder="https://...">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>图标文字（1-2个字）</label>
                        <input type="text" name="icon" value="<?php echo htmlspecialchars($ad['icon'] ?? ''); ?>" placeholder="如：盾" maxlength="2">
                    </div>
                </div>
            </div>
        </div>
        <div class="form-sidebar" style="width:300px">
            <div class="sidebar-section">
                <h4>设置</h4>
                <div class="form-group">
                    <label>排序</label>
                    <input type="number" name="sort_order" value="<?php echo $ad['sort_order'] ?? 0; ?>">
                </div>
                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_show" <?php echo (!isset($ad) || ($ad['is_show'] ?? 1)) ? 'checked' : ''; ?>>
                        <span>显示</span>
                    </label>
                </div>
            </div>
            <div class="sidebar-actions">
                <button type="submit" class="btn btn-primary btn-block">保存广告</button>
                <a href="<?php echo BASE_URL; ?>/admin/?action=ads" class="btn btn-secondary btn-block">取消</a>
            </div>
        </div>
    </div>
</form>
