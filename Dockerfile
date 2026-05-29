# Stage 1: Build assets
FROM node:20 AS asset-builder
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# Stage 2: App setup
FROM php:8.3-apache
WORKDIR /var/www/html

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    sqlite3 \
    libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql pdo_sqlite zip bcmath

# Enable Apache rewrite module
RUN a2enmod rewrite

# Update Apache Document Root
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copy project files
COPY . .

# Copy built assets from Stage 1
COPY --from=asset-builder /app/public/build ./public/build

# Copy production env file and configure SQLite
RUN cp .env.example .env && \
    sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env && \
    sed -i 's/DB_DATABASE=spk_bem_esther/DB_DATABASE=\/var\/www\/html\/database\/database.sqlite/' .env && \
    sed -i 's/DB_HOST=127.0.0.1/#DB_HOST=127.0.0.1/' .env && \
    sed -i 's/DB_PORT=3306/#DB_PORT=3306/' .env && \
    sed -i 's/DB_USERNAME=root/#DB_USERNAME=root/' .env && \
    sed -i 's/DB_PASSWORD=/#DB_PASSWORD=/' .env

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader

# Setup SQLite database file
RUN touch database/database.sqlite && \
    chmod -R 777 storage bootstrap/cache database

# Generate App Key
RUN php artisan key:generate

# Run migrations and seed inside the container build phase
RUN php artisan migrate:fresh --seed --force

EXPOSE 80

CMD ["apache2-foreground"]
