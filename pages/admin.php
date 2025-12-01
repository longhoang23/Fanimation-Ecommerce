<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../functions/products.php';
require_once __DIR__ . '/../functions/products_admin.php';
require_once __DIR__ . '/../functions/users.php';
require_once __DIR__ . '/../functions/gallery.php';
require_once __DIR__ . '/../functions/gallery_admin.php';
require_once __DIR__ . '/../functions/categories.php';
require_once __DIR__ . '/../functions/brands.php';
require_once __DIR__ . '/../functions/orders.php';
require_once __DIR__ . '/../functions/inventory.php';

auth_require_admin();

$method = request_method();
$uri = request_uri();

if ($uri === '/admin' && $method === 'GET') {
    $products = products_all();
    $users = users_all();
    $gallery = gallery_all();
    
    response_view('admin/dashboard', [
        'products' => $products,
        'users' => $users,
        'gallery' => $gallery,
    ]);
}

if ($uri === '/admin/products' && $method === 'GET') {
    $options = [
        'order_by' => 'sku',
        'order_dir' => 'ASC',
    ];
    $products = products_all($options);
    $categories = categories_all();
    $brands = brands_all();
    
    response_view('admin/products/index', [
        'products' => $products,
        'categories' => $categories,
        'brands' => $brands,
    ]);
}

if ($uri === '/admin/products/create' && $method === 'GET') {
    $categories = categories_all();
    $brands = brands_all();
    
    response_view('admin/products/create', [
        'categories' => $categories,
        'brands' => $brands,
    ]);
}

if ($uri === '/admin/products' && $method === 'POST') {
    $inputData = request_input();
    
    $sku = isset($inputData['sku']) ? (string) $inputData['sku'] : '';
    $images = products_handle_image_upload($sku);
    
    $name = isset($inputData['name']) ? (string) $inputData['name'] : '';
    $categoryId = isset($inputData['category_id']) ? (int) $inputData['category_id'] : 0;
    $productType = isset($inputData['product_type']) ? (string) $inputData['product_type'] : '';
    $brandId = isset($inputData['brand_id']) ? (int) $inputData['brand_id'] : 0;
    $price = isset($inputData['price']) ? (float) $inputData['price'] : 0.0;
    $salePrice = array_key_exists('sale_price', $inputData) ? $inputData['sale_price'] : null;
    $rating = isset($inputData['rating']) ? (float) $inputData['rating'] : 0.0;
    $stock = isset($inputData['stock']) ? (int) $inputData['stock'] : 0;
    $description = array_key_exists('description', $inputData) ? $inputData['description'] : null;
    $features = array_key_exists('features', $inputData) ? $inputData['features'] : null;
    $colors = array_key_exists('colors', $inputData) ? $inputData['colors'] : null;
    
    $productData = [
        'sku' => $sku,
        'name' => $name,
        'category_id' => $categoryId,
        'product_type' => $productType,
        'brand_id' => $brandId,
        'price' => $price,
        'sale_price' => $salePrice,
        'rating' => $rating,
        'stock' => $stock,
        'description' => $description,
        'features' => $features,
        'colors' => $colors,
        'images' => $images,
    ];
    
    try {
        products_create($productData);
        session_flash('success', 'Sản phẩm đã được tạo thành công');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi tạo sản phẩm: ' . $e->getMessage());
    }
    
    response_redirect('/admin/products');
}

if ($uri === '/admin/products/edit' && $method === 'GET') {
    $id = (int) request_query('id');
    
    $productRaw = products_get_raw_by_id($id);
    if (!$productRaw) {
        session_flash('error', 'Không tìm thấy sản phẩm');
        response_redirect('/admin/products');
    }
    
    $productFull = products_find_by_id($id);
    $categories = categories_all();
    $brands = brands_all();
    
    $productData = array_merge($productRaw, [
        'category_id' => isset($productFull['category_id']) ? $productFull['category_id'] : ($productRaw['category_id'] ?? null),
        'images' => isset($productFull['images']) ? $productFull['images'] : [],
        'sale_price' => array_key_exists('sale_price', $productFull) ? $productFull['sale_price'] : ($productRaw['sale_price'] ?? null),
    ]);
    
    response_view('admin/products/edit', [
        'product' => $productData,
        'categories' => $categories,
        'brands' => $brands,
    ]);
}

