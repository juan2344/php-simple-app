# Dockerfile - PHP simple con servidor embebido
FROM php:8.2-cli
WORKDIR /var/www/html
COPY index.php /var/www/html/index.php
EXPOSE 80
CMD ["php", "-S", "0.0.0.0:80", "-t", "/var/www/html/"]
