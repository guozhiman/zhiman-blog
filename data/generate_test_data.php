<?php
/**
 * 网站测试数据生成脚本 - 正文仅开头一张缩略图（封面图）
 */

set_time_limit(300);
ini_set('memory_limit', '512M');
error_reporting(E_ALL);
ini_set('display_errors', '1');

// ========== 配置区域 ==========
$db_path = __DIR__ . '/data.db';
// ==============================

echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>生成测试数据</title>';
echo '<style>body{font-family:monospace;padding:20px;line-height:1.6} .ok{color:green} .err{color:red} .info{color:blue} .warn{color:orange}</style></head><body>';
echo '<h2>开始生成测试数据</h2>';

if (!file_exists($db_path)) {
    die('<p class="err">数据库文件不存在: ' . $db_path . '</p>');
}

$db = new SQLite3($db_path);
if (!$db) {
    die('<p class="err">无法连接数据库</p>');
}
echo '<p class="ok">数据库连接成功</p>';

// 获取表结构
$result = $db->query("PRAGMA table_info(posts)");
$columns = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $columns[] = $row['name'];
}
echo '<p class="info">表字段: ' . implode(', ', $columns) . '</p>';

$start_id = $db->querySingle("SELECT COALESCE(MAX(id), 0) + 1 FROM posts");
echo '<p class="info">起始ID: ' . $start_id . '</p>';

$categories = [
    'docker' => ['id' => 27, 'name' => 'Docker', 'icon' => '🐳'],
    'nas'    => ['id' => 28, 'name' => 'NAS',    'icon' => '💾'],
    'vm'     => ['id' => 29, 'name' => '虚拟机', 'icon' => '🖥️'],
    'ops'    => ['id' => 30, 'name' => '服务器运维', 'icon' => '⚙️']
];

// 生成封面图URL
function getCoverImage($category_key, $index) {
    return "https://picsum.photos/seed/" . $category_key . $index . "/800/400";
}