if ($uri === '/admin/products/update' && $method === 'POST') {
    $id = (int) request_input('id');
    $data = request_input();
    
    $productRaw = products_get_raw_by_id($id);
    if (!$productRaw) {
        session_flash('error', 'Không tìm thấy sản phẩm');
        response_redirect('/admin/products');
    }
    
    $sku = isset($productRaw['sku']) ? (string) $productRaw['sku'] : (isset($data['sku']) ? (string) $data['sku'] : '');
    
    $images = products_handle_image_upload($sku, $id);
    if ($images !== null) {
        $data['images'] = $images;
    }
    
    try {
        products_update($id, $data);
        session_flash('success', 'Sản phẩm đã được cập nhật');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi cập nhật sản phẩm: ' . $e->getMessage());
    }
    
    response_redirect('/admin/products');
}

if ($uri === '/admin/products/delete' && $method === 'POST') {
    $id = (int) request_input('id');
    
    $productRaw = products_get_raw_by_id($id);
    if (!$productRaw) {
        session_flash('error', 'Không tìm thấy sản phẩm');
        response_redirect('/admin/products');
    }
    
    try {
        products_delete($id);
        session_flash('success', 'Sản phẩm đã được xóa');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi xóa sản phẩm: ' . $e->getMessage());
    }
    
    response_redirect('/admin/products');
}

if ($uri === '/admin/users' && $method === 'GET') {
    $users = users_all();
    response_view('admin/users/index', ['users' => $users]);
}

if ($uri === '/admin/users/create' && $method === 'GET') {
    response_view('admin/users/create');
}

if ($uri === '/admin/users' && $method === 'POST') {
    try {
        $fullName = trim(request_input('full_name'));
        $username = trim(request_input('username'));
        $email = trim(request_input('email'));
        $password = request_input('password');
        $phone = trim(request_input('phone'));
        $role = request_input('role', 'customer');
        
        $errors = [];
        
        // Validate full name
        if (empty($fullName)) {
            $errors[] = 'Họ và tên không được để trống';
        } elseif (mb_strlen($fullName) < 2) {
            $errors[] = 'Họ và tên phải có ít nhất 2 ký tự';
        } elseif (mb_strlen($fullName) > 255) {
            $errors[] = 'Họ và tên không được vượt quá 255 ký tự';
        }
        
        // Validate username
        if (empty($username)) {
            $errors[] = 'Tên đăng nhập không được để trống';
        } elseif (mb_strlen($username) < 3) {
            $errors[] = 'Tên đăng nhập phải có ít nhất 3 ký tự';
        } elseif (mb_strlen($username) > 50) {
            $errors[] = 'Tên đăng nhập không được vượt quá 50 ký tự';
        } elseif (!preg_match('/^[a-z0-9_]+$/', $username)) {
            $errors[] = 'Tên đăng nhập chỉ được chứa chữ thường, số và dấu gạch dưới';
        } else {
            $existingUser = users_find_by_username($username);
            if ($existingUser) {
                $errors[] = 'Tên đăng nhập đã tồn tại';
            }
        }
        
        // Validate email
        if (empty($email)) {
            $errors[] = 'Email không được để trống';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ';
        } elseif (mb_strlen($email) > 255) {
            $errors[] = 'Email không được vượt quá 255 ký tự';
        } else {
            $existingEmail = users_find_by_email($email);
            if ($existingEmail) {
                $errors[] = 'Email đã tồn tại';
            }
        }
        
        // Validate password
        if (empty($password)) {
            $errors[] = 'Mật khẩu không được để trống';
        } elseif (strlen($password) < 6) {
            $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
        } elseif (strlen($password) > 255) {
            $errors[] = 'Mật khẩu không được vượt quá 255 ký tự';
        }
        
        // Validate phone (optional)
        if (!empty($phone)) {
            $phone = preg_replace('/[^0-9]/', '', $phone); // Remove non-numeric characters
            if (strlen($phone) < 10 || strlen($phone) > 11) {
                $errors[] = 'Số điện thoại phải có 10-11 chữ số';
            }
        }
        
        // Validate role
        if (!in_array($role, ['customer', 'admin'])) {
            $errors[] = 'Vai trò không hợp lệ';
        }
        
        if (!empty($errors)) {
            session_flash('error', implode('<br>', $errors));
            response_redirect('/admin/users/create');
            return;
        }
        
        $user = users_create([
            'full_name' => $fullName,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'phone' => !empty($phone) ? $phone : null,
            'address' => request_input('address'),
            'province_id' => request_input('province_id'),
            'province_name' => request_input('province_name'),
            'ward_id' => request_input('ward_id'),
            'ward_name' => request_input('ward_name'),
            'role' => $role,
        ]);
        session_flash('success', 'Người dùng đã được tạo thành công');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi tạo người dùng: ' . $e->getMessage());
    }
    
    response_redirect('/admin/users');
}

