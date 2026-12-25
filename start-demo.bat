@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo Запуск демо-платформы «Пик» на http://127.0.0.1:8090 ...
start "" "http://127.0.0.1:8090/"
"C:\xampp\php\php.exe" -S 127.0.0.1:8090 -t public public\router.php
