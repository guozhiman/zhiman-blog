<?php
?>
<form method="POST" action="<?php echo BASE_URL; ?>/admin/?action=page_edit<?php echo $page ? '&id=' . $page['id'] : ''; ?>">
    <div class="form-layout">
        <div class="form-main">
            <div class="card">
                <div class="form-group">
                    <label>页面标题 *</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($page['title'] ?? ''); ?>" required class="input-lg" placeholder="输入页面标题">
                </div>
                <div class="form-group">
                    <label>页面别名 *</label>
                    <input type="text" name="slug" value="<?php echo htmlspecialchars($page['slug'] ?? ''); ?>" required placeholder="如：about">
                </div>
                <div class="form-group">
                    <label>页面内容</label>
                    <div id="editor-toolbar" style="border:1px solid var(--border);border-bottom:none;border-radius:8px 8px 0 0;background:#0f0f1a"></div>
                    <div id="editor-container" style="border:1px solid var(--border);border-radius:0 0 8px 8px;height:450px;background:#0f0f1a;overflow-y:auto"></div>
                    <textarea name="content" id="editor-textarea" style="display:none"><?php echo htmlspecialchars($page['content'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
        <div class="form-sidebar" style="width:300px">
            <div class="sidebar-section">
                <h4>页面设置</h4>
                <div class="form-group">
                    <label>排序</label>
                    <input type="number" name="sort_order" value="<?php echo $page['sort_order'] ?? 0; ?>">
                </div>
                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_show" <?php echo (!isset($page) || ($page['is_show'] ?? 1)) ? 'checked' : ''; ?>>
                        <span>显示在导航</span>
                    </label>
                </div>
            </div>
            <div class="sidebar-section">
                <h4>SEO设置</h4>
                <div class="form-group">
                    <label>SEO标题</label>
                    <input type="text" name="seo_title" value="<?php echo htmlspecialchars($page['seo_title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>SEO关键词</label>
                    <input type="text" name="seo_keywords" value="<?php echo htmlspecialchars($page['seo_keywords'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>SEO描述</label>
                    <textarea name="seo_description" rows="2"><?php echo htmlspecialchars($page['seo_description'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="sidebar-actions">
                <button type="submit" class="btn btn-primary btn-block" onclick="syncEditorContent()">保存页面</button>
                <a href="<?php echo BASE_URL; ?>/admin/?action=pages" class="btn btn-secondary btn-block">取消</a>
            </div>
        </div>
    </div>
</form>

<link href="https://cdn.jsdelivr.net/npm/@wangeditor/editor@latest/dist/css/style.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@wangeditor/editor@latest/dist/index.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@wangeditor/editor@latest/dist/i18n/zh-cn.js"></script>
<style>
    .w-e-toolbar { background: #0f0f1a !important; border-color: var(--border) !important; }
    .w-e-text-container { background: #0f0f1a !important; }
    .w-e-bar-item button { color: var(--text) !important; }
    .w-e-bar-item .active { color: var(--accent) !important; }
    .w-e-select-list { background: #1e1e3a !important; border-color: var(--border) !important; }
    .w-e-select-list li:hover { background: var(--accent) !important; color: #fff !important; }
    .w-e-modal { background: #1e1e3a !important; border-color: var(--border) !important; }
    .w-e-modal input, .w-e-modal textarea { background: #0f0f1a !important; border-color: var(--border) !important; color: var(--text) !important; }
    .w-e-drop-panel { background: #1e1e3a !important; border-color: var(--border) !important; }
    .w-e-bar-item-menus { background: #1e1e3a !important; border-color: var(--border) !important; }
    .w-e-bar-item-menus li:hover { background: var(--accent) !important; }
    .w-e-tooltip { display:none !important; }
    .w-e-text-placeholder { color: var(--text-muted) !important; }
</style>
<script>
    const { createEditor, createToolbar, i18nChangeLanguage } = window.wangEditor;
    i18nChangeLanguage('zh-CN');

    const editorConfig = {
        placeholder: '请输入页面内容...',
        MENU_CONF: {
            uploadImage: {
                server: '<?php echo BASE_URL; ?>/upload',
                fieldName: 'file',
                headers: {
                    Accept: 'application/json'
                },
                customInsert(res, insertFn) {
                    if (res.location) {
                        insertFn(res.location, '', res.location);
                    } else {
                        alert('图片上传失败：' + (res.error || '未知错误'));
                    }
                }
            }
        },
        onChange(editor) {
            document.getElementById('editor-textarea').value = editor.getHtml();
        }
    };

    const editor = createEditor({
        selector: '#editor-container',
        html: document.getElementById('editor-textarea').value,
        config: editorConfig,
        mode: 'default'
    });

    const toolbarConfig = {};
    createToolbar({
        editor,
        selector: '#editor-toolbar',
        config: toolbarConfig,
        mode: 'default'
    });

    function syncEditorContent() {
        document.getElementById('editor-textarea').value = editor.getHtml();
    }
</script>
