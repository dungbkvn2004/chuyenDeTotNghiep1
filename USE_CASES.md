# USE CASES — Dự án `VanPhongPham` (Laravel)

## (1) Bảng Actors

| Actor | Mô tả | Phạm vi quyền/hành vi (suy ra từ routes + middleware) |
|---|---|---|
| Khách (Guest) | Người chưa đăng nhập | Xem trang shop (home/listing), xem chi tiết sản phẩm, xem sitemap, gửi form newsletter. Không truy cập được `/cart`, `/checkout`, `/orders`, `/profile`, `/admin/*`. |
| Người dùng (User) | Người dùng đã đăng nhập (role=`user` hoặc `admin` nhưng đang dùng chức năng shop) | Quản lý hồ sơ cá nhân (`/profile`), thao tác giỏ hàng, checkout tạo đơn, xem danh sách/chi tiết đơn của chính mình, toggle wishlist (API). |
| Quản trị viên (Admin) | Người dùng có `role=admin` và qua middleware `admin` | Truy cập `/admin/*`: dashboard, notifications, CRUD categories/products, quản lý orders/users, search, export CSV. |
| Hệ thống | Ứng dụng Laravel + DB | Tự tính tổng tiền/thuế, kiểm tồn kho, khóa bản ghi khi checkout (transaction/lock), tạo sitemap XML, xuất CSV (stream download), trả JSON khi request expectsJson/AJAX. |

## (2) Bảng Use case tổng quát

| Mã UC | Tên use case tổng quát | Actor chính | Mô tả ngắn |
|---|---|---|---|
| UC1 | Xác thực & tài khoản | Khách / Người dùng | Đăng ký, đăng nhập, đăng xuất, quên/đặt lại mật khẩu, xác minh email (Breeze), xóa tài khoản. |
| UC2 | Duyệt & tìm sản phẩm (Shop) | Khách | Xem trang home/listing, tìm kiếm/lọc/sắp xếp sản phẩm, xem chi tiết sản phẩm & gợi ý liên quan. |
| UC3 | Yêu thích (Wishlist) | Người dùng | Thêm/bỏ sản phẩm khỏi danh sách yêu thích (toggle) và xem trong tab wishlist ở profile. |
| UC4 | Quản lý giỏ hàng (Cart) | Người dùng | Xem giỏ, thêm/cập nhật/xóa sản phẩm trong giỏ, hệ thống giới hạn theo tồn kho. |
| UC5 | Thanh toán & đơn hàng (Checkout/Orders) | Người dùng | Tạo đơn từ giỏ hàng, kiểm tồn kho trong transaction, trừ tồn kho, xem danh sách/chi tiết đơn của mình. |
| UC6 | Quản trị danh mục & sản phẩm | Quản trị viên | CRUD categories/products, bật/tắt hiển thị (status), lọc/tìm theo nhiều tiêu chí, upload/xóa ảnh sản phẩm. |
| UC7 | Quản trị đơn hàng & vận hành | Quản trị viên | Xem/lọc/tìm đơn hàng, xem chi tiết, cập nhật trạng thái; xem dashboard, notifications, search tổng; xuất CSV. |
| UC8 | Trang hệ thống (Sitemap/Newsletter) | Khách | Xem sitemap XML + trang sitemap, gửi đăng ký nhận newsletter. |

## (3) Các bảng Use case phân rã

### UC1 — Xác thực & tài khoản

| Mã UC | Tên use case con | Actor chính | Tiền điều kiện | Kết quả/đầu ra |
|---|---|---|---|---|
| UC1_01 | Đăng ký tài khoản | Khách | Chưa đăng nhập | Tạo user mới (Breeze), chuyển sang trạng thái đã đăng nhập hoặc yêu cầu xác minh email tùy cấu hình. |
| UC1_02 | Đăng nhập | Khách | Đã có tài khoản hợp lệ | Tạo phiên đăng nhập; truy cập được các route cần `auth`. |
| UC1_03 | Đăng xuất | Người dùng | Đang đăng nhập | Hủy phiên đăng nhập, quay về trạng thái khách. |
| UC1_04 | Quên mật khẩu (gửi link reset) | Khách | Có email đã đăng ký | Gửi email reset password theo flow của Breeze (nếu mail cấu hình). |
| UC1_05 | Đặt lại mật khẩu | Khách | Có token reset hợp lệ | Cập nhật mật khẩu mới, có thể đăng nhập bằng mật khẩu mới. |
| UC1_06 | Xác minh email | Người dùng | Đang đăng nhập, có cơ chế verify | Email được đánh dấu verified (route verify/throttle của Breeze). |
| UC1_07 | Cập nhật hồ sơ cá nhân | Người dùng | Đang đăng nhập | Cập nhật thông tin profile (theo `ProfileUpdateRequest`); nếu đổi email thì reset `email_verified_at`. |
| UC1_08 | Xóa tài khoản | Người dùng | Đang đăng nhập; nhập đúng mật khẩu hiện tại | Xóa user, logout, invalidate session và về trang `/`. |

