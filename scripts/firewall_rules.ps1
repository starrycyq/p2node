# P2Node 防火墙放行规则 (Windows)
# 用法: 以管理员身份打开 PowerShell，运行:
#   powershell -ExecutionPolicy Bypass -File scripts\firewall_rules.ps1
#
# 放行端口:
#   8888  - PHP 内置 Web 服务器（默认,所有 HTTP 页面/后台/API）
#   8090  - Node.js WebSocket 信令服务（语音/视频通话信令）
#   9000  - 备用端口（如独立子项目 taijicore、GitShow 等）
#   443   - HTTPS（启用 Caddy 反代后必需,Let's Encrypt 自动申请证书）
#   80    - HTTP（Let's Encrypt HTTP-01 验证 + 自动跳转 HTTPS,启用 Caddy 后必需）
#
# 提示: start.php 默认监听 8888，可在 start.bat 里修改 --port
#       HTTPS 模式（Caddy）启动后,外部只需放行 443/80,无需放行 8888

$ErrorActionPreference = 'Stop'

Write-Host "===== P2Node 防火墙规则配置 =====" -ForegroundColor Cyan

# 检查管理员权限
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)
if (-not $isAdmin) {
    Write-Host "错误: 请以管理员身份运行此脚本！" -ForegroundColor Red
    Write-Host "右键 PowerShell -> 以管理员身份运行，然后执行：" -ForegroundColor Yellow
    Write-Host "  powershell -ExecutionPolicy Bypass -File scripts\firewall_rules.ps1" -ForegroundColor Yellow
    exit 1
}

$rules = @(
    @{ Name = 'P2Node Web (8888)';    Port = 8888; Desc = 'PHP 内置 Web 服务器（默认）' },
    @{ Name = 'P2Node Signal (8090)'; Port = 8090; Desc = 'Node.js WebSocket 信令服务' },
    @{ Name = 'P2Node Alt (9000)';    Port = 9000; Desc = '备用端口（子项目）' },
    @{ Name = 'P2Node HTTPS (443)';   Port = 443;  Desc = 'HTTPS（Caddy 反代,启用后必需）' },
    @{ Name = 'P2Node HTTP (80)';     Port = 80;   Desc = "HTTP（Let's Encrypt 验证 + 跳转 HTTPS）" }
)

foreach ($r in $rules) {
    $existing = Get-NetFirewallRule -DisplayName $r.Name -ErrorAction SilentlyContinue
    if ($existing) {
        Write-Host "[跳过] 规则已存在: $($r.Name)" -ForegroundColor Yellow
        continue
    }

    New-NetFirewallRule `
        -DisplayName $r.Name `
        -Direction Inbound `
        -Action Allow `
        -Protocol TCP `
        -LocalPort $r.Port `
        -Profile Any `
        -Description $r.Desc | Out-Null

    Write-Host "[新增] $($r.Name) - TCP $($r.Port) ($($r.Desc))" -ForegroundColor Green
}

Write-Host ""
Write-Host "===== 完成 =====" -ForegroundColor Cyan
Write-Host "已放行端口: 8888, 8090, 9000, 443, 80"
Write-Host ""
Write-Host "IPv6 直连提示: 若要通过 IPv6 访问，还需在路由器/光猫放行这些端口" -ForegroundColor Yellow
Write-Host ""
Write-Host "HTTPS 模式提示: 启用 Caddy 后,外部只需 443/80 可达,8888 无需对公网开放" -ForegroundColor Yellow
Write-Host ""
Write-Host "如需删除规则:" -ForegroundColor Yellow
Write-Host "  Remove-NetFirewallRule -DisplayName 'P2Node Web (8888)'" -ForegroundColor Gray
Write-Host "  Remove-NetFirewallRule -DisplayName 'P2Node Signal (8090)'" -ForegroundColor Gray
Write-Host "  Remove-NetFirewallRule -DisplayName 'P2Node Alt (9000)'" -ForegroundColor Gray
Write-Host "  Remove-NetFirewallRule -DisplayName 'P2Node HTTPS (443)'" -ForegroundColor Gray
Write-Host "  Remove-NetFirewallRule -DisplayName 'P2Node HTTP (80)'" -ForegroundColor Gray
