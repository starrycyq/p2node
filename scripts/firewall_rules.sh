#!/usr/bin/env bash
# P2Node 防火墙放行规则 (Linux - ufw / firewalld)
# 用法: sudo bash scripts/firewall_rules.sh
#
# 放行端口:
#   8888  - PHP 内置 Web 服务器（默认,所有 HTTP 页面/后台/API）
#   8090  - Node.js WebSocket 信令服务（语音/视频通话信令）
#   9000  - 备用端口（如独立子项目 taijicore、GitShow 等）
#   443   - HTTPS（启用 Caddy 反代后必需,Let's Encrypt 自动申请证书）
#   80    - HTTP（Let's Encrypt HTTP-01 验证 + 自动跳转 HTTPS,启用 Caddy 后必需）
#
# 提示: HTTPS 模式（Caddy）启动后,外部只需放行 443/80,无需放行 8888

set -e

if [ "$EUID" -ne 0 ]; then
    echo "请用 sudo 运行: sudo bash scripts/firewall_rules.sh"
    exit 1
fi

echo "===== P2Node 防火墙规则配置 ====="

if command -v ufw >/dev/null 2>&1; then
    ufw allow 8888/tcp comment 'P2Node Web'
    ufw allow 8090/tcp comment 'P2Node Signal'
    ufw allow 9000/tcp comment 'P2Node Alt'
    ufw allow 443/tcp  comment 'P2Node HTTPS'
    ufw allow 80/tcp   comment 'P2Node HTTP (Lets Encrypt)'
    echo "ufw 规则已添加"
elif command -v firewall-cmd >/dev/null 2>&1; then
    firewall-cmd --permanent --add-port=8888/tcp
    firewall-cmd --permanent --add-port=8090/tcp
    firewall-cmd --permanent --add-port=9000/tcp
    firewall-cmd --permanent --add-port=443/tcp
    firewall-cmd --permanent --add-port=80/tcp
    firewall-cmd --reload
    echo "firewalld 规则已添加"
else
    echo "未找到 ufw 或 firewall-cmd，请手动放行端口 8888/8090/9000/443/80"
    echo "iptables 示例:"
    echo "  iptables -A INPUT -p tcp --dport 8888 -j ACCEPT"
    echo "  iptables -A INPUT -p tcp --dport 8090 -j ACCEPT"
    echo "  iptables -A INPUT -p tcp --dport 9000 -j ACCEPT"
    echo "  iptables -A INPUT -p tcp --dport 443  -j ACCEPT"
    echo "  iptables -A INPUT -p tcp --dport 80   -j ACCEPT"
fi

echo ""
echo "===== 完成 ====="
echo "已放行端口: 8888, 8090, 9000, 443, 80"
echo ""
echo "IPv6 直连提示: 若要通过 IPv6 访问，还需在路由器放行这些端口"
echo ""
echo "HTTPS 模式提示: 启用 Caddy 后,外部只需 443/80 可达,8888 无需对公网开放"
