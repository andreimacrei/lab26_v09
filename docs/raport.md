# Laboratorul nr. 26 — FIBRA 09

Macrei Andrei · IT2501 · Varianta 9 · Spălătorie de covoare

**Stare:** cod și ghid pregătite; dovezile Xdebug, PHPUnit, CI, Laravel, benchmark și publicare se adaugă după rulările reale. Verificările PHP directe de domeniu: 24/24.

## Sarcina 1 – Instalarea și configurarea Xdebug 3

Xdebug: develop pentru mesaje și stivă, debug pentru depanare interactivă. Pornirea are loc la trigger, portul 9003, idekey LAB26_COVOR. În Windows jurnalul este în var/xdebug-v09.log; configurația Linux folosește /tmp/xdebug-v09.log. Pagina xdebug_info() este temporară și nu se publică.

Fișiere: `config/99-xdebug.ini`.

```php
xdebug.mode=develop,debug
xdebug.start_with_request=trigger
xdebug.client_port=9003
xdebug.idekey=LAB26_COVOR
xdebug.log=/tmp/xdebug-v09.log
```

**Figura 1.a – Versiunea PHP și Xdebug în terminal.** Dovadă de atașat după rulare.

**Figura 1.b – Pagina temporară xdebug_info() cu modurile active.** Dovadă de atașat după rulare.

## Sarcina 2 – Composer, PSR-4 și Git

Spațiul de nume SpalatorieCovoare\ este mapat pe src/, iar SpalatorieCovoare\Tests\ pe tests/. Funcția inregistrari() este încărcată prin autoload.files. Datele V-71–V-75 sunt cele din enunț. .gitignore exclude vendor/, .env și var/.

Fișiere: `src/Domain/Date.php`.

```php
function inregistrari(): array
{
    return [
        ['cod' => 'V-71', 'categorie' => 'lână',
         'valoare' => 800, 'durata' => 32],
        // celelalte 4 înregistrări în Date.php
    ];
}
```

**Figura 2 – Înregistrările variantei și istoricul Git.** Dovadă de atașat după rulare.

## Sarcina 3 – Mesajele develop și tipurile stricte

Accesul la cheia absentă valoare_cu_tva produce Warning; execuția continuă. Apelul costUnitar('3') cu strict_types=1 aruncă TypeError și, fără catch, oprește scriptul. Fără strict_types, șirul numeric poate fi convertit la int 3, rezultatul fiind 75. Stiva reală trebuie observată cu Xdebug.

Fișiere: `bin/s03.php`.

```php
echo $inreg[0]['valoare_cu_tva'];
function costUnitar(int $metriPatrati): int
{
    return 25 * $metriPatrati;
}
costUnitar('3');
```

**Figura 3 – Warning și TypeError cu stiva de apeluri Xdebug.** Dovadă de atașat după rulare.

## Sarcina 4 – Depanare pas cu pas

Pentru minim 26, funcția defectă întoarce 2 (32 și 46), iar cea corectă întoarce 3 (32, 46 și 26). La V-74: $r['durata']=26, $minim=26, $n=2. Defectul este operatorul >; corectura este >=. Testul testPragInclusiv verifică rezultatul 3.

Fișiere: `bin/s04.php; src/Domain/Date.php`.

```php
if ($r['durata'] >= $minim) {
    $n++;
}
```

**Figura 4.a – Depanatorul oprit la V-74 și valorile variabilelor.** Dovadă de atașat după rulare.

**Figura 4.b – Rezultatul defect 2 și rezultatul corect 3.** Dovadă de atașat după rulare.

## Sarcina 5 – Breakpoint condiționat și Watch

Algoritmul pornește cu v=52 și k=0. Calculul efectuat local dă k=23 și v=933. Breakpoint-ul se pune după incrementarea lui k, cu expresia $v > 913. Watch conține $k și $v. Ultimul echo se comentează temporar înainte de depanare.

Fișiere: `bin/s05.php`.

```php
while ($v <= 913) {
    $v = (31 * $v + 19) % 1039;
    $k++;
    $oprire = $v;
}
```

**Figura 5.a – Breakpoint condiționat și Watch: k=23, v=933.** Dovadă de atașat după rulare.

**Figura 5.b – Verificarea după restaurarea echo.** Dovadă de atașat după rulare.

## Sarcina 6 – Clasa de domeniu ComandaCovoare

