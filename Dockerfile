FROM php:8.4-cli

RUN apt-get update \
    && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install sqlite3 pdo-sqlite \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /app

COPY src/ /app/

EXPOSE 80

CMD ["php", "-S", "0.0.0.0:80", "-t", "/app"]
