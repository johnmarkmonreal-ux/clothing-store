MIDNIGHT DENIM CO. - Laravel 11 store files
=========================================
Contains ONLY the files you add on top of a fresh Laravel project (no vendor/).

1) composer create-project laravel/laravel:^11.0 my-ecommerce
   cd my-ecommerce
2) Drag the folders app, database, resources, routes from this zip into my-ecommerce
   (choose Replace/Merge - routes/web.php gets replaced).
   Do NOT run "make:model -m" - models, controller and migrations are already included.
3) php artisan migrate
   php artisan storage:link
   (optional, categories only) php artisan db:seed --class=CategorySeeder
4) php artisan serve  ->  open http://127.0.0.1:8000
5) Menu: Shop (storefront) | Add Item (upload form) | Manage (Edit / Delete table)
   Each item needs: Name, Category, Price, Stock, Size and a Picture.
   The progress bar on the Add page counts to 100. Upload ALL products yourself (no product seeder).
6) Proof: php artisan tinker --execute="echo 'Total Products: ' . App\Models\Product::count() . PHP_EOL . 'With Images: ' . App\Models\Product::whereNotNull('image')->count();"
7) Push to GitHub: git init / git add . / git commit -m "..." / git branch -M main / git remote add origin <url> / git push -u origin main

Upload too big? raise upload_max_filesize and post_max_size in php.ini, restart php artisan serve.
Design loads Tailwind + Google Fonts online, so stay connected.
