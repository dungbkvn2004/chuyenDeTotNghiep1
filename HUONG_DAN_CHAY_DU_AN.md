## Hướng dẫn khởi chạy dự án `VanPhongPham` (Laravel)

### Yêu cầu môi trường
- **PHP 8.2+** (bạn đang dùng `C:\xampp\php\php.exe`)
- **Composer 2**
- **Node.js + NPM** (để build giao diện Vite/Tailwind)
- **MySQL** (khuyến nghị dùng XAMPP)

### Cài đặt lần đầu
Mở PowerShell tại thư mục dự án:

```powershell
cd "D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\VanPhongPham"
```

Chạy cài đặt:

```powershell
composer install
copy .env.example .env
E:\hoc tap\app\xampp\php\php.exe artisan key:generate
```

### Cấu hình VietQR (thanh toán chuyển khoản)

Thêm vào `.env` (xem `.env.example`):

```env
VIETQR_BANK_ID=970422
VIETQR_ACCOUNT_NO=0123456789
VIETQR_ACCOUNT_NAME=TEN CHU TAI KHOAN
VIETQR_TEMPLATE=compact2
```

API ảnh QR: `https://img.vietqr.io/image/<BANK_ID>-<ACCOUNT_NO>-<TEMPLATE>.png?amount=...&addInfo=...&accountName=...`

Cập nhật DB đã có sẵn (giữ dữ liệu, không cần file SQL):

```powershell
C:\xampp\php\php.exe artisan db:patch-vietqr
C:\xampp\php\php.exe artisan config:clear
```

### Database (MySQL)
Dự án dùng **MySQL**.

Thông tin kết nối mặc định trong `.env`:
- User: `root`
- Password: `123456`
- Database: `vanphongpham`

#### Cách A — Một lệnh (Windows, khuyến nghị)

Tạo DB + migrate + seed tự động (đọc `.env`):

```powershell
powershell -ExecutionPolicy Bypass -File database\scripts\setup-database.ps1
```

#### Cách B — Từng bước thủ công

Tạo database (nếu chưa có) — **PowerShell**:

```powershell
& "E:\hoc tap\app\xampp\mysql\bin\mysql.exe" -uroot -p123456 -e "CREATE DATABASE IF NOT EXISTS vanphongpham CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Chạy migrate + seed (tạo toàn bộ bảng + dữ liệu mẫu):

```powershell
C:\xampp\php\php.exe artisan config:clear
C:\xampp\php\php.exe artisan migrate:fresh --seed
```

> **Lưu ý PowerShell:** không dùng `mysql ... < file.sql` (lỗi `RedirectionNotSupported`). Dùng `php artisan db:patch-vietqr` hoặc xem `database/sql/README.md`.

#### Chuyển sang máy khác

1. Copy project, chạy `composer install`, `copy .env.example .env`, chỉnh `DB_*` và `VIETQR_*`.
2. Chạy `powershell -ExecutionPolicy Bypass -File database\scripts\setup-database.ps1`  
   **hoặc** `php artisan migrate:fresh --seed`.
3. `npm install` + `npm run build`, `php artisan storage:link`, `php artisan serve`.

### Storage link (ảnh upload)
Nếu bạn dùng upload ảnh sản phẩm (admin), hãy tạo symlink `storage`:

```powershell
E:\hoc tap\app\xampp\php\php.exe artisan storage:link
```

### Build frontend (Vite)

```powershell
npm install
npm run build
```

Khi dev (hot reload):

```powershell
npm run dev
```

### Chạy serverv

```powershell
& "E:\hoc tap\app\xampp\php\php.exe" artisan serve
```

Mặc định chạy ở `http://127.0.0.1:8000`.

### Tài khoản demo sau khi seed
- **Admin**
  - Email: `admin@vpp.local`
  - Mật khẩu: `admin123`
- **User**
  - Email: `user@vpp.local`
  - Mật khẩu: `user123`

### Các đường dẫn chính
- **Trang shop**: `/`
- **Chi tiết sản phẩm**: `/products/{product}`
- **Wishlist** (cần đăng nhập): `POST /wishlist/toggle`
- **Giỏ hàng** (cần đăng nhập): `/cart`
- **Thanh toán** (cần đăng nhập): `/checkout` → sau xác nhận chuyển sang `/orders/{id}/payment` (VietQR)
- **Lịch sử đơn** (cần đăng nhập): `/orders`
- **Admin dashboard** (cần admin): `/admin`
- **Sitemap**: `/site_map.xml` và `/site_map`

### Các lệnh hay dùng (khi bị lỗi cache/config)

```powershell
C:\xampp\php\php.exe artisan optimize:clear
C:\xampp\php\php.exe artisan config:clear
C:\xampp\php\php.exe artisan route:clear
C:\xampp\php\php.exe artisan view:clear
```

### Ghi chú phát triển (Dev)
- Khi chạy dev UI, bạn thường cần **2 cửa sổ terminal**:
  - **Terminal A**: `C:\xampp\php\php.exe artisan serve`
  - **Terminal B**: `npm run dev`
- Nếu dùng `npm run build` thì không cần chạy Vite dev server, nhưng khi code UI sẽ không hot-reload.

### Cấu hình VietQR (thanh toán chuyển khoản)

Trong file `.env`, điền **số tài khoản và tên chủ TK thật** (không để trống):

```env
VIETQR_BANK_ID=970422
VIETQR_ACCOUNT_NO=so_tai_khoan_cua_ban
VIETQR_ACCOUNT_NAME=TEN CHU TAI KHOAN
VIETQR_TEMPLATE=compact2
```

Sau đó:

```powershell
C:\xampp\php\php.exe artisan config:clear
```

Nếu thiếu `VIETQR_ACCOUNT_NO` hoặc `VIETQR_ACCOUNT_NAME`, trang thanh toán sẽ báo *Chưa cấu hình VietQR*.

### Lỗi thường gặp
- **Trang trắng / thiếu CSS**:
  - chạy `npm install` và `npm run build`, hoặc chạy `npm run dev` khi phát triển
- **DB lỗi/mất bảng / migrate lỗi**:
  - kiểm tra `.env` đúng DB chưa
  - chạy lại `C:\xampp\php\php.exe artisan migrate:fresh --seed`
- **Không thấy ảnh upload**:
  - chạy `C:\xampp\php\php.exe artisan storage:link`
- **403 khi vào `/admin`**:
  - đăng nhập bằng admin demo (`admin@vpp.local`) hoặc đảm bảo user có quyền admin (hàm `isAdmin()`)
- **`MissingAppKeyException` / No application encryption key**:
  - `APP_KEY` trong `.env` đang trống → chạy `C:\xampp\php\php.exe artisan key:generate` rồi `artisan config:clear`

