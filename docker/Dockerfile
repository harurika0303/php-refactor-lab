FROM php:8.2-cli

# PostgreSQL クライアントと開発ツールをインストール
RUN apt-get update && apt-get install -y \
    postgresql-client \
    git \
    curl \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# PHP PDO PostgreSQL extension をインストール
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Composer をインストール
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 作業ディレクトリを設定
WORKDIR /app

# いくつかの有用な PHP extensions をインストール
RUN docker-php-ext-install \
    opcache

# pcov (コードカバレッジドライバー) をインストール
RUN pecl install pcov \
    && docker-php-ext-enable pcov

# php.ini を設定
RUN echo 'memory_limit = 512M' >> /usr/local/etc/php/conf.d/php.ini \
    && echo 'pcov.enabled = 1' >> /usr/local/etc/php/conf.d/php.ini

# Docker エントリーポイントをコピー
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["/bin/bash"]
