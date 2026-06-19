<?php
// 获取所有一级分类作为父级选项（排除自己和自己的子类）
$parentOptions = getCategories(0);
?>
<form method="POST" action="<?php echo BASE_URL; ?>/admin/?action=category_edit<?php echo $category ? '&id=' . $category['id'] : ''; ?>">
    <div class="form-layout">
        <div class="form-main">
            <div class="card">
                <h4>基本信息</h4>
                <div class="form-group">
                    <label>栏目名称 *</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($category['name'] ?? ''); ?>" required class="input-lg" placeholder="如：技术教程">
                </div>
                <div class="form-row">
                    <div class="form-group" style="flex:1">
                        <label>URL别名</label>
                        <input type="text" name="slug" value="<?php echo htmlspecialchars($category['slug'] ?? ''); ?>" placeholder="留空自动生成，如：tech">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>排序</label>
                        <input type="number" name="sort_order" value="<?php echo $category['sort_order'] ?? 0; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group" style="flex:1">
                        <label>父级栏目</label>
                        <select name="parent_id">
                            <option value="0">-- 作为一级栏目 --</option>
                            <?php foreach ($parentOptions as $pcat): 
                                // 编辑时不能选自己
                                if ($category && $pcat['id'] == $category['id']) continue;
                            ?>
                            <option value="<?php echo $pcat['id']; ?>" <?php echo ($category['parent_id'] ?? 0) == $pcat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($pcat['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>栏目描述</label>
                    <textarea name="description" rows="3" placeholder="简短描述该栏目内容"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
        <div class="form-sidebar" style="width:300px">
            <div class="sidebar-section">
                <h4>SEO设置</h4>
                <div class="form-group">
                    <label>SEO标题</label>
                    <input type="text" name="seo_title" value="<?php echo htmlspecialchars($category['seo_title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>SEO关键词</label>
                    <input type="text" name="seo_keywords" value="<?php echo htmlspecialchars($category['seo_keywords'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>SEO描述</label>
                    <textarea name="seo_description" rows="2"><?php echo htmlspecialchars($category['seo_description'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="sidebar-actions">
                <button type="submit" class="btn btn-primary btn-block">保存栏目</button>
                <a href="<?php echo BASE_URL; ?>/admin/?action=categories" class="btn btn-secondary btn-block">取消</a>
            </div>
        </div>
    </div>
</form>
