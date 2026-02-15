composer create-project laravel/laravel crud-laravel-vue
cd crud-laravel-vue
composer require laravel/breeze --dev
php artisan breeze:install vue  (seleccionamos con inertial)
npm install --legacy-peer-deps
php artisan migrate
npm install && npm run dev

php artisan make:model Category -mcr
php artisan make:model Product -mcr