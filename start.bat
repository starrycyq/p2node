@echo off
setlocal enabledelayedexpansion
chcp 65001 >nul
cd /d "%~dp0"
title P2Node

REM ===== Find PHP =====
set "PHP_BIN=php.exe"
where php.exe >nul 2>nul || set "PHP_BIN=php"

REM ===== Find Node =====
set "NODE_BIN=node.exe"
where node.exe >nul 2>nul || set "NODE_BIN=node"

REM ===== Find Caddy =====
set "CADDY_BIN="
if exist "%~dp0bin\caddy.exe" set "CADDY_BIN=%~dp0bin\caddy.exe"
if exist "%~dp0caddy.exe" set "CADDY_BIN=%~dp0caddy.exe"

REM ===== Find cloudflared =====
set "CF_BIN="
if exist "%~dp0cloudflared.exe" set "CF_BIN=%~dp0cloudflared.exe"
if exist "%~dp0bin\cloudflared.exe" set "CF_BIN=%~dp0bin\cloudflared.exe"

REM ===== Ports =====
set "PORT=%~1"
if "%PORT%"=="" set "PORT=8888"
set "SIGNAL_PORT=8090"
set "P2NODE_HTTPS_PORT=8443"

REM ===== Detect mode =====
set "MODE=HTTP"
set "CF_TUNNEL=0"
if exist "%~dp0data\ddns_config.json" (
    if defined CF_BIN (
        findstr /R /C:"cf_tunnel.*true" "%~dp0data\ddns_config.json" >nul 2>nul && set "CF_TUNNEL=1"
    )
)
if "!CF_TUNNEL!"=="1" (
    set "MODE=CF_TUNNEL"
) else if defined CADDY_BIN if exist "%~dp0data\ddns_config.json" (
    set "MODE=HTTPS"
)

echo ================================================================
echo  P2Node Personal Server
echo ================================================================
if "!MODE!"=="CF_TUNNEL" (
    echo  Mode:    CF Tunnel ^(cloudflared + Caddy + PHP + Node.js^)
    echo  Caddy:   !CADDY_BIN!
    echo  Tunnel:  !CF_BIN!
    echo  URL:     https://your-domain.com
) else if "!MODE!"=="HTTPS" (
    echo  Mode:    HTTPS ^(Caddy + PHP + Node.js^)
    echo  Caddy:   !CADDY_BIN!
    echo  URL:     https://your-domain.com
) else (
    echo  Mode:    HTTP ^(PHP + Node.js^)
    echo  To enable HTTPS: put caddy.exe in bin\ and configure data\ddns_config.json
    echo  To enable CF Tunnel: put cloudflared.exe and set cf_tunnel:true in ddns_config.json
)
echo  PHP:     !PHP_BIN!  ^(:!PORT!^)
echo  Node:    !NODE_BIN!  ^(:!SIGNAL_PORT!^)
echo ================================================================
echo.

REM ===== HTTPS requires admin, CF_TUNNEL does not =====
if "!MODE!"=="HTTPS" (
    NET SESSION >nul 2>&1
    if errorlevel 1 (
        echo [ERROR] HTTPS mode requires Administrator. Right-click start.bat -^> Run as administrator.
        pause
        exit /b 1
    )
)

REM ===== Generate Caddyfile =====
if "!MODE!"=="CF_TUNNEL" (
    echo [1/4] Generating Caddyfile ^(CF Tunnel mode^)...
    "!PHP_BIN!" scripts\generate_caddyfile.php
    echo.
    goto :start_node
)
if "!MODE!"=="HTTPS" (
    echo [1/4] Generating Caddyfile...
    "!PHP_BIN!" scripts\generate_caddyfile.php
    if not exist "%~dp0Caddyfile" (
        echo [ERROR] Caddyfile generation failed.
        pause
        exit /b 1
    )
    echo [1.5/4] Updating DDNS...
    "!PHP_BIN!" scripts\ddns_aliyun.php
    echo.
    goto :start_node
)

:start_node
REM ===== Start Node.js signal server =====
echo [2/4] Starting Node.js signal server...
start "P2Node Signal" /min "!NODE_BIN!" server\signal-server.js
timeout /t 1 /nobreak >nul

REM ===== Branch by mode =====
if "!MODE!"=="CF_TUNNEL" goto :start_cf
if "!MODE!"=="HTTPS" goto :start_https
goto :start_http

REM ============================================
REM CF Tunnel Mode
REM ============================================
:start_cf
echo [3/4] Starting PHP + Caddy ^(HTTP^)...

taskkill /FI "WindowTitle eq P2Node Tunnel*" /F >nul 2>nul
taskkill /FI "WindowTitle eq P2Node Caddy*" /F >nul 2>nul
taskkill /FI "WindowTitle eq P2Node PHP*" /F >nul 2>nul

start "P2Node PHP" /min "!PHP_BIN!" start.php !PORT! 127.0.0.1
timeout /t 1 /nobreak >nul
start "P2Node Caddy" /min "!CADDY_BIN!" run --config "%~dp0Caddyfile"
timeout /t 2 /nobreak >nul

echo [4/4] Starting Cloudflare Tunnel...
for /f "tokens=2 delims==" %%i in ('findstr /B "CF_TUNNEL_TOKEN" "%~dp0.dev.vars" 2^>nul') do set "CF_TOKEN=%%i"
if not defined CF_TOKEN (
    echo [ERROR] CF_TUNNEL_TOKEN not found in .dev.vars
    echo Please add: CF_TUNNEL_TOKEN=your-token-here
    pause
    exit /b 1
)
start "P2Node Tunnel" /min "!CF_BIN!" tunnel run --token "!CF_TOKEN!"
timeout /t 3 /nobreak >nul

echo.
echo  All services started.
echo  URL: https://your-domain.com
echo  Close this window to stop all services.
echo.

timeout /t 99999 /nobreak >nul

taskkill /FI "WindowTitle eq P2Node Tunnel*" /F >nul 2>nul
taskkill /FI "WindowTitle eq P2Node Caddy*" /F >nul 2>nul
taskkill /FI "WindowTitle eq P2Node Signal*" /F >nul 2>nul
taskkill /FI "WindowTitle eq P2Node PHP*" /F >nul 2>nul
goto :end

REM ============================================
REM HTTPS Mode
REM ============================================
:start_https
echo [3/4] Starting PHP + Caddy ^(HTTPS^)...
start "P2Node PHP" /min "!PHP_BIN!" start.php !PORT! 127.0.0.1
timeout /t 1 /nobreak >nul
echo.
echo  Caddy starting. First run takes 10-30s for certificate.
echo  Press Ctrl+C to stop all services.
echo.
"!CADDY_BIN!" run --config "%~dp0Caddyfile"
taskkill /FI "WindowTitle eq P2Node Signal*" /F >nul 2>nul
taskkill /FI "WindowTitle eq P2Node PHP*" /F >nul 2>nul
goto :end

REM ============================================
REM HTTP Mode
REM ============================================
:start_http
echo [3/4] Starting PHP servers...
start "P2Node PHP IPv6" /min "!PHP_BIN!" start.php !PORT! [::]
timeout /t 1 /nobreak >nul
echo.
echo  Press Ctrl+C to stop all services.
echo.
"!PHP_BIN!" start.php !PORT! 0.0.0.0
taskkill /FI "WindowTitle eq P2Node Signal*" /F >nul 2>nul
taskkill /FI "WindowTitle eq P2Node PHP IPv6*" /F >nul 2>nul

:end
echo.
echo Server stopped.
pause
