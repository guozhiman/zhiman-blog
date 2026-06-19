<?php
?>
<div class="tabs">
    <div class="tab active" onclick="switchTab('basic')">基本信息</div>
    <div class="tab" onclick="switchTab('footer')">页脚设置</div>
    <div class="tab" onclick="switchTab('seo')">SEO设置</div>
</div>
<?php if (!empty($success)): ?>
<div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<form method="POST" action="<?php echo BASE_URL; ?>/admin/?action=settings">
    <div id="tab-basic" class="tab-content active">
        <div class="card">
            <h4>网站基本信息</h4>
            <div class="form-group">
                <label>网站名称</label>
                <input type="text" name="site_name" value="<?php echo htmlspecialchars($configs['site_name'] ?? '郭智满博客'); ?>">
            </div>
            <div class="form-group">
                <label>网站描述</label>
                <input type="text" name="site_description" value="<?php echo htmlspecialchars($configs['site_description'] ?? ''); ?>" placeholder="专注IT/互联网领域">
            </div>
            <div class="form-group">
                <label>Logo文字</label>
                <input type="text" name="logo_text" value="<?php echo htmlspecialchars($configs['logo_text'] ?? '郭智满的BLOG'); ?>" placeholder="郭智满的BLOG">
                <small>显示在顶部导航栏的Logo文字</small>
            </div>
            <div class="form-group">
                <label>备案号</label>
                <input type="text" name="site_icp" value="<?php echo htmlspecialchars($configs['site_icp'] ?? ''); ?>" placeholder="京ICP备XXXXXXXX号">
            </div>
            <div class="form-group">
                <label>联系邮箱</label>
                <input type="text" name="contact_email" value="<?php echo htmlspecialchars($configs['contact_email'] ?? 'guozhiman@hotmail.com'); ?>">
            </div>
            <div class="form-group">
                <label>页脚代码（统计代码等）</label>
                <textarea name="footer_code" rows="3" placeholder="可放置51LA统计等代码"><?php echo htmlspecialchars($configs['footer_code'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>
    <div id="tab-footer" class="tab-content" style="display:none">
        <div class="card">
            <h4>友情链接</h4>
            <div class="form-group">
                <label>友情链接</label>
                <textarea name="friend_links" rows="4" placeholder="格式：名称|URL 名称|URL，用空格分隔"><?php echo htmlspecialchars($configs['friend_links'] ?? ''); ?></textarea>
                <small>格式：名称|URL，多个用空格分隔，如：悟空收录网|https://xxx.com 自动秒收录|https://yyy.com</small>
            </div>
        </div>
        <div class="card">
            <h4>底部自定义文字</h4>
            <div class="form-group">
                <label>免责声明</label>
                <textarea name="footer_disclaimer" rows="3" placeholder="免责声明内容"><?php echo htmlspecialchars($configs['footer_disclaimer'] ?? '免责声明：本网站部分内容由用户自行上传，如权利人发现存在误传其作品情形，请及时与本站联系。'); ?></textarea>
            </div>
            <div class="form-group">
                <label>底部版权信息</label>
                <textarea name="footer_copyright" rows="2" placeholder="版权信息"><?php echo htmlspecialchars($configs['footer_copyright'] ?? '郭智满博客 - 专注"IT/互联网领域"'); ?></textarea>
                <small>会紧跟在 &copy; 年份后面显示</small>
            </div>
            <div class="form-group">
                <label>底部主题说明</label>
                <input type="text" name="footer_theme" value="<?php echo htmlspecialchars($configs['footer_theme'] ?? 'Theme by Meteor'); ?>" placeholder="Theme by Meteor">
                <small>如不需要可留空</small>
            </div>
            <div class="form-group">
                <label>底部邮箱+备案行</label>
                <input type="text" name="footer_contact_line" value="<?php echo htmlspecialchars($configs['footer_contact_line'] ?? ''); ?>" placeholder="留空则自动显示邮箱和备案号">
                <small>留空时自动使用「邮箱 + 备案号」；自定义时填写完整内容</small>
            </div>
        </div>
    </div>
    <div id="tab-seo" class="tab-content" style="display:none">
        <div class="card">
            <h4>整站SEO设置</h4>
            <div class="form-group">
                <label>全局关键词（文章页默认调用此关键词）</label>
                <input type="text" name="site_keywords" value="<?php echo htmlspecialchars($configs['site_keywords'] ?? ''); ?>" placeholder="IT,互联网,技术博客,Docker,开源">
                <small>用于所有页面的 keywords 标签，文章页会统一使用此关键词</small>
            </div>
            <div class="form-group">
                <label>全局描述</label>
                <textarea name="site_description" rows="2" placeholder="网站描述"><?php echo htmlspecialchars($configs['site_description'] ?? ''); ?></textarea>
                <small>用于首页等页面的 description 标签</small>
            </div>
            <div class="form-group">
                <label>全局标题模板</label>
                <input type="text" name="seo_global_title" value="<?php echo htmlspecialchars($configs['seo_global_title'] ?? '{title} - {site_name}'); ?>">
                <small>可用变量：{title} 页面标题, {site_name} 网站名称</small>
            </div>
            <div class="form-group">
                <label>统计代码</label>
                <textarea name="analytics_code" rows="4" placeholder="百度统计、Google Analytics等"><?php echo htmlspecialchars($configs['analytics_code'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>
    <div style="margin-top:24px">
        <button type="submit" class="btn btn-primary btn-lg">保存所有设置</button>
    </div>
</form>
<script>
function switchTab(name) {
    document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
    document.getElementById('tab-' + name).style.display = 'block';
    event.target.classList.add('active');
}
</script>
