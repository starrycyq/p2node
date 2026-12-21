#!/usr/bin/env bash
# 下载 cloudflared 到 bin/(Linux x86_64)
#
# 用法:bash scripts/get_cloudflared.sh
# 已存在则跳过。架构不同(arm64)时手动:
# https://github.com/cloudflare/cloudflared/releases/latest

set -e
DIR="$(cd "$(dirname "$0")/.." && pwd)"
DEST="$DIR/bin/cloudflared"

if [ -x "$DEST" ]; then
    echo "cloudflared 已存在: $DEST"
    "$DEST" --version
    exit 0
fi

ARCH="$(uname -m)"
case "$ARCH" in
    x86_64)  URL="https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-linux-amd64" ;;
    aarch64) URL="https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-linux-arm64" ;;
    *) echo "[错误] 不支持的架构: $ARCH,请手动下载"; exit 1 ;;
esac

mkdir -p "$DIR/bin"
echo "下载 cloudflared ($ARCH) ..."
if command -v curl >/dev/null 2>&1; then
    curl -fsSL -o "$DEST" "$URL"
elif command -v wget >/dev/null 2>&1; then
    wget -qO "$DEST" "$URL"
else
    echo "[错误] 需要 curl 或 wget"; exit 1
fi
chmod +x "$DEST"
echo "完成: $DEST"
"$DEST" --version
