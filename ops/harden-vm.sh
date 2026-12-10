#!/bin/bash
# Усиление ВМ ankf-www. Запуск: bash harden-vm.sh [IP_прокси_хоста]
# С IP прокси порт 80 будет открыт только для него. Резервные копии — в /root/hardening-backup-<время>.
set -euo pipefail
PROXY_IP=${1:-}
BK=/root/hardening-backup-$(date +%Y%m%d-%H%M%S); mkdir -p "$BK"
cp -a /etc/ssh/sshd_config.d "$BK/" ; cp -a /etc/fail2ban/jail.d "$BK/"

echo "== 1. SSH"
cat > /etc/ssh/sshd_config.d/10-hardening.conf <<'CONF'
PermitRootLogin prohibit-password
PasswordAuthentication no
KbdInteractiveAuthentication no
X11Forwarding no
MaxAuthTries 3
LoginGraceTime 30
ClientAliveInterval 300
ClientAliveCountMax 2
CONF
sshd -t && systemctl reload ssh

echo "== 2. Сетевые параметры ядра"
cat > /etc/sysctl.d/90-ankf-hardening.conf <<'CONF'
net.ipv4.conf.all.rp_filter = 1
net.ipv4.conf.default.rp_filter = 1
net.ipv4.conf.all.accept_redirects = 0
net.ipv4.conf.default.accept_redirects = 0
net.ipv6.conf.all.accept_redirects = 0
net.ipv4.conf.all.send_redirects = 0
net.ipv4.conf.all.accept_source_route = 0
net.ipv4.tcp_syncookies = 1
net.ipv4.icmp_echo_ignore_broadcasts = 1
kernel.kptr_restrict = 2
kernel.dmesg_restrict = 1
fs.protected_hardlinks = 1
fs.protected_symlinks = 1
CONF
sysctl --system >/dev/null

echo "== 3. Автообновления с перезагрузкой в 04:30 при необходимости"
cat > /etc/apt/apt.conf.d/52ankf-unattended <<'CONF'
Unattended-Upgrade::Automatic-Reboot "true";
Unattended-Upgrade::Automatic-Reboot-Time "04:30";
Unattended-Upgrade::Remove-Unused-Kernel-Packages "true";
CONF

echo "== 4. Журнал: не больше 500 МБ, 3 месяца"
mkdir -p /etc/systemd/journald.conf.d
printf '[Journal]\nSystemMaxUse=500M\nMaxRetentionSec=3month\n' > /etc/systemd/journald.conf.d/ankf.conf
systemctl restart systemd-journald

echo "== 5. fail2ban: повторные нарушители банятся на неделю"
cat > /etc/fail2ban/jail.d/recidive.local <<'CONF'
[recidive]
enabled  = true
bantime  = 1w
findtime = 1d
maxretry = 3
CONF
systemctl restart fail2ban

echo "== 6. Инструменты аудита"
DEBIAN_FRONTEND=noninteractive apt-get -y install debsums needrestart lynis >/dev/null

if [ -n "$PROXY_IP" ]; then
  echo "== 7. Порт 80 только для прокси $PROXY_IP"
  ufw allow from "$PROXY_IP" to any port 80 proto tcp comment 'http от прокси хоста'
  ufw --force delete allow 80/tcp
fi
ufw status numbered
echo "Готово. Копии прежних настроек: $BK"
