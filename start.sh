#!/usr/bin/env bash
# P2Node 启动脚本 (Linux/Mac)
cd "$(dirname "$0")"
PORT="${1:-8888}"
SIGNAL_PORT="${SIGNAL_PORT:-8090}"
PIDS=()

# Detect Caddy for HTTPS support
CADDY_BIN=""
if [ -x "./bin/caddy" ]; then
    CADDY_BIN="./bin/caddy"
elif command -v caddy >/dev/null 2>&1; then
    CADDY_BIN="caddy"
fi

HTTPS_MODE=0
if [ -n "$CADDY_BIN" ] && [ -f "./data/ddns_config.json" ]; then
    HTTPS_MODE=1
fi

echo "================================================================"
echo " P2Node Personal Server"
echo "================================================================"
echo " PHP:            php"
echo " Node.js:        node"
if [ -n "$CADDY_BIN" ]; then
    echo " Caddy:          $CADDY_BIN"
    echo " HTTPS:          ENABLED (Let's Encrypt auto-cert)"
    echo " Public URL:     https://your-domain"
else
    echo " Caddy:          NOT FOUND (HTTP only)"
    echo " HTTPS:          DISABLED"
    echo " To enable HTTPS: download caddy to bin/caddy"
fi
echo " HTTP Port:      $PORT  (internal PHP)"
echo " WebSocket Port: $SIGNAL_PORT  (call signaling, internal)"
echo "================================================================"
if [ -n "$CADDY_BIN" ]; then
    echo " Three services: Caddy(443) + PHP($PORT) + Node($SIGNAL_PORT)"
else
    echo " Two services: PHP($PORT) + Node($SIGNAL_PORT)"
fi
echo " Closing this script stops all services."
echo "================================================================"
echo ""

# Generate Caddyfile if HTTPS mode
if [ "$HTTPS_MODE" = "1" ]; then
    echo "[1/4] Generating Caddyfile..."
    php scripts/generate_caddyfile.php
    echo ""
fi

# Start Node.js signal server in background
echo "[2/4] Starting Node.js signal server..."
if command -v node >/dev/null 2>&1; then
    node server/signal-server.js &
    PIDS+=($!)
    echo "Signal server started (PID ${PIDS[-1]}, port $SIGNAL_PORT)"
else
    echo "Warning: node not found, signal server not started" >&2
fi

if [ "$HTTPS_MODE" = "1" ]; then
    # HTTPS mode: PHP only needs to serve localhost (Caddy proxies to it)
    echo "[3/4] Starting PHP server (localhost only, Caddy will proxy)..."
    php start.php "$PORT" "127.0.0.1" &
    PIDS+=($!)

    sleep 0.5
    echo "[4/4] Starting Caddy..."
    echo ""
    echo "================================================================"
    echo " Starting Caddy (HTTPS, port 443)"
    echo " First run: Caddy will request Let's Encrypt certificate (10-30s)"
    echo " Certificate stored in: data/caddy/"
    echo "================================================================"
    echo ""

    # Trap to kill all background processes on exit
    trap "for p in ${PIDS[@]}; do kill \$p 2>/dev/null; done" EXIT

    $CADDY_BIN run --config "./Caddyfile"
else
    # HTTP mode: PHP needs dual-stack for external IPv4 + IPv6 access
    echo "[3/4] Starting PHP IPv6 server (background)..."
    php start.php "$PORT" "[::]" &
    PIDS+=($!)
    echo "PHP IPv6 server started (PID ${PIDS[-1]}, port $PORT)"

    sleep 0.5

    echo "[4/4] Starting PHP IPv4 server (foreground)..."
    echo ""
    trap "for p in ${PIDS[@]}; do kill \$p 2>/dev/null; done" EXIT
    php start.php "$PORT" "0.0.0.0"
fi
