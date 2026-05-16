FROM php:8.2-alpine

# Прописываем корректные адреса зеркал Яндекса для Alpine репозиториев
RUN echo "https://mirror.yandex.ru/mirrors/alpine/v3.19/main" > /etc/apk/repositories && \
    echo "https://mirror.yandex.ru/mirrors/alpine/v3.19/community" >> /etc/apk/repositories

# Запускаем обновление индексов и установку утилит
RUN apk update && apk add --no-cache git zip unzip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
CMD ["php", "-S", "0.0.0.0:80"]