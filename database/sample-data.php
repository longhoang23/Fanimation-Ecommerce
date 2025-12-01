<?php

if (!function_exists('rotateValues')) {
    function rotateValues(array $pool, int $start, int $length = 3): array
    {
        $result = [];
        $count = count($pool);
        if ($count === 0) {
            return $result;
        }
        for ($i = 0; $i < $length; $i++) {
            $result[] = $pool[($start + $i) % $count];
        }
        return array_values(array_unique($result));
    }
}

if (!function_exists('generateProducts')) {
    function generateProducts(
    string $category,
    string $skuPrefix,
    int $startNumber,
    int $count,
    array $typePool,
    array $brandPool,
    float $basePrice,
    float $priceStep,
    array $featurePool,
    array $colorPool,
    array $imagePool
): array {
    $products = [];
    for ($i = 0; $i < $count; $i++) {
        $number = $startNumber + $i;
        $sku = sprintf('%s-%03d', $skuPrefix, $number);
        $type = $typePool[$i % count($typePool)];
        $brand = $brandPool[$i % count($brandPool)];
        $price = round($basePrice + ($i % 4) * $priceStep, 2);
        $features = rotateValues($featurePool, $i, 3);
        $colors = rotateValues($colorPool, $i, 2);
        $image = $imagePool[$i % count($imagePool)];

        $products[] = [
            'sku' => $sku,
            'name' => sprintf('%s %s %03d', $brand, $type, $number),
            'category' => $category,
            'type' => $type,
            'brand' => $brand,
            'price' => $price,
            'rating' => 4.2 + ($i % 3) * 0.2,
            'description' => sprintf('Phiên bản %s tối ưu cho không gian sống hiện đại.', $sku),
            'features' => $features,
            'colors' => $colors,
            'images' => [
                sprintf('%s?auto=format&fit=crop&w=900&q=80&sig=%d', $image, $number)
            ]
        ];
    }
        return $products;
    }
}

$baseProducts = [
    [
        'sku' => 'CF-001',
        'name' => 'AeroBreeze Smart Ceiling Fan',
        'category' => 'ceiling',
        'type' => 'Smart',
        'brand' => 'Fanimation',
        'price' => 199.99,
        'rating' => 4.7,
        'description' => 'Quạt trần thông minh tích hợp Wi-Fi, điều khiển ứng dụng.',
        'features' => ['Điều khiển qua app', 'Cảm biến nhiệt', 'Động cơ DC'],
        'colors' => ['Trắng', 'Đen bóng', 'Xám bạc'],
        'images' => [
            'https://images.unsplash.com/photo-1505691723518-36a5ac3be353?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=900&q=80'
        ]
    ],
    [
        'sku' => 'PF-101',
        'name' => 'GlideAir Pedestal Fan',
        'category' => 'pedestal',
        'type' => 'Smart',
        'brand' => 'Fanimation',
        'price' => 129.0,
        'rating' => 4.4,
        'description' => 'Quạt đứng điều khiển từ xa với màn hình LED, 12 cấp tốc độ.',
        'features' => ['Động cơ DC', 'Gió tự nhiên', 'Gió ngủ', 'Khóa trẻ em'],
        'colors' => ['Trắng', 'Xanh navy'],
        'images' => [
            'https://images.unsplash.com/photo-1594068948989-14068403cd1a?auto=format&fit=crop&w=900&q=80'
        ]
    ],
    [
        'sku' => 'WF-210',
        'name' => 'SlimJet Wall Fan',
        'category' => 'wall',
        'type' => 'Standard',
        'brand' => 'Fanimation',
        'price' => 79.99,
        'rating' => 4.3,
        'description' => 'Quạt treo tường siêu mỏng, góc quay 180°.',
        'features' => ['Dây kéo tiện lợi', 'Motor đồng', 'Chế độ yên tĩnh'],
        'colors' => ['Trắng'],
        'images' => [
            'https://images.unsplash.com/photo-1548907040-4baa42d10918?auto=format&fit=crop&w=900&q=80'
        ]
    ],
    [
        'sku' => 'EF-301',
        'name' => 'PureFlow Exhaust Fan',
        'category' => 'exhaust',
        'type' => 'Bathroom',
        'brand' => 'Fanimation',
        'price' => 69.0,
        'rating' => 4.0,
        'description' => 'Quạt hút âm trần chống ồn, van chắn gió ngược.',
        'features' => ['50 CFM', 'Độ ồn 0.3 sone', 'Đèn LED tích hợp'],
        'colors' => ['Trắng mờ'],
        'images' => [
            'https://images.unsplash.com/photo-1586015555751-63d2036db33b?auto=format&fit=crop&w=900&q=80'
        ]
    ],
    [
        'sku' => 'AC-401',
        'name' => 'SmartSense Remote Kit',
        'category' => 'accessories',
        'type' => 'Control',
        'brand' => 'Fanimation',
        'price' => 49.5,
        'rating' => 4.8,
        'description' => 'Bộ remote điều khiển thông minh tương thích quạt trần.',
        'features' => ['Cảm biến nhiệt độ', 'Hẹn giờ', 'Đồng bộ ứng dụng'],
        'colors' => ['Trắng', 'Đen'],
        'images' => [
            'https://images.unsplash.com/photo-1511385348-a52b4a160dc2?auto=format&fit=crop&w=900&q=80'
        ]
    ],
];