if ($uri === '/admin/users/edit' && $method === 'GET') {
    $id = (int) request_query('id');
    $user = users_find_by_id($id);
    if (!$user) {
        session_flash('error', 'Không tìm thấy người dùng');
        response_redirect('/admin/users');
    }
    response_view('admin/users/edit', ['user' => $user]);
}

if ($uri === '/admin/users/update' && $method === 'POST') {
    $id = (int) request_input('id');
    
    try {
        $updateData = [
            'full_name' => request_input('full_name'),
            'email' => request_input('email'),
            'phone' => request_input('phone'),
            'address' => request_input('address'),
            'province_id' => request_input('province_id'),
            'province_name' => request_input('province_name'),
            'ward_id' => request_input('ward_id'),
            'ward_name' => request_input('ward_name'),
            'role' => request_input('role'),
        ];
        
        $password = request_input('password');
        if (!empty($password) && strlen($password) >= 6) {
            $updateData['password'] = $password;
        }
        
        users_update($id, $updateData);
        session_flash('success', 'Người dùng đã được cập nhật');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi cập nhật người dùng: ' . $e->getMessage());
    }
    
    response_redirect('/admin/users');
}

if ($uri === '/admin/users/delete' && $method === 'POST') {
    $id = (int) request_input('id');
    
    try {
        $currentUser = auth_user();
        if ($currentUser && (int)($currentUser['id'] ?? 0) === $id) {
            session_flash('error', 'Bạn không thể xóa chính mình');
            response_redirect('/admin/users');
        }
        
        require_once __DIR__ . '/../includes/database.php';
        $conn = db_connect();
        if ($conn !== null) {
            $stmt = $conn->prepare("UPDATE users SET deleted_at = NOW() WHERE id = :id");
            $stmt->execute(['id' => $id]);
        }
        session_flash('success', 'Người dùng đã được xóa');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi xóa người dùng: ' . $e->getMessage());
    }
    
    response_redirect('/admin/users');
}

if ($uri === '/admin/gallery' && $method === 'GET') {
    $gallery = gallery_all();
    response_view('admin/gallery/index', ['gallery' => $gallery]);
}

if ($uri === '/admin/gallery/create' && $method === 'GET') {
    response_view('admin/gallery/create');
}

if ($uri === '/admin/gallery' && $method === 'POST') {
    $data = request_input();
    $imageUrl = gallery_handle_image_upload($data['title'] ?? '');
    
    try {
        gallery_create([
            'title' => $data['title'] ?? '',
            'image_url' => $imageUrl,
            'description' => $data['description'] ?? null,
        ]);
        session_flash('success', 'Hình ảnh đã được thêm thành công');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi thêm hình ảnh: ' . $e->getMessage());
    }
    
    response_redirect('/admin/gallery');
}

if ($uri === '/admin/gallery/edit' && $method === 'GET') {
    $id = (int) request_query('id');
    $item = gallery_get_raw_by_id($id);
    
    if (!$item) {
        session_flash('error', 'Không tìm thấy hình ảnh');
        response_redirect('/admin/gallery');
    }
    
    $itemFull = gallery_find_by_id($id);
    response_view('admin/gallery/edit', [
        'item' => array_merge($item, [
            'image' => $itemFull['image'] ?? $item['image_url'] ?? '',
        ])
    ]);
}

