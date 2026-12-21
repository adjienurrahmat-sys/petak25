@echo off
cd /d "%~dp0"
if not exist artisan (echo Taruh semua isi zip ini di folder petak25 ^(yang ada file artisan^) & pause & exit /b 1)
git checkout -- app/Http/Controllers/ReservasiAdminController.php resources/views/admin/reservasi.blade.php
git apply --cached "%~dp0patch\1.patch" || (echo GAGAL di patch 1 & pause & exit /b 1)
git commit -q -m "fix: tolak perubahan reservasi yang sudah dibatalkan" || (echo GAGAL commit 1 & pause & exit /b 1)
git apply --cached "%~dp0patch\2.patch" || (echo GAGAL di patch 2 & pause & exit /b 1)
git commit -q -m "feat: tampilkan pesan saat reservasi sudah dibatalkan" || (echo GAGAL commit 2 & pause & exit /b 1)
git apply --cached "%~dp0patch\3.patch" || (echo GAGAL di patch 3 & pause & exit /b 1)
git commit -q -m "feat: sebutkan kode reservasi di pesan" || (echo GAGAL commit 3 & pause & exit /b 1)
git apply --cached "%~dp0patch\4.patch" || (echo GAGAL di patch 4 & pause & exit /b 1)
git commit -q -m "docs: perjelas pesan reservasi final" || (echo GAGAL commit 4 & pause & exit /b 1)
git apply --cached "%~dp0patch\5.patch" || (echo GAGAL di patch 5 & pause & exit /b 1)
git commit -q -m "docs: komentar alasan status batal final" || (echo GAGAL commit 5 & pause & exit /b 1)
git apply --cached "%~dp0patch\6.patch" || (echo GAGAL di patch 6 & pause & exit /b 1)
git commit -q -m "refactor: hapus pengecekan status yang sudah tidak perlu" || (echo GAGAL commit 6 & pause & exit /b 1)
git apply --cached "%~dp0patch\7.patch" || (echo GAGAL di patch 7 & pause & exit /b 1)
git commit -q -m "feat: kunci pilihan status reservasi batal" || (echo GAGAL commit 7 & pause & exit /b 1)
git apply --cached "%~dp0patch\8.patch" || (echo GAGAL di patch 8 & pause & exit /b 1)
git commit -q -m "feat: nonaktifkan tombol Ubah reservasi batal" || (echo GAGAL commit 8 & pause & exit /b 1)
git checkout -- app/Http/Controllers/ReservasiAdminController.php resources/views/admin/reservasi.blade.php
echo.
echo Selesai. 8 commit dibuat:
git log --oneline -8
echo.
echo Boleh hapus folder patch dan commit.bat sekarang.
pause
