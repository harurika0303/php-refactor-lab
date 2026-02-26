#!/bin/bash
set -e

# Composer の依存をインストール（composer.lock がない場合のみ）
if [ ! -f /app/composer.lock ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --no-progress
else
    echo "Installing from composer.lock..."
    composer install --no-interaction --no-progress
fi

# 指定されたコマンドを実行
exec "$@"
