<?php

if (!isset($_SESSION['user'])) {
    echo '<meta http-equiv="refresh" content="0;url=index.php?act=dangNhap">';
    exit;
}
?>

<!-- Checkout Page Section -->
<div class="Checkout_section mt-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="checkout_form">
                    <form action="index.php?act=hoaDon" method="POST">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <h3>Thông tin khách hàng</h3>
                                <div class="row">
                                    <div class="col-12">
                                        <label>Họ và tên <span>*</span></label>
                                        <input type="text" name="name" value="<?php echo $user['name'] ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label>Email <span>*</span></label>
                                        <input type="email" name="email" value="<?php echo $user['email'] ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label>Số điện thoại <span>*</span></label>
                                        <input type="text" name="phone" value="<?php echo $user['phone'] ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label>Địa chỉ <span>*</span></label>
                                        <input type="text" name="address" value="<?php echo $user['address'] ?>" required>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="col-lg-6 col-md-6">
                                <h3>Đơn hàng của bạn</h3>
                                <div class="order_table table-responsive">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Sản phẩm</th>
                                                <th>Tổng</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $tong = 0;
                                            foreach ($_SESSION['mycart'] as $cart) {
                                                $ttien = $cart[3] * $cart[4];
                                                $tong += $ttien;
                                                echo '<tr>
                                                        <td>' . $cart[1] . ' × ' . $cart[4] . '</td>
                                                        <td>' . number_format($ttien, 0, ',', '.') . ' VNĐ</td>
                                                      </tr>';
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Tổng cộng</th>
                                                <td><strong><?= number_format($tong, 0, ',', '.') . " VNĐ" ?></strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <div class="col-12">
                           
                        </div>

                                </div>
                                <input type="hidden" name="tong_tien" value="<?= $tong ?>">

                                <div class="payment_method">
                                    <div class="order_button">
                                        <button type="submit">Đặt hàng</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Checkout Page Section End -->