Tariful inițial este 50+25×m². De la 30 m² se scade intdiv(total×10,100). Transportul adaugă 80 lei după reducere. Intervalul valid este 2–300 m²; excepția are mesajul cerut. Extensia de fidelitate este introdusă la sarcina 13.

Fișiere: `src/Domain/ComandaCovoare.php`.

```php
$total = 50 + 25 * $metriPatrati;
if ($metriPatrati >= 30) {
    $total -= $this->reducere($total, 10);
}
return $total + ($laDomiciliu ? 80 : 0);
```

**Figura 6 – Calculul tarifelor și pagina Calculator FIBRA.** Dovadă de atașat după rulare.

## Sarcina 7 – PHPUnit și primele teste

phpunit.xml configurează bootstrap, suitele Unit și Integration și directorul sursă. assertSame verifică valoarea și tipul. Rezultate calculate: 100, 855, 720 lei; regresie prag: 3. PHP 8.4 utilizează PHPUnit 13, iar CI PHP 8.3 utilizează PHPUnit 12.

Fișiere: `tests/Unit/ComandaCovoareTest.php`.

```php
self::assertSame(100, $c->cost(2, false));
self::assertSame(855, $c->cost(29, true));
self::assertSame(720, $c->cost(30, false));
```

**Figura 7 – Testele inițiale PHPUnit și testul de regresie.** Dovadă de atașat după rulare.

## Sarcina 8 – Teste parametrizate DataProvider

Un singur test folosește șase seturi cu chei descriptive. Limitele 2 și 300, valorile 29 și 30, transportul și rotunjirea sunt verificate. Rezultate în ordinea cerută: 180, 775, 800, 3758, 6795, 6875 lei.

Fișiere: `tests/Unit/TarifeTest.php`.

```php
#[DataProvider('cazuri')]
public function testTarif(int $m, bool $d, int $asteptat): void
{
    self::assertSame($asteptat, (new ComandaCovoare())->cost($m, $d));
}
```

**Figura 8 – Rezultatul TestDox al celor șase cazuri.** Dovadă de atașat după rulare.

## Sarcina 9 – Testarea excepțiilor

Valorile 1 și 301 provoacă InvalidArgumentException cu mesajul specificat. Șirul '3' produce TypeError în modul strict. Mesajul excepției face parte din contract: explică motivul și valoarea primită; testul împiedică schimbarea accidentală a acestuia.

Fișiere: `tests/Unit/ExceptiiTest.php`.

```php
$this->expectException(InvalidArgumentException::class);
$this->expectExceptionMessage(
    'Parametrul $metriPatrati trebuie să fie între 2 și 300, primit: ' . $m . '.'
);
```

**Figura 9 – Testele de excepție pentru 1, 301 și șirul numeric.** Dovadă de atașat după rulare.

## Sarcina 10 – Dubluri de test: stub

Pentru 31 m², 825 − 82 = 743 lei. La cursul fictiv 19,85 lei/EUR, round(743/19,85,2) = 37,43 EUR. Cursul 0 produce DomainException. Stub-ul oferă date fixe fără rețea, astfel încât testul este repetabil și independent de cursul real.

Fișiere: `tests/Unit/ConvertorTest.php`.

```php
$stub = $this->createStub(CursValutar::class);
$stub->method('lei')->willReturn(19.85);
self::assertSame(37.43,
    (new Convertor(new ComandaCovoare(), $stub))->inValuta(31, false, 'EUR'));
```

**Figura 10 – Testele convertorului cu curs fictiv și curs zero.** Dovadă de atașat după rulare.

## Sarcina 11 – Teste de integrare SQLite

Fiecare test creează o bază sqlite::memory: nouă în setUp(). Total sintetic = 450+600=1050 lei. Suprafețe ≥26: V-71, V-73, V-74 (3). Valoarea maximă este 1300 lei (V-74). Duplicarea V-71 încalcă cheia primară și produce PDOException.

Fișiere: `tests/Integration/DepozitTest.php`.

```php
self::assertSame(1050, $this->depozit->totalCategorie('sintetic'));
self::assertSame(3, $this->depozit->numarCuDurataMinima(26));
self::assertSame('V-74', $this->depozit->ceaMaiMareValoare());
```

**Figura 11 – TestDox al suitei Integration.** Dovadă de atașat după rulare.

## Sarcina 12 – Acoperirea codului

Se generează două rapoarte HTML cu XDEBUG_MODE=coverage. Primul exclude testele pentru excepții și fidelitate, astfel încât liniile respective rămân neacoperite; al doilea folosește toate testele. Cerință: Domain ≥90%, ComandaCovoare 100% linii, inclusiv cazurile de reducere și transport. Procentele reale se preiau după execuție.

