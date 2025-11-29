#!/usr/bin/env bash
set -e

# start php-fpm (background)
php-fpm -D

# start nginx in foreground
nginx -g "daemon off;"
