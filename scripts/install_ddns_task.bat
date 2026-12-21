@echo off
REM P2Node DDNS 定时任务安装脚本
REM 用法: 双击运行（不需要管理员权限）
REM 创建 Windows 计划任务，每 5 分钟执行一次 DDNS 更新

setlocal
cd /d "%~dp0\.."
set "PROJECT_ROOT=%CD%"

echo ========================================
echo   P2Node DDNS 定时任务安装
echo ========================================
echo.
echo   项目根目录: %PROJECT_ROOT%
echo.

REM 创建计划任务，使用项目根目录的绝对路径
schtasks /create /tn "P2Node DDNS" /tr "php \"%PROJECT_ROOT%\scripts\ddns_aliyun.php\" >> \"%PROJECT_ROOT%\data\ddns.log\" 2>&1" /sc minute /mo 5 /f >nul 2>&1

if %errorlevel% equ 0 (
    echo [成功] 定时任务已创建！
    echo.
    echo   任务名: P2Node DDNS
    echo   频率: 每 5 分钟
    echo   脚本: scripts\ddns_aliyun.php
    echo   日志: data\ddns.log
    echo.
    echo 现在手动执行一次测试...
    echo.
    php "%PROJECT_ROOT%\scripts\ddns_aliyun.php"
) else (
    echo [失败] 创建任务失败，请检查:
    echo   1. 是否有 schtasks 权限
    echo   2. PHP 是否在 PATH 中
    echo.
    echo 也可以改用: 控制面板 -^> 管理工具 -^> 任务计划程序 手动创建
)

echo.
pause