Fișiere: `bin/demo-coverage.ps1`.

```php
XDEBUG_MODE=coverage vendor/bin/phpunit \
  --coverage-html var/coverage --coverage-text
```

**Figura 12.a – Acoperirea inițială și liniile neacoperite.** Dovadă de atașat după rulare.

**Figura 12.b – Acoperirea finală, cu testele suplimentare.** Dovadă de atașat după rulare.

## Sarcina 13 – TDD: reducere pentru fidelitate

Ciclul: testele noi eșuează fără reducerea de 3%, implementarea minimă le face să treacă, apoi metoda reducere() elimină duplicarea. La 30 m² și 20 vizite: 720−21=699; la 29 m² și 19 vizite: 855; la 300 m², 21 vizite și transport: 6795−203+80=6672. Cele trei etape au commituri distincte.

Fișiere: `src/Domain/ComandaCovoare.php`.

```php
if ($vizite >= 20) {
    $total -= $this->reducere($total, 3);
}
return $total + ($laDomiciliu ? 80 : 0);
```

**Figura 13.a – Etapa roșie cu testele eșuate.** Dovadă de atașat după rulare.

**Figura 13.b – Etapa verde și refactorizarea cu testele finale.** Dovadă de atașat după rulare.

**Figura 13.c – Istoricul celor trei commituri TDD.** Dovadă de atașat după rulare.

## Sarcina 14 – Stilul codului PER-CS

Configurația activează @PER-CS și ordered_imports cu sort_algorithm alpha. Fragmentul inițial este păstrat în fixtures/Raport.before.txt. Fixer corectează spațierea, acoladele, ghilimelele și importurile conform regulilor; apoi verifică din nou. Codul final elimină și condiția constantă și importurile inutile, cu rezultat identic.

Fișiere: `.php-cs-fixer.dist.php`.

```php
'@PER-CS' => true,
'ordered_imports' => ['sort_algorithm' => 'alpha'],
```

**Figura 14.a – Diferențele check --diff înainte de fix.** Dovadă de atașat după rulare.

**Figura 14.b – Verificarea după fix și testele.** Dovadă de atașat după rulare.

## Sarcina 15 – Analiza statică PHPStan nivelul 8

Defectele: $obiect poate fi null (apelul cost ar eșua; nivel 8); number_format întoarce string, nu int (TypeError; nivel 3); $text poate lipsi (Warning și posibil TypeError; nivel 1). Corecturi: verificare null și excepție, tip string, expresie ternară cu ambele valori. Nivelurile sunt cele documentate; ieșirea exactă se verifică la rulare.

Fișiere: `src/Domain/Analiza.php`.

```php
if ($obiect === null) {
    throw new InvalidArgumentException('Comandă inexistentă.');
}
return number_format($obiect->cost($metriPatrati, false), 2, ',', ' ');
```

**Figura 15.a – Mesajele PHPStan înainte de corectare.** Dovadă de atașat după rulare.

**Figura 15.b – PHPStan nivelul 8 după corectare.** Dovadă de atașat după rulare.

## Sarcina 16 – Composer check și integrare continuă

Scripturile cs, stan, test și check rulează în ordine. Jobul verificare-v09 folosește matricea PHP 8.3/8.4. Fiecare versiune rezolvă dependențe compatibile. Jobul framework rulează testele feature separat. Demonstrația PR se realizează în test-esuat-v09: 100 este schimbat în 101, apoi restaurat.

Fișiere: `composer.json; .github/workflows/ci.yml`.

```php
"check": ["@cs", "@stan", "@test"]
# GitHub Actions
php: ['8.3', '8.4']
```

**Figura 16.a – Composer check local.** Dovadă de atașat după rulare.

**Figura 16.b – Pull request cu verificare eșuată.** Dovadă de atașat după rulare.

**Figura 16.c – Pull request după corectare, verificare verde.** Dovadă de atașat după rulare.

## Sarcina 17 – Variabile de mediu și validare

Config citește .env prin phpdotenv. Sunt cerute toate cele șase chei, mediul este dev/test/prod, APP_DEBUG este boolean, DSN nu este gol, iar COVOR_USCARE_ORE este întreg, implicit 48 în instalare. SQLite nu are nevoie de user și parolă; cheile sunt prezente cu valori goale. Testul izolat omite DSN.

