# Base images
FROM composer:2 as composer
FROM php:8.3.38-cli-bookworm

# Set working directory
WORKDIR /usr/local/src

# Set default timezone
RUN ln -sf /usr/share/zoneinfo/Europe/Paris /etc/localtime && \
    echo "date.timezone = Europe/Paris" > /usr/local/etc/php/php.ini

# Install Composer
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

# Installation et configuration de fixuid
# https://github.com/boxboat/fixuid
RUN addgroup --gid 1000 musiqueapproximative && \
    adduser --uid 1000 --ingroup musiqueapproximative --home /home/musiqueapproximative --shell /bin/sh --disabled-password --gecos "" musiqueapproximative && \
    curl -SsL https://github.com/boxboat/fixuid/releases/download/v0.4/fixuid-0.4-linux-amd64.tar.gz | tar -C /usr/local/bin -xzf - && \
    chown root:root /usr/local/bin/fixuid && \
    chmod 4755 /usr/local/bin/fixuid && \
    mkdir -p /etc/fixuid && \
    printf "user: musiqueapproximative\ngroup: musiqueapproximative\n" > /etc/fixuid/config.yml

# Install additional packages and PHP extensions
RUN apt-get update && apt-get install -y bash curl gettext git make zip && docker-php-ext-install -j$(nproc) opcache pdo_mysql

# PCOV mesure la couverture des tests (mise run couverture). Éteint le reste du temps.
RUN pecl install pcov-1.0.12 && docker-php-ext-enable pcov && \
    echo "pcov.enabled = 0" >> /usr/local/etc/php/conf.d/docker-php-ext-pcov.ini

# Copy application sources to container
COPY --chown=musiqueapproximative:musiqueapproximative ./src /usr/local/src

USER musiqueapproximative:musiqueapproximative
