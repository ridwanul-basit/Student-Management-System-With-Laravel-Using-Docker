FROM php:8.4-fpm-trixie

ARG APP_USER_ID=1000
ARG APP_GROUP_ID=1000

RUN apt-get update && apt-get install -y --no-install-recommends \
        libicu-dev \
        libonig-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libzip-dev \
        libpq-dev \
        unzip \
        curl \
        git \
        gosu \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        gd \
        intl \
        mbstring \
        opcache \
        pcntl \
        pdo_mysql \
        zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN if ! getent group app >/dev/null; then \
        groupadd --gid "${APP_GROUP_ID}" app; \
    fi \
    && if ! id app >/dev/null 2>&1; then \
        useradd --uid "${APP_USER_ID}" --gid "${APP_GROUP_ID}" --create-home --shell /bin/bash app; \
    fi

WORKDIR /var/www/html

COPY . .

RUN if [ -f composer.json ]; then \
        composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader --no-scripts; \
    fi \
    && chown -R app:app /var/www/html

COPY docker/php/php.ini /usr/local/etc/php/conf.d/sms.ini
COPY docker/php/entrypoint.sh /usr/local/bin/sms-entrypoint
RUN chmod +x /usr/local/bin/sms-entrypoint

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/sms-entrypoint"]
CMD ["php-fpm"]
