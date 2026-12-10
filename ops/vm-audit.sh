#!/bin/bash
# Аудит ВМ ankf-www — ТОЛЬКО ЧТЕНИЕ. Отчёт: /var/log/ankf-audit/vm-ГГГГ-ММ-ДД.txt
# Строки с "!!" — замечания. Первый запуск сохраняет эталон портов и ключей.
set -u
OUT_DIR=/var/log/ankf-audit; BASE=/var/lib/ankf-audit
mkdir -p "$OUT_DIR" "$BASE"; OUT="$OUT_DIR/vm-$(date +%F).txt"
h(){ printf '\n=== %s ===\n' "$*"; }
warn(){ echo "!! $*"; }
baseline(){ # имя, файл-текущий
  if [ -f "$BASE/$1.base" ]; then
    diff "$BASE/$1.base" "$BASE/$1.now" >/dev/null && echo "без изменений относительно эталона" || { warn "изменилось: $1"; diff "$BASE/$1.base" "$BASE/$1.now"; }
  else cp "$BASE/$1.now" "$BASE/$1.base"; echo "эталон сохранён"; fi
}
{
h "Система"; hostnamectl | grep -E 'Operating|Kernel'; uptime
h "Обновления"
echo "доступно обновлений: $(apt list --upgradable 2>/dev/null | grep -c upgradable)"
apt list --upgradable 2>/dev/null | grep -qi security && warn "есть обновления безопасности"
[ -f /var/run/reboot-required ] && warn "нужна перезагрузка"
h "Ресурсы"; df -h / | tail -1; free -h | sed -n 2,3p
use=$(df --output=pcent / | tail -1 | tr -dc 0-9); [ "$use" -ge 80 ] && warn "диск заполнен на $use%"
h "Сервисы"
for s in nginx mariadb fail2ban ssh unattended-upgrades $(systemctl list-units --no-legend 'php*-fpm.service' | awk '{print $1}'); do
  st=$(systemctl is-active "$s"); printf '%-28s %s\n' "$s" "$st"; [ "$st" = active ] || warn "$s не работает"
done
systemctl --failed --no-legend | grep . && warn "есть упавшие сервисы"
h "Открытые порты"; ss -tlnH | awk '{print $4}' | sort -u > "$BASE/ports.now"; cat "$BASE/ports.now"; baseline ports
h "Файрвол"; ufw status | head -20; ufw status | grep -q 'Status: active' || warn "ufw выключен"
h "fail2ban"; fail2ban-client status 2>/dev/null | grep 'Jail list'; fail2ban-client status sshd 2>/dev/null | grep -E 'Total|Currently'
h "SSH-ключи"
sha256sum /root/.ssh/authorized_keys /home/*/.ssh/authorized_keys 2>/dev/null > "$BASE/keys.now"
awk '{print $1, $NF}' /root/.ssh/authorized_keys; baseline keys
h "UID 0 и sudo"; awk -F: '$3==0{print $1}' /etc/passwd; getent group sudo
[ "$(awk -F: '$3==0' /etc/passwd | wc -l)" -gt 1 ] && warn "больше одного пользователя с UID 0"
h "Настройки SSH"; sshd -T | grep -Ei '^(permitrootlogin|passwordauthentication|maxauthtries|x11forwarding) '
sshd -T | grep -qi '^passwordauthentication yes' && warn "вход по паролю в SSH включён"
h "Входы за 7 дней"; last -s -7days -w | head -20
echo "неудачных SSH-попыток за сутки: $(journalctl -u ssh --since '24 hours ago' --no-pager 2>/dev/null | grep -ciE 'failed|invalid')"
h "Целостность пакетов"
if command -v debsums >/dev/null; then r=$(debsums -s 2>&1 | head -20); [ -n "$r" ] && { warn "изменены файлы пакетов"; echo "$r"; } || echo "ok"; else echo "debsums не установлен"; fi
h "Бэкапы"; ls -lt /var/backups/ankf 2>/dev/null | head -5
[ -z "$(find /var/backups/ankf -name 'db-*.sql.gz' -mtime -2 2>/dev/null)" ] && warn "нет бэкапа БД моложе 2 суток"
h "Ошибки журнала за сутки"; journalctl -p err --since '24 hours ago' --no-pager | tail -20
} > "$OUT" 2>&1
grep '^!!' "$OUT" || echo "замечаний нет"
echo "отчёт: $OUT"
