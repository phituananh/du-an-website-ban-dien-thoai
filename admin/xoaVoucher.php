<?php
include "../model/voucher.php";

if (isset($_GET['voucher_id'])) {
    $voucher_id = $_GET['voucher_id'];
    delete_voucher($voucher_id);
    echo "<script>alert('Voucher đã được xóa thành công'); window.location='voucher_view.php';</script>";
} else {
    echo "Không tìm thấy voucher.";
}
?>
