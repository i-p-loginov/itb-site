#!/bin/bash
# Усиление WordPress и nginx для ankf.ru. Запуск: bash harden-wp.sh
# Резервные копии wp-config.php и конфига nginx — в /root/hardening-backup-<время>.
# ВНИМАНИЕ: смена ключей (salts) разлогинит всех пользователей админки.
set -euo pipefail
WP_DIR=/var/www/ankf; WP="sudo -u www-data wp --path=$WP_DIR"
SITE=/etc/nginx/sites-available/ankf.ru
BK=/root/hardening-backup-$(date +%Y%m%d-%H%M%S); mkdir -p "$BK"
cp -a "$WP_DIR/wp-config.php" "$SITE" "$BK/"

echo "== 1. wp-config.php"
$WP config set DISALLOW_FILE_EDIT true --raw
$WP config set FORCE_SSL_ADMIN true --raw
$WP config set WP_DEBUG false --raw
$WP config set WP_AUTO_UPDATE_CORE minor
$WP config shuffle-salts

echo "== 2. Автообновления плагинов, двухфакторный вход"
$WP plugin install two-factor --activate
$WP plugin auto-updates enable --all

echo "== 3. Права на файлы"
find "$WP_DIR" -type d -exec chmod 755 {} +
find "$WP_DIR" -type f -exec chmod 644 {} +
chown -R www-data:www-data "$WP_DIR"
chown root:www-data "$WP_DIR/wp-config.php"; chmod 640 "$WP_DIR/wp-config.php"

echo "== 4. nginx: заголовки, закрытые файлы, защита входа"
PHPSOCK=$(ls /run/php/php*-fpm.sock | head -1)
echo 'limit_req_zone $binary_remote_addr zone=wplogin:10m rate=6r/m;' > /etc/nginx/conf.d/ankf-limits.conf
cat > /etc/nginx/snippets/ankf-wp-security.conf <<CONF
# HSTS ставится на прокси хоста
add_header X-Content-Type-Options "nosniff" always;
add_header X-Frame-Options "SAMEORIGIN" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Permissions-Policy "camera=(), microphone=(), geolocation=()" always;
server_tokens off;

# служебные файлы
location ~* ^/(wp-config\.php|wp-config-sample\.php|readme\.html|license\.txt)\$ { deny all; }
# PHP в загрузках не исполняется
location ~* ^/wp-content/uploads/.*\.php { deny all; }
# перечисление пользователей
if (\$args ~* "(^|&)author=\d") { return 403; }
location ~ ^/wp-json/wp/v2/users {
    if (\$http_cookie !~* "wordpress_logged_in") { return 403; }
    try_files \$uri \$uri/ /index.php?\$args;
}
# не больше 6 попыток входа в минуту с одного IP
location = /wp-login.php {
    limit_req zone=wplogin burst=5 nodelay;
    limit_req_status 429;
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:$PHPSOCK;
}
CONF
grep -q ankf-wp-security "$SITE" || sed -i '/index index.php;/a\    include snippets/ankf-wp-security.conf;' "$SITE"
if nginx -t; then
  systemctl reload nginx
else
  echo "!! nginx -t не прошёл — откатываю конфиг nginx"
  cp -a "$BK/ankf.ru" "$SITE"; rm -f /etc/nginx/snippets/ankf-wp-security.conf /etc/nginx/conf.d/ankf-limits.conf
  nginx -t && systemctl reload nginx; exit 1
fi
echo "Готово. Копии: $BK"
echo "Дальше: в профиле администратора включить двухфакторный вход (Пользователи → Профиль → Two-Factor)."
