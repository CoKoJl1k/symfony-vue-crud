#!/bin/bash
exec php -d "extension=/home/user/pdo_sqlite.so" "$@"
