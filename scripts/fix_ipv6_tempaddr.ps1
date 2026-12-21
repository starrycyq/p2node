#Requires -RunAsAdministrator
# ============================================================================
# 修复 IPv6 路由不对称问题
# 关闭 Windows 临时 IPv6 地址,让出站流量使用固定地址
#
# 问题现象:
#   - 域名 your-domain.com 解析到固定地址 6152:e5cf:942b:79b5
#   - 但 Windows 出站用临时地址 a0ee:c701:9670:6b96
#   - 外部客户端 SYN 进来,SYN+ACK 从另一个地址出去,路由不对称
#   - 表现:手机 4G 访问 https://your-domain.com 卡在 SYN_RECEIVED
#
# 修复后:
#   - 所有 IPv6 出站流量从固定地址 6152:e5cf:942b:79b5 出去
#   - 路由对称,外部访问正常
# ============================================================================

Write-Host "=== 修复 IPv6 临时地址问题 ===" -ForegroundColor Cyan
Write-Host ""

# 1. 禁用临时 IPv6 地址(netsh 即时生效)
Write-Host "[1/4] 禁用临时 IPv6 地址..." -ForegroundColor Yellow
netsh interface ipv6 set privacy state=disabled store=active
netsh interface ipv6 set privacy state=disabled store=persistent
Write-Host "Done." -ForegroundColor Green

# 2. 设置注册表项(持久化,重启后仍生效)
Write-Host "[2/4] 设置注册表 DisabledComponents = 0x20..." -ForegroundColor Yellow
$regPath = "HKLM:\SYSTEM\CurrentControlSet\Services\Tcpip6\Parameters"
$current = (Get-ItemProperty -Path $regPath -Name DisabledComponents -ErrorAction SilentlyContinue).DisabledComponents
Write-Host "当前值: $current"
Set-ItemProperty -Path $regPath -Name DisabledComponents -Value 32 -Type DWord
$new = (Get-ItemProperty -Path $regPath -Name DisabledComponents).DisabledComponents
Write-Host "新值: $new (0x$("{0:X}" -f $new))" -ForegroundColor Green

# 3. 验证设置
Write-Host "[3/4] 验证设置..." -ForegroundColor Yellow
netsh interface ipv6 show privacy | Select-Object -First 5

# 4. 重启 WLAN 适配器让设置生效
Write-Host "[4/4] 重启 WLAN 适配器(让设置立即生效)..." -ForegroundColor Yellow
try {
    Restart-NetAdapter -Name "WLAN" -Confirm:$false -ErrorAction Stop
    Write-Host "WLAN 已重启" -ForegroundColor Green
} catch {
    Write-Host "WLAN 重启失败: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host "请手动重启网络适配器或重启电脑" -ForegroundColor Yellow
}

# 等待网络恢复
Write-Host ""
Write-Host "等待网络恢复..." -ForegroundColor Cyan
Start-Sleep -Seconds 8

# 验证 IPv6 地址
Write-Host ""
Write-Host "=== 验证 IPv6 地址(应该不再有 Temporary) ===" -ForegroundColor Cyan
Get-NetIPAddress -AddressFamily IPv6 |
    Where-Object { $_.IPAddress -notmatch "^fe80|^::1|^fd7a" } |
    Select-Object IPAddress, PrefixOrigin, SuffixOrigin, InterfaceAlias |
    Format-Table -AutoSize

Write-Host "=== 完成 ===" -ForegroundColor Green
Write-Host ""
Write-Host "现在所有 IPv6 出站流量都从固定地址出去,路由对称。"
Write-Host "手机用 4G 流量访问 https://your-domain.com 应该能正常打开了。"
Write-Host ""
Write-Host "如果仍不通,重启电脑后再试。"
Read-Host "按回车退出"