### UC2 — Duyệt & tìm sản phẩm (Shop)

| Mã UC | Tên use case con | Actor chính | Tiền điều kiện | Kết quả/đầu ra |
|---|---|---|---|---|
| UC2_01 | Xem trang home | Khách | Không | Hiển thị `shop.home` với danh mục (category status=true) và editor choice (8 sản phẩm mới). |
| UC2_02 | Xem danh sách sản phẩm (listing) | Khách | Không | Hiển thị `shop.listing` với phân trang sản phẩm (status=true, category status=true) + giữ query string. |
| UC2_03 | Tìm kiếm theo tên sản phẩm | Khách | Có query `q` | Danh sách sản phẩm lọc theo `name like %q%`. |
| UC2_04 | Lọc theo danh mục | Khách | Có `category_id` hợp lệ | Danh sách sản phẩm theo `category_id`. |
| UC2_05 | Lọc theo khoảng giá | Khách | Có `min_price`/`max_price` | Danh sách sản phẩm trong khoảng giá; giá tối đa lấy từ catalog hiện có. |
| UC2_06 | Sắp xếp danh sách | Khách | Có `sort` | Sắp xếp theo `newest/price_asc/price_desc/popular` (popular theo tổng số lượng bán). |
| UC2_07 | Xem chi tiết sản phẩm | Khách | Product tồn tại và `status=true`, category `status=true` | Hiển thị `shop.show` + sản phẩm liên quan (ưu tiên cùng category). |

### UC3 — Yêu thích (Wishlist)

| Mã UC | Tên use case con | Actor chính | Tiền điều kiện | Kết quả/đầu ra |
|---|---|---|---|---|
| UC3_01 | Toggle yêu thích sản phẩm | Người dùng | Đang đăng nhập; `product_id` tồn tại | Nếu đã yêu thích thì detach, chưa có thì attach; trả về redirect + flash status hoặc JSON (`in_wishlist`). |
| UC3_02 | Xem danh sách yêu thích trong profile | Người dùng | Đang đăng nhập; truy cập `/profile?tab=wishlist` | Hiển thị `shop.profile.edit` (tab wishlist) với danh sách sản phẩm yêu thích (kèm category). |

### UC4 — Quản lý giỏ hàng (Cart)

| Mã UC | Tên use case con | Actor chính | Tiền điều kiện | Kết quả/đầu ra |
|---|---|---|---|---|
| UC4_01 | Xem giỏ hàng | Người dùng | Đang đăng nhập | Hiển thị `shop.cart` với payload giỏ ban đầu (items, subtotal, tax, total, …). |
| UC4_02 | Thêm sản phẩm vào giỏ | Người dùng | Đang đăng nhập; product `status=true` | Tạo cart nếu chưa có; thêm/tăng quantity; quantity bị giới hạn bởi tồn kho; trả redirect hoặc JSON (cart_item_count). |
| UC4_03 | Cập nhật số lượng item | Người dùng | Đang đăng nhập; `item_id` thuộc cart của user | Cập nhật quantity (<= tồn kho); trả redirect hoặc JSON kèm payload giỏ mới. |
| UC4_04 | Xóa item khỏi giỏ | Người dùng | Đang đăng nhập; `item_id` thuộc cart của user | Xóa cart_item; trả redirect hoặc JSON kèm payload giỏ mới. |

### UC5 — Thanh toán & đơn hàng (Checkout/Orders)

| Mã UC | Tên use case con | Actor chính | Tiền điều kiện | Kết quả/đầu ra |
|---|---|---|---|---|
| UC5_01 | Mở trang checkout | Người dùng | Đang đăng nhập; giỏ không rỗng | Hiển thị `shop.checkout` với tổng tiền (subtotal/gift/shipping/tax/total) và cờ đơn đầu tiên. |
| UC5_02 | Đặt hàng (tạo đơn) | Người dùng | Đang đăng nhập; form checkout hợp lệ; giỏ không rỗng | Tạo `orders` + `order_items` trong transaction; lock cart & product; kiểm `status` và tồn kho; trừ tồn kho; xóa giỏ; redirect sang chi tiết đơn. |
| UC5_03 | Xem danh sách đơn hàng của tôi | Người dùng | Đang đăng nhập | Hiển thị `shop.orders.index` với phân trang các đơn của user, load items.product. |
| UC5_04 | Xem chi tiết đơn hàng của tôi | Người dùng | Đang đăng nhập; order thuộc user | Hiển thị `shop.orders.show` với items.product; nếu không thuộc user thì 404. |

### UC6 — Quản trị danh mục & sản phẩm

