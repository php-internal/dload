ARG COMPOSER_VERSION="2.8.4"

# Built from `.github/bin-builder` by `.github/workflows/build-bin-builder.yml`.
ARG BUILDER_IMAGE="ghcr.io/php-internal/dload/bin-builder:1"

FROM ${BUILDER_IMAGE} AS builder

# Define build arguments for target platform
ARG TARGET_OS="linux"
ARG TARGET_ARCH="x86_64"
ARG VERSION="latest"

WORKDIR /app

# Copy source code
COPY . .

RUN composer install --no-dev --prefer-dist --ignore-platform-reqs

# The binary ships Guzzle as its HTTP client; the PHAR and Composer installs pick theirs at runtime.
RUN composer require guzzlehttp/guzzle:~7.0 --update-no-dev --prefer-dist --ignore-platform-reqs --no-interaction --no-progress

# Create build directories
RUN mkdir -p .build/phar .build/bin

# Build PHAR file
RUN /usr/local/bin/box compile -v

RUN mkdir -p ./buildroot/bin
RUN cp /build-tools/build/bin/micro.sfx ./buildroot/bin
# Combine micro.sfx with the PHAR to create the final binary
RUN /build-tools/static-php-cli/bin/spc micro:combine .build/phar/dload.phar --output=.build/bin/dload
RUN chmod +x .build/bin/dload

# Copy to output with appropriate naming including version
RUN mkdir -p /.output
RUN cp .build/bin/dload /.output/dload

# Set default entrypoint (without version in name)
ENTRYPOINT ["/.output/dload"]
