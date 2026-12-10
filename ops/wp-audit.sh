#!/bin/bash
# Аудит WordPress ankf.ru — ТОЛЬКО ЧТЕНИЕ. Отчёт: /var/log/ankf-audit/wp-ГГГГ-ММ-ДД.txt
set -u
WP_DIR=/var/www/ankf; WP="sudo -u www-data wp --path=$WP_DIR --skip-plugins --skip-themes"
OUT_DIR=/var/log/ankf-audit; mkdir -p "$OUT_DIR"; OUT="$OUT_DIR/wp-$(date +%F).txt"
h(){ printf '\n=== %s ===\n' "$*"; }
warn(){ echo "!! $*"; }
{
h "Версии"; echo "WordPress $($WP core version)"; php -v | head -1
h "Обновления"
$WP core check-update
$WP plugin list --update=available --fields=name,version,update_version
$WP theme list --update=available --fields=name,version,update_version
[ -n "$($WP plugin list --update=available --format=ids)" ] && warn "есть обновления плагинов"
h "Контрольные суммы ядра"; $WP core verify-checksums 2>&1 | tail -5 | tee /tmp/wpck; grep -q Success /tmp/wpck || warn "файлы ядра WordPress изменены"
h "Контрольные суммы плагинов"; $WP plugin verify-checksums --all 2>&1 | tail -10
h "Администраторы"; $WP user list --role=administrator --fields=user_login,user_email,user_registered
h "Плагины"; $WP plugin list --fields=name,status,version,auto_update
h "Настройки wp-config"
for c in DISALLOW_FILE_EDIT FORCE_SSL_ADMIN WP_DEBUG WP_AUTO_UPDATE_CORE; do printf '%-22s %s\n' "$c" "$($WP config get $c 2>/dev/null || echo 'не задано')"; done
[ "$($WP config get DISALLOW_FILE_EDIT 2>/dev/null)" = "1" ] || warn "редактор файлов в админке не отключён"
[ "$($WP config get WP_DEBUG 2>/dev/null)" = "1" ] && warn "WP_DEBUG включён"
h "Права файлов"
stat -c '%a %U:%G %n' "$WP_DIR/wp-config.php"
[ "$(stat -c %a "$WP_DIR/wp-config.php")" -gt 640 ] && warn "wp-config.php доступен шире 640"
ww=$(find "$WP_DIR" -perm -o+w -not -type l | head); [ -n "$ww" ] && { warn "файлы с правом записи для всех"; echo "$ww"; }
h "PHP-файлы в uploads"
f=$(find "$WP_DIR/wp-content/uploads" -name '*.php*' 2>/dev/null); [ -n "$f" ] && { warn "PHP в uploads — признак взлома"; echo "$f"; } || echo "нет"
h "PHP-файлы, изменённые за 7 дней"; find "$WP_DIR" -name '*.php' -mtime -7 -not -path '*/upgrade/*' | head -30
h "Ответы nginx (как через прокси)"
chk(){ c=$(curl -s -o /dev/null -w '%{http_code}' -H 'Host: www.ankf.ru' -H 'X-Forwarded-Proto: https' "http://127.0.0.1$1"); printf '%-32s %s (ожидается %s)\n' "$1" "$c" "$2"; [[ "$2" == *"$c"* ]] || warn "$1 отвечает $c"; }
chk /                          200
chk /xmlrpc.php                403
chk /wp-config.php             403
chk /readme.html               403
chk '/?author=1'               403
chk /wp-json/wp/v2/users       403
chk /wp-content/uploads/x.php  403
} > "$OUT" 2>&1
grep '^!!' "$OUT" || echo "замечаний нет"
echo "отчёт: $OUT"
