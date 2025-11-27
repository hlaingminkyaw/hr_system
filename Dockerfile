# Use PHP 8.0
FROM php:8.2-fpm

ARG DEBIAN_FRONTEND=noninteractive

#If /etc/apt/sources.list file is missing, recreate it with default values
RUN echo "deb http://deb.debian.org/debian bookworm main" > /etc/apt/sources.list && \
    echo "deb http://deb.debian.org/debian bookworm-updates main" >> /etc/apt/sources.list && \
    echo "deb http://security.debian.org/debian-security bookworm-security main" >> /etc/apt/sources.list

# Install common php extension dependencies
RUN sed -i 's|http://deb.debian.org/debian|https://mirror.djvg.sg/debian|g' /etc/apt/sources.list && \
    apt-get update && apt-get install -y \
    bash \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    zlib1g-dev \
    libzip-dev \
    unzip \
    libonig-dev 

# Install PHP extensions
# Install GD extension dependencies
RUN docker-php-ext-configure gd --with-freetype --with-jpeg



# Install PHP extensions
RUN docker-php-ext-install -j$(nproc) pdo_mysql mbstring exif pcntl bcmath zip gd

# Set the working directory
WORKDIR /var/www/laundry_hr

# Copy source code
COPY . /var/www/laundry_hr





# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy composer files and install dependencies
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-scripts --no-autoloader


# Copy the rest of the application
# COPY . .

# Run composer dump-autoload after copying application files
RUN composer dump-autoload --optimize

# Change ownership and permissions
RUN chown -R www-data:www-data /var/www/laundry_hr/storage && \
    chmod -R 775 /var/www/laundry_hr/storage

#create .env
RUN cp .env.example .env

#create key for .env
RUN php artisan key:generate


# Set the default command to run php-fpm
CMD ["php-fpm"]