// 标题列表
$titles = [
    'docker' => [
        'Docker 安装与配置完全指南：从零开始搭建容器化环境',
        'Docker Compose 多容器编排实战：YAML配置深度解析',
        'Dockerfile 多阶段构建优化：将镜像体积减少90%的技巧',
        'Docker 网络模式详解：bridge/host/none 的区别与选型',
        'Docker 数据持久化：bind mount vs volume 生产环境对比',
        'Docker 日志管理：解决容器日志撑爆磁盘的完整方案',
        '使用 .dockerignore 加速镜像构建：排除不必要的文件',
        'Docker 健康检查 Healthcheck 配置与自动重启策略',
        '私有镜像仓库 Harbor 搭建：HTTPS配置与权限管理',
        'Docker Swarm 集群初始化与节点管理实战',
        'Docker 内存限制 --memory 与 OOM 机制详解',
        'Docker 镜像安全扫描：Trivy 集成与CI实践',
        '非 root 用户运行容器：安全最佳实践指南',
        'Docker 容器内时区不一致问题：彻底解决日志时间错乱',
        '使用 docker-compose.override.yml 实现开发环境覆盖',
        'Docker 容器间通信：自定义 bridge 网络 vs 默认 bridge',
        'Docker Buildx 多平台镜像构建：同时支持 amd64/arm64',
        'Docker 资源清理：docker system prune 使用注意事项',
        '容器资源监控：cAdvisor + Prometheus + Grafana 搭建',
        'Docker 容器内访问宿主机服务：host.docker.internal 详解',
        '使用 Watchtower 自动更新运行中的容器镜像',
        'Docker 镜像分层缓存机制：Dockerfile 指令顺序优化',
        '容器启动后立即退出怎么办？exit code 排查手册',
        'Docker 容器内中文乱码解决：安装字体与挂载方案',
        '使用 Docker 部署 MySQL 并初始化数据库完整教程',
        'Docker 容器性能调优：CPU 亲和性设置与绑核',
        '使用 Traefik 作为 Docker 反向代理：自动服务发现',
        'Docker 镜像历史查看与层大小分析：dive 工具使用',
        '容器内进程 PID 1 的信号处理问题与解决方案',
        'Docker 与宿主机时间同步：NTP 与 chrony 配置',
        'Docker 容器 checkpoint/restore 实验性功能探索',
        '使用 Docker 部署 Redis 集群：3主3从架构搭建',
        'Docker 容器磁盘配额限制：devicemapper 配置',
        'Docker 安全加固：Seccomp/AppArmor 配置文件编写',
        'Docker 远程 API 启用与安全防护：TLS 证书配置',
        '使用 Docker 部署 Nginx + PHP-FPM 分离架构',
        'Docker 容器网络抓包：nsenter 与 tcpdump 实战',
        'Docker 镜像加速器配置：国内镜像源对比与设置',
        '使用 Docker 部署 Elasticsearch 集群并配置内存',
        'Docker 容器与宿主机文件共享：NFS 挂载方案',
        'Docker 构建缓存清理：如何彻底释放磁盘空间',
        '使用 Docker 部署 GitLab 完整教程：包含 CI/CD',
        'Docker 容器时区设置：TZ 环境变量与挂载方案',
        'Docker 网络性能测试：pipework 与 macvlan 对比',
        '使用 Docker 部署 WordPress 并配置 HTTPS',
        'Docker 容器内运行 systemd 的问题与替代方案',
        'Docker 镜像导出与导入：save/load 与 export/import 区别',
        '使用 Docker 部署 MinIO 对象存储集群',
        'Docker 日志驱动配置：json-file/syslog/journald 选型',
        'Docker 容器安全扫描：Clair 与 Docker Bench Security'
    ],
    'nas' => [
        'NAS 选购指南：群晖/威联通/DIY 方案对比评测',
        '群晖 DSM 7.0 安装与初始配置完全教程',
        'NAS 硬盘选择：红盘/紫盘/企业盘 区别与寿命分析',
        '群晖 RAID 类型详解：SHR/RAID1/RAID5/RAID10 选型',
        'NAS 数据备份策略：3-2-1 备份法则落地实践',
        '群晖 Docker 套件安装与配置：打造家庭服务器',
        'NAS 外网访问方案：DDNS + 端口转发 vs QuickConnect',
        '群晖 Video Station 搭建家庭影音中心',
        'NAS 照片备份：Synology Photos vs Google Photos',
        '群晖 Active Backup for Business 备份 Windows/Linux',
        'NAS 更换硬盘扩容：操作步骤与注意事项',
        '群晖 Download Station 配置：BT/PT 下载优化',
        'NAS 安全加固：防火墙/2FA/自动封锁配置',
        '群晖 Hyper Backup 异地备份与云备份教程',
        'NAS 搭建个人博客：使用 Web Station + WordPress',
        '群晖 Virtual Machine Manager 虚拟机管理',
        'NAS 硬盘健康监控：SMART 检测与邮件报警',
        '群晖 Drive 搭建私有云盘：替代 Google Drive',
        'NAS 数据恢复：误删文件后的抢救方案',
        '群晖 Note Station 搭建私人笔记系统',
        'NAS 搭建 Git 服务器：Git Server 套件配置',
        '群晖 VPN Server 搭建：OpenVPN/L2TP/IPSec 配置',
        'NAS 搭建家庭监控系统：Surveillance Station 实战',
        '群晖 SSL 证书配置：Let\'s Encrypt 自动续期',
        'NAS 双网卡绑定：链路聚合提升传输速度',
        '群晖 Docker 搭建 AdGuard Home 去广告',
        'NAS 搭建音乐服务器：Audio Station 配置',
        '群晖 Cloud Sync 同步百度云/阿里云/OneDrive',
        'NAS 快照与版本控制：Snapshot Replication 配置',
        '群晖搭建 OnlyOffice 实现在线协作编辑',
        'NAS 搭建 Jellyfin 媒体服务器：硬解配置',
        '群晖 SSD 缓存配置：读写缓存与命中率优化',
        'NAS 搭建 V2Ray 代理服务器：Docker 方式',
        '群晖防火墙规则配置：IP 黑名单与白名单',
        'NAS 搭建 Home Assistant 智能家居中心',
        '群晖资源监控：CPU/内存/磁盘/网络 告警设置',
        'NAS 搭建 frp 内网穿透服务端与客户端',
        '群晖日志中心配置：日志收集与分析',
        'NAS 搭建 Nextcloud 私有云盘完整教程',
        '群晖任务计划配置：定时备份与清理脚本',
        'NAS 搭建 WordPress 站点：性能优化指南',
        '群晖 Docker 搭建 Bitwarden 密码管理器',
        'NAS 搭建 Calibre 电子书管理服务器',
        '群晖用户权限管理：用户组与文件夹权限',
        'NAS 搭建 Plex 媒体服务器：比 Video Station 更强',
        '群晖 iSCSI 配置：为其他设备提供网络存储',
        'NAS 搭建博客：Typecho 轻量级方案',
        '群晖数据加解密：共享文件夹加密配置',
        'NAS 搭建代码托管：Gitea 轻量级 Git 服务',
        '群晖系统升级注意事项：降级与迁移指南'
    ],
    'vm' => [
        'VMware ESXi 7.0 安装与基础配置完全教程',
        '虚拟机网络模式详解：桥接/NAT/仅主机模式区别',
        'VMware vCenter Server 安装与管理入门',
        '虚拟机快照功能详解：备份与恢复的最佳实践',
        'VMware 虚拟机克隆：完整克隆与链接克隆对比',
        '虚拟机 CPU 与内存配置：超线程与资源分配策略',
        'VMware vSphere 虚拟机迁移：vMotion 配置指南',
        '虚拟机磁盘类型：精简置备/厚置备差异与选型',
        'VMware 虚拟机模板创建与部署：批量克隆技巧',
        '虚拟机嵌套虚拟化：在虚拟机中运行 ESXi',
        'VMware vSAN 分布式存储配置与故障处理',
        '虚拟机性能监控：esxtop 命令行工具详解',
        'VMware DRS 集群配置：资源负载均衡自动化',
        '虚拟机快照删除失败怎么办？合并问题排查',
        'VMware vCenter HA 高可用配置：实现无单点故障',
        '虚拟机 USB 设备直通：外设直通到虚拟机',
        'VMware 虚拟机备份：Veeam Backup 完整教程',
        '虚拟机 GPU 直通：vGPU 配置与性能优化',
        'VMware ESXi 防火墙配置：SSH/Web 管理端口开放',
        '虚拟机 OVA/OVF 导出导入：跨平台迁移方案',
        'VMware vSphere 存储策略：Storage DRS 配置',
        '虚拟机 CPU 资源预留与限制：份额/预留/限制详解',
        'VMware ESXi 命令行管理：esxcli 常用命令',
        '虚拟机 MAC 地址冲突解决：手动分配与管理',
        'VMware HA 配置：主机故障时虚拟机自动重启',
        '虚拟机加密：VM Encryption 配置与密钥管理',
        'VMware ESXi 日志收集与故障诊断',
        '虚拟机 BIOS/UEFI 引导模式选择与转换',
        'VMware vSphere 网络策略：安全/流量调整配置',
        '虚拟机热添加：CPU/内存/磁盘在线扩展',
        'VMware NSX 网络虚拟化入门介绍',
        '虚拟机精确时间同步：PTP 与 NTP 配置',
        'VMware vCenter 数据库配置：PostgreSQL 迁移',
        '虚拟机反亲和性规则：分散部署提高可用性',
        'VMware 虚拟机启动/关闭顺序配置',
        '虚拟机 ISO 挂载：虚拟光驱配置技巧',
        'VMware ESXi 存储扩容：增加数据存储空间',
        '虚拟机 SR-IOV 配置：网卡直通提升性能',
        'VMware vSphere 权限管理：角色与用户分配',
        '虚拟机安全加固：关闭不必要的 VMware 服务',
        'VMware vCenter 监控与告警配置',
        '虚拟机虚拟化加速：VT-x/AMD-V 开启检测',
        'VMware ESXi 升级：从 6.7 升级到 7.0 步骤',
        '虚拟机跨 ESXi 迁移：共享存储与无共享迁移',
        'VMware vSphere 内容库：模板与 ISO 集中管理',
        '虚拟机磁盘碎片整理：SSD 与 HDD 不同策略',
        'VMware ESXi 证书替换：从自签名到 CA 证书',
        '虚拟机 vNUMA 配置：大内存工作负载优化',
        'VMware vCenter 备份与还原完整指南',
        '虚拟机性能调优：CPU/内存/磁盘/网络瓶颈分析'
    ],
    'ops' => [
        'Linux 服务器基线配置：CentOS 7/8 安全加固指南',
        'Nginx 性能优化：从配置到内核参数全面调优',
        'MySQL 慢查询分析：开启慢日志与 pt-query-digest',
        'Linux 系统负载概念解析：load average 含义与排查',
        'SSH 安全配置：禁用 root 登录/改端口/密钥认证',
        '服务器监控体系搭建：Prometheus + Grafana 教程',
        'Linux 文件系统修复：fsck 使用场景与操作',
        'Nginx 日志分析：goaccess 实时监控',
        'Linux 内存分析：free/buddyinfo/slab 含义解读',
        '服务器磁盘 I/O 瓶颈排查：iostat 指标详解',
        'Linux 进程管理：ps/top/htop 使用技巧',
        'Nginx 反向代理配置：负载均衡与健康检查',
        'MySQL 主从复制搭建与常见问题排查',
        'Linux 定时任务：crontab 配置与日志排查',
        '服务器端口排查：netstat/ss/lsof 使用详解',
        'Nginx HTTPS 配置：Let\'s Encrypt 证书自动化',
        'Linux 日志管理：rsyslog 配置与日志轮转',
        'MySQL 备份与恢复：mysqldump/XtraBackup 实践',
        'Linux 网络故障排查：ping/traceroute/mtr 使用',
        '服务器安全审计：fail2ban 配置防暴力破解',
        'Nginx 限流配置：limit_req/limit_conn 实战',
        'Linux 软链接与硬链接：区别与使用场景',
        'MySQL 性能调优：参数优化与索引设计',
        'Linux 文件权限详解：chmod/chown/ACL 权限管理',
        '服务器自动巡检脚本：收集系统信息与告警',
        'Nginx 缓存配置：proxy_cache 与 fastcgi_cache',
        'Linux 常用信号量：kill -9/-15 区别与场景',
        'MySQL 死锁排查：查看死锁日志与解决方案',
        'Linux 磁盘分区：fdisk/parted 使用教程',
        '服务器密钥管理：SSH 密钥对生成与分发',
        'Nginx 重写规则：rewrite 与 return 使用',
        'Linux 压缩解压：tar/gzip/zip 用法详解',
        'MySQL 用户权限管理：GRANT/REVOKE 实战',
        'Linux 网络抓包：tcpdump 常用命令与过滤',
        '服务器硬盘故障预测：SMART 数据解读',
        'Nginx 日志切割：logrotate 配置自动轮转',
        'Linux systemd 服务管理：单元文件编写',
        'MySQL 数据库迁移：跨版本/跨平台迁移方案',
        'Linux 内核参数调优：sysctl 常用配置',
        '服务器批量管理：Ansible 入门与常用模块',
        'Nginx 动静分离配置：优化静态资源访问',
        'Linux 防火墙：firewalld 与 iptables 对比',
        'MySQL 连接数过高排查：最大连接数设置',
        'Linux 网络 bonding：网卡绑定提高冗余',
        '服务器日志审计：auditd 配置与规则编写',
        'Nginx 错误页面定制：优雅处理 404/500',
        'Linux 救援模式：忘记 root 密码怎么办',
        'MySQL 分区表：Range/List/Hash 分区使用',
        'Linux 定期清理脚本：自动清理日志与临时文件',
        '服务器全链路监控：OpenTelemetry 入门'
    ]
];

