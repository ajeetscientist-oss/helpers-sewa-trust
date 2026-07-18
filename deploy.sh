#!/bin/bash
set -e

echo "🚀 Helper Seva Trust - Deployment Starting..."

# Navigate to application directory (directory where this script resides)
cd "$(dirname "$0")"

# 1. Put app into maintenance mode
echo "🧹 Maintenance mode: ON"
php artisan down --retry=60 || true

# 2. Pull the latest code from Git (force overwrite any local server changes)
echo "🔄 Pulling latest changes from Git..."
git fetch origin main
git reset --hard origin/main

# 3. Install/update Composer dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# 4. Install/update NPM dependencies and build assets
echo "🎨 Installing NPM dependencies & compiling assets..."
npm ci --no-audit --no-fund
npm run build

# 5. Run database migrations & seeders
echo "🗄️ Running database migrations..."
php artisan migrate --force

echo "🌱 Seeding default roles, permissions, and admin user..."
php artisan db:seed --class=RoleAndPermissionSeeder --force

# 6. Optimize and clear cache
echo "⚡ Optimizing caches..."
php artisan optimize
php artisan view:cache
php artisan event:cache

# 7. Create storage link if not exists
if [ ! -L public/storage ]; then
    echo "🔗 Creating storage link..."
    php artisan storage:link
fi

# 8. Reload PHP-FPM to clear OPcache
echo "🔄 Reloading PHP-FPM..."
# Depending on OS/Version, reload php-fpm (e.g. systemctl reload php8.4-fpm)
sudo systemctl reload php8.4-fpm || echo "⚠️ Could not reload php-fpm, make sure your user has sudo permissions for reload"

# 9. Bring application back online
echo "✨ Maintenance mode: OFF"
php artisan up

echo "✅ Helper Seva Trust - Deployment Completed Successfully!"
