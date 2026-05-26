FROM webdevops/php-apache:debian-7

ENV WEB_DOCUMENT_ROOT=/app/public

COPY public/ /app/public/
COPY app/ /app/app/

RUN printf '<Directory "/app/public">\n    AllowOverride All\n    Order allow,deny\n    Allow from all\n</Directory>\n' \
    > /opt/docker/etc/httpd/vhost.common.d/10-app.conf
