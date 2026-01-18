<?php

if (!isset($_SESSION['user'])) {
    echo '<meta http-equiv="refresh" content="0;url=index.php?act=dangNhap">';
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
        $conn = pdo_get_connection();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        $orderDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $orderDetails;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    } finally {
        unset($conn);
    }
}

// Lấy `order_id` từ URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Kiểm tra và lấy thông tin chi tiết đơn hàng
if ($order_id > 0) {
    $orderDetails = getOrderDetails($order_id);
    if (empty($orderDetails)) {
        echo "<p class='alert alert-danger'>Đơn hàng không tồn tại.</p>";
        exit;
    }

    $orderInfo = $orderDetails[0]; // Thông tin chung từ đơn hàng
    ?>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3>Chi tiết đơn hàng: #<?php echo htmlspecialchars($order_id); ?></h3>
            </div>
            <div class="card-body">
                <h4 class="mb-3">Thông tin khách hàng</h4>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Tên:</strong> <?php echo htmlspecialchars($orderInfo['customer_name']); ?></li>
                    <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($orderInfo['email']); ?></li>
                    <li class="list-group-item"><strong>Điện thoại:</strong> <?php echo htmlspecialchars($orderInfo['phone']); ?></li>
                    <li class="list-group-item"><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($orderInfo['address']); ?></li>
                    <li class="list-group-item"><strong>Ngày đặt hàng:</strong> <?php echo htmlspecialchars($orderInfo['order_date']); ?></li>
                    <li class="list-group-item"><strong>Trạng thái:</strong> 
                        <span class="badge bg-<?php echo $orderInfo['status'] === 'confirmed' ? 'success' : 'warning'; ?>">
                            <?php echo ucfirst($orderInfo['status']?? 'Chờ xác nhận'); ?>
                           
                        </span>
                    </li>
                </ul>

                <h4 class="mt-4 mb-3">Danh sách sản phẩm</h4>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Tên sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Giá</th>
                                <th>Tổng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stt = 1;
                            $grandTotal = 0;
                            foreach ($orderDetails as $item) {
                                $total = $item['quantity'] * $item['price'];
                                $grandTotal += $total;
                                echo "<tr>";
                                echo "<td>{$stt}</td>";
                                echo "<td>" . htmlspecialchars($item['product_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($item['quantity']) . "</td>";
                                echo "<td>" . number_format($item['price'], 2) . " VND</td>";
                                echo "<td>" . number_format($total, 2) . " VND</td>";
                                echo "</tr>";
                                $stt++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Tổng cộng:</th>
                                <th><?php echo number_format($grandTotal, 2); ?> VND</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="index.php?act=donHang" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </div>
    <?php
}
?>
