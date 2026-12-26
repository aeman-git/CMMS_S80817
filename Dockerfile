# Production Dockerfile for CMMS on Render
# PHP 8.4 + SQLite + Composer + Node

FROM php:8.4-fpm-bookworm

# Arguments
ARG WWWGROUP=1000

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    ca-certificates \
    libpng-dev \
    libjpeg-dev \
    libxml2-dev \
    libzip-dev \
    libonig-dev \
    libpq-dev \
    bash \
    zip \
    unzip \
    npm \
    2>&1 | tail -20

# Clear apt caches
RUN rm -rf /var/lib/apt/lists/*

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Add permissions
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Copy application source code
COPY . /var/www

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_sqlite mbstring exif pcntl bcmath xml

# Install Node.js dependencies and build assets
RUN npm ci && npm run build

# Expose port
EXPOSE 9000

# Run as non-root user
USER www-data

# Start PHP-FPM
CMD ["php-fpm"]