Fișiere: `src/Config.php`.

```php
$dotenv->required('APP_ENV')->allowedValues(['dev', 'test', 'prod']);
$dotenv->required('APP_DEBUG')->isBoolean();
$dotenv->required('COVOR_DB_DSN')->notEmpty();
$dotenv->required('COVOR_USCARE_ORE')->isInteger();
```

**Figura 17 – Validarea configurației și testul DSN lipsă.** Dovadă de atașat după rulare.

## Sarcina 18 – Tratarea erorilor în producție

Handlerul global generează un identificator de 8 caractere hexazecimale și scrie data, clasa, mesajul, fișierul și linia în var/log/spalatoriecovoare.log. APP_DEBUG=false ascunde detaliile; APP_DEBUG=true le arată. Ruta /test-eroare este disponibilă doar în dev. Tabelul prezintă configurația recomandată.

Fișiere: `public/index.php`.

```php
$id = bin2hex(random_bytes(4));
http_response_code(500);
// Detaliile sunt afișate numai dacă $debug este true.
```

| Directivă | Dezvoltare | Producție | Motiv |

|---|---|---|---|

| display_errors | 1 | 0 | Nu expune erori tehnice. |

| log_errors | 1 | 1 | Păstrează jurnalul. |

| error_reporting | E_ALL | E_ALL | Detectează toate erorile. |

| expose_php | 0 | 0 | Nu dezvăluie versiunea PHP. |

| session.cookie_secure | 0 (HTTP local) | 1 (HTTPS) | Cookie doar prin HTTPS. |

| session.cookie_httponly | 1 | 1 | Reduce accesul JS la cookie. |

| opcache.validate_timestamps | 1 | 0 | Revalidare în dev; reload la deploy. |

**Figura 18.a – Pagina generică HTTP 500 cu identificatorul incidentului.** Dovadă de atașat după rulare.

**Figura 18.b – Jurnalul cu același identificator.** Dovadă de atașat după rulare.

## Sarcina 19 – Publicarea pe server și /health

Ruta /health verifică existența tabelului prin interogare reală: HTTP 200 pentru DB disponibilă, 503 când accesul eșuează. Document root public/ separă sursa și configurarea. Containerul utilizează Nginx și PHP-FPM, cu HTTPS local. Publicarea pe VPS și adresa publică se confirmă separat; nu sunt realizate în acest mediu.

Fișiere: `Dockerfile; compose.yaml; config/nginx.conf; bin/deploy.sh`.

```php
composer install --no-dev --optimize-autoloader
php bin/migrate.php
sudo systemctl reload php8.4-fpm
curl --fail --silent --show-error "$HEALTH_URL"
```

**Figura 19.a – Health HTTP 200 prin Nginx/PHP-FPM.** Dovadă de atașat după rulare.

**Figura 19.b – Fișierele .env, composer.json și Date.php inaccesibile.** Dovadă de atașat după rulare.

## Sarcina 20 – Optimizări: index, OPcache și autoloader

Scriptul creează 50 000 de rânduri într-o bază de benchmark separată, într-o tranzacție. Măsoară 20 de repetări ale SUM și afișează EXPLAIN QUERY PLAN înainte și după indexul pe categorie. Al doilea benchmark folosește ab cu 500 cereri și concurență 10, înainte și după OPcache/autoloader. Efectul optimizării depinde de selectivitate, cache și mediu; nu se presupune că indexul va fi mai rapid.

Fișiere: `bin/genereaza.php; bin/benchmark-http.ps1`.

```php
CREATE INDEX idx_comenzi_covoare_categorie
ON comenzi_covoare(categorie);
ab -n 500 -c 10 http://nginx/health
composer dump-autoload --classmap-authoritative
```

| Măsurare | Înainte | După |

|---|---|---|

| SQL medie (ms) | De măsurat | De măsurat |

| HTTP requests/sec | De măsurat | De măsurat |

| HTTP failed requests | De măsurat | De măsurat |

| EXPLAIN | De măsurat | De măsurat |

**Figura 20.a – Măsurători SQL și planurile înainte/după.** Dovadă de atașat după rulare.

**Figura 20.b – Rezultat ab înainte de optimizare.** Dovadă de atașat după rulare.

**Figura 20.c – Rezultat ab după optimizare.** Dovadă de atașat după rulare.

## Sarcina 21 – Reimplementarea în Laravel 13

