$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot/..
function Invoke-CheckedDocker {
    & docker @args
    if ($LASTEXITCODE -ne 0) { throw 'Comanda Docker a esuat.' }
}
try {
    Set-Content -Encoding ascii var/opcache-benchmark.ini "opcache.enable=0`nopcache.validate_timestamps=1"
    Invoke-CheckedDocker compose exec -T php composer dump-autoload --no-dev
    Invoke-CheckedDocker compose restart php
    Start-Sleep -Seconds 3
    Invoke-CheckedDocker compose exec -T php ab -n 500 -c 10 http://nginx/health | Tee-Object var/ab-inainte.txt
    Set-Content -Encoding ascii var/opcache-benchmark.ini "opcache.enable=1`nopcache.memory_consumption=128`nopcache.validate_timestamps=0"
    Invoke-CheckedDocker compose exec -T php composer dump-autoload --no-dev --classmap-authoritative
    Invoke-CheckedDocker compose restart php
    Start-Sleep -Seconds 3
    Invoke-CheckedDocker compose exec -T php ab -n 500 -c 10 http://nginx/health | Tee-Object var/ab-dupa.txt
} finally {
    Set-Content -Encoding ascii var/opcache-benchmark.ini "opcache.enable=1`nopcache.memory_consumption=128`nopcache.validate_timestamps=0"
}
