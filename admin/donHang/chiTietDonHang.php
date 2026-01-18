<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo '<meta http-equiv="refresh" content="0;url=index.php?act=dangNhap">';
    exit;
}

// Lấy ID đơn hàng từ URL
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;
if (!$order_id) {
    echo "Không tìm thấy đơn hàng.";
    exit;
}

// Hàm lấy thông tin chi tiết đơn hàng
function getOrderDetails($order_id) {
    $sql = "SELECT o.id AS order_id, o.name AS customer_name, o.email, o.phone, o.address, o.total_amount, o.order_date, o.status, 
                   oi.product_name, oi.quantity, oi.price
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            WHERE o.id = :order_id";

    try {
        $conn = pdo_get_connection(); // Hàm kết nối PDO
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        $order = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $order;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    } finally {
        unset($conn);
    }
}

// Lấy chi tiết đơn hàng
$order_details = getOrderDetails($order_id);
?>

<!-- Bootstrap 5 CSS -->



<!-- Order details area start -->
<div class="container mt-5">
    <div class="container">
        <h3 class="text-center mb-4">Chi tiết đơn hàng #<?php echo $order_id; ?></h3>
        <div class="card shadow-sm rounded">
            <div class="card-body">
                <h5>Thông tin khách hàng</h5>
                <p><strong>Họ tên: </strong><?php echo $order_details[0]['customer_name']; ?></p>
                <p><strong>Email: </strong><?php echo $order_details[0]['email']; ?></p>
                <p><strong>Số điện thoại: </strong><?php echo $order_details[0]['phone']; ?></p>
                <p><strong>Địa chỉ: </strong><?php echo $order_details[0]['address']; ?></p>

                <h5 class="mt-4">Danh sách sản phẩm</h5>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_amount = 0;
                        foreach ($order_details as $detail) {
                            $total_amount += $detail['quantity'] * $detail['price'];
                            echo "<tr>";
                            echo "<td>" . $detail['product_name'] . "</td>";
                            echo "<td>" . $detail['quantity'] . "</td>";
                            echo "<td>" . number_format($detail['price'], 2) . " VND</td>";
                            echo "<td>" . number_format($detail['quantity'] * $detail['price'], 2) . " VND</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
                <h4 class="mt-4 text-end">Tổng giá trị đơn hàng: <?php echo number_format($total_amount, 2); ?> VND</h4>
                <h5 class="mt-3">Trạng thái đơn hàng: <span class="badge bg-<?php echo $order_details[0]['status'] == 'completed' ? 'success' : 'warning'; ?>"><?php echo ucfirst($order_details[0]['status']??'Chờ xác nhận'); ?></span></h5>
                <div class="text-center mt-4">
                    <a href="index.php?act=quanLyDonHang" class="btn btn-primary btn-lg">Quay lại danh sách đơn hàng</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Order details area end -->

<!-- Bootstrap 5 JS -->

