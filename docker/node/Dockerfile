FROM node:22-alpine

WORKDIR /var/www/html

RUN apk add --no-cache \
    php84 \
    php84-cli \
    php84-phar \
    php84-openssl \
    php84-mbstring \
    php84-tokenizer \
    php84-xml \
    php84-ctype \
    php84-json \
    php84-fileinfo \
    php84-dom \
    php84-session \
    php84-pdo \
    php84-pdo_pgsql \
    php84-curl \
    php84-zip \
    php84-iconv \
    php84-intl \
    php84-simplexml \
    php84-xmlwriter \
    php84-sodium \
    php84-pecl-redis \
    bash \
    git \
    unzip \
    curl

RUN ln -sf /usr/bin/php84 /usr/bin/php

CMD ["sh"]