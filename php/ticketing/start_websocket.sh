#!/bin/bash
cd /var/www/drc.simcmbonline.com/public_html/erp/php/ticketing
composer install
php websocket_server.php