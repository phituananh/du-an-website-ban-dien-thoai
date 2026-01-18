
<div class="container mt-5">
    <h2 class="text-center mb-4">Quản lý Voucher</h2>

    <!-- Form Thêm Voucher -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Thêm Voucher
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="voucher_code" class="form-label">Mã Voucher</label>
                        <input type="text" class="form-control" name="voucher_code" required>
                    </div>
                    <div class="col-md-6">
                        <label for="voucher_value" class="form-label">Giá trị Voucher</label>
                        <input type="number" class="form-control" name="voucher_value" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="voucher_type" class="form-label">Loại Voucher</label>
                        <input type="text" class="form-control" name="voucher_type" required>
                    </div>
                    <div class="col-md-6">
                        <label for="quantity" class="form-label">Số lượng</label>
                        <input type="number" class="form-control" name="quantity" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="start_date" class="form-label">Ngày bắt đầu</label>
                        <input type="date" class="form-control" name="start_date" required>
                    </div>
                    <div class="col-md-6">
                        <label for="end_date" class="form-label">Ngày kết thúc</label>
                        <input type="date" class="form-control" name="end_date" required>
                    </div>
                </div>
                <button type="submit" name="add_voucher" class="btn btn-primary w-100">Thêm Voucher</button>
            </form>
        </div>
    </div>

    <!-- Danh sách Voucher -->
    <h3>Danh sách Voucher</h3>
    <table class="table table-bordered">
        <thead class="bg-secondary text-white">
            <tr>
                <th>ID</th>
                <th>Mã Voucher</th>
                <th>Giá trị</th>
                <th>Loại</th>
                <th>Ngày bắt đầu</th>
                <th>Ngày kết thúc</th>
                <th>Số lượng</th>
                <th>Đã sử dụng</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_vouchers as $voucher): ?>
            <tr>
                <td><?= $voucher['voucher_id']; ?></td>
                <td><?= $voucher['voucher_code']; ?></td>
                <td><?= $voucher['voucher_value']; ?></td>
                <td><?= $voucher['voucher_type']; ?></td>
                <td><?= $voucher['start_date']; ?></td>
                <td><?= $voucher['end_date']; ?></td>
                <td><?= $voucher['quantity']; ?></td>
                <td><?= $voucher['used_quantity']; ?></td>
                <td>
                    <a href="./product/capNhatVoucher.php?>" class="btn btn-sm btn-warning">Cập nhật</a>
                    <a href="xoaVoucher.php?id=<?= $voucher['voucher_id']; ?>" class="btn btn-sm btn-danger">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
