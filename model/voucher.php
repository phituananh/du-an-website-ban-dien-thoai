<?php


// Hàm thêm mới voucher
function add_voucher($voucher_code, $voucher_value, $voucher_type, $start_date, $end_date, $quantity) {
    $sql = "INSERT INTO voucher (voucher_code, voucher_value, voucher_type, start_date, end_date, quantity, used_quantity) 
            VALUES (?, ?, ?, ?, ?, ?, 0)";
    pdo_execute($sql, $voucher_code, $voucher_value, $voucher_type, $start_date, $end_date, $quantity);
}

// Hàm lấy tất cả voucher
function get_all_vouchers() {
    $sql = "SELECT * FROM voucher";
    return pdo_query($sql);
}

// Hàm lấy thông tin voucher theo ID
function get_voucher_by_id($voucher_id) {
    $sql = "SELECT * FROM voucher WHERE voucher_id = ?";
    $result = pdo_query($sql, $voucher_id);
    return $result[0] ?? null;
}

// Hàm cập nhật voucher
function update_voucher($voucher_id, $voucher_code, $voucher_value, $voucher_type, $start_date, $end_date, $quantity) {
    $sql = "UPDATE voucher SET voucher_code = ?, voucher_value = ?, voucher_type = ?, start_date = ?, end_date = ?, quantity = ? WHERE voucher_id = ?";
    pdo_execute($sql, $voucher_code, $voucher_value, $voucher_type, $start_date, $end_date, $quantity, $voucher_id);
}

// Hàm xóa voucher
function delete_voucher($voucher_id) {
    $sql = "DELETE FROM voucher WHERE voucher_id = ?";
    pdo_execute($sql, $voucher_id);
}

function load_voucher() {
    $sql = "SELECT * FROM voucher WHERE end_date >= CURDATE() AND quantity > used_quantity";
    return pdo_query($sql);
}

?>
