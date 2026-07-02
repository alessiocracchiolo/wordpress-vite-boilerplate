# Change the rights so media / plugins / themes are possible to upload and install
echo Chown www-data...
chown -R www-data:www-data /var/www/html/wp-content
chmod a+rwx -R /var/www/html/wp-content
echo Chown www-data done!

# Main CMD from https://git.io/fj4Fe
apache2-foreground
