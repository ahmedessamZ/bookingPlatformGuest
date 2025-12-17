# Use the official PHP image as the base
FROM php:8.2-fpm

# Set working directory
WORKDIR /var/www

# Install system dependencies
RUN apt-get update && apt-get install -y \
    apt-transport-https \
    build-essential \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    unzip \
    curl \
    nano \
    cron \
    supervisor \
    sudo \
    dos2unix \
    procps \
    git \
    ffmpeg \
    libmagickwand-dev \
    libicu-dev

# Clear the cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql zip exif pcntl

# Install and configure intl extension
RUN docker-php-ext-install intl

# If the application requires image manipulation or you are using libraries such as Intervention Image or other similar packages
RUN docker-php-ext-configure gd --with-freetype --with-jpeg

# This command installs the gd extension, using multiple cores (-j$(nproc)) to speed up the compilation process based on the number of available CPU cores
# This extension is commonly required for image-related operations, such as resizing, cropping, and generating CAPTCHA images
RUN docker-php-ext-install -j$(nproc) gd

RUN pecl install -o -f redis &&  rm -rf /tmp/pear &&  docker-php-ext-enable redis

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Clear Composer cache
RUN composer clear-cache

# Copy php.ini configuration file
COPY ./docker/php/php.ini /usr/local/etc/php/php.ini

# Copy existing application directory contents
COPY . /var/www
# configrations
COPY ./docker/php/supervisord/supervisord.conf /etc/supervisor
COPY ./docker/php/supervisord/scripts/* /etc/supervisor/conf.d/
COPY ./docker/php/crons/* /etc/cron.d/

# Set ownership and permissions for the storage and bootstrap/cache directories
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 777 /var/www/storage /var/www/bootstrap/cache
RUN touch /var/log/cron.log
RUN touch /var/www/storage/logs/crontab.log
RUN touch /var/www/storage/logs/supervisord.log
# fix encruption of schedule
RUN dos2unix /etc/cron.d/schedule
# add schedule to crontab
RUN crontab /etc/cron.d/schedule
RUN service cron restart
# The EXPOSE instruction in a Dockerfile is used to inform Docker that the container will listen on the specified network port at runtime
# The container will make port 9000 available for connections, which is the default port for PHP-FPM
EXPOSE 9000

# Add the cron job file and supervisor config
COPY ./docker/cronjobs/cronjobs /etc/cron.d/laravel-cron
COPY ./docker/supervisor/supervisord.conf /etc/supervisord.conf

# Set permissions for cron file
RUN chmod 0644 /etc/cron.d/laravel-cron

# Make sure the cron job runs
RUN crontab /etc/cron.d/laravel-cron

# The CMD instruction in a Dockerfile specifies the command that will be executed when a container starts
# In this case, the command is php-fpm, which stands for PHP FastCGI Process Manager. It runs the PHP server process and listens for incoming requests, typically from a web server like Nginx.
# php-fpm is responsible for handling PHP code execution. It acts as an application server that listens for incoming FastCGI requests from Nginx or Apache, executes the PHP scripts, and returns the output.
CMD ["php-fpm"]

# Start cron and supervisord
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]
