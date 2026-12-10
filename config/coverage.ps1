$env:XDEBUG_MODE = 'coverage'
& php vendor/bin/phpunit --coverage-html var/coverage --coverage-text
Remove-Item Env:XDEBUG_MODE
