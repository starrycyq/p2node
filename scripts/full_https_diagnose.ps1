# P2Node HTTPS 完整诊断脚本
# 用法: 管理员 PowerShell 运行
# powershell -ExecutionPolicy Bypass -File e:\Projects\php\scripts\full_https_diagnose.ps1

#Requires -RunAsAdministrator

$ErrorActionPreference = "Continue"
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host " P2Node HTTPS 全面诊断" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan

# ---------- 1. 系统信息 ----------
Write-Host "`n[1/8] 系统网络信息" -ForegroundColor Yellow
$ipv6 = Get-NetIPAddress -AddressFamily IPv6 -Type Unicast |
    Where-Object { $_.IPAddress -notmatch "^fe80|^::1|^fd" } |
    Select-Object IPAddress, PrefixOrigin, SuffixOrigin, InterfaceAlias
$ipv6 | Format-Table -AutoSize
$publicV6 = ($ipv6 | Where-Object { $_.PrefixOrigin -eq "RouterAdvertisement" -and $_.SuffixOrigin -eq "Link" }).IPAddress
Write-Host "本机公网 IPv6: $publicV6" -ForegroundColor Green

# ---------- 2. 域名解析 ----------
Write-Host "`n[2/8] 域名解析检查" -ForegroundColor Yellow
$domains = @("your-domain.com", "www.your-domain.com")
foreach ($d in $domains) {
    $resolved = Resolve-DnsName -Name $d -Type AAAA -ErrorAction SilentlyContinue
    if ($resolved) {
        $ip = $resolved.IP6Address
        $match = if ($ip -eq $publicV6) { "✓ 指向本机" } else { "✗ 不匹配本机!" }
        Write-Host "  $d -> $ip  $match" -ForegroundColor $(if ($ip -eq $publicV6) { "Green" } else { "Red" })
    } else {
        Write-Host "  $d -> 无 AAAA 记录" -ForegroundColor Red
    }
}

# ---------- 3. 服务监听状态 ----------
Write-Host "`n[3/8] 服务监听状态" -ForegroundColor Yellow
$ports = @(443, 80, 8888, 8090)
foreach ($p in $ports) {
    $tcp = Get-NetTCPConnection -LocalPort $p -State Listen -ErrorAction SilentlyContinue
    $udp = Get-NetUDPEndpoint -LocalPort $p -ErrorAction SilentlyContinue
    if ($tcp) {
        $addrs = ($tcp | Select-Object -ExpandProperty LocalAddress) -join ", "
        Write-Host "  TCP :$p  LISTEN  地址: $addrs" -ForegroundColor Green
    } elseif ($udp) {
        $addrs = ($udp | Select-Object -ExpandProperty LocalAddress) -join ", "
        Write-Host "  UDP :$p  LISTEN  地址: $addrs" -ForegroundColor Green
    } else {
        Write-Host "  :$p  未监听" -ForegroundColor Red
    }
}

# ---------- 4. Caddy 进程信息 ----------
Write-Host "`n[4/8] Caddy 进程" -ForegroundColor Yellow
$caddyProc = Get-Process -Name "caddy" -ErrorAction SilentlyContinue
if ($caddyProc) {
    Write-Host "  Caddy 正在运行 (PID $($caddyProc.Id))" -ForegroundColor Green
    Write-Host "  路径: $($caddyProc.Path)"
    $ver = & $caddyProc.Path version 2>&1
    Write-Host "  版本: $ver"
} else {
    Write-Host "  Caddy 未运行" -ForegroundColor Red
}

# ---------- 5. Caddyfile 内容 ----------
Write-Host "`n[5/8] 当前 Caddyfile 内容" -ForegroundColor Yellow
$caddyfile = "E:\Projects\php\Caddyfile"
if (Test-Path $caddyfile) {
    Get-Content $caddyfile | ForEach-Object { Write-Host "  $_" }
} else {
    Write-Host "  Caddyfile 不存在!" -ForegroundColor Red
}

# ---------- 6. 防火墙规则 ----------
Write-Host "`n[6/8] 防火墙规则(443/80/8443)" -ForegroundColor Yellow
$ruleNames = @("P2Node*", "Caddy*")
foreach ($rn in $ruleNames) {
    $rules = Get-NetFirewallRule -DisplayName $rn -ErrorAction SilentlyContinue
    foreach ($r in $rules) {
        $filter = $r | Get-NetFirewallPortFilter
        Write-Host "  $($r.DisplayName): $($r.Direction)/$($r.Action)/$($r.Enabled) 端口:$($filter.LocalPort)" -ForegroundColor $(if ($r.Enabled -eq "True" -and $r.Action -eq "Allow") { "Green" } else { "Yellow" })
    }
}

# ---------- 7. Windows 路由表 IPv6 ----------
Write-Host "`n[7/8] IPv6 路由表(默认路由)" -ForegroundColor Yellow
$routes = Get-NetRoute -AddressFamily IPv6 -ErrorAction SilentlyContinue |
    Where-Object { $_.DestinationPrefix -eq "::/0" } |
    Select-Object ifIndex, NextHop, RouteMetric, InterfaceAlias
$routes | Format-Table -AutoSize

# ---------- 8. 实际监听验证 ----------
Write-Host "`n[8/8] 实际监听验证(重要)" -ForegroundColor Yellow
Write-Host "  测试本机 IPv6 直连 443..."
if ($publicV6) {
    $testUrl = "https://[$publicV6]"
    Write-Host "  URL: $testUrl"
    try {
        $resp = Invoke-WebRequest -Uri $testUrl -TimeoutSec 5 -UseBasicParsing -SkipCertificateCheck
        Write-Host "  ✓ 本机直连 443 成功! 状态码: $($resp.StatusCode)" -ForegroundColor Green
    } catch {
        Write-Host "  ✗ 本机直连 443 失败: $($_.Exception.Message)" -ForegroundColor Red
    }
}

Write-Host "`n  测试通过域名访问 443..."
try {
    $resp = Invoke-WebRequest -Uri "https://your-domain.com" -TimeoutSec 5 -UseBasicParsing -SkipCertificateCheck
    Write-Host "  ✓ 域名访问 443 成功! 状态码: $($resp.StatusCode)" -ForegroundColor Green
} catch {
    Write-Host "  ✗ 域名访问 443 失败: $($_.Exception.Message)" -ForegroundColor Red
}

# ---------- 结论 ----------
Write-Host "`n============================================================" -ForegroundColor Cyan
Write-Host " 诊断结论" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "请把以上所有输出贴给我,我根据这些信息定位问题。" -ForegroundColor Yellow
Write-Host ""
Read-Host "按回车退出"
