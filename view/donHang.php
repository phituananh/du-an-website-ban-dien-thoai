<?php
// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user'])) {
    echo '<meta http-equiv="refresh" content="0;url=index.php?act=dangNhap">';
}
?>

<!--breadcrumbs area start-->
<div class="breadcrumbs_area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb_content">
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li>My Bill</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!--breadcrumbs area end-->

<!--wishlist area start -->
<div class="wishlist_area mt-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="table_desc wishlist">
                    <div class="cart_page table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th class="product_remove">STT</th>
                                    <th class="product_thumb">Mã đơn hàng</th>
                                    <th class="product_name">Ngày đặt hàng</th>
                                    <th class="product-price">Số lượng mặt hàng</th>
                                    <th class="product_quantity">Tổng giá trị đơn hàng</th>
                                    <th class="product_total">Tình trạng đơn hàng</th>
                                    <th class="product_total"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Hàm lấy dữ liệu đơn hàng
                                function getOrders() {
                                    $sql = "SELECT o.id AS order_id, o.name AS customer_name, o.email, o.phone, o.address, o.total_amount, o.order_date, o.status, 
                                                    oi.product_name, oi.quantity, oi.price
                                            FROM orders o
                                            JOIN order_items oi ON o.id = oi.order_id";

                                    try {
                                        $conn = pdo_get_connection();
                                        $stmt = $conn->prepare($sql);
                                        $stmt->execute();
                                        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                        return $orders;
                                    } catch (PDOException $e) {
                                        echo "Error: " . $e->getMessage();
                                    } finally {
                                        unset($conn);
                                    }
                                }

                                // Lấy và hiển thị đơn hàng
                                $orders = getOrders();
                                $current_order_id = null;
                                $stt = 1; // Số thứ tự cho từng đơn hàng

                                foreach ($orders as $order) {
                                    // Hiển thị thông tin đơn hàng một lần
                                    if ($order['order_id'] !== $current_order_id) {
                                        echo "<tr>";
                                        echo "<td class='product_remove'>".$stt."</td>";
                                        echo "<td class='product_thumb'>".$order['order_id']."</td>";
                                        echo "<td class='product_name'>".$order['order_date']."</td>";

                                        // Đếm số lượng sản phẩm trong đơn hàng
                                        $product_count = 0;
                                        foreach ($orders as $item) {
                                            if ($item['order_id'] == $order['order_id']) {
                                                $product_count += $item['quantity'];
                                            }
                                        }

                                        echo "<td class='product-price'>".$product_count."</td>";
                                        echo "<td class='product_quantity'>".number_format($order['total_amount'], 2)." VND</td>";
                                        
                                        // Hiển thị trạng thái đơn hàng
                                        echo "<td class='product_total'>" . ucfirst($order['status'] ?? 'Chờ xác nhận') . "</td>";

                                        echo "<td class='product_action'>
                                                <a href='index.php?act=chiTietDonHang&order_id=".$order['order_id']."'>Chi tiết</a>
                                            </td>";

                                        echo "</tr>";
                                        $current_order_id = $order['order_id'];
                                        $stt++;
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--wishlist area end -->