// 生成唯一slug
$used_slugs = [];
function generateSlug($title, $index) {
    global $used_slugs;
    $title = preg_replace('/[^\x{4e00}-\x{9fa5}a-zA-Z0-9\s]/u', ' ', $title);
    $words = preg_split('/\s+/', trim($title));
    $slug = [];
    foreach ($words as $w) {
        if (preg_match('/^[a-zA-Z0-9]+$/', $w)) {
            $slug[] = strtolower($w);
        }
        if (count($slug) >= 4) break;
    }
    $base = implode('-', $slug) ?: 'article';
    $unique = $base . '-' . $index . '-' . mt_rand(1000, 9999);
    while (in_array($unique, $used_slugs)) {
        $unique = $base . '-' . $index . '-' . mt_rand(10000, 99999);
    }
    $used_slugs[] = $unique;
    return $unique;
}

function generateSummary($title) {
    $summaries = [
        '本文详细介绍相关技术的安装配置过程，包括环境准备、核心原理、部署实践等操作，适合初学者快速上手。',
        '深入讲解企业级应用场景下的最佳实践，涵盖网络配置、性能优化、安全策略等核心知识点。',
        '从零开始构建完整的系统环境，手把手教你完成从搭建到生产部署的完整流程。',
        '全面解析技术架构设计与实现原理，通过大量实例帮助读者理解核心概念。',
        '系统总结常见问题与解决方案，从故障排查到系统调优，提升运维效率。'
    ];
    return $summaries[array_rand($summaries)];
}

