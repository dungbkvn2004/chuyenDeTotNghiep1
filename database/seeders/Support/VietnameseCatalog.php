<?php

namespace Database\Seeders\Support;

/**
 * Dữ liệu mẫu tiếng Việt cho factory & seeder.
 */
class VietnameseCatalog
{
    /** @return list<string> */
    public static function categoryNames(): array
    {
        return [
            'Bút viết',
            'Vở — Sổ tay',
            'Giấy in — Photo',
            'Dụng cụ học tập',
            'File — Kẹp tài liệu',
            'Bút màu — Sáp màu',
            'Dao — Kéo — Bấm ghim',
            'Bút chì — Gôm — Gọt',
            'Thiết bị văn phòng nhỏ',
            'Bìa — Túi đựng',
            'Mực — Ruột bút',
            'Băng keo — Keo dán',
            'Thước — Compa',
            'Lưu trữ — Hộp đựng',
            'Quà tặng — Bộ combo',
        ];
    }

    /** @return list<string> */
    public static function categorySlugs(): array
    {
        return [
            'but-viet',
            'vo-so-tay',
            'giay-in-photo',
            'dung-cu-hoc-tap',
            'file-kep',
            'but-mau-sap-mau',
            'dao-keo-bam-ghim',
            'but-chi-gom-got',
            'thiet-bi-van-phong-nho',
            'bia-tui-dung',
            'muc-ruot-but',
            'bang-keo-keo-dan',
            'thuoc-compa',
            'luu-tru-hop-dung',
            'qua-tang-bo-combo',
        ];
    }

    /** @return list<string> */
    public static function ho(): array
    {
        return ['Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Huỳnh', 'Võ', 'Đặng', 'Bùi', 'Đỗ', 'Ngô', 'Dương', 'Lý', 'Mai', 'Phan'];
    }

    /** @return list<string> */
    public static function tenDem(): array
    {
        return ['Văn', 'Thị', 'Đức', 'Minh', 'Thu', 'Kim', 'Ngọc', 'Hữu', 'Xuân', 'Bảo', 'Gia', 'Tuấn', 'Hồng', 'Thanh', 'Quốc'];
    }

    /** @return list<string> */
    public static function ten(): array
    {
        return ['An', 'Bình', 'Chi', 'Dũng', 'Em', 'Giang', 'Hà', 'Huy', 'Khang', 'Lan', 'Linh', 'Long', 'Mai', 'Nam', 'Nga', 'Oanh', 'Phúc', 'Quân', 'Sơn', 'Tâm', 'Uyên', 'Việt', 'Yến', 'Đạt', 'Hạnh', 'Khôi', 'My', 'Phương', 'Quỳnh', 'Trang', 'Vũ', 'Xuân'];
    }

    /** @return list<string> */
    public static function duongPho(): array
    {
        return [
            'Nguyễn Huệ', 'Lê Lợi', 'Trần Hưng Đạo', 'Pasteur', 'Cách Mạng Tháng Tám',
            'Võ Văn Tần', 'Điện Biên Phủ', 'Hoàng Diệu', 'Hai Bà Trưng', 'Phan Đình Phùng',
        ];
    }

    /** @return list<string> */
    public static function productPrefixes(): array
    {
        return [
            'Bút bi', 'Bút gel', 'Bút lông dầu', 'Bút chì gỗ', 'Bút máy', 'Bút xóa được',
            'Vở ô ly', 'Vở kẻ ngang', 'Sổ bìa cứng', 'Sổ lò xo', 'Tập học sinh',
            'Giấy A4', 'Giấy photo', 'Giấy note', 'Decal nhãn',
            'Kẹp bướm', 'File lá', 'Bìa nút', 'Túi zip',
            'Thước kẻ', 'Compa', 'Tẩy', 'Gọt chì', 'Bấm kim', 'Kéo văn phòng',
            'Hộp bút', 'Bảng từ', 'Bút dạ quang', 'Ruột bút', 'Mực bút máy',
        ];
    }

    /** @return list<string> */
    public static function brands(): array
    {
        return ['Thiên Long', 'Flexoffice', 'Deli', 'Stacom', 'Classmate', 'OfficeMate', 'Hồng Hà', 'Grand', 'PaperOne', 'Double A', 'Artline', 'Pentel'];
    }

    /** @return list<string> */
    public static function badgeLabels(): array
    {
        return ['Mới', 'Bán chạy', 'Giới hạn', 'Hàng có sẵn', 'Ưu đãi'];
    }

    public static function randomFullName(): string
    {
        $faker = fake();
        $ho = $faker->randomElement(self::ho());
        $ten = $faker->randomElement(self::ten());

        if ($faker->boolean(55)) {
            return $ho.' '.$faker->randomElement(self::tenDem()).' '.$ten;
        }

        return $ho.' '.$ten;
    }

    public static function randomAddress(): string
    {
        $faker = fake();

        return $faker->numberBetween(12, 388).' đường '.$faker->randomElement(self::duongPho()).', Q.'
            .$faker->numberBetween(1, 12).', TP.HCM';
    }

    public static function randomProductName(): string
    {
        $faker = fake();
        $prefix = $faker->randomElement(self::productPrefixes());
        $brand = $faker->randomElement(self::brands());
        $suffix = $faker->randomElement(['cao cấp', 'học sinh', 'văn phòng', 'tiêu chuẩn', 'mẫu mới']);

        return $prefix.' '.$brand.' — '.$suffix.' ('.$faker->bothify('??-###').')';
    }

    public static function randomDescription(): string
    {
        $faker = fake();

        return 'Sản phẩm '.$faker->randomElement(['chính hãng', 'phân phối chính thức', 'nhập khẩu']).' — '
            .$faker->randomElement(['Thích hợp dùng hằng ngày', 'Độ bền cao', 'Thiết kế gọn nhẹ']).'. '
            .$faker->paragraph(2);
    }

    /** @return list<string> */
    public static function logActions(): array
    {
        return [
            'Cập nhật trạng thái đơn hàng',
            'Chỉnh sửa thông tin sản phẩm',
            'Thêm sản phẩm mới',
            'Xuất CSV đơn hàng',
            'Cập nhật danh mục',
            'Đăng nhập quản trị',
            'Thay đổi vai trò người dùng',
        ];
    }
}
