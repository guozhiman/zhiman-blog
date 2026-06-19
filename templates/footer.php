</main>
<footer class="site-footer">
    <div style="max-width:1180px;margin:0 auto;text-align:center;padding:32px 20px 24px">
        <!-- 页面导航（显示在导航的页面） -->
        <?php 
        $navPages = getPages(true);
        if (!empty($navPages)): 
        ?>
        <div style="margin-bottom:16px">
            <?php foreach ($navPages as $navPage): ?>
            <a href="<?php echo BASE_URL; ?>/page/<?php echo $navPage['slug']; ?>" style="color:var(--text);text-decoration:none;margin:0 12px;font-size:14px;transition:color .2s" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text)'"><?php echo htmlspecialchars($navPage['title']); ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- 友情链接 -->
        <?php 
        $friendLinksStr = getSetting('friend_links', '');
        if (!empty(trim($friendLinksStr))): 
            // 支持空格、逗号、换行分隔
            $links = preg_split('/[\s,]+/', trim($friendLinksStr), -1, PREG_SPLIT_NO_EMPTY);
            if (!empty($links)):
        ?>
        <div style="margin-bottom:16px">
            <?php 
            foreach ($links as $link):
                $link = trim($link);
                if (empty($link)) continue;
                $parts = explode('|', $link);
                if (count($parts) >= 2): 
                    $linkName = trim($parts[0]);
                    $linkUrl = trim($parts[1]);
                    if (!empty($linkName) && !empty($linkUrl)):
            ?>
            <a href="<?php echo htmlspecialchars($linkUrl); ?>" target="_blank" rel="nofollow" style="color:var(--text);text-decoration:none;margin:0 12px;font-size:14px;transition:color .2s" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text)'"><?php echo htmlspecialchars($linkName); ?></a>
            <?php 
                    endif;
                endif;
            endforeach; 
            ?>
        </div>
        <?php endif; endif; ?>
        
        <!-- 免责声明 -->
        <?php $disclaimer = getSetting('footer_disclaimer', '免责声明：本网站部分内容由用户自行上传，如权利人发现存在误传其作品情形，请及时与本站联系。'); ?>
        <?php if (!empty(trim($disclaimer))): ?>
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:12px;line-height:1.6">
            <?php echo nl2br(htmlspecialchars($disclaimer)); ?>
        </div>
        <?php endif; ?>
        
        <!-- 网站信息 -->
        <?php $copyright = getSetting('footer_copyright', '郭智满博客 - 专注"IT/互联网领域"'); ?>
        <?php if (!empty(trim($copyright))): ?>
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:8px">
            <?php echo htmlspecialchars($copyright); ?> &copy; <?php echo date('Y'); ?>
            <?php $footerTheme = getSetting('footer_theme', ''); if (!empty(trim($footerTheme))): ?>. <?php echo htmlspecialchars($footerTheme); ?><?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- 邮箱和备案 -->
        <?php 
        $customContact = getSetting('footer_contact_line', '');
        if (!empty(trim($customContact))): 
        ?>
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
            <?php echo htmlspecialchars($customContact); ?>
        </div>
        <?php else: ?>
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
            E-mail:<?php echo htmlspecialchars(getSetting('contact_email', 'guozhiman@hotmail.com')); ?> &nbsp; <?php echo htmlspecialchars(getSetting('site_icp', '')); ?>
        </div>
        <?php endif; ?>
        
        <!-- 统计代码 -->
        <?php $footerCode = getSetting('footer_code', ''); if (!empty($footerCode)): ?>
        <div style="font-size:13px;color:var(--text-muted)"><?php echo $footerCode; ?></div>
        <?php endif; ?>
    </div>
</footer>
</body>
</html>

