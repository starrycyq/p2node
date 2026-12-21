# P2Node 端口可达性对比测试
# 用 PHP 直连(不经过 Caddy),排除 Caddy 因素
# 测试不同端口是否被运营商拦截
#
# 用法: 管理员 PowerShell 运行
# powershell -ExecutionPolicy Bypass -File e:\Projects\php\scripts\port_test.ps1

#Requires -RunAsAdministrator

Write-Host "============================================================" -ForegroundColor Cyan
Write-Host " 端口可达性对比测试" -ForegroundColor Cyan
Write-Host " 用 PHP 直连,排除 Caddy 因素" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan

# 1. 先停掉所有现有服务
Write-Host "`n[1] 停止所有现有服务..." -ForegroundColor Yellow
taskkill /F /IM caddy.exe 2>$null
taskkill /F /IM node.exe 2>$null
$phpProcs = Get-NetTCPConnection -LocalPort 8888 -State Listen -ErrorAction SilentlyContinue | Select-Object -ExpandProperty OwningProcess -Unique
foreach ($p in $phpProcs) { Stop-Process -Id $p -Force -ErrorAction SilentlyContinue }
Start-Sleep -Seconds 2
Write-Host "已停止" -ForegroundColor Green

# 2. 防火墙放行所有测试端口
Write-Host "`n[2] 配置防火墙..." -ForegroundColor Yellow
$testPorts = @(80, 443, 8888, 8443, 9999)
foreach ($p in $testPorts) {
    Get-NetFirewallRule -DisplayName "PortTest_$p" -ErrorAction SilentlyContinue | Remove-NetFirewallRule -ErrorAction SilentlyContinue
    New-NetFirewallRule -DisplayName "PortTest_$p" -Direction Inbound -Action Allow -Protocol TCP -LocalPort $p -Profile Any | Out-Null
}
Write-Host "已放行端口: $($testPorts -join ', ')" -ForegroundColor Green

# 3. 为每个端口启动一个 PHP 实例(都监听 0.0.0.0)
Write-Host "`n[3] 启动 PHP 实例(每个端口一个,监听 0.0.0.0)..." -ForegroundColor Yellow
$phps = @()
foreach ($p in $testPorts) {
    $proc = Start-Process -FilePath "php.exe" `
        -ArgumentList "start.php","$p","0.0.0.0" `
        -PassThru -WindowStyle Minimized -ErrorAction SilentlyContinue
    if ($proc) {
        $phps += [PSCustomObject]@{Port=$p; PID=$proc.Id}
        Write-Host "  端口 $p -> PID $($proc.Id)" -ForegroundColor Green
    }
}
Start-Sleep -Seconds 3

# 4. 验证所有端口都在监听
Write-Host "`n[4] 验证端口监听状态..." -ForegroundColor Yellow
foreach ($p in $testPorts) {
    $conn = Get-NetTCPConnection -LocalPort $p -State Listen -ErrorAction SilentlyContinue
    if ($conn) {
        $addr = $conn[0].LocalAddress
        Write-Host "  :$p  LISTEN  地址: $addr" -ForegroundColor Green
    } else {
        Write-Host "  :$p  未监听!" -ForegroundColor Red
    }
}

# 5. 本机自测
Write-Host "`n[5] 本机自测(确认 PHP 能响应)..." -ForegroundColor Yellow
foreach ($p in $testPorts) {
    try {
        $resp = Invoke-WebRequest -Uri "http://localhost:$p/" -TimeoutSec 3 -UseBasicParsing
        Write-Host "  http://localhost:$p/ -> $($resp.StatusCode)" -ForegroundColor Green
    } catch {
        Write-Host "  http://localhost:$p/ -> 失败: $($_.Exception.Message)" -ForegroundColor Red
    }
}

# 6. 手机测试阶段
Write-Host "`n============================================================" -ForegroundColor Yellow
Write-Host " 现在请用手机 4G 流量依次访问以下地址:" -ForegroundColor Yellow
Write-Host "============================================================" -ForegroundColor Yellow
Write-Host "  测试 1: http://your-domain.com          (端口 80)" -ForegroundColor White
Write-Host "  测试 2: http://your-domain.com:443      (端口 443,HTTP 不是 HTTPS)" -ForegroundColor White
Write-Host "  测试 3: http://your-domain.com:8888     (端口 8888,之前能用)" -ForegroundColor White
Write-Host "  测试 4: http://your-domain.com:8443     (端口 8443)" -ForegroundColor White
Write-Host "  测试 5: http://your-domain.com:9999     (端口 9999)" -ForegroundColor White
Write-Host ""
Write-Host " 每个地址都试一下,记录哪些能打开网页,哪些打不开" -ForegroundColor Yellow
Write-Host " 我会监控所有端口 60 秒" -ForegroundColor Yellow
Write-Host "============================================================" -ForegroundColor Yellow
Write-Host ""

$endTime = (Get-Date).AddSeconds(60)
$seen = @{}
$results = @{}

while ((Get-Date) -lt $endTime) {
    foreach ($p in $testPorts) {
        $conns = Get-NetTCPConnection -LocalPort $p -ErrorAction SilentlyContinue |
            Where-Object { $_.State -in @("ESTABLISHED", "SYN_RECEIVED") -and $_.RemoteAddress -notmatch "^127\.|^::1|^fe80|^192\.168" }
        foreach ($c in $conns) {
            $key = "$($c.LocalPort)|$($c.RemoteAddress)|$($c.RemotePort)"
            if (-not $seen.ContainsKey($key)) {
                $seen[$key] = $true
                $color = if ($c.State -eq "ESTABLISHED") { "Green" } else { "Yellow" }
                Write-Host "  端口 $($c.LocalPort): $($c.RemoteAddress):$($c.RemotePort) -> $($c.State)" -ForegroundColor $color
                $results[$p] = $c.State
            }
        }
    }
    Start-Sleep -Milliseconds 500
}

# 7. 清理
Write-Host "`n[7] 清理测试进程..." -ForegroundColor Yellow
foreach ($php in $phps) {
    Stop-Process -Id $php.PID -Force -ErrorAction SilentlyContinue
}
foreach ($p in $testPorts) {
    Get-NetFirewallRule -DisplayName "PortTest_$p" -ErrorAction SilentlyContinue | Remove-NetFirewallRule -ErrorAction SilentlyContinue
}
Write-Host "已清理" -ForegroundColor Green

# 8. 结论
Write-Host "`n============================================================" -ForegroundColor Cyan
Write-Host " 测试结论" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "看上面的监控结果,根据 ESTABLISHED/SYN_RECEIVED 判断:" -ForegroundColor Yellow
Write-Host ""
Write-Host "如果 8888 是 ESTABLISHED 但 80/443 是 SYN_RECEIVED:"
Write-Host "  → 运营商专门拦截 80/443 端口(常见政策)"
Write-Host "  → 解决:用 8443 等高端口,Caddy HTTPS 监听 8443"
Write-Host ""
Write-Host "如果所有端口都是 ESTABLISHED:"
Write-Host "  → 网络没问题,问题在 Caddy 配置"
Write-Host "  → 需要检查 Caddy 的 TLS 握手"
Write-Host ""
Write-Host "如果所有端口都是 SYN_RECEIVED:"
Write-Host "  → 运营商全面拦截 IPv6 入站"
Write-Host "  → 需要换方案"
Write-Host ""
Read-Host "按回车退出"
