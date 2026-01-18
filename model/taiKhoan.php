<?php
 function user_register($username, $email, $password) {
   $hashed_password = password_hash($password,PASSWORD_DEFAULT);
   $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
   try {
       pdo_execute($sql, $username, $email, $hashed_password);
       return true;
   } catch (Exception $e) {
       return false;
   }
}
function user_login($username, $password) {
   $sql = "SELECT * FROM users WHERE username = ?";
   $user = pdo_query_one($sql, $username);
   if ($user && password_verify($password, $user['password'])) {
       return $user;
   }
   return false;
}

// Lấy thông tin người dùng theo ID
function user_get_info($user_id) {
    $sql = "SELECT * FROM users WHERE id = ?";
    return pdo_query_one($sql, $user_id);
}

// Cập nhật thông tin người dùng
function user_update_info($user_id, $gender, $username, $name, $email, $phone, $birthday, $address) {
    $sql = "UPDATE users SET gender = ?, username = ?, name = ?, email = ?, phone = ?, birthday = ?, address = ? WHERE id = ?";
    pdo_execute($sql, $gender, $username, $name, $email, $phone, $birthday, $address, $user_id);
}