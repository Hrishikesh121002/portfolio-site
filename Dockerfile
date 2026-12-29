FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev unzip && docker-php-ext-install pdo pdo_mysql mbstring && rm -rf /var/lib/apt/lists/*
RUN a2enmod rewrite headers expires
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json /var/www/composer.json
RUN cd /var/www && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
COPY public/ /var/www/html/
COPY src/ /var/www/src/
COPY config/ /var/www/config/
COPY docker/entrypoint.sh /usr/local/bin/portfolio-entrypoint
RUN chmod +x /usr/local/bin/portfolio-entrypoint
RUN chown -R www-data:www-data /var/www/html
EXPOSE 80
ENTRYPOINT ["/usr/local/bin/portfolio-entrypoint"]
