# Base images
FROM composer:2 as composer
FROM php:7.4.33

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

# Debian 11 (bullseye), le socle de cette image, a quitté les miroirs courants : l'index
# de `debian-security` y répond encore, mais les paquets qu'il annonce renvoient 404.
# Ils sont servis par archive.debian.org. Une archive ne signe plus de nouvel index,
# d'où la date de validité ignorée ; les signatures, elles, restent vérifiées.
RUN sed -i 's|http://deb.debian.org/|http://archive.debian.org/|' /etc/apt/sources.list && \
    echo 'Acquire::Check-Valid-Until "false";' > /etc/apt/apt.conf.d/99archive

# Install additional packages and PHP extensions
RUN apt-get update && apt-get install -y bash curl gettext git make zip && docker-php-ext-install -j$(nproc) opcache pdo_mysql

# Copy application sources to container
COPY --chown=musiqueapproximative:musiqueapproximative ./src /usr/local/src

USER musiqueapproximative:musiqueapproximative
