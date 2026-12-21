# 临时用 8443 端口启动 Caddy 测试
# 用法:管理员 PowerShell 运行
# 测试完后按 Ctrl+C 停止

$env:P2NODE_HTTPS_PORT = "8443"

Write-Host "=== 用 8443 端口测试 Caddy ===" -ForegroundColor Cyan
Write-Host "生成 Caddyfile..."
php scripts\generate_caddyfile.php

Write-Host ""
Write-Host "=== 防火墙放行 8443 ===" -ForegroundColor Cyan
Get-NetFirewallRule -DisplayName "P2Node HTTPS 8443" -ErrorAction SilentlyContinue | Remove-NetFirewallRule -ErrorAction SilentlyContinue
New-NetFirewallRule -DisplayName "P2Node HTTPS 8443" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 8443 -Profile Any | Out-Null
Write-Host "已放行 8443" -ForegroundColor Green

Write-Host ""
Write-Host "=== 启动 Caddy(8443 端口) ===" -ForegroundColor Cyan
Write-Host "请用手机 4G 流量访问: https://your-domain.com:8443" -ForegroundColor Yellow
Write-Host "按 Ctrl+C 停止" -ForegroundColor Yellow
Write-Host ""

# 启动 Node.js 后台
Start-Process -FilePath "node.exe" -ArgumentList "server\signal-server.js" -WindowStyle Minimized
# 启动 PHP 后台
Start-Process -FilePath "php.exe" -ArgumentList "start.php","8888","127.0.0.1" -WindowStyle Minimized
Start-Sleep -Seconds 2

# 前台启动 Caddy
& "E:\Projects\php\bin\caddy.exe" run --config "E:\Projects\php\Caddyfile"

# Caddy 退出后清理
taskkill /FI "WindowTitle eq P2Node*" /F >nul 2>nul
Stop-Process -Name node -ErrorAction SilentlyContinue
Stop-Process -Name php -ErrorAction SilentlyContinue
