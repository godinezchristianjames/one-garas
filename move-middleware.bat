@echo off
cd /d c:\Users\Mary Rose\Pictures\one-garas
mkdir app\Http\Middleware 2>nul
copy app\Http\Controllers\CheckAdmin.php app\Http\Middleware\CheckAdmin.php
del app\Http\Controllers\CheckAdmin.php
echo Middleware moved successfully
