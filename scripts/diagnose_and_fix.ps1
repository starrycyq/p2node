#Requires -RunAsAdministrator
# ============================================================================
# 诊断 + 修复手机访问不通的问题
# ============================================================================
Write-Host "=== Step 1: 当前 IPv6 地址 ===" -ForegroundColor Cyan
Get-NetIPAddress -AddressFamily IPv6 |
    Where-Object { $_.IPAddress -notmatch "^fe80|^::1|^fd7a" } |
    Select-Object IPAddress, PrefixOrigin, SuffixOrigin, InterfaceAlias |
    Format-Table -AutoSize

Write-Host "=== Step 2: 添加程序级放行规则(caddy/php/node) ===" -ForegroundColor Cyan
$programs = @(
    @{Name="P2Node Caddy Program"; Path="E:\Projects\php\bin\caddy.exe"},
    @{Name="P2Node PHP Program"; Path="D:\php\php.exe"},
    @{Name="P2Node Node Program"; Path="D:\DevEnv\node.exe"}
)
foreach ($p in $programs) {
    if (Test-Path $p.Path) {
        Get-NetFirewallRule -DisplayName $p.Name -ErrorAction SilentlyContinue | Remove-NetFirewallRule -ErrorAction SilentlyContinue
        New-NetFirewallRule -DisplayName $p.Name -Direction Inbound -Action Allow `
            -Program $p.Path -Profile Any -Protocol TCP -LocalPort Any -RemoteAddress Any | Out-Null
        Write-Host "  Added: $($p.Name) -> $($p.Path)" -ForegroundColor Green
    } else {
        Write-Host "  Skipped (not found): $($p.Path)" -ForegroundColor Yellow
    }
}

Write-Host "`n=== Step 3: 临时关闭 Private 防火墙(测试 30 秒) ===" -ForegroundColor Yellow
Write-Host "现在 Private 防火墙允许所有入站,请立刻用手机 4G 访问 https://your-domain.com"
netsh advfirewall set privateprofile firewallpolicy allowinbound,allowoutbound
netsh advfirewall set publicprofile firewallpolicy allowinbound,allowoutbound
netsh advfirewall set domainprofile firewallpolicy allowinbound,allowoutbound
Write-Host "防火墙已全部放开!" -ForegroundColor Green

Write-Host "`n=== Step 4: 监控 443 端口外部连接(30 秒) ===" -ForegroundColor Cyan
Write-Host "请现在用手机 4G 流量访问 https://your-domain.com"
Write-Host ""

$endTime = (Get-Date).AddSeconds(30)
$seen = @{}
while ((Get-Date) -lt $endTime) {
    $conns = netstat -ano | Select-String ":443" | Where-Object {
        $_ -notmatch "0\.0\.0\.0:443.*LISTENING|\[::\]:443.*LISTENING|192\.168\.|127\.0\.0\.1" -and
        $_ -match "ESTABLISHED|SYN_RECEIVED"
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

Write-Host "`n=== Step 5: 恢复防火墙 ===" -ForegroundColor Yellow
netsh advfirewall set privateprofile firewallpolicy blockinbound,allowoutbound
netsh advfirewall set publicprofile firewallpolicy blockinbound,allowoutbound
netsh advfirewall set domainprofile firewallpolicy blockinbound,allowoutbound
Write-Host "防火墙已恢复" -ForegroundColor Green

Write-Host "`n=== 诊断结论 ===" -ForegroundColor Cyan
Write-Host "如果在 Step 4 期间看到 ESTABLISHED 连接(不是 SYN_RECEIVED),"
Write-Host "并且手机能打开网页,说明是 Windows 防火墙规则问题,程序级规则已加好。"
Write-Host ""
Write-Host "如果仍然只有 SYN_RECEIVED 没有 ESTABLISHED,说明是路由器/光猫拦了出站 SYN+ACK"
Write-Host "需要登录路由器后台关闭 IPv6 防火墙"
Write-Host ""
Read-Host "按回车退出"
