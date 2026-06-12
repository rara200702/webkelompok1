@echo off
:: Jalankan file ini sebagai Administrator (klik kanan > Run as administrator)
echo Menambahkan webkelompok.test ke hosts...
echo 127.0.0.1 webkelompok.test>> C:\Windows\System32\drivers\etc\hosts
echo.
echo Selesai! Restart Apache di Laragon, lalu buka http://webkelompok.test
pause
