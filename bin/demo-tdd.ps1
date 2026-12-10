$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot/..
$php = 'C:\php84\php.exe'
$path = 'src/Domain/ComandaCovoare.php'
$backup = [System.IO.File]::ReadAllText((Join-Path (Get-Location) $path))
try {
    $red = git log --all --format=%H --grep='test(s13):' -1
    $green = git log --all --format=%H --grep='feat(s13):' -1
    if (!$red -or !$green) { throw 'Istoricul Git lipseste.' }
    foreach ($step in @(@('ROSU',$red),@('VERDE',$green))) {
        git restore --source=$($step[1]) --worktree -- $path
        if ($LASTEXITCODE -ne 0) { throw 'Git restore a esuat.' }
        Write-Host $step[0]
        & $php vendor/bin/phpunit --filter FidelitateTest --testdox
    }
} finally {
    [IO.File]::WriteAllText((Join-Path (Get-Location) $path), $backup, (New-Object Text.UTF8Encoding($false)))
}
Write-Host 'REFACTOR'
& $php vendor/bin/phpunit --testdox
