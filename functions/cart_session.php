<?php

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';

function cart_session_get() {
    return session_get('guest_cart', []);
}

function cart_session_save($cart) {
    session_set('guest_cart', $cart);
}

function cart_session_add_item($productId, $quantity = 1) {
    $cart = cart_session_get();
    
    $found = false;
    foreach ($cart as &$item) {
        if ($item['product_id'] === $productId) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $cart[] = [
            'product_id' => $productId,
            'quantity' => $quantity,
        ];
    }
    
    cart_session_save($cart);
}

function cart_session_update_quantity($productId, $quantity) {
    $cart = cart_session_get();
    
    foreach ($cart as &$item) {
        if ($item['product_id'] === $productId) {
            if ($quantity <= 0) {
                $cart = array_filter($cart, function($i) use ($productId) {
                    return $i['product_id'] !== $productId;
                });
                $cart = array_values($cart);
                cart_session_save($cart);
                return;
            }
            $item['quantity'] = $quantity;
            break;
        }
    }
    
    cart_session_save($cart);
}

function cart_session_remove_item($productId) {
    $cart = cart_session_get();
    $cart = array_filter($cart, function($item) use ($productId) {
        return $item['product_id'] !== $productId;
    });
    $cart = array_values($cart);
    cart_session_save($cart);
}

function cart_session_clear() {
    session_remove('guest_cart');
}

function cart_session_count_items() {
    $cart = cart_session_get();
    return array_sum(array_column($cart, 'quantity'));
}

function cart_session_get_with_products() {
    $cart = cart_session_get();
    if (empty($cart)) {
        return [];
    }
    
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $productIds = array_column($cart, 'product_id');
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    
    $checkColumn = $conn->query("SHOW COLUMNS FROM products LIKE 'sale_price'")->fetch();
    $hasSalePrice = $checkColumn !== false;
    
    $salePriceSelect = $hasSalePrice ? 'p.sale_price' : 'NULL as sale_price';
    
    $stmt = $conn->prepare(
        "SELECT p.id, p.name, p.sku, p.price, 
                $salePriceSelect,
                pi.image_url as product_image
         FROM products p
         LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.id = (
             SELECT id FROM product_images WHERE product_id = p.id LIMIT 1
         )
         WHERE p.id IN ($placeholders)"
    );
    $stmt->execute($productIds);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $result = [];
    foreach ($cart as $item) {
        $product = array_filter($products, function($p) use ($item) {
            return $p['id'] == $item['product_id'];
        });
        $product = reset($product);
        if ($product) {
            $result[] = [
                'product_id' => (int) $product['id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'product_price' => $product['price'],
                'product_sale_price' => $product['sale_price'],
                'product_image' => $product['product_image'],
                'quantity' => $item['quantity'],
            ];
        }
    }
    
    return $result;
}

function cart_session_calculate_total() {
    $items = cart_session_get_with_products();
    $total = 0.0;
    
    foreach ($items as $item) {
        $price = (float) ($item['product_sale_price'] ?? $item['product_price'] ?? 0);
        $quantity = (int) ($item['quantity'] ?? 1);
        $total += $price * $quantity;
    }
    
    return $total;
}

