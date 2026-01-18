<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo '<meta http-equiv="refresh" content="0;url=index.php?act=dangNhap">';
    exit;
}

// Hàm lấy tất cả đơn hàng từ cơ sở dữ liệu
function getAllOrders() {
    $sql = "SELECT o.id AS order_id, o.name AS customer_name, o.email, o.phone, o.address, o.total_amount, o.order_date, o.status, 
                   oi.product_name, oi.quantity, oi.price
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id";

    try {
        $conn = pdo_get_connection(); // Hàm kết nối PDO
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

// Lấy tất cả đơn hàng
$orders = getAllOrders();
?>



<!-- Breadcrumbs area start -->

<!-- Breadcrumbs area end -->

<!-- Order management area start -->
<div class="order_management_area mt-3">
    <div class="container">
        <h2 class="text-center mb-4">Quản lý đơn hàng</h2>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>STT</th>
                        <th>Mã đơn hàng</th>
                        <th>Khách hàng</th>
                        <th>Email</th>
                        <th>Ngày đặt</th>
                        <th>Tổng giá trị</th>
                        <th>Tình trạng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $current_order_id = null;
                    $stt = 1; // Số thứ tự cho mỗi đơn hàng
                    foreach ($orders as $order) {
                        // Hiển thị thông tin đơn hàng một lần
                        if ($order['order_id'] !== $current_order_id) {
                            echo "<tr>";
                            echo "<td>{$stt}</td>";
                            echo "<td>{$order['order_id']}</td>";
                            echo "<td>{$order['customer_name']}</td>";
                            echo "<td>{$order['email']}</td>";
                            echo "<td>" . date("d/m/Y", strtotime($order['order_date'])) . "</td>";
                            echo "<td>" . number_format($order['total_amount'], 2) . " VND</td>";

                            // Hiển thị trạng thái đơn hàng
                            $status = $order['status'] ?? 'Chờ xác nhận';
                            echo "<td>" . ucfirst($status) . "</td>";

                            // Thêm liên kết để xem chi tiết đơn hàng và thay đổi trạng thái
                            echo "<td>
                                    <a href='index.php?act=chiTietDonHang&order_id={$order['order_id']}' class='btn btn-info btn-sm'>Chi tiết</a> | 
                                    <a href='index.php?act=thayDoiTrangThai&order_id={$order['order_id']}' class='btn btn-warning btn-sm'>Thay đổi trạng thái</a>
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
<!-- Order management area end -->

<!-- Bootstrap 5 JS -->

