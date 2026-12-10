$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
New-Item -ItemType Directory -Force var/tls,var/log | Out-Null
$env:OPENSSL_CONF = 'C:\xampp\apache\conf\openssl.cnf'
if (!(Test-Path var/tls/local.crt)) {
    & 'C:\xampp\apache\bin\openssl.exe' req -x509 -newkey rsa:2048 -sha256 -nodes -days 30 -keyout var/tls/local.key -out var/tls/local.crt -subj '/CN=spalatorie-covoare.local' -addext 'subjectAltName=DNS:spalatorie-covoare.local,DNS:localhost,IP:127.0.0.1'
    if ($LASTEXITCODE -ne 0) { throw 'Certificatul nu a fost creat.' }
}
Set-Content -Encoding ascii var/opcache-benchmark.ini 'opcache.enable=1'
& docker compose up -d --build
if ($LASTEXITCODE -ne 0) { throw 'Docker compose a esuat.' }
& docker compose exec -T php chown -R www-data:www-data /app/var
& docker compose exec -T -u www-data php php bin/migrate.php
if ($LASTEXITCODE -ne 0) { throw 'Migrarea Docker a esuat.' }
& curl.exe --cacert var/tls/local.crt --resolve spalatorie-covoare.local:8443:127.0.0.1 https://spalatorie-covoare.local:8443/health
