<?php
$currentNav = 'home';
$pageTitle = '首页';
include __DIR__ . '/header.php';

// 从数据库获取广告和推荐
$ads = getAds(true);
$featuredHot = getFeaturedPosts('hot', 5);
$featuredPick = getFeaturedPosts('pick', 5);
$bannerCount = intval(getSetting('banner_count', '5'));
$banners = getBanners(true, $bannerCount);
?>

<!-- 轮播大图 + 今日精选 -->
<div class="featured-section">
    <div class="featured-main">
        <?php if (!empty($banners)): ?>
        <!-- 轮播容器 -->
        <div class="banner-carousel" id="banner-carousel">
            <div class="banner-slides">
                <?php foreach ($banners as $idx => $banner): 
                    preg_match("/<img[^>]+src=['\"]([^'\"]+)['\"]/i", $banner['content'] ?? '', $imgMatch);
                    $bannerImg = $imgMatch[1] ?? '';
                ?>
                <div class="banner-slide" data-index="<?php echo $idx; ?>" style="display:<?php echo $idx === 0 ? 'block' : 'none'; ?>">
                    <a href="<?php echo BASE_URL; ?>/post/<?php echo $banner['slug']; ?>" style="display:block;color:inherit">
                        <div style="position:relative;overflow:hidden;border-radius:12px 12px 0 0;background:#f0f0f0;">
                            <?php if ($bannerImg): ?>
                            <img src="<?php echo $bannerImg; ?>" style="width:100%;height:auto;display:block" alt="">
                            <?php else: ?>
                            <div style="width:100%;height:300px;background:linear-gradient(135deg,var(--accent),#a78bfa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px">
                                <?php echo htmlspecialchars($banner['category_name'] ?? '推荐'); ?>
                            </div>
                            <?php endif; ?>
                            <!-- 轮播标识徽章 -->
                            <div style="position:absolute;top:16px;right:16px;background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);color:#ffd700;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:500;z-index:10;">
                                🎬 轮播推荐
                            </div>
                            <?php if ($banner['category_name']): ?>
                            <span class="featured-tag" style="position:absolute;bottom:16px;left:16px;"><?php echo htmlspecialchars($banner['category_name']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="featured-info">
                            <h2><?php echo htmlspecialchars($banner['title']); ?></h2>
                            <div class="featured-meta"><?php echo formatDate($banner['created_at']); ?> · 👁️ <?php echo $banner['views']; ?> 阅读</div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <!-- 指示点 -->
            <?php if (count($banners) > 1): ?>
            <div class="banner-dots">
                <?php foreach ($banners as $idx => $b): ?>
                <span class="banner-dot <?php echo $idx === 0 ? 'active' : ''; ?>" onclick="goToSlide(<?php echo $idx; ?>)"></span>
                <?php endforeach; ?>
            </div>
            <!-- 左右箭头 -->
            <button class="banner-arrow banner-prev" onclick="prevSlide()">&#8249;</button>
            <button class="banner-arrow banner-next" onclick="nextSlide()">&#8250;</button>
            <?php endif; ?>
        </div>

        <script>
        (function() {
            var slides = document.querySelectorAll('.banner-slide');
            var dots = document.querySelectorAll('.banner-dot');
            var current = 0;
            var total = slides.length;
            if (total <= 1) return;

            function showSlide(index) {
                slides[current].style.display = 'none';
                if (dots[current]) dots[current].classList.remove('active');
                current = (index + total) % total;
                slides[current].style.display = 'block';
                if (dots[current]) dots[current].classList.add('active');
            }

            window.nextSlide = function() { showSlide(current + 1); };
            window.prevSlide = function() { showSlide(current - 1); };
            window.goToSlide = function(index) { showSlide(index); };

            // 自动轮播
            setInterval(function() { showSlide(current + 1); }, 5000);
        })();
        </script>

        <?php elseif (!empty($posts)): 
            $featured = $posts[0];
            preg_match("/<img[^>]+src=['\"]([^'\"]+)['\"]/i", $featured['content'], $imgMatch);
            $featuredImg = $imgMatch[1] ?? '';
        ?>
        <a href="<?php echo BASE_URL; ?>/post/<?php echo $featured['slug']; ?>" style="display:block;color:inherit">
            <div style="position:relative;background:#f0f0f0;">
                <?php if ($featuredImg): ?>
                <img src="<?php echo $featuredImg; ?>" alt="" style="width:100%;height:auto;display:block">
                <?php else: ?>
                <div style="height:300px;background:linear-gradient(135deg,var(--accent),#a78bfa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px">
                    <?php echo htmlspecialchars($featured['category_name'] ?? '精选'); ?>
                </div>
                <?php endif; ?>
                <?php if ($featured['category_name']): ?>
                <span class="featured-tag" style="position:absolute;bottom:16px;left:16px;"><?php echo htmlspecialchars($featured['category_name']); ?></span>
                <?php endif; ?>
            </div>
            <div class="featured-info">
                <h2><?php echo htmlspecialchars($featured['title']); ?></h2>
                <div class="featured-meta"><?php echo formatDate($featured['created_at']); ?> · 👁️ <?php echo $featured['views']; ?> 阅读</div>
            </div>
        </a>
        <?php else: ?>
        <div style="display:flex;align-items:center;justify-content:center;height:300px;color:var(--text-muted)">
            <p>暂无文章，去后台发布一篇吧</p>
        </div>
        <?php endif; ?>
    </div>
    <div class="sidebar">
        <div class="widget">
            <div class="widget-title">
                <span>📋 今日精选</span>
            </div>
            <?php 
            $pickPosts = !empty($featuredPick) ? $featuredPick : array_slice($posts, 0, 5);
            foreach ($pickPosts as $p):
                preg_match("/<img[^>]+src=['\"]([^'\"]+)['\"]/i", $p['content'] ?? '', $m);
                $thumb = $m[1] ?? '';
            ?>
            <div class="pick-item">
                <?php if ($thumb): ?>
                <img src="<?php echo $thumb; ?>" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:8px;">
                <?php else: ?>
                <div style="width:56px;height:56px;border-radius:8px;background:linear-gradient(135deg,var(--accent),#a78bfa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;flex-shrink:0">
                    <?php echo mb_substr($p['category_name'] ?? '文章', 0, 2); ?>
                </div>
                <?php endif; ?>
                <div class="pick-info">
                    <div class="pick-title"><a href="<?php echo BASE_URL; ?>/post/<?php echo $p['slug']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></div>
                    <div class="pick-date"><?php echo formatDate($p['created_at']); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($pickPosts)): ?>
            <div style="text-align:center;color:var(--text-muted);padding:20px 0">暂无精选文章，请在后台添加</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- 广告/工具推荐 -->
