# Production Container Image (Dockerfile)
# Packages PHP 8.4 + Apache + SQLite/MySQL PDO extensions for Railway, Render, or Fly.io.
FROM php:8.4-apache

# 1. Install CA certificates (for TLS MySQL hosts like TiDB Cloud), SQLite dev headers +
#    unzip/git for Composer, compile PDO extensions, switch Apache to prefork MPM
#    (required by mod_php), and enable mod_rewrite for .htaccess.
RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates libsqlite3-dev unzip git \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql \
    && a2dismod mpm_event mpm_worker || true \
    && a2enmod mpm_prefork rewrite \
    && rm -rf /var/lib/apt/lists/*

# 2. Copy the Composer binary from the official Composer 2 image.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 3. Point Apache's DocumentRoot to /var/www/html/public so private folders remain unreachable.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

WORKDIR /var/www/html

# 4. Install production PHP dependencies (without dev tools like Pest) and optimize autoloading.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --optimize-autoloader

# 5. Copy the application source code into the container.
COPY . .

# 6. Make the startup script executable and let Apache (www-data) write SQLite files in storage/.
RUN chmod +x /var/www/html/docker/start.sh \
    && chown -R www-data:www-data /var/www/html/storage

EXPOSE 8080

# 7. Boot Apache via our dynamic port-binding startup script.
CMD ["/var/www/html/docker/start.sh"]
