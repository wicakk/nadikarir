#!/usr/bin/env bash
# Jalankan sekali, dari dalam folder proyek
set -euo pipefail
cd "$(dirname "$0")"
for t in php composer mysql cargo; do
  command -v "$t" >/dev/null || { echo "Tidak ada di PATH: $t"; exit 1; }
done
php -m | grep -qi '^pdo_mysql$' || { echo "Aktifkan ekstensi pdo_mysql"; exit 1; }
[ -e .env ] && { echo ".env sudah ada, pemasangan dibatalkan."; exit 1; }
read -rp "User MySQL [root]: " U; U="${U:-root}"
read -rsp "Password MySQL: " P; echo
case "$P" in *\"*|*\\*|*\$*) echo 'Password tidak boleh memuat " \ atau $'; exit 1;; esac
export MYSQL_PWD="$P"
mysql -h 127.0.0.1 -u "$U" -e "CREATE DATABASE IF NOT EXISTS nadikarier CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
N=$(mysql -h 127.0.0.1 -u "$U" -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='nadikarier'")
[ "$N" = "0" ] || { echo "Database nadikarier sudah berisi tabel, dibatalkan."; exit 1; }
composer install
sed -E '/^DB_(USERNAME|PASSWORD)=/d' .env.example > .env
printf '\nDB_USERNAME="%s"\nDB_PASSWORD="%s"\n' "$U" "$P" >> .env
php artisan key:generate
php artisan migrate --force
read -rp "Isi data contoh? [y/N]: " S
if [ "$S" = "y" ]; then php artisan db:seed --force; fi
echo "Selesai. Jalankan: bash jalankan.sh"
