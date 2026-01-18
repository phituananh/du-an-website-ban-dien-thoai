
<!-- include '../';

if (isset($_GET['voucher_id'])) {
    $voucher_id = $_GET['voucher_id'];
    $voucher = get_voucher_by_id($voucher_id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $voucher_code = $_POST['voucher_code'];
        $voucher_value = $_POST['voucher_value'];
        $voucher_type = $_POST['voucher_type'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $quantity = $_POST['quantity'];

        update_voucher($voucher_id, $voucher_code, $voucher_value, $voucher_type, $start_date, $end_date, $quantity);
        echo "<script>alert('Voucher đã được cập nhật thành công'); window.location='voucher_view.php';</script>";
    }
} else {
    echo "Không tìm thấy voucher.";
    exit;
} -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Cập nhật Voucher</title>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Cập nhật Voucher</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label for="voucher_code" class="form-label">Mã Voucher</label>
            <input type="text" class="form-control" name="voucher_code" value="<?= $voucher['voucher_code']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="voucher_value" class="form-label">Giá trị Voucher</label>
            <input type="number" class="form-control" name="voucher_value" value="<?= $voucher['voucher_value']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="voucher_type" class="form-label">Loại Voucher</label>
            <input type="text" class="form-control" name="voucher_type" value="<?= $voucher['voucher_type']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">Số lượng</label>
            <input type="number" class="form-control" name="quantity" value="<?= $voucher['quantity']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="start_date" class="form-label">Ngày bắt đầu</label>
            <input type="date" class="form-control" name="start_date" value="<?= $voucher['start_date']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="end_date" class="form-label">Ngày kết thúc</label>
            <input type="date" class="form-control" name="end_date" value="<?= $voucher['end_date']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Cập nhật Voucher</button>
    </form>
</div>
</body>
</html>
