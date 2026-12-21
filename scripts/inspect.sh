#!/usr/bin/env bash
# P2Node OS 级巡检脚本(Linux / macOS)
#
# 只读检查系统层:可写目录进程、cron 任务、监听端口、登录失败、防火墙。
# 完成后把摘要回传到 P2Node 后台「安全巡检」页存档(本地回环,不外发)。
#
# 用法:
#   bash scripts/inspect.sh                # 默认回传 http://localhost:8888
#   P2NODE_URL=https://example.com bash scripts/inspect.sh
#
# 安全原则:全程只读,不修改任何系统配置。

set -u
URL="${P2NODE_URL:-http://localhost:8888}"
FINDINGS=0
REPORT=""

note() { FINDINGS=$((FINDINGS+1)); REPORT="${REPORT}[$1] $2"$'\n'; echo "  [!] $1: $2"; }
ok()   { echo "  [ok] $1"; }

echo "=================================================="
echo "  P2Node OS Audit (Linux/macOS)"
echo "  Time: $(date '+%Y-%m-%d %H:%M:%S')"
echo "=================================================="

# ===== 1. 可写目录中的进程 =====
echo "  [1/6] Processes from writable dirs..."
WRITABLE="$(mktemp -d)"
found_proc=0
for pid in $(ls /proc 2>/dev/null | grep -E '^[0-9]+$' | head -500); do
    exe=$(readlink "/proc/$pid/exe" 2>/dev/null) || continue
    case "$exe" in
        /tmp/*|/var/tmp/*|/home/*/*|/Users/*/*|/dev/shm/*)
            name=$(cat "/proc/$pid/comm" 2>/dev/null || basename "$exe")
            note "proc" "$name (PID $pid) running from $exe"
            found_proc=$((found_proc+1))
            [ $found_proc -ge 10 ] && break
            ;;
    esac
done
[ $found_proc -eq 0 ] && ok "no processes from writable dirs"

# ===== 2. Cron 任务 =====
echo "  [2/6] Cron jobs..."
cron_found=0
if [ -r /var/spool/cron/crontabs ]; then
    while IFS= read -r line; do
        case "$line" in \#*|"") continue ;; esac
        cron_found=$((cron_found+1))
        note "cron" "crontab: $line"
    done < /var/spool/cron/crontabs 2>/dev/null
fi
for f in /etc/cron.d/* /etc/cron.daily/* /etc/cron.hourly/*; do
    [ -f "$f" ] || continue
    cron_found=$((cron_found+1))
    note "cron" "$f"
done
[ $cron_found -eq 0 ] && ok "no user cron entries beyond system defaults"

# ===== 3. 监听端口 =====
echo "  [3/6] Listening ports..."
ports=$(ss -tlnp 2>/dev/null || netstat -tlnp 2>/dev/null || lsof -iTCP -sTCP:LISTEN 2>/dev/null)
if [ -n "$ports" ]; then
    echo "$ports" | tail -n +2 | while read -r line; do
        echo "      $line"
    done
    ok "listening ports enumerated (review manually)"
else
    note "ports" "cannot enumerate listening ports"
fi

# ===== 4. 登录失败记录 =====
echo "  [4/6] Failed logins..."
fail_file=""
for f in /var/log/auth.log /var/log/secure /var/log/system.log; do
    [ -r "$f" ] && fail_file="$f" && break
done
if [ -n "$fail_file" ]; then
    fails=$(grep -cE "Failed password|authentication failure" "$fail_file" 2>/dev/null || echo 0)
    if [ "${fails:-0}" -gt 20 ]; then
        note "auth" "$fails failed logins in $fail_file (possible brute force)"
    else
        ok "failed logins: $fails (normal range)"
    fi
else
    ok "no readable auth log (skipped)"
fi

# ===== 5. 防火墙状态 =====
echo "  [5/6] Firewall..."
if command -v ufw >/dev/null 2>&1; then
    state=$(ufw status 2>/dev/null | head -1)
    case "$state" in
        *"inactive"*) note "fw" "ufw is INACTIVE" ;;
        *) ok "ufw: $state" ;;
    esac
elif command -v firewall-cmd >/dev/null 2>&1; then
    state=$(firewall-cmd --state 2>/dev/null)
    [ "$state" = "running" ] && ok "firewalld running" || note "fw" "firewalld state: ${state:-unknown}"
elif [ "$(uname -s)" = "Darwin" ]; then
    note "fw" "macOS: check pf/alf state manually (pfctl -s info)"
else
    note "fw" "no known firewall tool detected"
fi

# ===== 6. 可疑 SUID 文件 =====
echo "  [6/6] SUID files..."
suid_count=$(find / -xdev -type f -perm -4000 2>/dev/null | wc -l)
if [ "$suid_count" -gt 40 ]; then
    note "suid" "$suid_count SUID files (review: find / -xdev -type f -perm -4000)"
else
    ok "SUID files: $suid_count (typical range)"
fi

echo ""
echo "=================================================="
echo "  Done: $FINDINGS findings"
echo "=================================================="

# ===== 回传结果到 P2Node 后台(本地回环) =====
if command -v curl >/dev/null 2>&1; then
    payload=$(printf '{"findings":%d,"status":"%s","report":"%s"}' \
        "$FINDINGS" \
        "$([ $FINDINGS -eq 0 ] && echo clean || echo issues)" \
        "$(printf '%s' "$REPORT" | sed 's/\\/\\\\/g; s/"/\\"/g' | tr -d '\n')")
    resp=$(curl -s -m 5 -X POST -H "Content-Type: application/json" \
        -d "$payload" "$URL/audit-report" 2>/dev/null)
    if echo "$resp" | grep -q '"success":true'; then
        echo "  report saved to P2Node security page"
    else
        echo "  [warn] could not report to $URL (server not running?), saved locally only"
    fi
else
    echo "  [info] curl not found, skip report upload"
fi

echo ""
echo "Full report:"
echo "$REPORT"
[ $FINDINGS -eq 0 ] && echo "Clean." || echo "Review findings above."
