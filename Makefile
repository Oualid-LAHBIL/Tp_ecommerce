start:
	docker compose up -d

stop:
	docker compose down

install-packages:
	docker compose exec php composer install

enter:
	docker compose exec $(service) sh

init-database:
	docker compose exec php php bin/console doctrine:database:drop --force --if-exists
	docker compose exec php php bin/console doctrine:database:create
	docker compose exec php php bin/console doctrine:migrations:migrate -n
	docker compose exec php php bin/console app:load-sample-data

install:
	docker compose up -d
	docker compose exec php composer install
	docker compose exec php php bin/console doctrine:database:create --if-not-exists
	docker compose exec php php bin/console doctrine:migrations:migrate -n
	docker compose exec php php bin/console app:load-sample-data
