# ==============================================================================
# Stage 1: Base PHP 8.4 + Apache + Extensions (Filament v3, DomPDF, MySQL SSL)
# ==============================================================================
FROM php:8.4-apache-bookworm AS php-base

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    curl \
    unzip \
    git \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libpq-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        pdo_pgsql \
        intl \
        gd \
        zip \
        bcmath \
        mbstring \
        exif \
        pcntl \
        opcache \
    && a2enmod rewrite headers \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Set Apache DocumentRoot ke folder /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Konfigurasi PHP produksi (batas unggah KTP/KK/PDF & OPcache)
RUN { \
    echo "upload_max_filesize=12M"; \
    echo "post_max_size=16M"; \
    echo "memory_limit=256M"; \
    echo "max_execution_time=60"; \
    echo "opcache.enable=1"; \
    echo "opcache.memory_consumption=128"; \
    echo "opcache.interned_strings_buffer=16"; \
    echo "opcache.max_accelerated_files=10000"; \
    echo "opcache.validate_timestamps=0"; \
} > /usr/local/etc/php/conf.d/zz-simade-prod.ini

WORKDIR /var/www/html

# ==============================================================================
# Stage 2: Builder (Composer + Node 22 Vite Build)
# ==============================================================================
FROM php-base AS builder

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=node:22-bookworm-slim /usr/local/ /usr/local/

COPY . /var/www/html

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

RUN npm ci && npm run build && rm -rf node_modules ~/.npm

# ==============================================================================
# Stage 3: Final Lean Runtime Image
# ==============================================================================
FROM php-base AS production

COPY --from=builder /var/www/html /var/www/html
COPY docker/entrypoint.sh /usr/local/bin/docker-entrypoint-simade.sh

RUN chmod +x /usr/local/bin/docker-entrypoint-simade.sh \
    && mkdir -p \
        storage/app/public \
        storage/app/private/berkas/ktp \
        storage/app/private/berkas/kk \
        storage/app/private/bukti_surat \
        storage/app/private/surat_keluar \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 10000

ENTRYPOINT ["docker-entrypoint-simade.sh"]