function randomDateTime() {
    $start = strtotime('2024-01-01');
    $end = strtotime('2026-06-14');
    return date('Y-m-d H:i:s', mt_rand($start, $end));
}

// 生成HTML正文
function generateContent($title, $category_key, $index, $cover_url) {
    $topic = explode('：', $title)[0];
    
    $html = '<p><img src="' . $cover_url . '" alt="' . htmlspecialchars($title) . '" /></p>' . "\n";
    $html .= '<p>在当今数字化转型的浪潮中，' . $topic . '已成为企业和个人开发者必须掌握的核心技能。本文将从实际应用场景出发，深入讲解相关技术的原理与实践，帮助读者快速构建稳定高效的系统环境。</p>' . "\n";
    $html .= '<p>无论你是刚接触这项技术的新手，还是希望优化现有架构的资深运维工程师，本文都将为你提供系统性的知识框架和可落地的操作指南。</p>' . "\n";
    
    $html .= '<h2>一、环境准备与前置条件</h2>' . "\n";
    $html .= '<p>在开始之前，请确保你的系统满足以下基本要求：</p>' . "\n";
    $html .= '<ul><li>操作系统：CentOS 7+ / Ubuntu 18.04+ / Debian 10+</li><li>内存：建议至少 4GB 可用内存</li><li>磁盘空间：至少 20GB 可用空间</li><li>网络：稳定的互联网连接</li></ul>' . "\n";
    $html .= '<pre><code class="language-bash"># 更新系统包' . "\n" . 'sudo yum update -y  # CentOS/RHEL' . "\n" . 'sudo apt update && sudo apt upgrade -y  # Ubuntu/Debian</code></pre>' . "\n";
    
    $html .= '<h2>二、核心概念与架构设计</h2>' . "\n";
    $html .= '<h3>2.1 基本原理</h3>' . "\n";
    $html .= '<p>这项技术基于分层架构设计，通过抽象层将底层硬件资源与上层应用解耦。其核心优势在于资源利用率高、部署速度快、环境一致性保障等方面。</p>' . "\n";
    $html .= '<h3>2.2 组件架构</h3>' . "\n";
    $html .= '<table><thead><tr><th>组件名称</th><th>功能描述</th><th>适用场景</th></tr></thead><tbody>';
    $html .= '<tr><td>核心引擎</td><td>负责资源调度与任务执行</td><td>所有场景</td></tr>';
    $html .= '<tr><td>管理节点</td><td>提供Web管理界面与API接口</td><td>生产环境</td></tr>';
    $html .= '<tr><td>存储后端</td><td>数据持久化与快照管理</td><td>数据密集型应用</td></tr>';
    $html .= '<tr><td>网络模块</td><td>虚拟网络配置与隔离</td><td>多租户环境</td></tr></tbody></table>' . "\n";
    
    $html .= '<h2>三、安装部署详细步骤</h2>' . "\n";
    $html .= '<h3>3.1 下载与安装</h3>' . "\n";
    $html .= '<pre><code class="language-bash"># 下载安装脚本' . "\n" . 'curl -fsSL https://get.example.com/install.sh | sudo bash' . "\n" . '# 验证安装' . "\n" . 'example --version</code></pre>' . "\n";
    
    $html .= '<h3>3.2 配置文件详解</h3>' . "\n";
    $html .= '<pre><code class="language-yaml">server:' . "\n" . '  host: 0.0.0.0' . "\n" . '  port: 8080' . "\n" . '  workers: 4' . "\n" . 'database:' . "\n" . '  type: sqlite' . "\n" . '  path: /data/db.sqlite</code></pre>' . "\n";
    
    $html .= '<h3>3.3 服务启动与验证</h3>' . "\n";
    $html .= '<pre><code class="language-bash"># 启动服务' . "\n" . 'sudo systemctl start example' . "\n" . 'sudo systemctl enable example' . "\n" . '# 检查状态' . "\n" . 'sudo systemctl status example</code></pre>' . "\n";
    
    $html .= '<h2>四、常用操作与管理命令</h2>' . "\n";
    $html .= '<pre><code class="language-bash"># 查看状态' . "\n" . 'example status' . "\n" . '# 查看日志' . "\n" . 'example logs -f --tail 100' . "\n" . '# 重启服务' . "\n" . 'example restart</code></pre>' . "\n";
    
    $html .= '<h2>五、常见问题与故障排查</h2>' . "\n";
    $html .= '<h3>5.1 启动失败排查</h3>' . "\n";
    $html .= '<ol><li>检查端口占用：<code>sudo lsof -i :8080</code></li><li>检查磁盘空间：<code>df -h</code></li><li>查看详细错误日志：<code>sudo journalctl -u example -f</code></li></ol>' . "\n";
    
    $html .= '<h3>5.2 典型错误解决方案</h3>' . "\n";
    $html .= '<table><thead><tr><th>错误现象</th><th>可能原因</th><th>解决方案</th></tr></thead><tbody>';
    $html .= '<tr><td>连接超时</td><td>防火墙拦截</td><td>开放对应端口</td></tr>';
    $html .= '<tr><td>权限拒绝</td><td>SELinux限制</td><td>setenforce 0 或配置策略</td></tr>';
    $html .= '<tr><td>内存不足</td><td>配置参数过大</td><td>调整 workers 数量</td></tr>';
    $html .= '<tr><td>磁盘满</td><td>日志未清理</td><td>配置日志轮转</td></tr></tbody></table>' . "\n";
    
    $html .= '<h2>六、性能优化与最佳实践</h2>' . "\n";
    $html .= '<h3>6.1 系统级优化</h3>' . "\n";
    $html .= '<pre><code class="language-bash"># 调整文件描述符限制' . "\n" . 'echo "* soft nofile 65536" | sudo tee -a /etc/security/limits.conf' . "\n" . '# 调整内核参数' . "\n" . 'sudo sysctl -w net.core.somaxconn=65535</code></pre>' . "\n";
    
    $html .= '<h3>6.2 应用级优化</h3>' . "\n";
    $html .= '<ul><li>连接池配置：根据并发量调整连接池大小</li><li>缓存策略：合理设置缓存过期时间</li><li>异步处理：将耗时操作改为异步执行</li><li>压缩传输：启用 Gzip 压缩</li></ul>' . "\n";
    
    $html .= '<h2>七、安全加固与合规配置</h2>' . "\n";
    $html .= '<h3>7.1 访问控制</h3>' . "\n";
    $html .= '<pre><code class="language-bash"># 配置防火墙规则' . "\n" . 'sudo firewall-cmd --permanent --add-port=8080/tcp' . "\n" . 'sudo firewall-cmd --reload</code></pre>' . "\n";
    
    $html .= '<h3>7.2 数据加密</h3>' . "\n";
    $html .= '<ul><li>传输层：启用 TLS 1.2/1.3</li><li>存储层：使用 AES-256 加密静态数据</li><li>密钥管理：使用 KMS 服务</li></ul>' . "\n";
    
    $html .= '<h2>八、总结与后续学习建议</h2>' . "\n";
    $html .= '<p>通过本文的详细讲解，我们已经完成了从环境准备到生产部署的完整流程。</p>' . "\n";
    $html .= '<p><strong>推荐阅读：</strong>官方文档、社区论坛、GitHub仓库</p>' . "\n";
    $html .= '<p><strong>实践建议：</strong>在测试环境充分验证后再上生产，建立完善的备份和恢复机制，定期进行安全审计和漏洞扫描。</p>' . "\n";
    $html .= '<p>如果在实践过程中遇到问题，欢迎在评论区留言交流。</p>';
    
    return $html;
}