if ($uri === '/admin/gallery/update' && $method === 'POST') {
    $id = (int) request_input('id');
    $data = request_input();
    
    $item = gallery_get_raw_by_id($id);
    $title = $data['title'] ?? $item['title'] ?? '';
    
    $imageUrl = gallery_handle_image_upload($title, $id);
    if ($imageUrl !== null) {
        $data['image_url'] = $imageUrl;
    }
    
    try {
        gallery_update($id, $data);
        session_flash('success', 'Hình ảnh đã được cập nhật');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi cập nhật hình ảnh: ' . $e->getMessage());
    }
    
    response_redirect('/admin/gallery');
}

if ($uri === '/admin/gallery/delete' && $method === 'POST') {
    $id = (int) request_input('id');
    
    try {
        gallery_delete($id);
        session_flash('success', 'Hình ảnh đã được xóa');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi xóa hình ảnh: ' . $e->getMessage());
    }
    
    response_redirect('/admin/gallery');
}

if ($uri === '/admin/orders' && $method === 'GET') {
    $filters = [];
    
    if (!empty(request_query('status'))) {
        $filters['status'] = request_query('status');
    }
    if (!empty(request_query('payment_status'))) {
        $filters['payment_status'] = request_query('payment_status');
    }
    if (!empty(request_query('search'))) {
        $filters['search'] = request_query('search');
    }
    
    $orders = orders_all($filters);
    $statuses = orders_get_statuses();
    $paymentStatuses = orders_get_payment_statuses();
    
    response_view('admin/orders/index', [
        'orders' => $orders,
        'statuses' => $statuses,
        'paymentStatuses' => $paymentStatuses,
        'filters' => $filters,
    ]);
}

if ($uri === '/admin/orders/detail' && $method === 'GET') {
    $id = (int) request_query('id');
    $order = orders_find_by_id($id);
    
    if (!$order) {
        session_flash('error', 'Không tìm thấy đơn hàng');
        response_redirect('/admin/orders');
    }
    
    $statuses = orders_get_statuses();
    $paymentStatuses = orders_get_payment_statuses();
    
    response_view('admin/orders/detail', [
        'order' => $order,
        'statuses' => $statuses,
        'paymentStatuses' => $paymentStatuses,
    ]);
}

if ($uri === '/admin/orders/update-status' && $method === 'POST') {
    $id = (int) request_input('id');
    $status = request_input('status');
    
    $user = auth_user();
    $createdBy = $user ? (int) $user['id'] : null;
    
    try {
        orders_update_status($id, $status, $createdBy);
        session_flash('success', 'Trạng thái đơn hàng đã được cập nhật');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi cập nhật: ' . $e->getMessage());
    }
    
    response_redirect('/admin/orders/detail?id=' . $id);
}

if ($uri === '/admin/orders/update-payment-status' && $method === 'POST') {
    $id = (int) request_input('id');
    $paymentStatus = request_input('payment_status');
    
    try {
        orders_update_payment_status($id, $paymentStatus);
        session_flash('success', 'Trạng thái thanh toán đã được cập nhật');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi cập nhật: ' . $e->getMessage());
    }
    
    response_redirect('/admin/orders/detail?id=' . $id);
}

if ($uri === '/admin/inventory' && $method === 'GET') {
    $stocks = inventory_get_all_stocks();
    $transactions = inventory_get_transactions(['limit' => 10]);
    $products = products_all();
    
    response_view('admin/inventory/index', [
        'stocks' => $stocks,
        'transactions' => $transactions,
        'products' => $products,
    ]);
}

if ($uri === '/admin/inventory/import' && $method === 'GET') {
    $products = products_all();
    response_view('admin/inventory/import', ['products' => $products]);
}

if ($uri === '/admin/inventory/import' && $method === 'POST') {
    try {
        $productId = (int) request_input('product_id');
        $quantity = (int) request_input('quantity');
        $unitPrice = request_input('unit_price') ? (float) request_input('unit_price') : null;
        $note = request_input('note');
        $user = auth_user();
        
        inventory_import($productId, $quantity, $unitPrice, $note, $user['id'] ?? null);
        session_flash('success', "Đã nhập {$quantity} sản phẩm vào kho");
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi nhập hàng: ' . $e->getMessage());
    }
    
    response_redirect('/admin/inventory');
}

