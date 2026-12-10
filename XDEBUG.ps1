$ErrorActionPreference = 'Stop'
$php = 'C:\php84\php.exe'
$dll = 'C:\php84\ext\php_xdebug.dll'
if (!(Test-Path $dll)) { throw 'Descarcati DLL-ul corect folosind wizard-ul Xdebug si redenumiti-l php_xdebug.dll.' }
New-Item -ItemType Directory -Force C:\php84\conf.d | Out-Null
$log = (Join-Path $PSScriptRoot 'var\xdebug-v09.log').Replace('\','/')
New-Item -ItemType Directory -Force (Join-Path $PSScriptRoot 'var') | Out-Null
@('zend_extension="C:/php84/ext/php_xdebug.dll"','xdebug.mode=develop,debug','xdebug.start_with_request=trigger','xdebug.client_port=9003','xdebug.idekey=LAB26_COVOR',"xdebug.log=`"$log`"") | Set-Content -Encoding ascii C:\php84\conf.d\99-xdebug.ini
$env:PHP_INI_SCAN_DIR = 'C:\php84\conf.d'
& $php -v
