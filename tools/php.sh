#!/bin/sh
# PHP de MAMP conectado a su MySQL.
exec /Applications/MAMP/bin/php/php8.3.30/bin/php -d mysqli.default_socket=/Applications/MAMP/tmp/mysql/mysql.sock "$@"
