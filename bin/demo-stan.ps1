$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot/..
$php = 'C:\php84\php.exe'
$path = 'src/Domain/Analiza.php'
$backup = [IO.File]::ReadAllText((Join-Path (Get-Location) $path))
try {
    Copy-Item fixtures/Analiza.before.txt $path -Force
    foreach ($level in @(1,3,8)) {
        Write-Host "NIVEL $level"
        & $php vendor/bin/phpstan analyse $path --level=$level --no-progress --error-format=table
    }
} finally {
    [IO.File]::WriteAllText((Join-Path (Get-Location) $path), $backup, (New-Object Text.UTF8Encoding($false)))
}
& $php vendor/bin/phpstan analyse --no-progress