if ($uri === '/admin/inventory/export' && $method === 'GET') {
    $products = products_all();
    $stocks = inventory_get_all_stocks();
    $stockMap = [];
    foreach ($stocks as $stock) {
        $stockMap[$stock['id']] = (int) $stock['stock'];
    }
    
    response_view('admin/inventory/export', [
        'products' => $products,
        'stocks' => $stockMap,
    ]);
}

if ($uri === '/admin/inventory/export' && $method === 'POST') {
    try {
        $productId = (int) request_input('product_id');
        $quantity = (int) request_input('quantity');
        $note = request_input('note');
        $user = auth_user();
        
        $product = products_find_by_id($productId);
        $unitPrice = null;
        if ($product) {
            $unitPrice = !empty($product['sale_price']) ? (float) $product['sale_price'] : (float) $product['price'];
        }
        
        inventory_export($productId, $quantity, $note, $user['id'] ?? null, $unitPrice);
        session_flash('success', "Đã xuất {$quantity} sản phẩm khỏi kho");
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi xuất hàng: ' . $e->getMessage());
    }
    
    response_redirect('/admin/inventory');
}

if ($uri === '/admin/brands' && $method === 'GET') {
    $brands = brands_all();
    response_view('admin/brands/index', [
        'brands' => $brands,
    ]);
}

if ($uri === '/admin/brands/create' && $method === 'GET') {
    response_view('admin/brands/create');
}

if ($uri === '/admin/brands' && $method === 'POST') {
    try {
        $data = [
            'name' => request_input('name'),
            'slug' => request_input('slug'),
            'description' => request_input('description'),
            'logo' => request_input('logo'),
        ];
        
        brands_create($data);
        session_flash('success', 'Thương hiệu đã được tạo thành công');
        response_redirect('/admin/brands');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi tạo thương hiệu: ' . $e->getMessage());
        response_redirect('/admin/brands/create');
    }
}

if ($uri === '/admin/brands/edit' && $method === 'GET') {
    $id = (int) request_query('id');
    $brand = brands_find_by_id($id);
    
    if (!$brand) {
        session_flash('error', 'Không tìm thấy thương hiệu');
        response_redirect('/admin/brands');
    }
    
    response_view('admin/brands/edit', [
        'brand' => $brand,
    ]);
}

if ($uri === '/admin/brands/update' && $method === 'POST') {
    $id = (int) request_input('id');
    
    try {
        $data = [
            'name' => request_input('name'),
            'slug' => request_input('slug'),
            'description' => request_input('description'),
            'logo' => request_input('logo'),
        ];
        
        brands_update($id, $data);
        session_flash('success', 'Thương hiệu đã được cập nhật thành công');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi cập nhật thương hiệu: ' . $e->getMessage());
    }
    
    response_redirect('/admin/brands');
}

if ($uri === '/admin/brands/delete' && $method === 'POST') {
    $id = (int) request_input('id');
    
    try {
        brands_delete($id);
        session_flash('success', 'Thương hiệu đã được xóa thành công');
    } catch (Exception $e) {
        session_flash('error', 'Lỗi khi xóa thương hiệu: ' . $e->getMessage());
    }
    
    response_redirect('/admin/brands');
}

function gallery_handle_image_upload($title, $galleryId = null) {
    if (empty($title)) {
        return null;
    }
    
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        if ($galleryId !== null) {
            $item = gallery_get_raw_by_id($galleryId);
            return $item['image_url'] ?? null;
        }
        return null;
    }
    
    require_once __DIR__ . '/../includes/services/ContentTranslations.php';
    $slug = \App\Support\ContentTranslations::slugify($title);
    $uploadDir = dirname(__DIR__, 1) . '/public/assets/images/gallery/' . $slug . '/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $file = $_FILES['image'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $tmpName = $file['tmp_name'];
    $originalName = $file['name'];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
    if (!in_array($extension, $allowedExtensions)) {
        return null;
    }
    
    $fileName = 'thumb.' . $extension;
    $targetPath = $uploadDir . $fileName;
    
    if (move_uploaded_file($tmpName, $targetPath)) {
        return '/assets/images/gallery/' . $slug . '/' . $fileName;
    }
    
    if ($galleryId !== null) {
        $item = gallery_get_raw_by_id($galleryId);
        return $item['image_url'] ?? null;
    }
    
    return null;
}

response_not_found();

