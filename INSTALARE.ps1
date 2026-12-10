$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
$php = 'C:\php84\php.exe'
if (!(Test-Path $php)) { throw 'PHP 8.4 nu a fost gasit in C:\php84.' }
& $php -v
$modules = & $php -m
foreach ($module in @('PDO','pdo_sqlite','mbstring','dom','xml','xmlwriter','openssl','curl')) {
    if ($modules -notcontains $module) { throw "Activati extensia $module in C:\php84\php.ini." }
}
New-Item -ItemType Directory -Force .composer-tools,var,var/log | Out-Null
if (!(Test-Path .composer-tools/composer.phar)) {
    $old = Join-Path $PSScriptRoot '..\lab24_v09\.composer-tools\composer.phar'
    if (Test-Path $old) { Copy-Item $old .composer-tools/composer.phar }
    else {
        Invoke-WebRequest 'https://getcomposer.org/installer' -OutFile .composer-tools/setup.php
        $expected = (Invoke-RestMethod 'https://composer.github.io/installer.sig').Trim().ToLowerInvariant()
        $actual = (Get-FileHash .composer-tools/setup.php -Algorithm SHA384).Hash.ToLowerInvariant()
        if ($expected -ne $actual) { throw 'Semnatura instalatorului Composer nu corespunde.' }
        & $php .composer-tools/setup.php --install-dir=.composer-tools --filename=composer.phar
        if ($LASTEXITCODE -ne 0) { throw 'Instalare Composer esuata.' }
        Remove-Item .composer-tools/setup.php
    }
}
$env:Path = "C:\php84;$env:Path"
& $php .composer-tools/composer.phar install --no-interaction
if ($LASTEXITCODE -ne 0) { throw 'Instalarea dependentelor a esuat.' }
if (!(Test-Path .env)) {
    $db = (Join-Path $PSScriptRoot 'var\fibra.sqlite').Replace('\','/')
    @("APP_ENV=dev","APP_DEBUG=true","COVOR_DB_DSN=`"sqlite:$db`"","COVOR_DB_USER=","COVOR_DB_PASS=","COVOR_USCARE_ORE=48") | Set-Content -Encoding ascii .env
}
& $php bin/migrate.php
if ($LASTEXITCODE -ne 0) { throw 'Migrarea a esuat.' }
& $php vendor/bin/php-cs-fixer fix
if ($LASTEXITCODE -ne 0) { throw 'Fixer a esuat.' }
& $php .composer-tools/composer.phar check
if ($LASTEXITCODE -ne 0) { throw 'Composer check necesita verificare.' }
Write-Host 'Gata. Porniti START.ps1 intr-un terminal separat.'
