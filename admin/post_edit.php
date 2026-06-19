<?php
?>
<form method="POST" action="<?php echo BASE_URL; ?>/admin/?action=post_edit<?php echo $post ? '&id=' . $post['id'] : ''; ?>">
    <div class="form-layout">
        <div class="form-main">
            <div class="card">
                <div class="form-group">
                    <label>文章标题 *</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($post['title'] ?? ''); ?>" required class="input-lg" placeholder="输入文章标题">
                </div>
                <div class="form-row">
                    <div class="form-group" style="flex:1">
                        <label>URL别名</label>
                        <input type="text" name="slug" value="<?php echo htmlspecialchars($post['slug'] ?? ''); ?>" placeholder="留空自动生成">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>所属栏目</label>
                        <select name="category_id">
                            <option value="0">未分类</option>
                            <?php
                            $allCats = getAllCategories();
                            $selectedCatId = $post['category_id'] ?? 0;

                            function renderCatOptions($cats, $selectedId, $parentId = 0, $level = 0) {
                                foreach ($cats as $cat) {
                                    if ($cat['parent_id'] == $parentId) {
                                        $prefix = str_repeat('　', $level) . ($level > 0 ? '└ ' : '');
                                        $selected = ($selectedId == $cat['id']) ? 'selected' : '';
                                        echo '<option value="' . $cat['id'] . '" ' . $selected . '>' . htmlspecialchars($prefix . $cat['name']) . '</option>';
                                        renderCatOptions($cats, $selectedId, $cat['id'], $level + 1);
                                    }
                                }
                            }
                            renderCatOptions($allCats, $selectedCatId);
                            ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group" style="flex:1">
                        <label class="checkbox-label" style="display:flex;align-items:center;gap:8px;cursor:pointer">
                            <input type="checkbox" name="is_sticky" <?php echo ($post['is_sticky'] ?? 0) ? 'checked' : ''; ?> style="width:auto">
                            <span>置顶文章</span>
                        </label>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>置顶排序（越小越靠前）</label>
                        <input type="number" name="sticky_order" value="<?php echo intval($post['sticky_order'] ?? 0); ?>" placeholder="0" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label>文章摘要</label>
                    <textarea name="summary" rows="2" placeholder="不填则自动提取正文前200字"><?php echo htmlspecialchars($post['summary'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>文章内容 *</label>
                    <div style="margin-bottom:8px">
                        <button type="button" id="toggle-source-btn" class="btn btn-sm btn-secondary" onclick="toggleSourceMode()">切换源码</button>
                    </div>
                    <div id="editor-wrapper">
                        <div id="editor-toolbar" style="border:1px solid var(--border);border-bottom:none;border-radius:8px 8px 0 0;background:#0f0f1a"></div>
                        <div id="editor-container" style="border:1px solid var(--border);border-radius:0 0 8px 8px;height:450px;background:#0f0f1a;overflow-y:auto"></div>
                    </div>
                    <div id="source-wrapper" style="display:none">
                        <textarea name="content" id="source-textarea" rows="20" style="width:100%;font-family:monospace;font-size:14px;background:#0f0f1a;color:#e2e2f0;border:1px solid var(--border);border-radius:8px;padding:12px;resize:vertical;box-sizing:border-box" placeholder="直接编辑HTML源码..."><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
                    </div>
                    <textarea name="content" id="editor-textarea" style="display:none"><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="card">
                <h4>下载链接（可添加多个）</h4>
                <div id="downloads-container">
                    <?php
                    $dlItems = [];
                    if (!empty($post['download_url'])) {
                        $dlItems = parseDownloads($post['download_url']);
                    }
                    if (empty($dlItems)) $dlItems = [['name' => '', 'url' => '']];
                    foreach ($dlItems as $idx => $dl):
                    ?>
                    <div class="form-row dl-row" style="margin-bottom:12px">
                        <div class="form-group" style="flex:1;margin-bottom:0">
                            <input type="text" name="download_names[]" value="<?php echo htmlspecialchars($dl['name']); ?>" placeholder="按钮文字，如：立即下载">
                        </div>
                        <div class="form-group" style="flex:2;margin-bottom:0">
                            <input type="text" name="download_urls[]" value="<?php echo htmlspecialchars($dl['url']); ?>" placeholder="https://...">
                        </div>
                        <div style="display:flex;align-items:center;padding-bottom:0">
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeDownloadRow(this)" style="margin-left:8px">删除</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-sm btn-secondary" onclick="addDownloadRow()" style="margin-top:8px">+ 添加下载链接</button>
                <script>
                function addDownloadRow() {
                    var container = document.getElementById('downloads-container');
                    var row = document.createElement('div');
                    row.className = 'form-row dl-row';
                    row.style.marginBottom = '12px';
                    row.innerHTML = '<div class="form-group" style="flex:1;margin-bottom:0"><input type="text" name="download_names[]" placeholder="按钮文字，如：立即下载"></div><div class="form-group" style="flex:2;margin-bottom:0"><input type="text" name="download_urls[]" placeholder="https://..."></div><div style="display:flex;align-items:center;padding-bottom:0"><button type="button" class="btn btn-sm btn-danger" onclick="removeDownloadRow(this)" style="margin-left:8px">删除</button></div>';
                    container.appendChild(row);
                }
                function removeDownloadRow(btn) {
                    var rows = document.querySelectorAll('.dl-row');
                    if (rows.length <= 1) {
                        var inputs = btn.closest('.dl-row').querySelectorAll('input');
                        inputs.forEach(function(i) { i.value = ''; });
                    } else {
                        btn.closest('.dl-row').remove();
                    }
                }
                </script>
            </div>
        </div>
        <div class="form-sidebar" style="width:300px">
            <div class="sidebar-section">
                <h4>发布设置</h4>
                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_published" <?php echo (!isset($post) || ($post['is_published'] ?? 1)) ? 'checked' : ''; ?>>
                        <span>立即发布</span>
                    </label>
                </div>
                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="auto_download" value="1" checked>
                        <span>自动下载远程图片</span>
                    </label>
                </div>
            </div>
            <div class="sidebar-section">
                <h4>SEO设置</h4>
                <div class="form-group">
                    <label>SEO标题</label>
                    <input type="text" name="seo_title" value="<?php echo htmlspecialchars($post['seo_title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>SEO关键词</label>
                    <input type="text" name="seo_keywords" value="<?php echo htmlspecialchars($post['seo_keywords'] ?? ''); ?>" placeholder="关键词,逗号分隔">
                </div>
                <div class="form-group">
                    <label>SEO描述</label>
                    <textarea name="seo_description" rows="2"><?php echo htmlspecialchars($post['seo_description'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="sidebar-actions">
                <button type="submit" class="btn btn-primary btn-block" onclick="return syncEditorContent()">保存文章</button>
                <a href="<?php echo BASE_URL; ?>/admin/?action=posts" class="btn btn-secondary btn-block">取消</a>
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

    var isSourceMode = false;
    var editor = null;

    const editorConfig = {
        placeholder: '请输入文章内容...',
        MENU_CONF: {
            uploadImage: {
                server: '<?php echo BASE_URL; ?>/upload',
                fieldName: 'file',
                headers: { Accept: 'application/json' },
                customInsert(res, insertFn) {
                    if (res.location) {
                        insertFn(res.location, '', res.location);
                    } else {
                        alert('图片上传失败：' + (res.error || '未知错误'));
                    }
                }
            },
            uploadVideo: {
                server: '<?php echo BASE_URL; ?>/upload',
                fieldName: 'file',
                customInsert(res, insertFn) {
                    if (res.location) {
                        insertFn(res.location);
                    } else {
                        alert('视频上传失败：' + (res.error || '未知错误'));
                    }
                }
            }
        },
        onChange(editor) {
            if (!isSourceMode) {
                document.getElementById('editor-textarea').value = editor.getHtml();
            }
        }
    };

    editor = createEditor({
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

    function toggleSourceMode() {
        var editorWrapper = document.getElementById('editor-wrapper');
        var sourceWrapper = document.getElementById('source-wrapper');
        var btn = document.getElementById('toggle-source-btn');
        var sourceTextarea = document.getElementById('source-textarea');
        var editorTextarea = document.getElementById('editor-textarea');

        if (isSourceMode) {
            var html = sourceTextarea.value;
            editorTextarea.value = html;
            editor.setHtml(html);
            editorWrapper.style.display = 'block';
            sourceWrapper.style.display = 'none';
            btn.textContent = '切换源码';
            isSourceMode = false;
        } else {
            var html = editor.getHtml();
            sourceTextarea.value = html;
            editorWrapper.style.display = 'none';
            sourceWrapper.style.display = 'block';
            btn.textContent = '返回可视化';
            isSourceMode = true;
        }
    }

    function syncEditorContent() {
        if (isSourceMode) {
            document.getElementById('editor-textarea').value = document.getElementById('source-textarea').value;
        } else {
            document.getElementById('editor-textarea').value = editor.getHtml();
        }
        return true;
    }
</script>