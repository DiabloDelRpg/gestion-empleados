composer install
npm install
cp .env.example .env    # en CMD: copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
composer run dev