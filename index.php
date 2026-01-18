<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include './model/pdo.php';

include "model/taiKhoan.php";
include "./model/card.php";
include "./model/product.php";
include './model/category.php';
include_once "global.php";
include "./view/header.php";
include './model/donHang.php';
$product_new = loadall_product_home();
$product_new1 = loadall_product_home1();
$product_new2 = loadall_product_home2();
$product_new3 = loadall_product_home3();
$category_new = load_category();

$spnew = loadall_product_home();
if (!isset($_SESSION['mycart'])) $_SESSION['mycart'] = [];

if (isset($_GET['act'])) {
    $act = $_GET['act'];
    switch ($act) {
        case "dangNhap":
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $username = $_POST['username'];
                $password = $_POST['password'];
                $user = user_login($username, $password);
                if ($user) {
                    $_SESSION['user'] = $user;
                    echo '<meta http-equiv="refresh" content="0;url=index.php">';
                    $message = "Đăng nhập thành công";
                    echo "<script>alert('$message');</script>";
                } else {
                    $message = "Sai tên đăng nhập hoặc mật khẩu !";
                    echo "<script>alert('$message');</script>";
                }
            }
            include "view/taiKhoan/dangNhap.php";
            break;
        case "dangKy":
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $username = $_POST['username'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                if (user_register($username, $email, $password)) {
                    $message = "Đăng ký thành công";
                    echo "<script>alert('$message');</script>";
                } else {
                    $message = "Đăng ký thất bại. Vui lòng thử lại.";
                    echo "<script>alert('$message');</script>";
                }
            }
            include "view/taiKhoan/dangKy.php";
            break;
        case "dangXuat":
            if (isset($user)) {
                session_destroy();
            }
            echo '<meta http-equiv="refresh" content="0;url=index.php">';

            break;

        case 'danhmuc':
            if(isset($_GET['category_id'])&&($_GET['category_id'])){
                $category_id = $_GET['category_id'];
                $dssp =  loadall_product_category($category_id);
                $category_name = load_category_name($category_id);
            }

            include "view/danhmuc.php";
            break;
          
        case 'chitietsp':
            if (isset($_GET['product_id']) && ($_GET['product_id']) > 0) {
                $product_id = $_GET['product_id'];
                $onesp = loadone_product($_GET['product_id']);
                $dm = load_product_cungloai($product_id, $category_id);
                //var_dump($dm);
               
            } 
            include "view/chitietsp.php";
            break;
        case 'cart':
            if (isset($_POST['cart']) && ($_POST['cart'])) {
                $product_id = $_POST['product_id'];
                $product_name = $_POST['product_name'];
                $product_img = $_POST['product_img'];
                $product_price = $_POST['product_price'];
                $product_amount = $_POST['product_amount'];
               // $product_amount =1;
                $ttien = $product_amount * $product_price;
                $spadd = [$product_id, $product_name, $product_img, $product_price, $product_amount, $ttien];
                // Kiểm tra xem sản phẩm đã tồn tại trong giỏ hàng chưa
                $existing_key = array_search($product_id, array_column($_SESSION['mycart'], 0));
                if ($existing_key !== false) {
                    // Nếu sản phẩm đã tồn tại, tăng số lượng sản phẩm
                    $_SESSION['mycart'][$existing_key][4]+=$product_amount; // Tăng số lượng
                    $_SESSION['mycart'][$existing_key][5] = $_SESSION['mycart'][$existing_key][4] * $_SESSION['mycart'][$existing_key][3]; // Cập nhật tổng tiền
                } else {
                    // Nếu sản phẩm chưa tồn tại, thêm mới vào giỏ hàng
                    array_push($_SESSION['mycart'], $spadd);
                }
            }
            include "view/cart.php";
            break;
        case 'delcart':
            if (isset($_GET['idcart'])) {
                array_splice($_SESSION['mycart'], $_GET['idcart'], 1);
            } else {
                $_SESSION['mycart'] = [];
            }

            include "view/cart.php";
            // header("Location:index.php?act=cart");
            break;
            case 'thongTinTk':
                // Kiểm tra người dùng đã đăng nhập chưa
                if (isset($_SESSION['user']['id'])) {
                    $user_id = $_SESSION['user']['id'];
            
                    // Xử lý cập nhật thông tin khi người dùng nhấn "Lưu"
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $gender = isset($_POST['gender']) ? $_POST['gender'] : null;
                        $username = $_POST['username'];
                        $name = $_POST['name'];
                        $email = $_POST['email'];
                        $phone = $_POST['phone'];
                        $birthday = $_POST['birthday'];
                        $address = $_POST['address'];
            
                        // Gọi hàm cập nhật thông tin
                        user_update_info($user_id, $gender, $username, $name, $email, $phone, $birthday, $address);
            
                        // Thông báo và chuyển hướng người dùng
                        echo "<script>alert('Cập nhật thông tin thành công!'); window.location.href = 'index.php?act=thongTinTk';</script>";
                    }
            
                    // Lấy thông tin người dùng để hiển thị trong form
                    $user = user_get_info($user_id);
                    include "view/thongTinTk.php";
                } else {
                    echo "<script>alert('Bạn cần đăng nhập để xem thông tin tài khoản!'); window.location.href = 'index.php?act=dangNhap';</script>";
                }
                break;            
        case 'checkout':

            $ttien=

            include "view/checkout.php";
            break;
        case 'hoaDon':
            $order_data = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'address' => $_POST['address'],
                'total_amount' => $_POST['tong_tien']
            ];
            
            // Lấy giỏ hàng từ session
            $cart_data = $_SESSION['mycart'];
            
            // Gọi hàm xử lý đặt hàng
            $message = process_order($order_data, $cart_data);
            // Hiển thị thông báo

            echo '<div class="alert alert-success">' . $message . '</div>';
            echo '<a href="index.php">Quay lại trang chủ</a>';
            include "./view/hoaDon.php";
            break;
        case 'donHang':
            include './view/donHang.php';
        case 'chiTietDonHang':
            include './view/chiTietDonHang.php';
            break;
        default:
            include "./view/home.php";
            break;
    }
} else {
    include "./view/home.php";
}
include "./view/footer.php";
