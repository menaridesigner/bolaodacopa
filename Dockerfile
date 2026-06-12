FROM php:8.3-fpm-alpine

# Instalar dependências do sistema e extensões PHP
RUN apk add --no-cache \
    nginx \
    postgresql-dev \
    icu-dev \
    libzip-dev \
    unzip \
    linux-headers

# Instalar extensões do PHP
RUN docker-php-ext-install pdo_pgsql intl zip

# Configuração do Nginx
COPY docker/nginx.conf /etc/nginx/nginx.conf

# Diretório de trabalho
WORKDIR /var/www/html

# Copiar código do projeto
COPY . .

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Instalar dependências
RUN composer install --no-dev --optimize-autoloader

# Ajustar permissões para www-data e diretórios do Nginx
RUN chown -R www-data:www-data /var/www/html \
    && chown -R www-data:www-data /var/lib/nginx \
    && chown -R www-data:www-data /var/log/nginx \
    && mkdir -p /var/run/nginx \
    && chown -R www-data:www-data /var/run/nginx

# Script de inicialização robusto
RUN printf "#!/bin/sh\nphp-fpm -D\nnginx -g 'daemon off;'\n" > /start.sh
RUN chmod +x /start.sh

EXPOSE 80

CMD ["/start.sh"]
