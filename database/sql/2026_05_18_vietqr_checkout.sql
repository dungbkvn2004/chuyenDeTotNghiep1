-- Cập nhật DB cho thanh toán VietQR (chạy trên MySQL local)
-- Database: vanphongpham | User: root | Password: 123456
--
-- Cách chạy (khuyến nghị — không cần mysql CLI):
--   php artisan db:patch-vietqr
--
-- PowerShell (không dùng ký tự <):
--   Get-Content database\sql\2026_05_18_vietqr_checkout.sql -Raw | C:\xampp\mysql\bin\mysql.exe -uroot -p123456 vanphongpham
--
-- Cài mới toàn bộ: php artisan migrate:fresh --seed

USE vanphongpham;

-- Chuẩn hóa phương thức thanh toán cũ sang VietQR (không đổi cấu trúc bảng)
UPDATE orders
SET payment_method = 'vietqr'
WHERE payment_method IS NULL
   OR payment_method IN ('card', 'wallet', 'momo', 'zalopay', 'bank_transfer');

-- Ghi chú: cấu hình tài khoản ngân hàng trong file .env (không lưu trong DB):
--   VIETQR_BANK_ID=970422
--   VIETQR_ACCOUNT_NO=0123456789
--   VIETQR_ACCOUNT_NAME=CONG TY VAN PHONG PHAM
--   VIETQR_TEMPLATE=compact2
