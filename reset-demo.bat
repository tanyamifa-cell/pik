@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo Пересоздание демо-базы «Пик»...
"C:\xampp\php\php.exe" scripts\seed.php
echo.
echo Готово. Если сервер был запущен, просто обновите страницу.
pause
