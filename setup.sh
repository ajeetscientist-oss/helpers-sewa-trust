#!/bin/bash
# Helper Seva Trust — Phase 1 Setup Script
# इस स्क्रिप्ट को अपने terminal में चलाएँ:
# cd "/Users/abhi/Helper Sewa trust" && bash setup.sh

set -e

echo "🚀 Helper Seva Trust — Phase 1 Setup शुरू..."
echo ""

# Step 1: Create Laravel project in temp directory
echo "📦 Step 1: Laravel 12 project create हो रहा है..."
composer create-project laravel/laravel _laravel_temp --no-interaction --prefer-dist

# Step 2: Move Laravel files to root (preserving our custom files)
echo "📁 Step 2: Files merge हो रहे हैं..."

# Move everything from temp to root, but don't overwrite our custom files
rsync -a --ignore-existing _laravel_temp/ ./
# Now copy over files that should be from Laravel (overwrite defaults)
cp -f _laravel_temp/composer.json ./composer.json
cp -f _laravel_temp/composer.lock ./composer.lock
cp -f _laravel_temp/package.json ./package.json
cp -f _laravel_temp/artisan ./artisan
cp -f _laravel_temp/phpunit.xml ./phpunit.xml
cp -f _laravel_temp/vite.config.js ./vite.config.js
cp -f _laravel_temp/.env.example ./.env.example
cp -f _laravel_temp/.env ./.env
cp -rf _laravel_temp/vendor ./vendor
cp -rf _laravel_temp/node_modules ./node_modules 2>/dev/null || true

# Copy Laravel's default app files (but keep our custom Enums/Traits)
cp -rf _laravel_temp/app/Http ./app/Http
cp -rf _laravel_temp/app/Models ./app/Models
cp -rf _laravel_temp/app/Providers ./app/Providers
cp -f _laravel_temp/app/bootstrap.php ./app/bootstrap.php 2>/dev/null || true

# Copy other Laravel directories
cp -rf _laravel_temp/bootstrap ./bootstrap
cp -rf _laravel_temp/config ./config
cp -rf _laravel_temp/database ./database
cp -rf _laravel_temp/public ./public
cp -rf _laravel_temp/resources ./resources
cp -rf _laravel_temp/routes ./routes
cp -rf _laravel_temp/storage ./storage
cp -rf _laravel_temp/tests ./tests

# Clean up temp directory
rm -rf _laravel_temp

echo "✅ Laravel 12 project merge complete!"
echo ""

# Step 3: Install additional packages
echo "📦 Step 3: Backend packages install हो रहे हैं..."
composer require laravel/sanctum --no-interaction
composer require spatie/laravel-permission --no-interaction
composer require inertiajs/inertia-laravel --no-interaction
composer require tightenco/ziggy --no-interaction
composer require spatie/laravel-medialibrary --no-interaction
composer require spatie/laravel-sluggable --no-interaction
composer require spatie/laravel-activitylog --no-interaction

echo ""
echo "📦 Step 4: Frontend packages install हो रहे हैं..."
npm install @inertiajs/vue3 vue@3 @vitejs/plugin-vue
npm install nprogress @vueuse/core

echo ""
echo "📦 Step 5: Filament v3 install हो रहा है..."
composer require filament/filament:"^3.0" --no-interaction
php artisan filament:install --panels --no-interaction

echo ""
echo "🔑 Step 6: Laravel key generate..."
php artisan key:generate

echo ""
echo "📋 Step 7: Spatie Permission publish..."
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

echo ""
echo "📋 Step 8: Sanctum publish..."
php artisan vendor:publish --tag=sanctum-config 2>/dev/null || true

echo ""
echo "📋 Step 9: Activity Log publish..."
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"

echo ""
echo "📋 Step 10: Media Library publish..."
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"

echo ""
echo "✅✅✅ Setup Complete! ✅✅✅"
echo ""
echo "अगले कदम:"
echo "  1. .env में database credentials set करें"
echo "  2. MySQL में database create करें: CREATE DATABASE helper_seva_trust;"
echo "  3. मुझे बताएँ — मैं migrations, models, और बाकी सब बना दूँगा!"