$products = $baseProducts;

$products = array_merge(
    $products,
    generateProducts(
        'ceiling',
        'CF',
        101,
        20,
        ['Smart', 'Premium', 'Silent', 'Designer'],
        ['NovaAir', 'SkyPulse', 'AeroWave'],
        185,
        18,
        ['Điều khiển giọng nói', 'Đèn LED hắt', 'Chế độ đảo gió', 'Cảm biến nhiệt'],
        ['Trắng mờ', 'Đen titan', 'Gỗ óc chó', 'Bạc satin'],
        [
            'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267',
            'https://images.unsplash.com/photo-1505691938895-1758d7feb511',
            'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1'
        ]
    ),
    generateProducts(
        'pedestal',
        'PF',
        201,
        20,
        ['Smart', 'Tower', 'Hybrid', 'Standard'],
        ['WindCore', 'GlidePro', 'AirBeam'],
        119,
        12,
        ['Động cơ DC', 'Gió tự nhiên', 'Lọc ion âm', 'Hẹn giờ 24h'],
        ['Trắng', 'Đen nhám', 'Xanh navy', 'Bạc xám'],
        [
            'https://images.unsplash.com/photo-1520880867055-1e30d1cb001c',
            'https://images.unsplash.com/photo-1523413651479-597eb2da0ad6',
            'https://images.unsplash.com/photo-1481277542470-605612bd2d61'
        ]
    ),
    generateProducts(
        'wall',
        'WF',
        301,
        20,
        ['Standard', 'Outdoor', 'Commercial', 'Smart'],
        ['ClimaGuard', 'PulseJet', 'AeroLink'],
        92,
        10,
        ['Chuẩn IP44', 'Motor đồng', 'Góc xoay 150°', 'Lưới chắn côn trùng'],
        ['Đen chống gỉ', 'Trắng xám', 'Bạc mờ'],
        [
            'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e',
            'https://images.unsplash.com/photo-1545239351-1141bd82e8a6',
            'https://images.unsplash.com/photo-1545239351-227d0a2fc2c4'
        ]
    ),
    generateProducts(
        'exhaust',
        'EF',
        401,
        20,
        ['Bathroom', 'Kitchen', 'Inline', 'Laundry'],
        ['PureFlow', 'AeroDry', 'VentPro'],
        85,
        9,
        ['Bộ lọc carbon', 'Cảm biến độ ẩm', 'Độ ồn thấp', 'Tự động tắt'],
        ['Trắng mờ', 'Trắng lạnh'],
        [
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b',
            'https://images.unsplash.com/photo-1586015555751-63d2036db33b'
        ]
    ),
    generateProducts(
        'accessories',
        'AC',
        501,
        20,
        ['Control', 'Lighting', 'Sensor', 'Mounting'],
        ['Fanimation', 'CalmiAir', 'GlowRing'],
        39,
        7,
        ['Cảm biến nhiệt', 'Tùy chỉnh ánh sáng', 'Tương thích Zigbee', 'Phụ kiện chống rung'],
        ['Trắng', 'Đen', 'Vàng champagne', 'Thép mạ kẽm'],
        [
            'https://images.unsplash.com/photo-1524758631624-e2822e304c36',
            'https://images.unsplash.com/photo-1505691938895-1758d7feb511'
        ]
    )
);

