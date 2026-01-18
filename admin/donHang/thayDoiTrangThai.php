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

// Hàm lấy thông tin đơn hàng
function getOrder($order_id) {
    $sql = "SELECT * FROM orders WHERE id = :order_id";
    try {
        $conn = pdo_get_connection(); // Hàm kết nối PDO
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        return $order;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    } finally {
        unset($conn);
    }
}

// Cập nhật trạng thái đơn hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];

    $sql = "UPDATE orders SET status = :status WHERE id = :order_id";
    try {
        $conn = pdo_get_connection();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        echo "<div class='alert alert-success mt-3'>Trạng thái đơn hàng đã được thay đổi.</div>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger mt-3'>Error: " . $e->getMessage() . "</div>";
    } finally {
        unset($conn);
    }
}

// Lấy thông tin đơn hàng
$order = getOrder($order_id);
?>


<!-- Form Layout -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <!-- Card to display order status and change -->
            <div class="card shadow-lg rounded">
                <div class="card-body">
                    <h3 class="text-center mb-4">Thay đổi trạng thái đơn hàng #<?php echo $order_id; ?></h3>
                    
                    <!-- Customer Information Section -->
                    <div class="mb-4">
                        <h5>Thông tin khách hàng</h5>
                        <p><strong>Khách hàng:</strong> <?php echo $order['name']; ?></p>
                        <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
                        <p><strong>Số điện thoại:</strong> <?php echo $order['phone']; ?></p>
                        <p><strong>Địa chỉ:</strong> <?php echo $order['address']; ?></p>
                    </div>

                    <!-- Order Status Section -->
                    <div class="mb-4">
                        <h5>Trạng thái hiện tại</h5>
                        <p><strong>Trạng thái:</strong> 
                            <span class="badge bg-<?php 
                                switch ($order['status']) {
                                    case 'pending':
                                        echo 'warning'; break;
                                    case 'confirmed':
                                        echo 'info'; break;
                                    case 'shipping':
                                        echo 'primary'; break;
                                    case 'delivered':
                                        echo 'success'; break;
                                    default:
                                        echo 'secondary'; break;
                                } ?>"><?php echo ucfirst($order['status']??"Chờ xác nhận") ?></span>
                        </p>
                    </div>

                    <!-- Form to update order status -->
                    <form action="index.php?act=thayDoiTrangThai&order_id=<?php echo $order_id; ?>" method="POST">
                        <div class="mb-3">
                            <label for="status" class="form-label">Chọn trạng thái mới:</label>
                            <select name="status" id="status" class="form-select">
                                <option value="Chờ xác nhận" <?php if ($order['status'] == 'pending') echo 'selected'; ?>>Chờ xác nhận</option>
                                <option value="Đã xác nhận" <?php if ($order['status'] == 'confirmed') echo 'selected'; ?>>Đã xác nhận</option>
                                <option value="Đang vận chuyển" <?php if ($order['status'] == 'shipping') echo 'selected'; ?>>Đang vận chuyển</option>
                                <option value="Đã giao hàng" <?php if ($order['status'] == 'delivered') echo 'selected'; ?>>Đã giao hàng</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Cập nhật trạng thái</button>
                        </div>
                    </form>

                    <!-- Link to go back to order list -->
                    <div class="text-center mt-4">
                        <a href="index.php?act=quanLyDonHang" class="btn btn-secondary btn-lg">Quay lại danh sách đơn hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->

