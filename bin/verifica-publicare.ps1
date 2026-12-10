param([string]$Base = 'http://localhost:8080')
foreach ($path in @('/health','/.env','/composer.json','/src/Domain/Date.php')) {
    $code = curl.exe --silent --output NUL --write-out '%{http_code}' "$Base$path"
    Write-Host "$path : HTTP $code"
}
