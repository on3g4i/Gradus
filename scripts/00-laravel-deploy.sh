echo "Running composer"
composer global require hirak/prestissimo
composer install --no-dev --working-dir=/var/www/html
composer require lucascudo/laravel-pt-br-localization --dev

echo "Caching routes..."
php artisan route:cache

echo "Running migrations..."
php artisan migrate --force

echo "Adicionando linguagem em Português pt_BR..."
php artisan lang:publish
php artisan vendor:publish --tag=laravel-pt-br-localization

echo "Caching config..."
php artisan config:cache