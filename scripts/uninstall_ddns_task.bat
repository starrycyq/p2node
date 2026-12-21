@echo off
echo 正在删除 DDNS 定时任务...
schtasks /delete /tn "P2Node DDNS" /f >nul 2>&1
if %errorlevel% equ 0 (
    echo [成功] 定时任务已删除。
) else (
    echo [提示] 任务不存在或删除失败。
)
echo.
pause
