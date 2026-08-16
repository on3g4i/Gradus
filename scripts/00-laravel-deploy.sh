echo "Running composer"
composer global require hirak/prestissimo
composer install --no-dev --working-dir=/var/www/html

echo "Caching config..."
php artisan config:cache

echo "Caching routes..."
php artisan route:cache

echo "Running migrations..."
php artisan migrate --force

echo "Adicionando Linguagem PT-BR"
php artisan lang:publish
php artisan vendor:publish --tag=laravel-pt-br-localization
php artisan config:cache