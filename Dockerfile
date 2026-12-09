FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd \
    && rm -rf /var/lib/apt/lists/*

RUN curl -fsSL https://deb.nodesource.com/setup_24.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Crea node_modules ANTES del chown: el volumen con nombre de docker-compose
# (node_modules:/var/www/node_modules) hereda la propiedad del directorio en
# la imagen. El `npm install` del command rellena ese volumen al arrancar.
RUN mkdir -p /var/www/node_modules && chown -R www-data:www-data /var/www

RUN git config --global --add safe.directory /var/www

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

# Dev sobre bind mount Windows: Docker Desktop muestra los archivos como
# owned by root dentro del contenedor. www-data no puede hacer touch() (EPERM
# en BladeCompiler al actualizar mtime). Como root funciona. No usar esta
# imagen en producción con esta línea.
# USER www-data

EXPOSE 8000 5173

ENTRYPOINT ["entrypoint"]
