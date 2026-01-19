run: ## run test
	FOUNDRY_FAKER_SEED=924691 vendor/bin/phpunit

cache-clear: ## drops all caches
	git clean -xffd var

