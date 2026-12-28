@echo off
rem Menyalakan MySQL khusus proyek ini (port 3307), lalu aplikasinya.
cd /d "%~dp0"
set "MYSQL=C:\Program Files\MySQL\MySQL Server 8.4\bin"

if not exist ".mysql\data" (
    echo Folder .mysql belum ada. Ikuti bagian "MySQL khusus proyek" di README.
    exit /b 1
)

"%MYSQL%\mysqladmin" --no-defaults -h 127.0.0.1 -P 3307 ping >nul 2>&1 || start "MySQL 3307" /min "%MYSQL%\mysqld" --no-defaults "--datadir=%~dp0.mysql\data" --port=3307 --bind-address=127.0.0.1 --mysqlx=OFF --console

echo Menunggu MySQL siap...
"%MYSQL%\mysqladmin" --no-defaults -h 127.0.0.1 -P 3307 --wait=60 ping >nul 2>&1 || (
    echo MySQL gagal menyala. Lihat pesan di jendela "MySQL 3307".
    exit /b 1
)

php artisan serve --port=8080
