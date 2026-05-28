# SQL bổ sung (không thay thế migrate)

## Cài mới hoặc máy khác (khuyến nghị)

Không cần chạy file `.sql` nếu bạn seed lại từ đầu:

```powershell
C:\xampp\php\php.exe artisan migrate:fresh --seed
```

Hoặc dùng script PowerShell (Windows):

```powershell
powershell -ExecutionPolicy Bypass -File database\scripts\setup-database.ps1
```

## Chỉ cập nhật DB đã có sẵn (giữ dữ liệu cũ)

**Cách 1 — Artisan (khuyến nghị, mọi OS):**

```powershell
C:\xampp\php\php.exe artisan db:patch-vietqr
C:\xampp\php\php.exe artisan config:clear
```

**Cách 2 — PowerShell + mysql (không dùng `<`):**

```powershell
Get-Content database\sql\2026_05_18_vietqr_checkout.sql -Raw | & "C:\xampp\mysql\bin\mysql.exe" -uroot -p123456 vanphongpham
```

**Cách 3 — CMD:**

```cmd
cmd /c "C:\xampp\mysql\bin\mysql.exe -uroot -p123456 vanphongpham < database\sql\2026_05_18_vietqr_checkout.sql"
```

> PowerShell **không** hỗ trợ `mysql ... < file.sql` — sẽ báo lỗi `RedirectionNotSupported`.
