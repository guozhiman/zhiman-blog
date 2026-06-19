<?php
/**
 * 网站测试数据生成脚本
 * 生成 Docker/NAS/虚拟机/服务器运维 四个分类共200条测试文章
 * 
 * 使用方法:
 * 1. 将本文件放到网站目录
 * 2. 浏览器访问执行
 * 3. 运行完成后删除本文件
 */

set_time_limit(300);
ini_set('memory_limit', '512M');
error_reporting(E_ALL);
ini_set('display_errors', '1');

// ========== 配置区域 ==========
$db_path = __DIR__ . '/data/data.db';  // 数据库路径，根据实际情况修改
// ==============================

echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>生成测试数据</title>';
echo '<style>body{font-family:monospace;padding:20px;line-height:1.6} .ok{color:green} .err{color:red} .info{color:blue}</style></head><body>';
echo '<h2>开始生成测试数据</h2>';

if (!file_exists($db_path)) {
    die('<p class="err">数据库文件不存在: ' . $db_path . '</p>');
}

$db = new SQLite3($db_path);
if (!$db) {
    die('<p class="err">无法连接数据库</p>');
}
echo '<p class="ok">数据库连接成功</p>';

$start_id = $db->querySingle("SELECT COALESCE(MAX(id), 0) + 1 FROM posts");
echo '<p class="info">起始ID: ' . $start_id . '</p>';

$categories = [
    'docker' => ['id' => 27, 'name' => 'Docker'],
    'nas'    => ['id' => 28, 'name' => 'NAS'],
    'vm'     => ['id' => 29, 'name' => '虚拟机'],
    'ops'    => ['id' => 30, 'name' => '服务器运维']
];

