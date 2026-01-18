<?php

function add_to_cart($product, $quantity) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $id = $product['id'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity
        ];
    }
}

function get_cart_items() {
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

/**
 * Hàm xử lý đặt hàng
 * @param array $order_data Thông tin đơn hàng (name, email, phone, address, total_amount)
 * @param array $cart_data Dữ liệu giỏ hàng (từ $_SESSION['mycart'])
 * @return string Trả về thông báo thành công hoặc lỗi
 */
function process_order($order_data, $cart_data) {
    try {
        // 1. Thêm thông tin đơn hàng vào bảng orders
        $order_id = pdo_execute_return_lastInsertId(
            "INSERT INTO orders (name, email, phone, address, total_amount, order_date) VALUES (?, ?, ?, ?, ?, NOW())",
            $order_data['name'],
            $order_data['email'],
            $order_data['phone'],
            $order_data['address'],
            $order_data['total_amount']
        );

        // 2. Thêm từng sản phẩm trong giỏ hàng vào bảng order_items
        foreach ($cart_data as $cart) {
            $product_name = $cart[1]; // Tên sản phẩm
            $quantity = $cart[4];     // Số lượng
            $price = $cart[5];        // Giá

            pdo_execute(
                "INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)",
                $order_id, $product_name, $quantity, $price
            );
        }

        // 3. Xóa giỏ hàng
        unset($_SESSION['mycart']);
        
        return "Đặt hàng thành công! Mã đơn hàng của bạn là #" . $order_id;
        

    } catch (PDOException $e) {
        return "Lỗi: " . $e->getMessage();
    }
}

?>
