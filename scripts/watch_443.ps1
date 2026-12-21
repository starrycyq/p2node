# 监控 443 端口外部连接,定位手机访问不通的原因
# 用法:运行这个脚本,然后用手机访问 https://your-domain.com,观察输出

Write-Host "=== 443 端口连接监控 ===" -ForegroundColor Cyan
Write-Host "现在请用手机 4G 流量访问 https://your-domain.com"
Write-Host "我会持续监控 10 秒,看是否有连接进来"
Write-Host ""

$endTime = (Get-Date).AddSeconds(15)
$seenPids = @{}

while ((Get-Date) -lt $endTime) {
    $conns = netstat -ano | Select-String ":443" | Where-Object {
        $_ -notmatch "0\.0\.0\.0:443.*LISTENING|\[::\]:443.*LISTENING|192\.168\.|127\.0\.0\.1"
    }
    foreach ($line in $conns) {
        if (-not $seenPids.ContainsKey($line.ToString())) {
            $seenPids[$line.ToString()] = $true
            $line
        }
    }
    Start-Sleep -Milliseconds 500
}

Write-Host ""
Write-Host "=== 同时检查域名解析 ===" -ForegroundColor Cyan
nslookup your-domain.com 2>&1
Write-Host ""
Write-Host "=== 检查 AAAA 记录(手机会用这个) ===" -ForegroundColor Cyan
nslookup -type=AAAA your-domain.com 2>&1
Write-Host ""
Write-Host "=== 如果上面没有外部 IPv6 连接,说明 SYN 没到达电脑 ===" -ForegroundColor Yellow
Write-Host "可能原因:"
Write-Host "  1. 手机 4G 网络无 IPv6(查:手机浏览器访问 https://test-ipv6.com)"
Write-Host "  2. 路由器/光猫 IPv6 防火墙拦截入站"
Write-Host "  3. 手机 DNS 没解析到 AAAA 记录"
