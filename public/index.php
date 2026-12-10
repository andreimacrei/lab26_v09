<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

use SpalatorieCovoare\Domain\ComandaCovoare;
use SpalatorieCovoare\Infrastructure\DepozitComenziCovoare;
use Throwable;

require dirname(__DIR__) . '/vendor/autoload.php';
$root = dirname(__DIR__);
$debug = false;
ini_set('display_errors', '0');
set_exception_handler(static function (Throwable $e) use (&$debug, $root): void {
    $id = bin2hex(random_bytes(4));
    if (!is_dir($root . '/var/log')) {
        mkdir($root . '/var/log', 0770, true);
    }
    error_log(sprintf("[%s] %s %s: %s în %s:%d\n", date('Y-m-d H:i:s'), $id, $e::class, str_replace(["\r", "\n"], ' ', $e->getMessage()), $e->getFile(), $e->getLine()), 3, $root . '/var/log/spalatoriecovoare.log');
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="/style.css"><main><h1>O mică întrerupere.</h1><p>Încearcă din nou. Referință: ' . e($id) . '</p>';
    if ($debug) {
        echo '<pre>' . e((string) $e) . '</pre>';
    }
    echo '</main>';
});
function e(string|int $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function jsonResponse(array $data, int $status): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path === '/health') {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
        header('Allow: GET');
        jsonResponse(['error' => 'Metodă nepermisă'], 405);
    }
    try {
        $config = Config::load($root);
        $pdo = $config->pdo();
        $pdo->query('SELECT COUNT(*) FROM comenzi_covoare');
        jsonResponse(['status' => 'ok', 'db' => 'ok', 'versiune' => trim(file_get_contents($root . '/VERSION') ?: '1.0.0'), 'php' => PHP_VERSION], 200);
    } catch (Throwable) {
        jsonResponse(['status' => 'eroare', 'db' => 'eroare', 'versiune' => trim(file_get_contents($root . '/VERSION') ?: '1.0.0'), 'php' => PHP_VERSION], 503);
    }
}
$config = Config::load($root);
$debug = $config->debug();
if ($path === '/test-eroare' && $config->get('APP_ENV') === 'dev') {
    throw new \RuntimeException('Incident demonstrativ pentru laborator.');
}
if ($path === '/api/comenzi-covoare') {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        jsonResponse(['error' => 'Metodă nepermisă'], 405);
    }
    try {
        $data = json_decode(file_get_contents('php://input') ?: '', true, 512, JSON_THROW_ON_ERROR);
    } catch (\JsonException) {
        jsonResponse(['error' => 'JSON invalid'], 400);
    }
    if (!is_array($data) || !is_int($data['metriPatrati'] ?? null) || !is_bool($data['laDomiciliu'] ?? null) || !is_int($data['vizite'] ?? 0) || ($data['vizite'] ?? 0) < 0 || ($data['metriPatrati'] ?? 0) < 2 || ($data['metriPatrati'] ?? 0) > 300) {
        jsonResponse(['error' => 'Date invalide: suprafața între 2 și 300, domiciliu boolean, vizite întreg nenegativ.'], 422);
    }
    jsonResponse(['metriPatrati' => $data['metriPatrati'], 'laDomiciliu' => $data['laDomiciliu'], 'cost' => (new ComandaCovoare())->cost($data['metriPatrati'], $data['laDomiciliu'], $data['vizite'] ?? 0)], 201);
}
if (!in_array($path, ['/', '/calculator', '/comenzi', '/laborator'], true)) {
    http_response_code(404);
    echo 'Pagina nu există.';
    exit;
}
header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self'; frame-ancestors 'none'");
$rows = $path === '/comenzi' ? (new DepozitComenziCovoare($config->pdo()))->lista() : [];
?><!doctype html>
<html lang="ro"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FIBRA 09 | Atelier de covoare</title><link rel="stylesheet" href="/style.css"><script src="/app.js" defer></script></head><body>
<header><a class="logo" href="/"><span class="mark">F</span><span>FIBRA<span class="tiny"> ATELIER / 09</span></span></a><nav><?php foreach (['/' => 'Acasă', '/calculator' => 'Calculator', '/comenzi' => 'Registru', '/laborator' => 'Laborator'] as $url => $label): ?><a class="<?= $path === $url ? 'active' : '' ?>" href="<?= e($url) ?>"><?= e($label) ?></a><?php endforeach; ?></nav><span class="edition">EST. 2026 · V09</span></header>
<main>
<?php if ($path === '/'): ?>
<section class="hero"><div><p class="eyebrow">01 / ÎNGRIJIREA TEXTURILOR</p><h1>Fiecare fibră.<br><em>Un nou început.</em></h1><p class="intro">Atelier digital pentru curățarea covoarelor. Calculează transparent costul, descoperă regulile de fidelitate și urmărește registrul de lucru.</p><a class="button" href="/calculator">Calculează prețul <span>↗</span></a><a class="textlink" href="/comenzi">Registrul comenzilor →</a></div><div class="art"><img src="/covor.svg" alt="Covor geometric cu motive țesute"><div class="artnote"><span>FIBRA / MODEL 009</span><span>ȚESĂTURĂ · RITM · GRIJĂ</span></div></div></section>
<section class="metrics"><article><span>01 / TARIF DE BAZĂ</span><strong>50 <small>lei</small></strong><p>+25 lei pentru fiecare m²</p></article><article><span>02 / CANTITATE</span><strong>−10<small>%</small></strong><p>De la 30 m²</p></article><article><span>03 / FIDELITATE</span><strong>−3<small>%</small></strong><p>De la 20 vizite anterioare</p></article><article><span>04 / LOGISTICĂ</span><strong>80 <small>lei</small></strong><p>Ridicare și livrare</p></article></section>
<section class="materials"><div><p class="eyebrow">MATERIALE / COLECȚIE</p><h2>Texturi, nu doar suprafețe.</h2></div><div class="swatches"><div><i class="wool"></i>Lână</div><div><i class="silk"></i>Mătase</div><div><i class="synthetic"></i>Sintetic</div></div></section>
<?php elseif ($path === '/calculator'): ?>
<p class="eyebrow">02 / ESTIMARE</p><h1>Prețul, <em>la vedere.</em></h1><div class="split"><form id="calculator" class="panel"><h2>Fișa de calcul</h2><label>Suprafață (m²)<input id="metri" type="number" min="2" max="300" value="32" required></label><label>Vizite anterioare<input id="vizite" type="number" min="0" max="1000000" value="0" required></label><label class="check"><input id="domiciliu" type="checkbox" checked> Ridicare și livrare la domiciliu</label><button class="button">Calculează costul ↗</button><p id="calc-error" role="alert"></p></form><article class="receipt"><p class="eyebrow">BON ESTIMATIV / F09</p><h2>Cost total</h2><strong id="total">—</strong><p id="detalii">Completează fișa și calculează.</p><hr><p>Reducerea de cantitate → fidelitate → transport. Calcul efectuat pe server, în lei întregi.</p><p class="tiny">ESTIMARE · NU ESTE O PLATĂ</p></article></div>
<?php elseif ($path === '/comenzi'): ?>
<p class="eyebrow">03 / REGISTRU OPERAȚIONAL</p><h1>Arhiva <em>atelierului.</em></h1><section class="panel"><h2>Comenzi de lucru</h2><p>Primele 100 de înregistrări din SQLite, ordonate după cod.</p><div class="tablewrap"><table><thead><tr><th>Cod</th><th>Material</th><th>Cost (lei)</th><th>Suprafață (m²)</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= e($r['cod']) ?></td><td><span class="tag"><?= e($r['categorie']) ?></span></td><td><?= e($r['valoare']) ?></td><td><?= e($r['durata']) ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php else: ?>
<p class="eyebrow">04 / CALITATEA CODULUI</p><h1>Atelierul <em>tehnic.</em></h1><div class="split"><section class="panel"><h2>Diagnostic real</h2><p>Verifică API-ul și conexiunea la baza de date.</p><button class="button" id="health">Verifică /health</button><pre id="health-result">Apasă pentru verificare.</pre></section><section class="panel"><h2>Instrumente</h2><p>Xdebug · PHPUnit · PHPStan · PHP-CS-Fixer</p><p>SQLite · Composer · GitHub Actions · Laravel 13</p><p>Uscare minimă: <?= e($config->get('COVOR_USCARE_ORE')) ?> ore.</p><a class="textlink" href="/health">JSON health →</a></section></div>
<?php endif; ?>
</main><footer><span>FIBRA 09 / MACREI ANDREI · IT2501</span><span>LAB26 · V<?= e(trim(file_get_contents($root . '/VERSION') ?: '1.0.0')) ?></span></footer></body></html>
