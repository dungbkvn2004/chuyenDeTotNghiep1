# VanPhongPham — Hệ thống bán văn phòng phẩm (Laravel 12)

Dự án web bán đồ văn phòng phẩm gồm 2 khu vực:
- **Shop (User)**: duyệt sản phẩm, lọc/tìm kiếm, wishlist, giỏ hàng, checkout, xem lịch sử/chi tiết đơn.
- **Admin**: dashboard, quản lý danh mục/sản phẩm/đơn hàng/người dùng, thông báo, export.

> Gợi ý: Hướng dẫn chạy chi tiết xem `HUONG_DAN_CHAY_DU_AN.md`.

## Công nghệ sử dụng
- **Backend**: Laravel **12** (PHP **8.2+**)
- **Auth**: Laravel Breeze (Blade)
- **Frontend build**: Vite + Tailwind (Blade views)
- **Database**: MySQL

## Tính năng chính
- **Catalog**: trang home `/` + listing có filter (từ khóa, danh mục, khoảng giá, sort).
- **Chi tiết sản phẩm**: `/products/{product}` + sản phẩm liên quan.
- **Wishlist**: toggle (yêu cầu đăng nhập).
- **Giỏ hàng**: thêm/cập nhật/xóa, tự giới hạn theo tồn kho.
- **Checkout**: tạo đơn trong transaction, lock dữ liệu để tránh vượt tồn kho, trừ tồn kho khi đặt hàng.
- **Đơn hàng**: user xem danh sách/chi tiết đơn của mình.
- **Admin**:
  - CRUD **Categories** + bật/tắt status
  - CRUD **Products**
  - Quản lý **Orders** (xem/cập nhật trạng thái)
  - Quản lý **Users**
  - **Search**, **Notifications**, **Export** (CSV)

## Phân quyền
- **Admin**: route prefix `/admin` dùng middleware `admin` (check `user->isAdmin()`).
- **User**: các route như `/cart`, `/checkout`, `/orders`, `/profile` yêu cầu đăng nhập.

## Các đường dẫn chính
- **Shop**: `/`
- **Chi tiết sản phẩm**: `/products/{product}`
- **Giỏ hàng** (cần đăng nhập): `/cart`
- **Thanh toán** (cần đăng nhập): `/checkout`
- **Đơn hàng của tôi** (cần đăng nhập): `/orders`
- **Admin dashboard** (cần admin): `/admin`
- **Sitemap**: `/site_map.xml` và `/site_map`

## Tài khoản demo (sau khi seed)
- **Admin**: `admin@vpp.local` / `admin123`
- **User**: `user@vpp.local` / `user123`

## Quick start (Windows/XAMPP)
Mở PowerShell tại thư mục dự án:

```powershell
cd "D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\VanPhongPham"
```

### 1) Cài đặt backend

```powershell
composer install
copy .env.example .env
C:\xampp\php\php.exe artisan key:generate
```

### 2) Tạo database MySQL
Chỉnh `.env` theo máy bạn. Mặc định dự án dùng:
- `DB_DATABASE=vanphongpham`
- `DB_USERNAME=root`
- `DB_PASSWORD=123456`

Tạo DB + migrate + seed (Windows — một lệnh):

```powershell
powershell -ExecutionPolicy Bypass -File database\scripts\setup-database.ps1
```

Hoặc từng bước:

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -uroot -p123456 -e "CREATE DATABASE IF NOT EXISTS vanphongpham CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
C:\xampp\php\php.exe artisan migrate:fresh --seed
```

Cập nhật DB cũ (giữ dữ liệu): `php artisan db:patch-vietqr` — xem `database/sql/README.md`.

### 4) Build frontend (Vite)

```powershell
npm install
npm run build
```

Khi dev (hot reload):

```powershell
npm run dev
```

### 5) Storage link (ảnh upload)

```powershell
C:\xampp\php\php.exe artisan storage:link
```

### 6) Chạy server

```powershell
C:\xampp\php\php.exe artisan serve
```

Mặc định: `http://127.0.0.1:8000`

## Cấu trúc thư mục quan trọng
- `routes/web.php`, `routes/auth.php`: định tuyến shop/admin/auth
- `app/Http/Controllers/*`: controller shop
- `app/Http/Controllers/Admin/*`: controller admin
- `app/Models/*`: model (`Product`, `Category`, `Cart`, `Order`, ...)
- `database/migrations/*`: schema MySQL
- `database/seeders/*` + `database/factories/*`: dữ liệu mẫu
- `resources/views/*`: Blade (shop/admin/auth)
- `app/Support/*` + `app/helpers.php`: logic hỗ trợ (tính tổng tiền, format VND, wishlist, nav, ...)

## Xử lý lỗi thường gặp
- **Thiếu CSS/JS**: chạy `npm install` và `npm run build` (hoặc dùng `npm run dev` khi phát triển).
- **DB lỗi / mất bảng**: chạy lại `C:\xampp\php\php.exe artisan migrate:fresh --seed`.
- **Không thấy ảnh upload**: chạy `C:\xampp\php\php.exe artisan storage:link`.