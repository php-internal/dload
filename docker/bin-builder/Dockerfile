# Builder of the Linux dload binary: Composer and Box build the phar, and static-php-cli combines it
# with the micro.sfx prebuilt here. The image is built by `.github/workflows/build-bin-builder.yml`
# and pulled by the release `Dockerfile`, which expects the paths below.

ARG PHP_VERSION=8.4

FROM composer:2 AS composer
FROM php:${PHP_VERSION}-cli-alpine

# static-php-cli 3 reworked its CLI; the commands below are those of 2.x.
ARG SPC_VERSION=2.8.5
ARG BOX_VERSION=4.7.1
ARG MICRO_PHP_VERSION=8.4
ARG PHP_EXTENSIONS=ctype,curl,dom,filter,libxml,mbstring,phar,simplexml,sockets,tokenizer,xml,xmlwriter,zip,zlib

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN apk add --no-cache bash file git unzip upx wget

COPY --from=composer /usr/bin/composer /usr/bin/composer

WORKDIR /build-tools

RUN git clone --depth 1 --branch "${SPC_VERSION}" https://github.com/crazywhalecc/static-php-cli.git \
    && composer install --no-dev -d /build-tools/static-php-cli \
    && chmod +x static-php-cli/bin/spc

RUN wget -O /usr/local/bin/box "https://github.com/box-project/box/releases/download/${BOX_VERSION}/box.phar" \
    && chmod +x /usr/local/bin/box

ENV PATH="/build-tools/static-php-cli/bin:$PATH"

RUN cd /build-tools/static-php-cli \
    && ./bin/spc install-pkg upx \
    && ./bin/spc download micro --for-extensions="${PHP_EXTENSIONS}" --with-php="${MICRO_PHP_VERSION}" --prefer-pre-built \
    && ./bin/spc doctor --auto-fix \
    && ./bin/spc build "${PHP_EXTENSIONS}" --build-micro --with-upx-pack

RUN mkdir -p /build-tools/build/bin /build-tools/build/phar \
    && cp /build-tools/static-php-cli/buildroot/bin/micro.sfx /build-tools/build/bin/

# Fails the image when micro.sfx lacks an extension dload needs at run time.
# `micro:combine` takes micro.sfx from `./buildroot/bin`.
COPY check-extensions.php /tmp/check-extensions.php
RUN cd /build-tools/static-php-cli \
    && ./bin/spc micro:combine /tmp/check-extensions.php --output=/tmp/check-extensions \
    && /tmp/check-extensions "${PHP_EXTENSIONS}" \
    && rm /tmp/check-extensions /tmp/check-extensions.php

CMD ["echo", "dload binary builder"]
