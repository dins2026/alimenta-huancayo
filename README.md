Alimenta Huancayo

Sistema web para conectar donantes de alimentos con comedores populares y organizaciones sociales de Huancayo. Fue desarrollado como proyecto del curso de Programación Web de Ingeniería de Sistemas, Universidad Continental.

Tecnologías

Laravel 12, PHP 8.3, MySQL 8
Blade, Bootstrap 5 y Chart.js
Arquitectura MVC, migraciones, factories, seeders y PHPUnit
Instalación rápida

git clone <repositorio>
cd alimenta-huancayo
cp .env.example .env
composer install
php artisan key:generate

Cree una base de datos MySQL llamada alimenta_huancayo, configure las credenciales en .env y ejecute:

php artisan migrate --seed
php artisan storage:link
php artisan serve

Abra http://localhost:8000.

Cuentas de prueba

Administrador - admin@alimentahuancayo.pe - password
Donante - donante@alimentahuancayo.pe - password
Organización - organizacion@alimentahuancayo.pe - password
