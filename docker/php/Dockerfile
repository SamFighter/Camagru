FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev libpng-dev libjpeg-dev libfreetype6-dev msmtp msmtp-mta \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_pgsql gd

RUN a2enmod rewrite

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf

COPY msmtprc /etc/msmtprc
COPY php.ini /usr/local/etc/php/conf.d/camagru.ini

RUN printf '<Directory /var/www/html/public>\n    FallbackResource /index.php\n</Directory>\n' \
    > /etc/apache2/conf-available/camagru.conf \
    && a2enconf camagru