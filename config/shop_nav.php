<?php

/**
 * Menu shop: map nhãn hiển thị → URL đúng (slug danh mục hoặc query listing).
 * resolve: slug DB → fallback theo tên tiếng Việt (App\Support\ShopNavigation).
 */
return [
    'items' => [
        [
            'label' => 'Tất cả sản phẩm',
            'type' => 'home',
        ],
        [
            'label' => 'Hàng mới về',
            'type' => 'listing',
            'query' => ['sort' => 'newest'],
        ],
        [
            'label' => 'Vở / Sổ tay',
            'type' => 'category',
            'slug' => 'vo-so-tay',
            'match_names' => ['Vở — Sổ tay', 'Vở', 'Sổ tay', 'Notebook'],
        ],
        [
            'label' => 'Bút',
            'type' => 'category',
            'slug' => 'but-viet',
            'match_names' => ['Bút viết', 'Bút'],
        ],
        [
            'label' => 'Bộ quà tặng',
            'type' => 'category',
            'slug' => 'qua-tang-bo-combo',
            'match_names' => ['Quà tặng — Bộ combo', 'Bộ quà tặng', 'Dụng cụ học tập', 'Quà tặng'],
        ],
    ],
];