$titles = [
    'docker' => [
        'Docker 安装与配置完全指南：从零开始搭建容器化环境',
        'Docker Compose 多容器编排实战：部署 LNMP 环境',
        'Docker 镜像优化技巧：减小体积提升构建速度',
        'Docker 网络模式详解：bridge、host、overlay 如何选择',
        'Docker 数据持久化：Volume 与 Bind Mount 深度对比',
        'Dockerfile 最佳实践：编写高效可维护的构建脚本',
        'Docker 容器监控方案：Prometheus + Grafana 可视化',
        'Docker Swarm 集群搭建：实现高可用容器编排',
        'Docker 安全加固：镜像扫描与运行时防护策略',
        'Docker 与 Kubernetes 对比：选型指南与迁移策略',
        'Docker 部署 Redis 集群：主从复制与哨兵模式',
        'Docker 中运行 MySQL 8.0：性能调优与备份方案',
        'Docker 日志管理：ELK Stack 收集与分析容器日志',
        'Docker 私有仓库搭建：Harbor 企业级镜像管理',
        'Docker 多阶段构建：精简生产环境镜像体积',
        'Docker 容器健康检查：自动重启与故障转移',
        'Docker 资源限制：CPU 与内存配额配置详解',
        'Docker 跨主机通信：Overlay 网络与 Consul 服务发现',
        'Docker 开发环境标准化：统一团队配置与依赖',
        'Docker 部署 Nginx 反向代理：负载均衡配置实战',
        'Docker 容器调试技巧：进入容器排查问题的方法',
        'Docker 镜像分层原理：理解 UnionFS 与缓存机制',
        'Docker 与 CI/CD 集成：Jenkins Pipeline 自动化构建',
        'Docker 部署 Elasticsearch 集群：搜索引擎容器化',
        'Docker 环境变量管理：.env 文件与 Secrets 安全实践',
        'Docker 容器时区设置：解决日志时间错乱问题',
        'Docker 部署 WordPress：快速搭建博客系统',
        'Docker 镜像加速：配置国内镜像源提升拉取速度',
        'Docker 容器备份与迁移：导出导入操作指南',
        'Docker 微服务架构：Spring Boot 容器化部署方案',
        'Docker 部署 MongoDB 副本集：NoSQL 数据库容器化',
        'Docker 端口映射原理：理解 iptables 与 NAT 规则',
        'Docker 容器命名规范：团队协作的命名约定',
        'Docker 部署 GitLab：私有代码托管平台搭建',
        'Docker 镜像版本管理：Tag 策略与版本控制',
        'Docker 容器自动伸缩：结合 HPA 实现弹性扩容',
        'Docker 部署 RabbitMQ 消息队列：异步处理架构',
        'Docker 与 WSL2 集成：Windows 开发环境配置',
        'Docker 容器权限管理：rootless 模式安全运行',
        'Docker 部署 Nextcloud：私有网盘系统搭建',
        'Docker 镜像缓存清理：释放磁盘空间的方法',
        'Docker 容器编排可视化：Portainer 管理面板部署',
        'Docker 部署 Kafka 集群：流处理平台容器化',
        'Docker 网络故障排查：连通性测试与诊断命令',
        'Docker 容器启动顺序：depends_on 与 wait-for-it',
        'Docker 部署 MinIO 对象存储：S3 兼容存储方案',
        'Docker 镜像签名验证：Notary 安全分发机制',
        'Docker 多架构支持：ARM 与 x86 跨平台构建',
        'Docker 部署 Grafana Loki：轻量级日志聚合系统',
        'Docker 容器性能分析：cAdvisor 监控指标解读',
        'Docker 生产环境 checklist：上线前必检项目清单'
    ],
    'nas' => [
        '群晖 NAS 入门设置：首次开机配置与存储池创建',
        'NAS 搭建家庭影音中心：Plex + Jellyfin 方案对比',
        'NAS 数据备份策略：3-2-1 原则与快照保护',
        'NAS 外网访问配置：DDNS 与端口转发设置教程',
        'NAS 硬盘选购指南：SMR 与 CMR 的区别与选择',
        'NAS 部署 Docker 容器：在群晖上运行应用服务',
        'NAS 搭建私有云盘：Nextcloud 替代公有云方案',
        'NAS RAID 阵列配置：RAID 1/5/6/10 性能与安全性分析',
        'NAS 照片管理方案：Moments 与 Photo Station 使用技巧',
        'NAS 虚拟机安装：在群晖上运行 Windows 与 Linux',
        'NAS 网络传输优化：SMB 与 NFS 协议速度对比',
        'NAS 搭建下载服务器：Transmission 与 qBittorrent 配置',
        'NAS 数据加密方案：文件夹加密与全盘加密设置',
        'NAS 多用户权限管理：家庭共享与团队协作配置',
        'NAS 与公有云同步：Cloud Sync 双向备份策略',
        'NAS 硬件组装指南：DIY 组装高性能 NAS 服务器',
        'NAS 系统监控：资源使用率与硬盘健康状态检查',
        'NAS 搭建 Git 服务器：私有代码仓库管理方案',
        'NAS 音乐服务器搭建：Audio Station 与 Navidrome',
        'NAS 远程唤醒配置：WOL 网络唤醒与电源管理',
        'NAS 数据恢复方案：误删文件与硬盘故障恢复',
        'NAS 升级扩容教程：无损更换大容量硬盘',
        'NAS 安全加固：防火墙设置与登录保护策略',
        'NAS 搭建邮件服务器：MailPlus 企业邮箱方案',
        'NAS 视频转码设置：硬件加速与实时转码配置',
        'NAS 文档协作平台：OnlyOffice 与 Collabora 部署',
        'NAS 相册自动备份：手机照片同步设置教程',
        'NAS 网络协议选择：AFP、SMB、NFS 适用场景分析',
        'NAS 系统迁移指南：更换设备时的数据迁移方案',
        'NAS 搭建监控中心：Surveillance Station 安防配置',
        'NAS 性能测试：读写速度测试与网络瓶颈分析',
        'NAS 节能设置：硬盘休眠与定时开关机配置',
        'NAS 多盘位管理：存储空间规划与扩容策略',
        'NAS 搭建 DNS 服务器：AdGuard Home 去广告方案',
        'NAS 数据去重技术：节省存储空间的高级功能',
        'NAS 与智能家居集成：Home Assistant 部署教程',
        'NAS 文件版本控制：Snapshot Replication 快照复制',
        'NAS 搭建 VPN 服务器：远程安全访问内网资源',
        'NAS 日志审计：操作记录与安全事件追踪',
        'NAS 容器化应用管理：Portainer 图形化部署',
        'NAS 数据库服务：MariaDB 与 PostgreSQL 安装',
        'NAS 搭建 Wiki 系统：BookStack 知识库部署',
        'NAS 网络存储协议：iSCSI 块级存储配置教程',
        'NAS 数据迁移到云：混合云架构设计方案',
        'NAS 硬件故障预警：SMART 检测与告警设置',
        'NAS 搭建代码仓库：Gitea 轻量级 Git 服务',
        'NAS 多媒体转码：FFmpeg 自动化处理脚本',
        'NAS 双机热备方案：高可用集群配置教程',
        'NAS 存储池修复：文件系统检查与数据一致性',
        'NAS 外接设备管理：USB 扩展与 eSATA 连接'
    ],
    'vm' => [
        'VMware ESXi 安装配置：企业级虚拟化平台搭建',
        'KVM 虚拟化实战：Linux 内核虚拟机管理与优化',
        'VirtualBox 虚拟机网络配置：NAT、桥接与仅主机模式',
        'Proxmox VE 集群部署：开源虚拟化平台高可用方案',
        'Hyper-V 虚拟化入门：Windows Server 角色安装',
        '虚拟机快照管理：创建、恢复与合并操作详解',
        'VMware vSphere 资源池：CPU 内存配额与预留设置',
        'KVM 虚拟机迁移：冷迁移与热迁移操作指南',
        'VirtualBox 增强功能安装：共享文件夹与剪贴板',
        'Proxmox 容器与虚拟机：LXC 与 KVM 选型对比',
        '虚拟机模板制作：快速部署标准化系统镜像',
        'VMware 分布式交换机：vDS 网络配置与管理',
        'KVM 存储管理：QCOW2 与 RAW 格式性能对比',
        '虚拟机备份方案：Veeam 与 Nakivo 备份策略',
        'Hyper-V 嵌套虚拟化：在虚拟机中运行虚拟机',
        'VMware HA 高可用：故障自动转移配置教程',
        'KVM 网络虚拟化：Open vSwitch 高级配置',
        'VirtualBox 命令行管理：VBoxManage 自动化脚本',
        'Proxmox 存储集群：Ceph 分布式存储部署',
        '虚拟机性能优化：CPU 调度与内存气球技术',
        'VMware DRS 动态资源调度：负载均衡配置',
        'KVM 虚拟机加密：LUKS 全盘加密保护数据',
        'Hyper-V 检查点管理：生产环境与开发测试区别',
        '虚拟机 USB 设备直通：硬件直通配置教程',
        'VMware vMotion 实时迁移：零停机业务迁移',
        'KVM 虚拟机监控：Libvirt 与 virt-top 工具使用',
        'VirtualBox 远程桌面：RDP 与 VRDE 访问配置',
        'Proxmox 防火墙设置：虚拟化环境安全策略',
        '虚拟机克隆技术：完整克隆与链接克隆区别',
        'VMware 存储 vMotion：热迁移虚拟机磁盘',
        'KVM 嵌套虚拟化：支持运行其他虚拟化平台',
        'Hyper-V 副本复制：灾难恢复与业务连续性',
        '虚拟机自动化部署：Cloud-init 初始化配置',
        'VMware 内容库：ISO 镜像与模板集中管理',
        'KVM 虚拟机快照链：合并与删除快照注意事项',
        'VirtualBox 多显示器支持：扩展桌面配置教程',
        'Proxmox 高可用集群：Corosync 与 Pacemaker',
        '虚拟机 GPU 直通：NVIDIA vGPU 配置方案',
        'VMware 资源调度算法：份额、预留与限制',
        'KVM 网络隔离：VLAN 与虚拟网络配置',
        'Hyper-V 动态内存：根据负载自动调整内存',
        '虚拟机模板更新：补丁管理与镜像维护流程',
        'VMware NSX 网络虚拟化：微分段安全策略',
        'KVM 实时迁移优化：减少迁移停机时间',
        'VirtualBox 快照分支：多版本测试环境管理',
        'Proxmox 备份服务器：PBS 增量备份方案',
        '虚拟机磁盘扩容：在线扩展系统盘空间',
        'VMware 许可管理：vCenter 与 ESXi 授权模式',
        'KVM 安全启动：UEFI 与安全引导配置',
        'Hyper-V 容器支持：Windows 容器与虚拟机共存'
    ],
    'ops' => [
        'Linux 服务器安全加固：CentOS/Ubuntu 基线配置',
        'Nginx 性能优化：高并发场景配置调优指南',
        '服务器监控方案：Zabbix 部署与告警配置',
        'SSH 密钥认证配置：免密码登录与安全防护',
        'Linux 防火墙管理：iptables 与 firewalld 实战',
        '服务器日志分析：ELK Stack 集中收集与可视化',
        '自动化运维脚本：Ansible 批量管理服务器',
        'MySQL 数据库备份：mysqldump 与物理备份策略',
        '服务器负载均衡：LVS、HAProxy、Nginx 对比',
        'Linux 系统调优：内核参数优化与性能测试',
        '服务器故障排查：CPU、内存、磁盘 IO 分析',
        'SSL 证书管理：Let\'s Encrypt 自动续期配置',
        '服务器定时任务：crontab 与 systemd timer',
        'Linux 用户权限管理：sudo 与 ACL 精细控制',
        '服务器网络诊断：ping、traceroute、tcpdump 工具',
        'Web 服务器安全：WAF 配置与常见攻击防护',
        '服务器备份策略：rsync 与 BorgBackup 增量备份',
        'Linux 进程管理：systemd 服务单元编写指南',
        '服务器硬件监控：IPMI 与 RAID 控制器管理',
        'DNS 服务器搭建：Bind9 与 CoreDNS 配置教程',
        '服务器补丁管理：无人值守更新与回滚方案',
        'Linux 文件系统：ext4、XFS、Btrfs 选型对比',
        '服务器高可用架构：Keepalived 与双机热备',
        '日志轮转配置：logrotate 防止磁盘空间耗尽',
        '服务器入侵检测：OSSEC 与 Wazuh 部署方案',
        'Linux 网络命名空间：容器网络隔离原理',
        '服务器证书管理：OpenSSL 自签名与 PKI 体系',
        '自动化部署流程：Jenkins + Git 持续集成',
        '服务器资源监控：sar、vmstat、iostat 工具',
        'Linux 启动流程：GRUB 引导与 systemd 初始化',
        '服务器缓存策略：Redis 与 Memcached 部署优化',
        'Web 服务器日志分析：GoAccess 实时统计报表',
        '服务器容灾方案：异地备份与快速恢复策略',
        'Linux 软件包管理：yum、apt、dnf 仓库配置',
        '服务器带宽监控：iftop、nload 流量分析工具',
        '系统安全审计：auditd 操作记录与合规检查',
        '服务器配置管理：Puppet 与 Chef 基础设施即代码',
        'Linux 内核升级：编译定制内核与模块管理',
        '服务器端口扫描：nmap 安全检测与漏洞发现',
        'Web 应用防火墙：ModSecurity 规则配置',
        '服务器磁盘阵列：RAID 配置与故障硬盘更换',
        'Linux 定时备份：tar 压缩与加密备份脚本',
        '服务器性能基准测试：sysbench 与 fio 工具',
        '服务发现与注册：Consul 与 etcd 集群搭建',
        'Linux 容器安全：seccomp 与 AppArmor 配置',
        '服务器网络调优：TCP 参数与拥塞控制算法',
        '配置漂移检测：基础设施一致性检查方案',
        'Linux 系统救援：单用户模式与 Live CD 修复',
        '服务器资产管理：CMDB 与自动发现工具',
        '服务器证书续期自动化：acme.sh 与 Certbot 配置方案'
    ]
];

