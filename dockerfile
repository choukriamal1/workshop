# construire l image

# image de depart 
FROM php:8.3-apache
# L'image officielle n'a pas le pilote MySQL de PDO : on l'ajoute.

# run execute une commande
# docker-php-ext-install install les extentions 
RUN docker-php-ext-install pdo_mysql