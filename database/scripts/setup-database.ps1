# Thiết lập MySQL + migrate + seed cho VanPhongPham (PowerShell / Windows)
# Chạy tại thư mục gốc dự án:
#   powershell -ExecutionPolicy Bypass -File database\scripts\setup-database.ps1

$ErrorActionPreference = "Stop"
$ProjectRoot = Split-Path (Split-Path $PSScriptRoot -Parent) -Parent
Set-Location $ProjectRoot

$Php = if ($env:PHP_BIN) { $env:PHP_BIN } else { "C:\xampp\php\php.exe" }
if (-not (Test-Path $Php)) {
    $Php = "php"
}

function Get-DotEnvValue([string]$Key) {
    $envFile = Join-Path $ProjectRoot ".env"
    if (-not (Test-Path $envFile)) {
        return $null
    }
    foreach ($line in Get-Content $envFile) {
        if ($line -match "^\s*$Key\s*=\s*(.*)\s*$") {
            $v = $Matches[1].Trim()
            $v = $v.Trim('"').Trim("'")
            return $v
        }
    }
    return $null
}

$DbName = Get-DotEnvValue "DB_DATABASE"
if (-not $DbName) { $DbName = "vanphongpham" }
$DbUser = Get-DotEnvValue "DB_USERNAME"
if (-not $DbUser) { $DbUser = "root" }
$DbPass = Get-DotEnvValue "DB_PASSWORD"
if ($null -eq $DbPass) { $DbPass = "123456" }
$DbHost = Get-DotEnvValue "DB_HOST"
if (-not $DbHost) { $DbHost = "127.0.0.1" }

Write-Host "==> VanPhongPham — thiết lập database: $DbName" -ForegroundColor Cyan

# Tìm mysql.exe (XAMPP hoặc PATH)
$Mysql = $null
$candidates = @(
    "C:\xampp\mysql\bin\mysql.exe",
    "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe",
    "mysql"
)
foreach ($c in $candidates) {
    if ($c -eq "mysql") {
        $found = Get-Command mysql -ErrorAction SilentlyContinue
        if ($found) { $Mysql = $found.Source; break }
    } elseif (Test-Path $c) {
        $Mysql = $c
        break
    }
}

if ($Mysql) {
    Write-Host "==> Tạo database (nếu chưa có)..." -ForegroundColor Yellow
    $createSql = "CREATE DATABASE IF NOT EXISTS ``$DbName`` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    if ($DbPass -ne "") {
        & $Mysql -h $DbHost -u $DbUser "-p$DbPass" -e $createSql
    } else {
        & $Mysql -h $DbHost -u $DbUser -e $createSql
    }
    if ($LASTEXITCODE -ne 0) {
        Write-Warning "Không tạo được DB qua mysql CLI. Kiểm tra XAMPP/MySQL đang chạy."
    }
} else {
    Write-Warning "Không tìm thấy mysql.exe — bỏ qua CREATE DATABASE. Tạo DB thủ công trong phpMyAdmin nếu cần."
}

if (-not (Test-Path (Join-Path $ProjectRoot ".env"))) {
    Copy-Item (Join-Path $ProjectRoot ".env.example") (Join-Path $ProjectRoot ".env")
    Write-Host "==> Đã tạo .env từ .env.example" -ForegroundColor Yellow
}

$appKey = Get-DotEnvValue "APP_KEY"
if (-not $appKey -or $appKey -eq "") {
    Write-Host "==> Tạo APP_KEY (artisan key:generate)..." -ForegroundColor Yellow
    & $Php artisan key:generate --force
}

Write-Host "==> migrate:fresh --seed (xóa và tạo lại bảng + dữ liệu mẫu)..." -ForegroundColor Yellow
& $Php artisan config:clear
& $Php artisan migrate:fresh --seed --force
if ($LASTEXITCODE -ne 0) {
    Write-Error "migrate:fresh --seed thất bại. Kiểm tra .env (DB_*)."
    exit 1
}

Write-Host "==> storage:link..." -ForegroundColor Yellow
& $Php artisan storage:link 2>$null

Write-Host ""
Write-Host "Hoàn tất!" -ForegroundColor Green
Write-Host "  Admin: admin@vpp.local / admin123"
Write-Host "  User:  user@vpp.local / user123"
Write-Host "  Chạy server: $Php artisan serve"