// 检测表字段，动态构建INSERT
$result = $db->query("PRAGMA table_info(posts)");
$table_columns = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $table_columns[] = $row['name'];
}

// 定义要插入的字段
$insert_fields = [];
$required = ['title', 'slug', 'content', 'summary', 'category_id', 'is_published', 'created_at', 'updated_at', 'views'];
foreach ($required as $f) {
    if (in_array($f, $table_columns)) {
        $insert_fields[] = $f;
    }
}
$optional = ['seo_title', 'seo_keyword', 'seo_descript', 'download_url', 'download_name', 'is_sticky', 'sticky_order'];
foreach ($optional as $f) {
    if (in_array($f, $table_columns)) {
        $insert_fields[] = $f;
    }
}

$field_str = implode(', ', $insert_fields);
$placeholder_str = implode(', ', array_fill(0, count($insert_fields), '?'));

echo '<p class="info">实际插入字段: ' . $field_str . '</p>';

$total = 0;
$success = 0;
$failed = 0;

foreach ($titles as $cat_key => $cat_titles) {
    $cat_info = $categories[$cat_key];
    echo '<h3>正在生成 ' . $cat_info['name'] . ' 分类 (' . $cat_info['id'] . ')...</h3>';
    
    foreach ($cat_titles as $idx => $title) {
        $total++;
        
        // 生成封面图
        $cover_url = getCoverImage($cat_key, $idx);
        
        // 生成slug
        $slug = generateSlug($title, $idx);
        
        // 生成其他内容
        $summary = generateSummary($title);
        $content = generateContent($title, $cat_key, $idx, $cover_url);
        $created_at = randomDateTime();
        $views = mt_rand(100, 50000);
        
        // 构建参数数组
        $params = [];
        foreach ($insert_fields as $field) {
            switch ($field) {
                case 'title': $params[] = $title; break;
                case 'slug': $params[] = $slug; break;
                case 'content': $params[] = $content; break;
                case 'summary': $params[] = $summary; break;
                case 'category_id': $params[] = $cat_info['id']; break;
                case 'is_published': $params[] = 1; break;
                case 'created_at': $params[] = $created_at; break;
                case 'updated_at': $params[] = $created_at; break;
                case 'views': $params[] = $views; break;
                case 'seo_title': $params[] = $title; break;
                case 'seo_keyword': $params[] = ''; break;
                case 'seo_descript': $params[] = ''; break;
                case 'download_url': $params[] = ''; break;
                case 'download_name': $params[] = ''; break;
                case 'is_sticky': $params[] = 0; break;
                case 'sticky_order': $params[] = 0; break;
                default: $params[] = '';
            }
        }
        
        $sql = "INSERT INTO posts (" . $field_str . ") VALUES (" . $placeholder_str . ")";
        $stmt = $db->prepare($sql);
        
        if (!$stmt) {
            $failed++;
            echo '<span class="err">FAIL</span> [' . $cat_info['name'] . '] ' . $title . ' - 准备语句失败<br>';
            continue;
        }
        
        foreach ($params as $i => $val) {
            $type = is_int($val) ? SQLITE3_INTEGER : SQLITE3_TEXT;
            $stmt->bindValue($i + 1, $val, $type);
        }
        
        $res = $stmt->execute();
        
        if ($res) {
            $success++;
            echo '<span class="ok">OK</span> [' . $cat_info['name'] . '] ' . $title . '<br>';
        } else {
            $failed++;
            echo '<span class="err">FAIL</span> [' . $cat_info['name'] . '] ' . $title . ' - ' . $db->lastErrorMsg() . '<br>';
        }
        
        if ($total % 10 == 0) {
            ob_flush();
            flush();
        }
    }
}

echo '<hr>';
echo '<h2>生成结果统计</h2>';
echo '<p>总计: ' . $total . ' 条</p>';
echo '<p class="ok">成功: ' . $success . ' 条</p>';
echo '<p class="err">失败: ' . $failed . ' 条</p>';
echo '<p class="info">请删除本文件: generate_test_data.php</p>';
echo '</body></html>';

$db->close();
?>