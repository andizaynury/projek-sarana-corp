FROM php:8.3-cli
WORKDIR /app
COPY . .
# Railway mengisi variabel PORT otomatis
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8080} -t public"]
