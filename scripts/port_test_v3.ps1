# P2Node 端口可达性最终测试 v3
# 同时启动 PHP 在 80/443/8888/8443/9999,用 PHP 直连(不经过 Caddy)
# 通过 IPv6 直接访问,排除 Caddy / TLS / DNS 因素
#
# 用法: 管理员 PowerShell 运行
# powershell -ExecutionPolicy Bypass -File e:\Projects\php\scripts\port_test_v3.ps1

#Requires -RunAsAdministrator

$projectRoot = "E:\Projects\php"
Set-Location $projectRoot

Write-Host "============================================================" -ForegroundColor Cyan
Write-Host " 端口可达性最终测试 v3" -ForegroundColor Cyan
Write-Host " PHP 直连,排除 Caddy/TLS 因素" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan

# 1. 停掉所有现有服务
Write-Host "`n[1] 停止所有现有服务..." -ForegroundColor Yellow
taskkill /F /IM caddy.exe 2>$null
taskkill /F /IM node.exe 2>$null
Get-NetTCPConnection -LocalPort 8888 -State Listen -ErrorAction SilentlyContinue |
    Select-Object -ExpandProperty OwningProcess -Unique |
    ForEach-Object { Stop-Process -Id $_ -Force -ErrorAction SilentlyContinue }
Start-Sleep -Seconds 2

# 2. 防火墙全开(临时)
Write-Host "`n[2] 临时关闭所有防火墙 profile..." -ForegroundColor Yellow
netsh advfirewall set privateprofile firewallpolicy allowinbound,allowoutbound | Out-Null
netsh advfirewall set publicprofile firewallpolicy allowinbound,allowoutbound | Out-Null
netsh advfirewall set domainprofile firewallpolicy allowinbound,allowoutbound | Out-Null
Write-Host "防火墙已全开" -ForegroundColor Green

# 3. 启动 PHP 在 5 个端口
Write-Host "`n[3] 启动 PHP 实例..." -ForegroundColor Yellow
$testPorts = @(80, 443, 8888, 8443, 9999)
$phps = @()
foreach ($p in $testPorts) {
    $proc = Start-Process -FilePath "php.exe" `
        -ArgumentList "start.php","$p","0.0.0.0" `
        -WorkingDirectory $projectRoot `
        -PassThru -WindowStyle Minimized
    $phps += [PSCustomObject]@{Port=$p; PID=$proc.Id}
}
Start-Sleep -Seconds 4

# 4. 验证监听
Write-Host "`n[4] 端口监听状态:" -ForegroundColor Yellow
foreach ($p in $testPorts) {
    $conn = Get-NetTCPConnection -LocalPort $p -State Listen -ErrorAction SilentlyContinue
    if ($conn) {
        Write-Host "  :$p  LISTEN  地址: $($conn[0].LocalAddress)" -ForegroundColor Green
    } else {
        Write-Host "  :$p  未监听!" -ForegroundColor Red
    }
}

# 5. 本机自测
Write-Host "`n[5] 本机自测:" -ForegroundColor Yellow
foreach ($p in $testPorts) {
    try {
        $resp = Invoke-WebRequest -Uri "http://localhost:$p/" -TimeoutSec 3 -UseBasicParsing
        Write-Host "  http://localhost:$p/ -> $($resp.StatusCode) ✓" -ForegroundColor Green
    } catch {
        Write-Host "  http://localhost:$p/ -> 失败 ✗" -ForegroundColor Red
    }
}

# 6. 手机测试
$myV6 = (Get-NetIPAddress -AddressFamily IPv6 -Type Unicast |
    Where-Object { $_.PrefixOrigin -eq "RouterAdvertisement" }).IPAddress

Write-Host "`n============================================================" -ForegroundColor Yellow
Write-Host " 现在请用手机 4G 流量依次访问以下地址:" -ForegroundColor Yellow
Write-Host "============================================================" -ForegroundColor Yellow
Write-Host "  测试 1: http://your-domain.com          (端口 80)" -ForegroundColor White
Write-Host "  测试 2: http://your-domain.com: