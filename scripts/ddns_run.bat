@echo off
REM P2Node DDNS 手动运行脚本
REM 用法: 双击运行，或命令行执行 scripts\ddns_run.bat
REM 日志输出到 data\ddns.log

cd /d "%~dp0\.."
php scripts\ddns_aliyun.php >> data\ddns.log 2>&1
