FROM wordpress:php8.3-apache
COPY uploads.ini /usr/local/etc/php/conf.d/uploads.ini
# Locks the first-time setup pages to the addresses in INSTALL_ALLOW_IPS.
ENV INSTALL_ALLOW_IPS=127.0.0.1
COPY install-lock.conf /etc/apache2/conf-enabled/zz-install-lock.conf
RUN a2enmod remoteip
COPY theme/chocomame /usr/src/chocomame-theme
COPY mu-plugins /usr/src/site-mu-plugins
COPY docker-entrypoint-theme.sh /usr/local/bin/docker-entrypoint-theme.sh
ENTRYPOINT ["docker-entrypoint-theme.sh"]
CMD ["apache2-foreground"]
