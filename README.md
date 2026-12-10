# FIBRA 09 — Atelier de covoare
[![CI Lab26](https://github.com/andreimacrei/lab26_v09/actions/workflows/ci.yml/badge.svg)](https://github.com/andreimacrei/lab26_v09/actions/workflows/ci.yml)

Laboratorul 26, Tema XV. Varianta 9. Macrei Andrei, IT2501.
Aplicație cu pagini separate pentru prezentare, calculator, registru și laborator. PHP 8.4, SQLite, Composer, Xdebug 3, PHPUnit 13, PHPStan 2, PHP-CS-Fixer; reimplementarea endpoint-ului în Laravel 13. CI folosește PHP 8.3/8.4 și o suită feature separată.

## 1. Pornirea locală (Windows)

1. Oprește serverele vechi de pe portul 8000. Nu este nevoie de MySQL sau Apache din XAMPP. Utilizează PHP 8.4 din `C:\php84` (nu PHP 8.5 pentru acest laborator). Activează extensiile pdo_sqlite, curl, mbstring, dom, xml, xmlwriter, openssl, fileinfo dacă lipsesc. Instalează Xdebug conform ghidului.
2. Deschide `lab26_v09` în VS Code, apoi `powershell -ExecutionPolicy Bypass -File .\INSTALARE.ps1`. Scriptul refolosește Composer din lab24, dacă există, sau verifică instalatorul oficial Composer înainte de descărcare. Creează `.env` doar dacă lipsește, migrează datele și încearcă `composer check`. Dacă analiza pică, păstrează mesajele și corectează cauza, nu le ignora. Dacă `php-cs-fixer` modifică fișiere, comite modificările. Nu publica secrete.
3. `powershell -ExecutionPolicy Bypass -File .\START.ps1`. Deschide http://localhost:8000/.
4. Într-un terminal separat: `$env:Path = "C:\php84;$env:Path"`; `& "C:\php84\php.exe" .\.composer-tools\composer.phar check`. Se poate rula fiecare instrument separat: `php vendor/bin/phpunit --testdox`, `php vendor/bin/phpstan analyse`, `php vendor/bin/php-cs-fixer check --diff`.
5. `powershell -ExecutionPolicy Bypass -File .\FRAMEWORK.ps1` instalează Laravel; `& "C:\php84\php.exe" framework/artisan serve --host=127.0.0.1 --port=8001` îl pornește separat. Composer path repository reutilizează pachetul de domeniu din directorul părinte.

## 2. Configurație

`.env.example` documentează APP_ENV (dev/test/prod), APP_DEBUG (boolean), COVOR_DB_DSN (DSN SQLite, cale absolută în .env), COVOR_DB_USER și COVOR_DB_PASS (goale pentru SQLite), COVOR_USCARE_ORE (48). Nu comite `.env`. `var/` este directorul de date, jurnale, coverage și măsurători.

Rute: GET `/`, `/calculator`, `/comenzi`, `/laborator`, `/health`; POST `/api/comenzi-covoare`; GET `/test-eroare` doar în dev. Calculatorul apelează API-ul manual, iar Laravel expune același POST pe portul 8001.

## 3. GitHub și CI (necesită contul studentului)

Creează un repository gol (fără README, licență sau .gitignore). Nume recomandat: `lab26_v09`. Nu introduce parole, chei SSH sau date sensibile în fișierele urmărite.

În terminal: `git status`, `git add composer.lock src tests`, `git commit -m "chore: dependinte si verificari locale"` (dacă există schimbări). Adaugă `framework/composer.lock` după instalarea Laravel. Rulează `.\bin\configure-github.ps1 -Repository "UTILIZATOR/lab26_v09"` cu numele real (dacă politica PowerShell blochează scriptul: `powershell -ExecutionPolicy Bypass -File .\bin\configure-github.ps1 -Repository "UTILIZATOR/lab26_v09"`). Apoi `git push -u origin main`. GitHub poate solicita autentificare prin browser, nu transmite tokenul în chat.

În GitHub Actions așteaptă finalizarea verificărilor. Pentru sarcina 16: `git switch -c test-esuat-v09`, în `tests/Unit/ComandaCovoareTest.php` schimbă doar assertSame(100, ...) în assertSame(101, ...), `git add tests/Unit/ComandaCovoareTest.php`, `git commit -m "test: esec intentionat"`, `git push -u origin test-esuat-v09`. În GitHub, Compare & pull request → Create pull request; capturează jobul roșu. Restabilește 100, commit și push; capturează verde. După verificări, Merge pull request și `git switch main; git pull --ff-only`.

## 4. Publicarea locală Nginx/PHP-FPM și benchmark

Pentru demonstrația pe container: instalează și pornește Docker Desktop cu WSL2, apoi din rădăcina proiectului `powershell -ExecutionPolicy Bypass -File .\DOCKER.ps1`. Scriptul utilizează OpenSSL din XAMPP pentru un certificat local, pornește Nginx + PHP-FPM și verifică /health cu certificatul specific. Nu oprește verificarea TLS. Adresa HTTP: http://localhost:8080; HTTPS local verificat cu curl: https://spalatorie-covoare.local:8443/health prin --resolve. Browserul poate folosi localhost:8443, dar certificatul este autosemnat și trebuie verificat/importat în mod controlat dacă este necesar. Nu îl publica și nu confunda HTTPS local cu o adresă accesibilă public.

Pentru dovada accesului la fișiere: `powershell -ExecutionPolicy Bypass -File .\bin\verifica-publicare.ps1`. Pentru SQL: `php bin/genereaza.php`. Pentru HTTP: `powershell -ExecutionPolicy Bypass -File .\bin\benchmark-http.ps1`. Se măsoară înainte/după în același container, cu 500 cereri și concurență 10. Dacă ab raportează erori, nu interpreta timpii drept succes; remediază serverul și repetă.

## 5. Publicare pe VPS și deploy automat (Sarcina 23)

Această etapă nu se poate executa numai în VS Code. Este nevoie de un VPS/VM accesibil prin SSH din GitHub Actions și, pentru HTTPS public, de un domeniu real care indică serverul. Numele .local este pentru demonstrație locală. Adresa publică trebuie completată în README după publicare; momentan neconfigurată.

Exemplu pentru un VPS Ubuntu/Debian cu PHP 8.4 disponibil: instalează Nginx, PHP 8.4 FPM/CLI, extensii SQLite, mbstring, XML, curl, Composer 2 și Git. Creează un utilizator de deploy fără privilegii de administrator general. Clonează repository-ul în `/srv/fibra` (sau alt director fără spații). Creează `.env` direct pe server cu APP_ENV=prod, APP_DEBUG=false, COVOR_DB_DSN=sqlite:/srv/fibra/var/fibra.sqlite, COVOR_DB_USER= și COVOR_DB_PASS=, COVOR_USCARE_ORE=48. Asigură permisiuni de citire pentru PHP-FPM și drept de scriere numai în var/; utilizează grup comun deploy/www-data și setgid pe var. Nu folosi chmod 777. În `config/nginx-vps.conf` înlocuiește domeniul, certificatul/cheia și socketul PHP-FPM după sistemul real; instalează certificatul TLS valid, de exemplu cu Certbot, și configurează virtual host-ul cu root `/srv/fibra/public`. Verifică `sudo nginx -t` și reîncarcă Nginx. Configurează `sudoers` cu drept strict doar pentru `systemctl reload php8.4-fpm` pentru utilizatorul deploy, nu acces sudo general. Instalează ini-ul de producție pentru PHP-FPM din config/opcache.ini. Rulează `composer install --no-dev --optimize-autoloader`, `php bin/migrate.php` și verifică `curl --fail https://DOMENIUL-REAL/health`.

Generează o cheie SSH dedicată publicării (Ed25519). Adaugă cheia publică în authorized_keys pe server. Verifică amprenta cheii gazdei SSH pe server printr-un canal de încredere și adaugă linia known_hosts verificată în secret. În GitHub repository → Settings → Secrets and variables → Actions → New repository secret, definește DEPLOY_SSH_KEY (cheia privată dedicată), DEPLOY_HOST, DEPLOY_USER, DEPLOY_KNOWN_HOSTS, DEPLOY_PATH, HEALTH_URL (URL HTTPS exact, terminat /health). Nu publica și nu fotografia valorile. Pentru repository privat, configurează separat accesul read-only al serverului la GitHub. Jobul deploy folosește StrictHostKeyChecking, neafișarea cheii, permisiuni 0600, needs și verificare HTTP 200. Nu permite rularea deploy din PR-uri.

După ce `composer check`, CI și endpoint-ul public trec: completează adresa reală în README, commit/push; `git tag -a v1.0.0 -m "Release 1.0.0"`; `git push origin v1.0.0`. În Actions verifică jobul deploy (trebuie să fie verde), apoi `powershell -ExecutionPolicy Bypass -File .\bin\versiune.ps1`; `git push origin main`; `git tag -a v1.0.1 -m "Release 1.0.1"`; `git push origin v1.0.1`. Versiunea apare în footer și /health. Nu crea tag-uri înainte de configurarea reală a serverului și a secretelor.

## 6. Dovezi și predare

Raportul cerut este `docs/raport.md`, nu doar Word. Salvează capturile reale în `docs/capturi/`, leagă-le în Markdown și adaugă ieșirile/tabelele reale. Word este copia de lucru pentru capturi. Predă linkul Git cu tagurile, adresa publică și raportul Markdown. Nu declara că publicarea sau CI au trecut dacă nu au fost executate efectiv.

Verificări executate în mediul de elaborare: 24/24 verificări directe de domeniu, sintaxă PHP și JavaScript. Composer, Xdebug, PHPUnit, PHPStan, Laravel, Docker și CI necesită rulare locală sau pe server. Fără rezultate fictive.
