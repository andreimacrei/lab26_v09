Set-Location $PSScriptRoot
if (Test-Path 'C:\php84\conf.d\99-xdebug.ini') { $env:PHP_INI_SCAN_DIR = 'C:\php84\conf.d' }
& 'C:\php84\php.exe' -S localhost:8000 -t public bin/router.php
