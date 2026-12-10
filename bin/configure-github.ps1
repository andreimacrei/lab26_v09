param([Parameter(Mandatory=$true)][string]$Repository)
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot/..
if ($Repository -notmatch '^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$') { throw 'Formatul este utilizator/repository.' }
$badge = "[![CI Lab26](https://github.com/$Repository/actions/workflows/ci.yml/badge.svg)](https://github.com/$Repository/actions/workflows/ci.yml)"
$p = Join-Path (Get-Location) README.md
$content = [IO.File]::ReadAllText($p).Replace('<!-- BADGE-CI -->', $badge)
[IO.File]::WriteAllText($p,$content,(New-Object Text.UTF8Encoding($false)))
if ((git remote) -contains 'origin') { git remote set-url origin "https://github.com/$Repository.git" } else { git remote add origin "https://github.com/$Repository.git" }
git add README.md
git commit -m "docs: insigna CI si repository"
