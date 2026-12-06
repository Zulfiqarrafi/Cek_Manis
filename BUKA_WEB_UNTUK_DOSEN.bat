@echo off
cd /d "%~dp0"
title CEKMANIS - Server Presentasi Dosen
color 0b
cls
echo =================================================================
echo       CEKMANIS - MODE PRESENTASI UNTUK DOSEN
echo =================================================================
echo.
echo [1/3] Menyiapkan server lokal Laravel...

:: Matikan proses lama jika ada agar port 8000 bersih
taskkill /F /IM php.exe >nul 2>&1
ping -n 2 127.0.0.1 >nul

:: Jalankan Laravel serve di background
start "" /B php artisan serve --host=127.0.0.1 --port=8000 >nul 2>&1
ping -n 3 127.0.0.1 >nul

echo [2/3] Mengecek jalur koneksi terbaik...
echo.

:: Cek cepat apakah jaringan saat ini bisa mengakses Cloudflare Tunnel (timeout 3 detik)
curl.exe -4 --ssl-no-revoke --max-time 3 -s -o nul https://api.trycloudflare.com/ >nul 2>&1
if errorlevel 1 goto USE_SERVEO

echo [3/3] Jalur Cloudflare aktif! Menghubungkan via Cloudflare Tunnel...
call :SHOW_GUIDE "https://[nama-acak].trycloudflare.com"
"%~dp0cloudflared.exe" tunnel --edge-ip-version 4 --url http://127.0.0.1:8000
if not errorlevel 1 goto CLEANUP

echo.
echo [!] Cloudflare Tunnel gagal/terputus. Beralih otomatis ke jalur cadangan (Serveo)...
echo.
goto START_SERVEO

:USE_SERVEO
echo [!] Jaringan Wi-Fi/ISP saat ini memblokir/timeout ke Cloudflare Tunnel.
echo [3/3] Beralih otomatis ke jalur cadangan (Serveo Port 443)...

:START_SERVEO
call :SHOW_GUIDE "https://[nama-acak].serveousercontent.com"
ssh -4 -p 443 -o StrictHostKeyChecking=no -o ServerAliveInterval=30 -R 80:127.0.0.1:8000 serveo.net

:CLEANUP
:: Bersihkan proses php saat tunnel ditutup
taskkill /F /IM php.exe >nul 2>&1
echo.
echo Server dan koneksi internet telah dinonaktifkan.
pause
exit /b

:SHOW_GUIDE
echo.
echo =================================================================
echo  PETUNJUK PENGGUNAAN:
echo.
echo  1. Tunggu beberapa detik sampai muncul link publik HTTPS:
echo     %~1
echo.
echo  2. Copy link https://... tersebut, lalu kirim ke WhatsApp Adik / Dosen.
echo.
echo  3. Adik dan Dosen tinggal KLIK link tersebut di HP / Laptop!
echo     (Jika muncul halaman peringatan/preview, cukup klik tombol Lanjutkan/Continue).
echo.
echo  * PENTING: JANGAN TUTUP jendela ini selama adik/dosen masih akses web!
echo    Jika presentasi sudah selesai, cukup tutup jendela ini.
echo =================================================================
echo.
exit /b
