$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot/..
$php = 'C:\php84\php.exe'
$env:XDEBUG_MODE = 'coverage'
try {
    & $php vendor/bin/phpunit --filter 'ComandaCovoareTest|TarifeTest|ConvertorTest|DepozitTest|AnalizaTest|ConfigTest' --coverage-html var/coverage-inainte --coverage-text
    & $php vendor/bin/phpunit --coverage-html var/coverage --coverage-text
} finally { Remove-Item Env:XDEBUG_MODE -ErrorAction SilentlyContinue }
