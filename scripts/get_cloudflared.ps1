# 下载 cloudflared 到 bin/(Windows)
#
# 用法:powershell -ExecutionPolicy Bypass -File scripts\get_cloudflared.ps1
# 已存在则跳过。下载失败时手动:https://github.com/cloudflare/cloudflared/releases/latest

$ErrorActionPreference = 'Stop'
$dest = Join-Path $PSScriptRoot '..\bin\cloudflared.exe'
if (Test-Path $dest) {
    Write-Host "cloudflared.exe 已存在: $dest" -ForegroundColor Green
    & $dest --version
    exit 0
}

$url = 'https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-windows-amd64.exe'
Write-Host "下载 cloudflared ..." -ForegroundColor Cyan
try {
    Invoke-WebRequest -Uri $url -OutFile $dest -UseBasicParsing
} catch {
    Write-Host "[错误] 下载失败: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host "手动下载: https://github.com/cloudflare/cloudflared/releases/latest"
    Write-Host "选择 cloudflared-windows-amd64.exe,放到 bin\cloudflared.exe"
    exit 1
}
Write-Host "完成: $dest" -ForegroundColor Green
& $dest --version
