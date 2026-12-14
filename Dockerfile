FROM php:8.2-apache
COPY . /var/www/html/
RUN mkdir -p /var/www/html/data && echo 'Require all denied' > /var/www/html/data/.htaccess && echo '[]' > /var/www/html/data/submissions.json && chown -R www-data:www-data /var/www/html/data && chmod -R 775 /var/www/html/data
RUN a2enmod rewrite && sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
# Make Apache listen on the port the cloud platform provides (Render/Railway use $PORT)
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf
EXPOSE 10000
