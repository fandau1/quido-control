#!/bin/bash
set -e

echo "🚀 Starting deploy..."

cd "$(dirname "$0")"

# ------------------------
# 1. Backend dependencies
# ------------------------
echo "📦 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader --prefer-dist

# ------------------------
# 2. Autoload fix
# ------------------------
echo "🔄 Dumping autoload..."
composer dump-autoload

# ------------------------
# 3. Frontend
# ------------------------
echo "📦 Installing NPM dependencies..."
npm ci

echo "⚡ Building frontend..."
npm run build

# ------------------------
# 4. Laravel safe reset
# ------------------------
echo "🧹 Clearing cache..."
php artisan optimize:clear

# ------------------------
# 5. Migrations (SAFE)
# ------------------------
echo "🗄 Running migrations..."
php artisan migrate --force

# ------------------------
# 6. Cache rebuild (SAFE ORDER)
# ------------------------

echo "⚡ Caching config..."
php artisan config:cache

echo "⚡ Caching routes..."
php artisan route:cache || echo "⚠️ Route cache skipped (possible unstable routes)"

echo "⚡ Caching views..."
php artisan view:cache

# ------------------------
# 7. Permissions
# ------------------------
echo "🔐 Fixing permissions..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache || true

# ------------------------
# 8. Final sanity check
# ------------------------
echo "🧪 Laravel sanity check..."
php artisan --version

echo "✅ Deploy complete"
