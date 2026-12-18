# Pintasan. Di Windows tanpa make, pakai perintah di sebelah kanan.
.PHONY: setup run test seed

setup:  ## composer install && composer run setup
	composer install
	composer run setup

run:    ## php artisan serve
	php artisan serve

test:   ## php artisan test
	php artisan test

seed:   ## php artisan migrate:fresh --seed
	php artisan migrate:fresh --seed
