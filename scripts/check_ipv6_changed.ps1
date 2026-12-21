# 检查 IPv6 地址是否变了
# 用法: 管理员 PowerShell 运行

Write-Host "============================================================" -ForegroundColor Cyan
Write-Host " IPv6 地址变化检查" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan

# 1. 当前本机 IPv6
Write-Host "`n[1] 当前本机 IPv6 地址:" -ForegroundColor Yellow
$currentV6 = Get-NetIPAddress -AddressFamily IPv6 -Type Unicast |
    Where-Object { $_.IPAddress -notmatch "^fe80|^::1|^fd" } |
    Select-Object IPAddress, PrefixOrigin, SuffixOrigin, InterfaceAlias
$currentV6 | Format-Table -AutoSize

$publicV6 = ($currentV6 | Where-Object { $_.PrefixOrigin -eq "RouterAdvertisement" }).IPAddress
Write-Host "本机当前公网 IPv6: $publicV6" -ForegroundColor Green

# 2. 域名解析的 IPv6
Write-Host "`n[2] 域名解析的 IPv6:" -ForegroundColor Yellow
$resolved = Resolve-DnsName -Name "your-domain.com" -Type AAAA -ErrorAction SilentlyContinue
if ($resolved) {
    $dnsV6 = $resolved.IP6Address
    Write-Host "DNS 解析 your-domain.com -> $dnsV6" -ForegroundColor Cyan
} else {
    Write-Host "DNS 解析失败" -ForegroundColor Red
    $dnsV6 = $null
}

# 3. 对比
Write-Host "`n[3] 对比:" -ForegroundColor Yellow
Write-Host "  本机 IPv6:  $publicV6"
Write-Host "  DNS  IPv6:  $dnsV6"

if ($publicV6 -eq $dnsV6) {
    Write-Host "  ✓ 一致,地址没变" -ForegroundColor Green
} else {
    Write-Host "  ✗ 不一致! IPv6 地址变了!" -ForegroundColor Red
    Write-Host ""
    Write-Host "  原因:中国移动 IPv6 地址会动态变化" -ForegroundColor Yellow
    Write-Host "  解决:重新运行 DDNS 脚本更新域名解析" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "  执行命令:" -ForegroundColor Cyan
    Write-Host "    php scripts\ddns_aliyun.php" -ForegroundColor White
}

# 4. 检查 DDNS 上次更新时间
Write-Host "`n[4] DDNS 上次更新:" -ForegroundColor Yellow
$lastIpFile = "E:\Projects\php\scripts\ddns_last_ip.txt"
if (Test-Path $lastIpFile) {
    $lastIp = Get-Content $lastIpFile
    $lastTime = (Get-Item $lastIpFile).LastWriteTime
    Write-Host "  上次记录的 IP: $lastIp"
    Write-Host "  上次更新时间: $lastTime"
    if ($lastIp -ne $publicV6) {
        Write-Host "  ✗ 当前 IP 与上次记录不一致,需要更新 DDNS!" -ForegroundColor Red
    }
} else {
    Write-Host "  无记录" -ForegroundColor Yellow
}

# 5. 用 Google DNS 再查一次(排除本地 DNS 缓存)
Write-Host "`n[5] 用 Google DNS (8.8.8.8) 再查一次:" -ForegroundColor Yellow
try {
    $googleResolved = Resolve-DnsName -Name "your-domain.com" -Type AAAA -Server 8.8.8.8 -ErrorAction SilentlyContinue
    if ($googleResolved) {
        Write-Host "  Google DNS: your-domain.com -> $($googleResolved.IP6Address)" -ForegroundColor Cyan
    }
} catch {
    Write-Host "  查询失败: $($_.Exception.Message)" -ForegroundColor Red
}

# 6. 用阿里 DNS 查
Write-Host "`n[6] 用阿里 DNS (223.5.5.5) 查:" -ForegroundColor Yellow
try {
    $aliResolved = Resolve-DnsName -Name "your-domain.com" -Type AAAA -Server 223.5.5.5 -ErrorAction SilentlyContinue
    if ($aliResolved) {
        Write-Host "  阿里 DNS: your-domain.com -> $($aliResolved.IP6Address)" -ForegroundColor Cyan
    }
} catch {
    Write-Host "  查询失败: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host "`n============================================================" -ForegroundColor Cyan
if ($publicV6 -ne $dnsV6) {
    Write-Host " 解决方案:执行下面命令更新 DDNS" -ForegroundColor Green
    Write-Host "   php scripts\ddns_aliyun.php" -ForegroundColor White
    Write-Host ""
    Write-Host " 更新后等 1-2 分钟 DNS 传播,再测试访问" -ForegroundColor Yellow
}
Write-Host "============================================================" -ForegroundColor Cyan
Read-Host "按回车退出"
