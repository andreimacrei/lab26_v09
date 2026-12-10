$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot/..
$php = 'C:\php84\php.exe'
$path = 'src/Domain/Raport.php'
$backup = [IO.File]::ReadAllText((Join-Path (Get-Location) $path))
try {
    Copy-Item fixtures/Raport.before.txt $path -Force
    & $php vendor/bin/php-cs-fixer check $path --diff
    & $php vendor/bin/php-cs-fixer fix $path
    & $php vendor/bin/php-cs-fixer check $path --diff
} finally {
    [IO.File]::WriteAllText((Join-Path (Get-Location) $path), $backup, (New-Object Text.UTF8Encoding($false)))
}
& $php vendor/bin/php-cs-fixer check --diff
& $php vendor/bin/phpunit
