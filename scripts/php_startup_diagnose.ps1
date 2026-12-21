# P2Node PHP 启动诊断
# 前台启动 PHP,直接看错误输出
# 用法: 管理员 PowerShell 运行

#Requires -RunAsAdministrator

Write-Host "============================================================" -ForegroundColor Cyan
Write-Host " PHP 启动诊断" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan

# 1. 先确认 php.exe 能找到
Write-Host "`n[1] 检查 php.exe..." -ForegroundColor Yellow
$phpCmd = Get-Command php.exe -ErrorAction SilentlyContinue
if ($phpCmd) {
    Write-Host "  PHP 路径: $($phpCmd.Source)" -ForegroundColor Green
    & php.exe -v
} else {
    Write-Host "  php.exe 不在 PATH!" -ForegroundColor Red
    exit 1
}

# 2. 检查 Windows 端口排除范围
Write-Host "`n[2] 检查 Windows TCP 端口排除范围..." -ForegroundColor Yellow
Write-Host "  (Hyper-V/WSL/Docker 会保留一些端口,不能绑定)"
$excluded = netsh int ipv4 show excludedportrange protocol=tcp
$excludedV6 = netsh int ipv6 show excludedportrange protocol=tcp
Write-Host "  IPv4 排除范围:"
$excluded | ForEach-Object { Write-Host "    $_" }
Write-Host "  IPv6 排除范围:"
$excludedV6 | ForEach-Object { Write-Host "    $_" }

# 3. 检查 8888 端口是否真的空闲
Write-Host "`n[3] 检查端口占用..." -ForegroundColor Yellow
$ports = @(80, 443, 8888, 8090, 8443, 9999)
foreach ($p in $ports) {
    $conn = Get-NetTCPConnection -LocalPort $p -ErrorAction SilentlyContinue
    if ($conn) {
        Write-Host "  :$p 被占用:" -ForegroundColor Red
        $conn | Format-Table -AutoSize
    } else {
        Write-Host "  :$p 空闲" -ForegroundColor Green
    }
}

# 4. 前台启动 PHP 8888,直接看输出
Write-Host "`n[4] 前台启动 PHP 8888 (直接看输出,10 秒后自动停止)..." -ForegroundColor Yellow
Write-Host "  如果 PHP 启动失败,错误会直接显示在下面:" -ForegroundColor Yellow
Write-Host "  ------ PHP 输出开始 ------" -ForegroundColor Cyan

$proc = Start-Process -FilePath "php.exe" `
    -ArgumentList "start.php","8888","0.0.0.0" `
    -PassThru -NoNewWindow -RedirectStandardOutput "E:\Projects\php\php_stdout.log" `
    -RedirectStandardError "E:\Projects\php\php_stderr.log"

Start-Sleep -Seconds 5

# 检查进程是否还活着
if ($proc.HasExited) {
    Write-Host "  PHP 进程已退出! 退出码: $($proc.ExitCode)" -ForegroundColor Red
} else {
    Write-Host "  PHP 进程还在运行 (PID $($proc.Id))" -ForegroundColor Green
    Stop-Process -Id $proc.Id -Force
}

Write-Host "  ------ PHP 输出结束 ------" -ForegroundColor Cyan

# 读取日志
Write-Host "`n[5] PHP stdout:" -ForegroundColor Yellow
if (Test-Path "E:\Projects\php\php_stdout.log") {
    Get-Content "E:\Projects\php\php_stdout.log" | ForEach-Object { Write-Host "  $_" }
} else {
    Write-Host "  无 stdout 日志"
}

Write-Host "`n[6] PHP stderr:" -ForegroundColor Yellow
if (Test-Path "E:\Projects\php\php_stderr.log") {
    Get-Content "E:\Projects\php\php_stderr.log" | ForEach-Object { Write-Host "  $_" -ForegroundColor Red }
} else {
    Write-Host "  无 stderr 日志"
}

# 清理
Remove-Item "E:\Projects\php\php_stdout.log" -ErrorAction SilentlyContinue
Remove-Item "E:\Projects\php\php_stderr.log" -ErrorAction SilentlyContinue

Write-Host "`n============================================================" -ForegroundColor Cyan
Write-Host " 请把以上输出全部贴给我" -ForegroundColor Yellow
Write-Host "============================================================" -ForegroundColor Cyan
Read-Host "按回车退出"