function generateSlug($title) {
    $title = preg_replace('/[^\x{4e00}-\x{9fa5}a-zA-Z0-9\s]/u', ' ', $title);
    $words = preg_split('/\s+/', trim($title));
    $slug = [];
    foreach ($words as $w) {
        if (preg_match('/^[a-zA-Z0-9]+$/', $w)) {
            $slug[] = strtolower($w);
        }
        if (count($slug) >= 6) break;
    }
    return implode('-', $slug) ?: 'article';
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

function getImageUrl($category, $seed, $w = 1200, $h = 600) {
    return "https://picsum.photos/seed/{$category}{$seed}/{$w}/{$h}";
}

function generateContent($title, $category, $index) {
    $cover = getImageUrl($category, $index);
    $img1 = getImageUrl($category, $index . 'a', 800, 400);
    $img2 = getImageUrl($category, $index . 'b', 800, 400);
    $img3 = getImageUrl($category, $index . 'c', 800, 400);
    $topic = explode('：', $title)[0];

    $content = '<p><img src="' . $cover . '" alt="' . $title . '" /></p>' . "\n";
    $content .= '<p>在当今数字化转型的浪潮中，' . $topic . '已成为企业和个人开发者必须掌握的核心技能。本文将从实际应用场景出发，深入讲解相关技术的原理与实践，帮助读者快速构建稳定高效的系统环境。</p>' . "\n";
    $content .= '<p>无论你是刚接触这项技术的新手，还是希望优化现有架构的资深运维工程师，本文都将为你提供系统性的知识框架和可落地的操作指南。我们将通过大量实例和最佳实践，带你一步步完成从环境搭建到生产部署的完整流程。</p>' . "\n";

    $content .= '<h2>一、环境准备与前置条件</h2>' . "\n";
    $content .= '<p>在开始之前，请确保你的系统满足以下基本要求：</p>' . "\n";
    $content .= '<ul><li>操作系统：CentOS 7+ / Ubuntu 18.04+ / Debian 10+</li><li>内存：建议至少 4GB 可用内存</li><li>磁盘空间：至少 20GB 可用空间</li><li>网络：稳定的互联网连接（用于下载依赖包）</li></ul>' . "\n";
    $content .= '<p>首先，更新系统软件包到最新版本：</p>' . "\n";
    $content .= '<pre><code class="language-bash"># CentOS/RHEL' . "\n" . 'sudo yum update -y' . "\n\n" . '# Ubuntu/Debian' . "\n" . 'sudo apt update && sudo apt upgrade -y</code></pre>' . "\n";
    $content .= '<p>安装必要的依赖工具：</p>' . "\n";
    $content .= '<pre><code class="language-bash"># 安装常用工具' . "\n" . 'sudo yum install -y wget curl vim net-tools' . "\n\n" . '# 或 Ubuntu/Debian' . "\n" . 'sudo apt install -y wget curl vim net-tools</code></pre>' . "\n";
    $content .= '<p><img src="' . $img1 . '" alt="环境准备截图" /></p>' . "\n";

    $content .= '<h2>二、核心概念与架构设计</h2>' . "\n";
    $content .= '<p>在深入实践之前，我们需要理解几个关键概念：</p>' . "\n";
    $content .= '<h3>2.1 基本原理</h3>' . "\n";
    $content .= '<p>这项技术基于分层架构设计，通过抽象层将底层硬件资源与上层应用解耦。其核心优势在于资源利用率高、部署速度快、环境一致性保障等方面。理解这些原理对于后续的优化和故障排查至关重要。</p>' . "\n";
    $content .= '<h3>2.2 组件架构</h3>' . "\n";
    $content .= '<p>系统主要由以下几个核心组件构成：</p>' . "\n";
    $content .= '<table><thead><tr><th>组件名称</th><th>功能描述</th><th>适用场景</th></tr></thead><tbody><tr><td>核心引擎</td><td>负责资源调度与任务执行</td><td>所有场景</td></tr><tr><td>管理节点</td><td>提供Web管理界面与API接口</td><td>生产环境</td></tr><tr><td>存储后端</td><td>数据持久化与快照管理</td><td>数据密集型应用</td></tr><tr><td>网络模块</td><td>虚拟网络配置与隔离</td><td>多租户环境</td></tr></tbody></table>' . "\n";
    $content .= '<h3>2.3 工作流程</h3>' . "\n";
    $content .= '<p>典型的工作流程包括：请求接收 → 资源分配 → 任务执行 → 状态监控 → 结果返回。每个环节都有相应的日志记录，便于审计和故障追溯。</p>' . "\n";

    $content .= '<h2>三、安装部署详细步骤</h2>' . "\n";
    $content .= '<h3>3.1 下载与安装</h3>' . "\n";
    $content .= '<p>访问官方仓库获取最新稳定版本：</p>' . "\n";
    $content .= '<pre><code class="language-bash"># 下载安装脚本' . "\n" . 'curl -fsSL https://get.example.com/install.sh | sudo bash' . "\n\n" . '# 或手动下载安装包' . "\n" . 'wget https://releases.example.com/v2.0.0/package.tar.gz' . "\n" . 'tar -xzf package.tar.gz' . "\n" . 'cd package && sudo ./install.sh</code></pre>' . "\n";
    $content .= '<p>安装过程中会提示配置参数，建议按以下推荐值设置：</p>' . "\n";
    $content .= '<ul><li>数据目录：/data（建议单独挂载磁盘）</li><li>日志级别：INFO（生产环境建议WARN）</li><li>端口范围：10000-20000（避免与系统服务冲突）</li></ul>' . "\n";
    $content .= '<p><img src="' . $img2 . '" alt="安装过程截图" /></p>' . "\n";
    $content .= '<h3>3.2 配置文件详解</h3>' . "\n";
    $content .= '<p>主配置文件通常位于 /etc/example/config.yaml，关键参数说明如下：</p>' . "\n";
    $content .= '<pre><code class="language-yaml"># 基础配置' . "\n" . 'server:' . "\n" . '  host: 0.0.0.0' . "\n" . '  port: 8080' . "\n" . '  workers: 4' . "\n\n" . '# 数据库配置' . "\n" . 'database:' . "\n" . '  type: sqlite' . "\n" . '  path: /data/db.sqlite' . "\n" . '  pool_size: 10' . "\n\n" . '# 日志配置' . "\n" . 'logging:' . "\n" . '  level: info' . "\n" . '  path: /var/log/example/' . "\n" . '  max_size: 100MB' . "\n" . '  max_files: 10' . "\n\n" . '# 安全配置' . "\n" . 'security:' . "\n" . '  tls_enabled: true' . "\n" . '  cert_path: /etc/ssl/certs/example.crt' . "\n" . '  key_path: /etc/ssl/private/example.key</code></pre>' . "\n";
    $content .= '<h3>3.3 服务启动与验证</h3>' . "\n";
    $content .= '<pre><code class="language-bash"># 启动服务' . "\n" . 'sudo systemctl start example' . "\n" . 'sudo systemctl enable example' . "\n\n" . '# 检查状态' . "\n" . 'sudo systemctl status example' . "\n\n" . '# 验证端口监听' . "\n" . 'sudo netstat -tlnp | grep 8080' . "\n\n" . '# 测试API接口' . "\n" . 'curl -s http://localhost:8080/api/health | jq</code></pre>' . "\n";

    $content .= '<h2>四、常用操作与管理命令</h2>' . "\n";
    $content .= '<h3>4.1 基础管理命令</h3>' . "\n";
    $content .= '<pre><code class="language-bash"># 查看运行状态' . "\n" . 'example status' . "\n\n" . '# 查看资源使用情况' . "\n" . 'example stats --all' . "\n\n" . '# 查看日志' . "\n" . 'example logs -f --tail 100' . "\n\n" . '# 重启服务' . "\n" . 'example restart</code></pre>' . "\n";
    $content .= '<h3>4.2 高级配置技巧</h3>' . "\n";
    $content .= '<p>针对高并发场景，建议进行以下调优：</p>' . "\n";
    $content .= '<pre><code class="language-bash"># 调整文件描述符限制' . "\n" . 'echo \'* soft nofile 65536\' | sudo tee -a /etc/security/limits.conf' . "\n" . 'echo \'* hard nofile 65536\' | sudo tee -a /etc/security/limits.conf' . "\n\n" . '# 调整内核参数' . "\n" . 'sudo sysctl -w net.core.somaxconn=65535' . "\n" . 'sudo sysctl -w net.ipv4.tcp_max_syn_backlog=65535' . "\n" . 'sudo sysctl -w vm.swappiness=10' . "\n\n" . '# 使配置永久生效' . "\n" . 'sudo sysctl -p</code></pre>' . "\n";
    $content .= '<p><img src="' . $img3 . '" alt="管理界面截图" /></p>' . "\n";
    $content .= '<h3>4.3 批量操作脚本</h3>' . "\n";
    $content .= '<pre><code class="language-bash">#!/bin/bash' . "\n" . '# 批量备份脚本' . "\n\n" . 'BACKUP_DIR="/backup/$(date +%Y%m%d)"' . "\n" . 'mkdir -p $BACKUP_DIR' . "\n\n" . '# 备份配置文件' . "\n" . 'cp -r /etc/example $BACKUP_DIR/' . "\n\n" . '# 备份数据' . "\n" . 'tar -czf $BACKUP_DIR/data.tar.gz /data/' . "\n\n" . '# 清理旧备份（保留7天）' . "\n" . 'find /backup -type d -mtime +7 -exec rm -rf {} + 2>/dev/null' . "\n\n" . 'echo "备份完成: $BACKUP_DIR"</code></pre>' . "\n";

    $content .= '<h2>五、常见问题与故障排查</h2>' . "\n";
    $content .= '<h3>5.1 启动失败排查</h3>' . "\n";
    $content .= '<p>当服务无法正常启动时，按以下顺序排查：</p>' . "\n";
    $content .= '<ol><li>检查端口占用：<code>sudo lsof -i :8080</code></li><li>检查磁盘空间：<code>df -h</code></li><li>检查配置文件语法：<code>example config test</code></li><li>查看详细错误日志：<code>sudo journalctl -u example -f</code></li></ol>' . "\n";
    $content .= '<h3>5.2 性能问题诊断</h3>' . "\n";
    $content .= '<pre><code class="language-bash"># CPU 使用率分析' . "\n" . 'top -p $(pgrep example)' . "\n\n" . '# 内存使用分析' . "\n" . 'ps aux | grep example' . "\n\n" . '# IO 性能分析' . "\n" . 'iotop -p $(pgrep example)' . "\n\n" . '# 网络连接分析' . "\n" . 'ss -ant | grep 8080 | wc -l</code></pre>' . "\n";
    $content .= '<h3>5.3 典型错误解决方案</h3>' . "\n";
    $content .= '<table><thead><tr><th>错误现象</th><th>可能原因</th><th>解决方案</th></tr></thead><tbody><tr><td>连接超时</td><td>防火墙拦截</td><td>开放对应端口</td></tr><tr><td>权限拒绝</td><td>SELinux限制</td><td>setenforce 0 或配置策略</td></tr><tr><td>内存不足</td><td>配置参数过大</td><td>调整 workers 数量</td></tr><tr><td>磁盘满</td><td>日志未清理</td><td>配置日志轮转</td></tr></tbody></table>' . "\n";

    $content .= '<h2>六、性能优化与最佳实践</h2>' . "\n";
    $content .= '<h3>6.1 系统级优化</h3>' . "\n";
    $content .= '<p>针对生产环境，建议进行以下系统级优化：</p>' . "\n";
    $content .= '<pre><code class="language-bash"># 禁用透明大页（部分场景下影响性能）' . "\n" . 'echo never | sudo tee /sys/kernel/mm/transparent_hugepage/enabled' . "\n\n" . '# 调整虚拟内存' . "\n" . 'sudo sysctl -w vm.dirty_ratio=40' . "\n" . 'sudo sysctl -w vm.dirty_background_ratio=10' . "\n\n" . '# 网络优化' . "\n" . 'sudo sysctl -w net.ipv4.tcp_tw_reuse=1' . "\n" . 'sudo sysctl -w net.ipv4.tcp_fin_timeout=30' . "\n" . 'sudo sysctl -w net.ipv4.tcp_keepalive_time=1200</code></pre>' . "\n";
    $content .= '<h3>6.2 应用级优化</h3>' . "\n";
    $content .= '<ul><li><strong>连接池配置</strong>：根据并发量调整连接池大小，避免资源浪费</li><li><strong>缓存策略</strong>：合理设置缓存过期时间，平衡一致性与性能</li><li><strong>异步处理</strong>：将耗时操作改为异步执行，提升响应速度</li><li><strong>压缩传输</strong>：启用 Gzip 压缩，减少网络传输量</li></ul>' . "\n";
    $content .= '<h3>6.3 监控告警配置</h3>' . "\n";
    $content .= '<pre><code class="language-yaml"># Prometheus 监控配置' . "\n" . '- job_name: \'example\'' . "\n" . '  static_configs:' . "\n" . '    - targets: [\'localhost:9090\']' . "\n" . '  metrics_path: /metrics' . "\n" . '  scrape_interval: 15s' . "\n\n" . '# 告警规则' . "\n" . 'groups:' . "\n" . '- name: example_alerts' . "\n" . '  rules:' . "\n" . '  - alert: HighMemoryUsage' . "\n" . '    expr: example_memory_usage &gt; 80' . "\n" . '    for: 5m' . "\n" . '    labels:' . "\n" . '      severity: warning' . "\n" . '    annotations:' . "\n" . '      summary: "内存使用率过高"</code></pre>' . "\n";

    $content .= '<h2>七、安全加固与合规配置</h2>' . "\n";
    $content .= '<h3>7.1 访问控制</h3>' . "\n";
    $content .= '<pre><code class="language-bash"># 配置防火墙规则' . "\n" . 'sudo firewall-cmd --permanent --add-port=8080/tcp' . "\n" . 'sudo firewall-cmd --permanent --add-rich-rule=\'rule family="ipv4" source address="192.168.1.0/24" port protocol="tcp" port="8080" accept\'' . "\n" . 'sudo firewall-cmd --reload' . "\n\n" . '# 或 iptables' . "\n" . 'sudo iptables -A INPUT -p tcp --dport 8080 -s 192.168.1.0/24 -j ACCEPT' . "\n" . 'sudo iptables -A INPUT -p tcp --dport 8080 -j DROP</code></pre>' . "\n";
    $content .= '<h3>7.2 数据加密</h3>' . "\n";
    $content .= '<p>敏感数据传输和存储必须加密：</p>' . "\n";
    $content .= '<ul><li>传输层：启用 TLS 1.3，禁用不安全的 SSL 版本</li><li>存储层：使用 AES-256 加密静态数据</li><li>密钥管理：使用硬件安全模块（HSM）或 KMS 服务</li></ul>' . "\n";
    $content .= '<h3>7.3 审计日志</h3>' . "\n";
    $content .= '<pre><code class="language-bash"># 配置审计规则' . "\n" . 'sudo auditctl -w /etc/example/ -p wa -k example_config_changes' . "\n" . 'sudo auditctl -w /data/ -p wa -k example_data_access' . "\n\n" . '# 查看审计日志' . "\n" . 'sudo ausearch -k example_config_changes -ts today</code></pre>' . "\n";

    $content .= '<h2>八、总结与后续学习建议</h2>' . "\n";
    $content .= '<p>通过本文的详细讲解，我们已经完成了从环境准备到生产部署的完整流程。掌握这些技能后，你可以：</p>' . "\n";
    $content .= '<ul><li>独立搭建和维护企业级应用环境</li><li>进行系统性能调优和故障排查</li><li>设计高可用架构方案</li><li>制定安全合规策略</li></ul>' . "\n";
    $content .= '<p><strong>推荐阅读：</strong></p>' . "\n";
    $content .= '<ol><li>官方文档：https://docs.example.com（最权威的技术参考）</li><li>社区论坛：https://forum.example.com（解决实际问题的好去处）</li><li>GitHub 仓库：https://github.com/example（查看最新源码和 Issue）</li></ol>' . "\n";
    $content .= '<p><strong>实践建议：</strong></p>' . "\n";
    $content .= '<ul><li>在测试环境充分验证后再上生产</li><li>建立完善的备份和恢复机制</li><li>定期进行安全审计和漏洞扫描</li><li>关注官方更新，及时修补安全漏洞</li></ul>' . "\n";
    $content .= '<p>如果在实践过程中遇到问题，欢迎在评论区留言交流。技术无止境，持续学习才能保持竞争力！</p>' . "\n";

    return $content;
}

// 开始插入数据
$total = 0;
$success = 0;
$failed = 0;

foreach ($titles as $cat_key => $cat_titles) {
    $cat_info = $categories[$cat_key];
    echo '<h3>正在生成 ' . $cat_info['name'] . ' 分类 (' . $cat_info['id'] . ')...</h3>';

    foreach ($cat_titles as $idx => $title) {
        $total++;
        $slug = generateSlug($title);
        $summary = generateSummary($title);
        $content = generateContent($title, $cat_key, $idx);
        $created_at = randomDateTime();
        $views = mt_rand(100, 50000);

        // 确保slug唯一
        $slug_check = $db->querySingle("SELECT COUNT(*) FROM posts WHERE slug = '" . $db->escapeString($slug) . "'");
        if ($slug_check > 0) {
            $slug .= '-' . $start_id;
        }

        $sql = "INSERT INTO posts (title, slug, content, summary, category_id, is_published, created_at, updated_at, views, seo_title, seo_keyword, seo_descript, download_url, download_name, is_sticky, sticky_order) VALUES (?, ?, ?, ?, ?, 1, ?, ?, ?, ?, '', '', '', '', 0, 0)";

        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, $title, SQLITE3_TEXT);
        $stmt->bindValue(2, $slug, SQLITE3_TEXT);
        $stmt->bindValue(3, $content, SQLITE3_TEXT);
        $stmt->bindValue(4, $summary, SQLITE3_TEXT);
        $stmt->bindValue(5, $cat_info['id'], SQLITE3_INTEGER);
        $stmt->bindValue(6, $created_at, SQLITE3_TEXT);
        $stmt->bindValue(7, $created_at, SQLITE3_TEXT);
        $stmt->bindValue(8, $views, SQLITE3_INTEGER);
        $stmt->bindValue(9, $title, SQLITE3_TEXT);

        $result = $stmt->execute();

        if ($result) {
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