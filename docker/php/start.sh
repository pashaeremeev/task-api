#!/bin/bash

# Ожидание доступности базы данных
echo "Ожидание PostgreSQL..."
while ! pg_isready -h task-api-postgres -p 5432 -U ${DB_USER} > /dev/null 2>&1; do
  sleep 1
done

echo "PostgreSQL доступен"

# Установка зависимостей Composer (если необходимо)
composer install --no-interaction --prefer-dist --optimize-autoloader

# Выполнение миграций
php /var/www/yii migrate --interactive=0

# Запуск PHP-FPM
php-fpm