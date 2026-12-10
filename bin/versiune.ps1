Set-Location $PSScriptRoot/..
Set-Content -Encoding ascii VERSION '1.0.1'
git add VERSION
git commit -m "release: versiunea 1.0.1 vizibila in aplicatie"
