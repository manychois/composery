# syntax=docker/dockerfile:1

FROM php:8.5-cli

# pcntl is required by PHPUnit's enforceTimeLimit feature.
RUN docker-php-ext-install pcntl

WORKDIR /app

# vendor/, src/, tests/, and phpunit.xml are all bind-mounted at runtime via
# docker-compose — nothing from the host is baked into this image.
CMD ["vendor/bin/phpunit", "--testsuite", "unit", "--no-coverage"]
