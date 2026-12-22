FROM php:8.4-apache

RUN sed -i 's/Options -Indexes/Options +Indexes/' /etc/apache2/conf-available/docker-php.conf
RUN sed -i 's/^#AddDefaultCharset UTF-8/AddDefaultCharset UTF-8/' /etc/apache2/conf-available/charset.conf

COPY <<EOF /etc/apache2/conf-available/no-cache.conf
FileETag None
Header always set Cache-Control "no-store, no-cache, must-revalidate, max-age=0"
Header always set Pragma "no-cache"
Header unset ETag
Header unset Last-Modified
RequestHeader unset If-Modified-Since
RequestHeader unset If-None-Match
EOF

RUN a2enmod headers && a2enconf no-cache

RUN docker-php-ext-install mysqli pdo_mysql

RUN apt-get update \
 && DEBIAN_FRONTEND=noninteractive apt-get install -y mariadb-server mariadb-client-compat \
 && rm -rf /var/lib/mysql/* /var/lib/apt/lists/*

RUN echo "mysqli.default_socket=/var/run/mysqld/mysqld.sock" > /usr/local/etc/php/conf.d/mysql.ini \
 && echo "pdo_mysql.default_socket=/var/run/mysqld/mysqld.sock" >> /usr/local/etc/php/conf.d/mysql.ini

ENV LANG=C.UTF-8

COPY --chmod=755 <<'EOF' /usr/local/bin/start.sh
#!/bin/bash
mkdir -p /var/run/mysqld
chown mysql:mysql /var/run/mysqld /var/lib/mysql

if [ ! -d /var/lib/mysql/mysql ]; then
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql --auth-root-authentication-method=normal --skip-test-db
    FIRST_RUN=1
fi

mariadbd --user=mysql &

if [ "$FIRST_RUN" = 1 ]; then
    until mariadb-admin -uroot ping >/dev/null 2>&1; do sleep 1; done
    mariadb -uroot -e "ALTER USER 'root'@'localhost' IDENTIFIED BY '12341234'"
fi

apache2-foreground &

trap 'kill $(jobs -p)' TERM
wait
wait
EOF

RUN echo "error_reporting = E_ALL & ~E_WARNING" > /usr/local/etc/php/conf.d/errors.ini

WORKDIR /var/www/html

EXPOSE 80

STOPSIGNAL SIGTERM
CMD ["start.sh"]