Ruta POST /api/comenzi-covoare folosește Form Request pentru validarea tipurilor și intervalului 2–300, controller pentru JSON 201, container de servicii pentru injectarea ComandaCovoare. Clasa este reutilizată printr-un repository Composer de tip path, nu duplicată.

Fișiere: `framework/routes/api.php; framework/app/Http`.

```php
Route::post('/comenzi-covoare', ComandaController::class);
return response()->json([
    'metriPatrati' => $data['metriPatrati'],
    'laDomiciliu' => $data['laDomiciliu'],
    'cost' => $comanda->cost($data['metriPatrati'], $data['laDomiciliu']),
], 201);
```

| Manual | Laravel 13 |

|---|---|

| Rutare manuală | Route::post() |

| Validare JSON | Form Request și reguli |

| http_response_code/json_encode | response()->json() |

| Instanțiere manuală | Container de servicii / injectare |

| phpdotenv și Config | Configurația framework-ului / .env |

| Handler global | Handler de excepții / middleware |

| PDO manual | Query Builder / Eloquent, dacă este necesar |

| Verificări HTTP manuale | Teste feature postJson() |

**Figura 21 – Cerere Laravel POST și răspunsul 201 cu cost 845.** Dovadă de atașat după rulare.

## Sarcina 22 – Teste HTTP în Laravel

Testul feature postJson(32,true) verifică 201 și costul 845. Pentru 301 m² se verifică HTTP 422 și câmpul metriPatrati. JSON invalid primește răspuns 400 sau 422, nu 500. Jobul framework din CI rulează testele independent.

Fișiere: `framework/tests/Feature/ComandaTest.php`.

```php
$this->postJson('/api/comenzi-covoare', [
    'metriPatrati' => 32, 'laDomiciliu' => true,
])->assertCreated()->assertJsonPath('cost', 845);
```

**Figura 22 – Rezultatele celor trei teste feature Laravel.** Dovadă de atașat după rulare.

## Sarcina 23 – Proiect final și publicare automată

FIBRA 09 are pagini distincte: Acasă, Calculator, Registru, Laborator. Jobul deploy depinde de verificare-v09 și framework și rulează doar la tag v*. Cheia SSH și datele de conectare se iau din GitHub Secrets; cheile nu se afișează, nu se comite .env, nu se activează shell tracing. Verificarea hostului SSH este obligatorie, iar HTTP 200 la /health condiționează succesul. Tag-urile v1.0.0 și v1.0.1 se publică după validarea reală; modificarea VERSION este vizibilă în footer și /health.

Fișiere: `README.md; .github/workflows/ci.yml; VERSION`.

```php
if: startsWith(github.ref, 'refs/tags/v')
needs: [verificare-v09, framework]
# Secrete SSH furnizate de GitHub Actions.
```

**Figura 23.a – Interfața finală FIBRA 09.** Dovadă de atașat după rulare.

**Figura 23.b – Publicarea automată a tag-ului v1.0.0.** Dovadă de atașat după rulare.

**Figura 23.c – Publicarea automată a tag-ului v1.0.1 și versiunea vizibilă.** Dovadă de atașat după rulare.

## Întrebări de control

**1. Ce face fiecare dintre modurile develop, debug, coverage și profile ale Xdebug? De ce nu se activează Xdebug în producție?**

develop îmbunătățește mesajele și stiva; debug permite opriri și inspectarea variabilelor; coverage măsoară codul executat în teste; profile măsoară timpul și resursele. În producție ar reduce performanța și ar putea expune detalii sensibile.

**2. Prin ce diferă un punct de oprire condiționat de unul obișnuit? Dați un exemplu în care economisește timp.**

Cel obișnuit oprește la fiecare atingere a liniei. Cel condiționat oprește doar când expresia este adevărată. În sarcina 5, $v > 913 oprește direct la pasul 23.

**3. Care este diferența dintre testele unitare, testele de integrare și testele funcționale? Cum arată „piramida testelor”?**

Unitare: verifică o clasă izolată, de exemplu cost(). Integrare: verifică colaborarea cu SQLite. Funcționale: verifică un flux sau endpoint complet. Piramida are multe teste unitare, mai puține de integrare și puține teste funcționale.