| Mã UC | Tên use case con | Actor chính | Tiền điều kiện | Kết quả/đầu ra |
|---|---|---|---|---|
| UC6_01 | Xem danh sách danh mục (có tìm kiếm) | Quản trị viên | Đăng nhập admin | Hiển thị `admin.categories.index` (hoặc partial table) với paginate + cards thống kê (top/lowest/top sold). |
| UC6_02 | Tạo danh mục | Quản trị viên | Đăng nhập admin; dữ liệu hợp lệ | Tạo category (tự gán icon mặc định nếu thiếu, status mặc định true); redirect + status. |
| UC6_03 | Sửa danh mục | Quản trị viên | Đăng nhập admin; category tồn tại | Cập nhật name/description/icon/status; nếu chuyển từ public→draft thì ẩn toàn bộ sản phẩm thuộc danh mục (status=false). |
| UC6_04 | Bật/tắt trạng thái danh mục | Quản trị viên | Đăng nhập admin | Toggle `categories.status`; nếu khóa danh mục thì ẩn toàn bộ product trong danh mục. |
| UC6_05 | Xóa danh mục | Quản trị viên | Đăng nhập admin; category tồn tại | Xóa category (controller hiện tại không chặn trường hợp còn sản phẩm). |
| UC6_06 | Xem danh sách sản phẩm (lọc/tìm) | Quản trị viên | Đăng nhập admin | Hiển thị `admin.products.index` với filter: q, category_id, stock(in/low/out), visibility(status). |
| UC6_07 | Tạo sản phẩm (có upload ảnh) | Quản trị viên | Đăng nhập admin; dữ liệu hợp lệ | Tạo product; parse highlights/gallery từ text; upload ảnh (public disk) nếu có; redirect + status. |
| UC6_08 | Sửa sản phẩm (thay/xóa ảnh) | Quản trị viên | Đăng nhập admin; product tồn tại | Cập nhật product; có thể thay ảnh (xóa ảnh cũ) hoặc remove ảnh; redirect + status. |
| UC6_09 | Xóa sản phẩm | Quản trị viên | Đăng nhập admin; product tồn tại | Xóa product; nếu ảnh lưu local thì xóa file trên disk `public`. |

### UC7 — Quản trị đơn hàng & vận hành

| Mã UC | Tên use case con | Actor chính | Tiền điều kiện | Kết quả/đầu ra |
|---|---|---|---|---|
| UC7_01 | Xem dashboard admin | Quản trị viên | Đăng nhập admin | Hiển thị `admin.dashboard` với thẻ thống kê, biểu đồ doanh thu, top category theo doanh thu, đơn gần đây. |
| UC7_01A | Lấy dữ liệu biểu đồ doanh thu (AJAX/JSON) | Quản trị viên | Đăng nhập admin; gọi endpoint dashboard revenue | Trả JSON cho biểu đồ doanh thu theo `revenue_days` (30/90): `axis_labels`, `chart_line_path`, `chart_area_path`. |
| UC7_02 | Xem danh sách đơn hàng (lọc/tìm) | Quản trị viên | Đăng nhập admin | Hiển thị `admin.orders.index` (hoặc partial table) với filter status + tìm theo id/receiver/phone/address/user. |
| UC7_03 | Xem chi tiết đơn hàng | Quản trị viên | Đăng nhập admin; order tồn tại | Hiển thị `admin.orders.show` với user + items.product + danh sách status cho phép. |
| UC7_04 | Cập nhật trạng thái đơn hàng | Quản trị viên | Đăng nhập admin; status hợp lệ | Update `orders.status` (pending/confirmed/shipping/completed/cancelled); trả redirect + flash hoặc 204 cho AJAX. |
| UC7_05 | Quản lý users (xem/tìm/thêm/sửa/xóa) | Quản trị viên | Đăng nhập admin | CRUD user + phân quyền role admin/user; không cho xóa chính mình; không cho xóa 2 tài khoản demo cố định. |
| UC7_06 | Xem notifications vận hành | Quản trị viên | Đăng nhập admin | Hiển thị `admin.notifications.index`: cảnh báo đơn pending, out-of-stock/low-stock, hidden products/categories, queue jobs, log gần đây. |
| UC7_07 | Tìm kiếm tổng trong admin | Quản trị viên | Đăng nhập admin; có `q` | Hiển thị `admin.search` với kết quả products/categories/users/orders theo từ khóa. |
| UC7_08 | Export CSV (orders/categories/users) | Quản trị viên | Đăng nhập admin | Tải file CSV qua streamDownload; có thể lọc theo `q`/`status` tùy endpoint export. |

### UC8 — Trang hệ thống (Sitemap/Newsletter)

| Mã UC | Tên use case con | Actor chính | Tiền điều kiện | Kết quả/đầu ra |
|---|---|---|---|---|
| UC8_01 | Xem sitemap XML | Khách | Không | Trả về `application/xml` từ view `sitemaps.site_map_xml` (categories status=true, products status=true & category status=true). |
| UC8_02 | Xem trang sitemap (HTML) | Khách | Không | Hiển thị `sitemaps.site_map_page` với danh sách category public + count sản phẩm public. |
| UC8_03 | Đăng ký nhận newsletter | Khách | Email hợp lệ | Validate email, redirect back với flash message “Cảm ơn…” (`newsletter.subscribe`). |

