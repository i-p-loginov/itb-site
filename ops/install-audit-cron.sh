#!/bin/bash
# Ставит скрипты аудита в /usr/local/sbin и запускает их по понедельникам в 07:00.
set -euo pipefail
cd "$(dirname "$0")"
mkdir -p /var/log/ankf-audit
install -m 700 vm-audit.sh /usr/local/sbin/ankf-vm-audit
install -m 700 wp-audit.sh /usr/local/sbin/ankf-wp-audit
cat > /etc/cron.d/ankf-audit <<'CONF'
0 7 * * 1 root /usr/local/sbin/ankf-vm-audit >/dev/null 2>&1; /usr/local/sbin/ankf-wp-audit >/dev/null 2>&1
0 6 1 * * root lynis audit system --quick --no-colors > /var/log/ankf-audit/lynis-$(date +\%F).txt 2>&1
CONF
echo "Аудит по расписанию включён. Отчёты: /var/log/ankf-audit/"