return [
    'categories' => [
        ['slug' => 'ceiling', 'name' => 'Quạt trần'],
        ['slug' => 'pedestal', 'name' => 'Quạt đứng'],
        ['slug' => 'wall', 'name' => 'Quạt treo tường'],
        ['slug' => 'exhaust', 'name' => 'Quạt hút'],
        ['slug' => 'accessories', 'name' => 'Phụ kiện'],
    ],
    'products' => $products,
    'offers' => [
        [
            'code' => 'OF001',
            'title' => 'Combo quạt trần + đèn LED',
            'description' => 'Giảm 20% khi mua quạt trần kèm bộ đèn.',
            'tags' => ['Combo', 'Tiết kiệm'],
            'valid_until' => '2025-12-31',
            'conditions' => 'Áp dụng online & showroom.'
        ],
        [
            'code' => 'OF002',
            'title' => 'Miễn phí lắp đặt tại nhà',
            'description' => 'Miễn phí lắp đặt cho đơn từ 2 quạt.',
            'tags' => ['Dịch vụ', 'VIP'],
            'valid_until' => '2025-08-30',
            'conditions' => 'Áp dụng nội thành Hà Nội, TP.HCM, Đà Nẵng.'
        ],
        [
            'code' => 'OF003',
            'title' => 'Thu cũ đổi mới AeroBreeze',
            'description' => 'Giảm thêm 10% khi đổi sang AeroBreeze.',
            'tags' => ['Eco', 'Bền vững'],
            'valid_until' => '2025-10-15',
            'conditions' => 'Quạt cũ hoạt động bình thường.'
        ]
    ],
    'gallery' => [
        [
            'title' => 'Showroom Fanimation Global',
            'image' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Không gian trưng bày tại New York.'
        ],
        [
            'title' => 'Góc trải nghiệm công nghệ',
            'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Khu vực demo điều khiển ứng dụng.'
        ],
        [
            'title' => 'Dây chuyền sản xuất chuẩn quốc tế',
            'image' => 'https://images.unsplash.com/photo-1581092795360-1987c86805c1?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Nhà máy đạt chuẩn ISO 9001.'
        ],
        [
            'title' => 'Không gian nội thất EcoLiving',
            'image' => 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Thiết kế quạt trần hòa quyện nội thất gỗ.'
        ],
        [
            'title' => 'Studio BreezeLab',
            'image' => 'https://images.unsplash.com/photo-1523755231516-e43fd2e8dca5?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Phòng thử nghiệm cảm biến gió và tiếng ồn.'
        ],
        [
            'title' => 'Không gian nghỉ dưỡng ZenAir',
            'image' => 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1000&q=80&sat=-20',
            'description' => 'Villa nghỉ dưỡng trang bị quạt trần thông minh.'
        ],
        [
            'title' => 'Trạm bảo trì lưu động',
            'image' => 'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Đội kỹ thuật Fanimation hỗ trợ tại chỗ.'
        ],
        [
            'title' => 'Khu vực lắp đặt thương mại',
            'image' => 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Giải pháp thông gió cho không gian coworking.'
        ],
        [
            'title' => 'Triển lãm sản phẩm EcoAir',
            'image' => 'https://images.unsplash.com/photo-1501045661006-fcebe0257c3f?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Gian hàng giới thiệu công nghệ tiết kiệm điện.'
        ],
        [
            'title' => 'Không gian sống Bắc Âu',
            'image' => 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1000&q=80&sat=10',
            'description' => 'Thiết kế tối giản kết hợp quạt gỗ sồi.'
        ],
        [
            'title' => 'Trung tâm điều phối thông minh',
            'image' => 'https://images.unsplash.com/photo-1498079022511-d15614cb1c02?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Theo dõi dữ liệu thiết bị toàn cầu theo thời gian thực.'
        ],
        [
            'title' => 'Không gian cà phê Breeze Corner',
            'image' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1000&q=80',
            'description' => 'Ứng dụng quạt trần trong không gian F&B ngoài trời.'
        ]
    ],
    'reviews' => [
        [
            'product_sku' => 'CF-001',
            'name' => 'Minh Tuấn',
            'rating' => 5,
            'comment' => 'Quạt chạy rất êm, kết nối ứng dụng nhanh.',
            'created_at' => '2025-09-21T10:20:00'
        ],
        [
            'product_sku' => 'PF-101',
            'name' => 'Thu Hà',
            'rating' => 4,
            'comment' => 'Thiết kế đẹp, giao hàng nhanh.',
            'created_at' => '2025-10-02T15:45:00'
        ],
        [
            'product_sku' => 'AC-401',
            'name' => 'Anh Vũ',
            'rating' => 5,
            'comment' => 'Bộ remote cấu hình dễ dàng, đáng tiền.',
            'created_at' => '2025-11-01T08:15:00'
        ]
    ],
    'about_us' => [
        [
            'section_key' => 'innovation',
            'title' => 'Đổi mới liên tục',
            'content' => 'Tích hợp IoT, cảm biến và AI để cá nhân hóa luồng gió cho từng không gian sống.',
            'icon' => '💡',
            'display_order' => 1,
            'is_active' => true
        ],
        [
            'section_key' => 'eco_friendly',
            'title' => 'Thân thiện môi trường',
            'content' => 'Động cơ DC tối ưu, vật liệu tái chế đạt chuẩn RoHS, tiết kiệm 35% năng lượng.',
            'icon' => '🌿',
            'display_order' => 2,
            'is_active' => true
        ],
        [
            'section_key' => 'customer_support',
            'title' => 'Đồng hành khách hàng',
            'content' => 'Dịch vụ kỹ thuật 24/7 và chương trình bảo trì trọn vòng đời sản phẩm.',
            'icon' => '🤝',
            'display_order' => 3,
            'is_active' => true
        ]
    ],
    'faqs' => [
        [
            'question' => 'Tôi có thể điều khiển quạt Fanimation bằng điện thoại không?',
            'answer' => 'Có. Ứng dụng Fanimation Home trên iOS và Android cho phép điều chỉnh tốc độ, hẹn giờ, chế độ gió và theo dõi điện năng.',
            'category' => 'product',
            'display_order' => 1,
            'is_active' => true
        ],
        [
            'question' => 'Chính sách bảo hành như thế nào?',
            'answer' => 'Động cơ bảo hành 5 năm, linh kiện điện tử 2 năm. Có dịch vụ bảo trì tận nơi tại các thành phố lớn.',
            'category' => 'warranty',
            'display_order' => 2,
            'is_active' => true
        ],
        [
            'question' => 'Sản phẩm có được lắp đặt miễn phí không?',
            'answer' => 'Có cho đơn hàng quạt trần từ 2 sản phẩm trở lên hoặc theo chương trình ưu đãi.',
            'category' => 'installation',
            'display_order' => 3,
            'is_active' => true
        ],
        [
            'question' => 'Tôi có thể xem sản phẩm trực tiếp ở đâu?',
            'answer' => 'Fanimation có showroom tại Hà Nội, TP.HCM, Đà Nẵng. Có thể đặt lịch tư vấn trực tuyến.',
            'category' => 'showroom',
            'display_order' => 4,
            'is_active' => true
        ],
        [
            'question' => 'Ở tỉnh thành xa có hỗ trợ lắp đặt tại nhà không?',
            'answer' => 'Có. Chúng tôi có đội kỹ thuật lưu động, miễn phí lắp đặt tại 35 tỉnh thành và hỗ trợ trực tuyến với bộ hướng dẫn chi tiết.',
            'category' => 'installation',
            'display_order' => 5,
            'is_active' => true
        ],
        [
            'question' => 'Thời gian giao hàng mất bao lâu?',
            'answer' => 'Đơn nội thành được giao trong 24h, ngoại tỉnh từ 2-4 ngày làm việc. Bạn sẽ nhận email tracking sau khi xác nhận đơn hàng.',
            'category' => 'shipping',
            'display_order' => 6,
            'is_active' => true
        ],
        [
            'question' => 'Fanimation có chương trình bảo trì định kỳ không?',
            'answer' => 'Có gói bảo trì trọn vòng đời: kiểm tra định kỳ 6 tháng/lần, vệ sinh miễn phí và cập nhật firmware cho các mẫu quạt thông minh.',
            'category' => 'warranty',
            'display_order' => 7,
            'is_active' => true
        ]
    ]
];

