FROM php:8.2-apache

# Copy project files into Apache document root
COPY . /var/www/html/

# Expose default HTTP port
EXPOSE 80

# Bind Apache to Render's dynamic $PORT (falls back to 80 locally)
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT:-80}/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
