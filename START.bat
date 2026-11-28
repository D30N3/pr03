@echo off
setlocal
chcp 65001 >nul
cd /d "%~dp0"
set "PHP_EXE="
if exist "%~dp0php\php.exe" set "PHP_EXE=%~dp0php\php.exe"
if not defined PHP_EXE if exist "C:\filemanager\php\php.exe" set "PHP_EXE=C:\filemanager\php\php.exe"
if not defined PHP_EXE if exist "C:\php\php.exe" set "PHP_EXE=C:\php\php.exe"
if not defined PHP_EXE if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
if not defined PHP_EXE for %%X in (php.exe) do set "PHP_EXE=%%~$PATH:X"
if not defined PHP_EXE (
 echo PHP was not found. Copy portable PHP to pr03\php or keep C:\filemanager\php\php.exe
 pause
 exit /b 1
)
set "PORT=8000"
if not "%~1"=="" set "PORT=%~1"
echo PHP: %PHP_EXE%
echo Open in browser: http://127.0.0.1:%PORT%/
echo Stop server by Ctrl+C. Keep this window open.
"%PHP_EXE%" -S 127.0.0.1:%PORT% -t "%~dp0"
echo Server stopped or not started. If the port is busy, launch START_8080.bat.
pause