<?php if (!empty($ads)): ?>
<div class="tools-section">
    <?php foreach ($ads as $ad): ?>
    <a href="<?php echo htmlspecialchars($ad['url'] ?? '#'); ?>" target="_blank" class="tool-card" style="color:inherit">
        <div style="width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#a78bfa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:700;flex-shrink:0">
            <?php echo htmlspecialchars($ad['icon'] ?? '荐'); ?>
        </div>
        <div class="tool-info">
            <div class="tool-name"><?php echo htmlspecialchars($ad['title']); ?></div>
            <div class="tool-desc"><?php echo htmlspecialchars($ad['description'] ?? ''); ?></div>
        </div>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- 热点推荐 -->
<div class="hot-section">
    <div class="hot-header">
        <h3>🔥 热点推荐</h3>
        <span class="hot-sub">为您推荐热点资讯！</span>
        <div class="hot-dots">
            <div class="hot-dot"></div>
            <div class="hot-dot"></div>
            <div class="hot-dot"></div>
        </div>
    </div>
    <?php 
    $hotAll = !empty($featuredHot) ? $featuredHot : getHotPosts(5);
    $hotMain = !empty($hotAll[0]) ? $hotAll[0] : null;
    $hotSubs = array_slice($hotAll, 1, 4);
    ?>
    <?php if ($hotMain): 
        preg_match("/<img[^>]+src=['\"]([^'\"]+)['\"]/i", $hotMain['content'] ?? '', $m);
        $mainThumb = $m[1] ?? '';
    ?>
    <div class="hot-layout">
        <!-- 左侧大图 -->
        <div class="hot-main">
            <a href="<?php echo BASE_URL; ?>/post/<?php echo $hotMain['slug']; ?>" style="display:block;color:inherit">
                <div class="hot-main-img-wrap">
                    <?php if ($mainThumb): ?>
                    <img src="<?php echo $mainThumb; ?>" alt="" style="width:100%;height:auto;display:block">
                    <?php else: ?>
                    <div class="hot-img-placeholder" style="height:180px;display:flex;align-items:center;justify-content:center;"><?php echo htmlspecialchars($hotMain['category_name'] ?? ''); ?></div>
                    <?php endif; ?>
                    <?php if ($hotMain['category_name']): ?>
                    <span class="hot-img-tag"><?php echo htmlspecialchars($hotMain['category_name']); ?></span>
                    <?php endif; ?>
                </div>
                <h4 class="hot-main-title"><?php echo htmlspecialchars($hotMain['title']); ?></h4>
                <p class="hot-main-desc"><?php echo htmlspecialchars(truncate(strip_tags($hotMain['content'] ?? $hotMain['summary'] ?? ''), 120)); ?></p>
                <div class="hot-main-meta">
                    <span class="author-avatar-small">Z</span>
                    <span>郭智满</span>
                    <span>·</span>
                    <span><?php echo formatDate($hotMain['created_at']); ?></span>
                </div>
            </a>
        </div>
        <!-- 右侧小图2x2 -->
        <div class="hot-subs">
            <?php foreach ($hotSubs as $hs):
                preg_match("/<img[^>]+src=['\"]([^'\"]+)['\"]/i", $hs['content'] ?? '', $hm);
                $subThumb = $hm[1] ?? '';
            ?>
            <a href="<?php echo BASE_URL; ?>/post/<?php echo $hs['slug']; ?>" class="hot-sub-card">
                <div class="hot-sub-img-wrap">
                    <?php if ($subThumb): ?>
                    <img src="<?php echo $subThumb; ?>" alt="" style="width:100%;height:auto;display:block">
                    <?php else: ?>
                    <div class="hot-img-placeholder" style="height:90px;display:flex;align-items:center;justify-content:center;font-size:13px"><?php echo htmlspecialchars(mb_substr($hs['category_name'] ?? '', 0, 4)); ?></div>
                    <?php endif; ?>
                </div>
                <h5 class="hot-sub-title"><?php echo htmlspecialchars($hs['title']); ?></h5>
                <div class="hot-sub-meta">郭智满 · <?php echo formatDate($hs['created_at']); ?></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php else: ?>
    <div style="text-align:center;color:var(--text-muted);padding:32px 0">暂无热点文章，请在后台添加</div>
    <?php endif; ?>
