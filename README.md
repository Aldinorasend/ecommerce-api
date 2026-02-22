Cara Install 
1. git clone repository 
2. composer install di terminal
3. copy & paste file ".env.example" dan rename jadi ".env"
3. php artisan key:generate di terminal
4. Copy ini ke bagian DB yang ada di file ".env"

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=

5. php artisan migrate di terminal
6. php artisan db:seed (untuk generate seeder user (admin dan user))

Cara run 
1. php artisan server
2. Copy url ke postman sesuaikan dengan endpoint yg ada sesuai dengan collection di postman
