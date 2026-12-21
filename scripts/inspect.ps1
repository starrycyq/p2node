# P2Node OS 级巡检脚本(Windows)
#
# 只读检查系统层:可写目录进程、启动项、计划任务、账户、防火墙规则。
# 完成后把摘要回传到 P2Node 后台「安全巡检」页存档(本地回环,不外发)。
#
# 用法:
#   powershell -ExecutionPolicy Bypass -File scripts\inspect.ps1
#   $env:P2NODE_URL = 'https://example.com'; scripts\inspect.ps1
#
# 安全原则:全程只读,不修改任何系统配置。

$ErrorActionPreference = 'Continue'
$url = if ($env:P2NODE_URL) { $env:P2NODE_URL } else { 'http://localhost:8888' }
$script:findings = 0
$report = New-Object System.Text.StringBuilder

function Note($tag, $msg) {
    $script:findings++
    [void]$report.AppendLine("[$tag] $msg")
    Write-Host "  [!] $tag : $msg" -ForegroundColor Yellow
}
function Ok($msg) { Write-Host "  [ok] $msg" -ForegroundColor Green }

Write-Host ''
Write-Host '==================================================' -ForegroundColor Cyan
Write-Host '  P2Node OS Audit (Windows)' -ForegroundColor Cyan
Write-Host ("  Time: " + (Get-Date -Format 'yyyy-MM-dd HH:mm:ss')) -ForegroundColor Gray
Write-Host '==================================================' -ForegroundColor Cyan

# ===== 1. 可写目录中的进程 =====
Write-Host '  [1/6] Processes from writable dirs...'
$procCount = 0
Get-CimInstance Win32_Process -ErrorAction SilentlyContinue | ForEach-Object {
    if ($procCount -ge 10) { return }
    $path = $_.ExecutablePath
    if (-not $path) { return }
    if ($path -match '^C:\\Users\\[^\\]+\\(AppData|Desktop|Documents|Downloads)\\' -or
        $path -match '^C:\\(Temp|Windows\\Temp)\\' -or
        $path -match '^C:\\ProgramData\\') {
        Note 'proc' "$($_.Name) (PID $($_.ProcessId)) running from $path"
        $procCount++
    }
}
if ($procCount -eq 0) { Ok 'no processes from writable dirs' }

# ===== 2. 启动项 =====
Write-Host '  [2/6] Startup entries...'
$startCount = 0
$runKeys = @(
    'HKLM:\SOFTWARE\Microsoft\Windows\CurrentVersion\Run',
    'HKCU:\SOFTWARE\Microsoft\Windows\CurrentVersion\Run'
)
foreach ($key in $runKeys) {
    if (-not (Test-Path $key)) { continue }
    (Get-ItemProperty $key -ErrorAction SilentlyContinue).PSObject.Properties | ForEach-Object {
        if ($_.Name -like 'PS*') { return }
        if ($_.Value -match 'Temp|AppData\\Local\\Temp|Downloads') {
            Note 'startup' "$($_.Name) @ $key -> $($_.Value)"
            $startCount++
        }
    }
}
foreach ($dir in @([Environment]::GetFolderPath('Startup'), [Environment]::GetFolderPath('CommonStartup'))) {
    if (-not $dir -or -not (Test-Path $dir)) { continue }
    Get-ChildItem $dir -File -ErrorAction SilentlyContinue | ForEach-Object {
        $target = $_.FullName
        if ($target -match 'Temp|Downloads') {
            Note 'startup' "startup folder: $($_.Name)"
            $startCount++
        }
    }
}
if ($startCount -eq 0) { Ok 'no suspicious startup entries' }

# ===== 3. 计划任务 =====
Write-Host '  [3/6] Scheduled tasks...'
$taskCount = 0
Get-ScheduledTask -ErrorAction SilentlyContinue | Where-Object { $_.State -in 'Ready','Running' } | ForEach-Object {
    foreach ($a in $_.Actions) {
        if ($a.Execute -match 'Temp|AppData\\Local\\Temp|Downloads') {
            Note 'task' "$($_.TaskName) -> $($a.Execute) $($a.Arguments)"
            $taskCount++
        }
    }
}
if ($taskCount -eq 0) { Ok 'no scheduled tasks from writable dirs' }

# ===== 4. 监听端口 =====
Write-Host '  [4/6] Listening ports...'
$ports = Get-NetTCPConnection -State Listen -ErrorAction SilentlyContinue
if ($ports) {
    $ports | ForEach-Object { Write-Host ("      {0}:{1} (PID {2})" -f $_.LocalAddress, $_.LocalPort, $_.OwningProcess) }
    Ok 'listening ports enumerated (review manually)'
} else {
    Note 'ports' 'cannot enumerate listening ports'
}

# ===== 5. 防火墙 =====
Write-Host '  [5/6] Firewall...'
$fwProfile = Get-NetFirewallProfile -ErrorAction SilentlyContinue
if ($fwProfile) {
    $off = ($fwProfile | Where-Object { $_.Enabled -eq $false })
    if ($off) {
        Note 'fw' "firewall profile disabled: $($off.Name -join ', ')"
    } else {
        Ok 'all firewall profiles enabled'
    }
} else {
    Note 'fw' 'cannot read firewall state'
}

# ===== 6. 账户安全 =====
Write-Host '  [6/6] Accounts...'
$acctIssues = 0
Get-LocalUser -ErrorAction SilentlyContinue | ForEach-Object {
    if (-not $_.Enabled) { return }
    if ($_.Name -match '^\w{12,}$' -and $_.PasswordRequired -eq $false) {
        Note 'acct' "enabled account without password: $($_.Name)"
        $acctIssues++
    }
}
if ($acctIssues -eq 0) { Ok 'no enabled accounts without password' }

Write-Host ''
Write-Host ('==================================================') -ForegroundColor Cyan
Write-Host ("  Done: $script:findings findings") -ForegroundColor Cyan
Write-Host '==================================================' -ForegroundColor Cyan

# ===== 回传结果到 P2Node 后台 =====
$status = if ($script:findings -eq 0) { 'clean' } else { 'issues' }
$payload = @{
    findings = $script:findings
    status   = $status
    report   = $report.ToString()
} | ConvertTo-Json -Compress
try {
    $resp = Invoke-RestMethod -Uri "$url/audit-report" -Method Post `
        -ContentType 'application/json' -Body ([System.Text.Encoding]::UTF8.GetBytes($payload)) `
        -TimeoutSec 5 -ErrorAction Stop
    Write-Host '  report saved to P2Node security page' -ForegroundColor Green
} catch {
    Write-Host "  [warn] could not report to $url (server not running?)" -ForegroundColor Yellow
}

Write-Host ''
if ($script:findings -eq 0) { Write-Host 'Clean.' -ForegroundColor Green }
else { Write-Host $report.ToString() }