</div>

<!-- 最新文章 -->
<div class="section-header">
    <div style="display:flex;align-items:center">
        <h3>📝 最新文章</h3>
        <span class="section-sub">精心为您推荐...</span>
    </div>
</div>
<div class="post-list">
    <?php foreach ($posts as $post): 
        preg_match("/<img[^>]+src=['\"]([^'\"]+)['\"]/i", $post['content'], $m);
        $thumb = $m[1] ?? '';
    ?>
    <div class="post-item">
        <a href="<?php echo BASE_URL; ?>/post/<?php echo $post['slug']; ?>" class="post-thumb-wrap">
            <?php if ($thumb): ?>
            <img src="<?php echo $thumb; ?>" alt="" class="post-thumb" style="width:100%;height:auto;object-fit:contain;background:#f0f0f0;">
            <?php else: ?>
            <div class="post-thumb" style="background:linear-gradient(135deg,var(--accent),#a78bfa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;height:120px;">
                <?php echo htmlspecialchars(mb_substr($post['category_name'] ?? '文章', 0, 4)); ?>
            </div>
            <?php endif; ?>
            <?php if ($post['category_name']): ?>
            <span class="post-thumb-tag"><?php echo htmlspecialchars($post['category_name']); ?></span>
            <?php endif; ?>
        </a>
        <div class="post-body">
            <h3 class="post-title"><a href="<?php echo BASE_URL; ?>/post/<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h3>
            <p class="post-excerpt"><?php echo htmlspecialchars(truncate(strip_tags($post['content']), 160)); ?></p>
            <div class="post-meta-line">
                <span style="width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#a78bfa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:10px;font-weight:700">Z</span>
                <span>郭智满</span>
                <span>·</span>
                <span><?php echo formatDate($post['created_at']); ?></span>
                <span>·</span>
                <span>👁️ <?php echo $post['views']; ?></span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($posts)): ?>
<div class="empty-state">
    <p style="font-size:18px;margin-bottom:16px">还没有文章</p>
    <a href="<?php echo BASE_URL; ?>/admin/?action=post_edit" style="display:inline-block;padding:10px 24px;background:var(--accent);color:#fff;border-radius:8px;text-decoration:none">去发布第一篇文章</a>
</div>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($page > 1): ?>
    <a href="<?php echo BASE_URL; ?>/?page=<?php echo $page - 1; ?>">上一页</a>
    <?php endif; ?>
    <span>第 <?php echo $page; ?> / <?php echo $totalPages; ?> 页</span>
    <?php if ($page < $totalPages): ?>
    <a href="<?php echo BASE_URL; ?>/?page=<?php echo $page + 1; ?>">下一页</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>