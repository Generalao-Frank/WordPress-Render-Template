FROM wordpress:latest

# Copy the starter theme into the WordPress image.
COPY --chown=www-data:www-data wp-content/themes/my-theme/ /usr/src/wordpress/wp-content/themes/my-theme/