**4. De ce este util un furnizor de date (#[DataProvider])? Ce cazuri de limită trebuie testate pentru o regulă cu prag?**

Reutilizează același test pentru mai multe intrări. Se verifică imediat sub prag, la prag și peste prag, de exemplu 29, 30, 31 m²; și limitele 1, 2, 300, 301.

**5. Prin ce diferă un stub de un mock? Când folosim fiecare?**

Stub-ul întoarce valori fixe, de exemplu 19,85 pentru EUR. Mock-ul verifică și interacțiunile: ce metodă a fost apelată, cu ce argumente și de câte ori.

**6. De ce o bază SQLite în memorie este potrivită pentru testele de integrare? Ce limitări are față de MySQL?**

Este rapid, independent de server și se recreează la fiecare test. Nu reproduce exact tipurile, sintaxa SQL, blocările, concurența și comportamentul MySQL.

**7. Ce arată acoperirea codului și de ce un procent mare nu garantează teste bune?**

Indică liniile sau ramurile executate de teste. Un procent mare nu garantează că aserțiunile sunt corecte sau că au fost testate toate cazurile de limită.

**8. Descrieți ciclul „roșu – verde – refactorizare” din TDD.**

Roșu: se scrie un test care eșuează. Verde: se scrie codul minim care îl face să treacă. Refactorizare: se îmbunătățește codul fără schimbarea comportamentului; se rulează din nou testele.

**9. Ce este PER Coding Style și ce probleme rezolvă verificarea automată a stilului într-o echipă?**

Un standard PHP-FIG pentru stilul codului PHP. Verificarea automată uniformizează spațierea, acoladele, importurile și alte reguli, reduce diferențele inutile și ușurează citirea.

**10. Dați trei exemple de erori pe care PHPStan le găsește fără a rula codul. Ce înseamnă nivelurile 0–10?**

Apel pe null, tip de returnare greșit, variabilă posibil nedefinită. Nivelurile sunt cumulative: 0 este cel mai permisiv, 10 cel mai strict. La nivelul 8 sunt incluse verificările pe tipurile nullable.

**11. Ce este integrarea continuă? Ce se întâmplă dacă un pull request pică verificarea?**

CI rulează automat verificări la push și pull request. Dacă un test pică, jobul eșuează; PR-ul trebuie corectat înainte de integrare dacă verificarea este obligatorie.

**12. De ce configurarea se păstrează în variabile de mediu? Ce conține .env.example și de ce este inclus în Git?**

Separă codul de secrete și setările mediului. .env.example conține numele cheilor și exemple nesensibile, fără parole sau adrese reale. Se poate publica în Git pentru a documenta configurarea.

**13. Care sunt setările php.ini diferite în producție față de dezvoltare și de ce?**

display_errors=0, log_errors=1, error_reporting=E_ALL, expose_php=0, session.cookie_secure=1 sub HTTPS, session.cookie_httponly=1, opcache.validate_timestamps=0 cu reîncărcare la deploy. În dev mesajele pot fi afișate, iar fișierele trebuie reverificate.

**14. De ce rădăcina documentelor serverului web trebuie să fie public/? Ce riscuri apar altfel?**

Doar front controller-ul și resursele publice trebuie accesibile. Altfel .env, sursa PHP, dependențele, jurnalele și baza SQLite pot deveni accesibile prin web.

**15. Ce oferă Laravel 13 și Symfony 7.4 LTS în locul codului scris manual pentru rutare, validare, acces la date și securitate?**

Rutare declarativă, validare, container de dependențe, configurare, răspunsuri, tratarea excepțiilor și mecanisme de securitate. Laravel oferă Eloquent, Form Requests și middleware; Symfony oferă componente precum Routing, Validator, Security și integrare Doctrine. În FIBRA, Laravel reutilizează clasa de domeniu prin Composer.

## Concluzii

Au fost implementate componentele de domeniu și interfața FIBRA, configurațiile de testare și publicare. Verificările complete trebuie confirmate în mediul studentului.

## Bibliografie

Documentația Xdebug 3 — https://xdebug.org/docs/

Documentația PHPUnit — https://docs.phpunit.de/

PHPStan, ghidul utilizatorului — https://phpstan.org/user-guide/getting-started

PHP-CS-Fixer — https://cs.symfony.com/

PER Coding Style (PHP-FIG) — https://www.php-fig.org/per/coding-style/

vlucas/phpdotenv — https://github.com/vlucas/phpdotenv

Manualul PHP: OPcache — https://www.php.net/manual/ro/book.opcache.php

The Twelve-Factor App: Config — https://12factor.net/config

Documentația Laravel 13 — https://laravel.com/docs/13.x

Documentația Symfony 7.4 — https://symfony.com/doc/7.4/index.html
