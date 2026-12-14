# Step 9: the recipe of the image of your application.
# Levels: ★ easy, ★★ medium. Instructions: step 9 page, section given in each TODO.

# The official PHP image, with Apache already inside.
FROM php:8.3-apache

# PDO can talk to MySQL and MariaDB only with this extension.
RUN docker-php-ext-install pdo_mysql

# The project, in the folder served by Apache (.dockerignore keeps out config.php, .git and the files the app does not need).
COPY . /var/www/html/

# The settings of the database come from environment variables (see compose.yaml).
COPY config.docker.php /var/www/html/config.php
