# 临时启动一个 9999 端口的 PHP,验证路由器是否拦了所有 IPv6 入站
# 用法:管理员 PowerShell 运行
# 然后手机 4G 访问 http://your-domain.com:9999 看是否能通

Write-Host "=== 临时 HTTP 测试(端口 9999) ===" -ForegroundColor Cyan
Write-Host "启动 PHP 在 9999 端口,验证路由器是否拦截所有 IPv6 入站"
Write-Host ""

# 启动 PHP 9999 端口
$phpPath = (Get-Command php.exe).Source
$proc = Start-Process -FilePath $phpPath `
    -ArgumentList "start.php","9999","0.0.0.0" `
    -PassThru -WindowStyle Minimized

Write-Host "PHP 已启动在 9999 端口(PID $($proc.Id))" -ForegroundColor Green
Start-Sleep -Seconds 2

Write-Host ""
Write-Host "=== 现在 请用手机 4G 流量访问 ===" -ForegroundColor Yellow
Write-Host "  http://your-domain.com:9999"
Write-Host ""
Write-Host "我会监控 30 秒..."
Write-Host ""

$endTime = (Get-Date).AddSeconds(30)
$seen = @{}
while ((Get-Date) -lt $endTime) {
    $conns = netstat -ano | Select-String ":9999" | Where-Object {
        $_ -notmatch "0\.0\.0\.0:9999.*LISTENING|\[::\]:9999.*LISTENING|192\.168\.|127\.0\.0\.1"
    }
    foreach ($line in $conns) {
        $text = $line.ToString().Trim()
        if (-not $seen.ContainsKey($text)) {
            $seen[$text] = $true
            $text
        }
    }
    Start-Sleep -Milliseconds 800
}

Write-Host ""
Write-Host "=== 停止 PHP 9999 ===" -ForegroundColor Yellow
Stop-Process -Id $proc.Id -Force -ErrorAction SilentlyContinue

Write-Host ""
Write-Host "=== 诊断结论 ===" -ForegroundColor Cyan
Write-Host "如果上面有 ESTABLISHED 连接 → 路由器只拦 443,不拦 9999"
Write-Host "  解决:在路由器里给 443 加 IPv6 端口转发,或关闭 IPv6 防火墙"
Write-Host ""
Write-Host "如果仍然只有 SYN_RECEIVED → 路由器的 IPv6 防火墙被重新启用了"
Write-Host "  解决:登录路由器后台重新关闭 IPv6 防火墙"
Write-Host ""
Read-Host "按回车退出"
