# Use Alpine with PHP-FPM
FROM php:8.3-fpm-alpine

# Install system dependencies
RUN apk add --no-cache \
    bash \
    nginx \
    supervisor \
    curl \
    git \
    unzip \
    icu-dev \
    libzip-dev \
    libpng-dev \
    freetype-dev \
    jpeg-dev \
    oniguruma-dev \
    libxml2-dev \
    shadow \
    libjpeg-turbo-dev \
  && docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install intl mysqli pdo pdo_mysql zip gd opcache

# Non-root user/group (UID/GID 1000)
RUN addgroup -g 1000 php-user \
 && adduser -D -H -u 1000 -G php-user php-user

# Composer from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# App & runtime paths
ENV APP_DIR=/var/www/html \
    PORT=8080
WORKDIR ${APP_DIR}

# Copy app code
COPY . ${APP_DIR}

# PHP deps
RUN composer install --no-dev --optimize-autoloader || true

# CI4 writable dirs
RUN mkdir -p writable/cache writable/logs writable/session \
 && chown -R php-user:php-user ${APP_DIR} \
 && chmod -R ug+rwX writable

# PHP-FPM: run as php-user, listen TCP
RUN sed -i 's/^user = .*/user = php-user/' /usr/local/etc/php-fpm.d/www.conf \
 && sed -i 's|^listen = .*|listen = 127.0.0.1:9000|' /usr/local/etc/php-fpm.d/www.conf

# Nginx & Supervisor configs
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf

# Prepare runtime dirs (owned by php-user)
RUN mkdir -p /tmp/nginx/client_body /tmp/nginx/proxy /tmp/nginx/fastcgi /tmp/nginx/uwsgi /tmp/nginx/scgi \
    && mkdir -p /run/nginx \
    && mkdir -p /var/log/nginx \
    && mkdir -p /var/lib/nginx/logs /var/lib/nginx/tmp \
    && chown -R php-user:php-user /tmp/nginx /run/nginx /var/log/nginx /var/lib/nginx \
    && chmod 755 /run/nginx

EXPOSE 8080

# Run as non-root
USER php-user

# Start both via Supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]
