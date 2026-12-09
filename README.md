# SOSVAN PROJECT

### Requirements:
* php 8.2
* composer v2
* docker

### Run following commands in root directory to setup project:
* npm i
* composer install
* alias sail='[ -f sail ] && sh sail || sh vendor/bin/sail'
* sail up -d
* sail artisan migrate --seed


* to add dummy data for cities run:
* sail artisan db:seed --class=CitySeeder
* to import translations:
* sail artisan translation:import
* to storage link:
* sail artisan storage:link
* for cron jobs worker:
* sail artisan queue:work

