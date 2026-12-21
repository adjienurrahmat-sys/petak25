@echo off
cd /d "%~dp0"
if not exist artisan (echo Taruh semua isi zip ini di folder petak25 ^(yang ada file artisan^) & pause & exit /b 1)
git rm -q --cached lang/id/validation.php >nul 2>&1
git checkout -- config/app.php .env.example
git apply --cached "%~dp0patch\1.patch" || (echo GAGAL di patch 1 & pause & exit /b 1)
git commit -q -m "feat: tambah pesan validasi bahasa Indonesia" || (echo GAGAL commit 1 & pause & exit /b 1)
git apply --cached "%~dp0patch\2.patch" || (echo GAGAL di patch 2 & pause & exit /b 1)
git commit -q -m "feat: ubah locale default aplikasi ke id" || (echo GAGAL commit 2 & pause & exit /b 1)
git apply --cached "%~dp0patch\3.patch" || (echo GAGAL di patch 3 & pause & exit /b 1)
git commit -q -m "chore: set APP_LOCALE=id di .env.example" || (echo GAGAL commit 3 & pause & exit /b 1)
git checkout -- config/app.php .env.example
echo.
echo Selesai. 3 commit dibuat:
git log --oneline -3
echo.
echo Boleh hapus folder patch dan commit.bat sekarang.
pause
