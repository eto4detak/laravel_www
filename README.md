//laravel
php composer.phar create-project laravel/laravel blog

//список команд
php artisan list

//server
php artisan serve

//generate key
php artisan key:generate

npm install

npm run dev

php artisan make:controller BasicController

php artisan make:request ContactRequest

//создать модель с файлом миграции
php artisan make:model Message -m

php artisan migrate

//отменить миграцию на 1 действие
php artisan migrate:rollback --step=1

php artisan make:model Post -m

php artisan make:mail ContactMail

php artisan make:migration add_column_description_to_comments_table
php artisan make:migration delete_column_description_to_comments_table
php artisan make:migration edit_column_content_to_comments_table
php artisan make:migration change_column_post_content_string_to_comments_table
php artisan make:migration delete_table_from_db


//подключитть bootstrap
composer require laravel/ui
php artisan ui bootstrap
composer require laravel/ui, php artisan ui bootstrap, npm install и npm run dev
@vite(['resources/sass/app.scss', 'resources/js/app.js'])


php artisan make:model Category -m

//связь многие ко многим
php artisan make:model Tag -m
php artisan make:model PostTag -m


php artisan make:request Post/StoreRequest
php artisan make:request Post/UpdateRequest


//сиды фабрики и запалнение тэстовых данных
//привязать к модели Post
php artisan make:factory PostFactory -mPost
php artisan migrate --seed
php artisan make:factory CategoryFactory
php artisan make:factory TagFactory
php artisan migrate:fresh --seed


//пагинация
php artisan vendor:publish --tag=laravel-pagination


//login register
php artisan ui:auth
php artisan make:migration add_column_role_to_users_table
php artisan make:middleware AdminPanelMiddleware
php artisan make:policy AdminPolicy -m User


