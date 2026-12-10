$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
$php = 'C:\php84\php.exe'
$env:Path = "C:\php84;$env:Path"
& $php .composer-tools/composer.phar install --working-dir=framework --no-interaction
if ($LASTEXITCODE -ne 0) { throw 'Instalarea Laravel a esuat.' }
if (!(Test-Path framework/.env)) {
    Copy-Item framework/.env.example framework/.env
    & $php framework/artisan key:generate
    if ($LASTEXITCODE -ne 0) { throw 'Generarea cheii a esuat.' }
}
& $php framework/vendor/bin/phpunit -c framework/phpunit.xml --testdox
if ($LASTEXITCODE -ne 0) { throw 'Testele Laravel necesita verificare.' }
