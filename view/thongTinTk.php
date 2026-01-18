<section class="main_content_area">
    <div class="container">
        <div class="account_dashboard">
            <div class="row">
                <div class="col-sm-12 col-md-9 col-lg-9 mx-auto">
                    <h3>Thông tin tài khoản</h3>
                    <div class="login">
                        <div class="login_form_container">
                            <div class="account_login_form">
                                <form action="index.php?act=thongTinTk" method="POST">
                                    <span>Giới tính:</span>
                                    <div class="input-radio">
                                        <span class="custom-radio">
                                            <input type="radio" value="Nam" name="gender" <?php echo ($user['gender'] == 'Nam') ? 'checked' : ''; ?>> Nam
                                        </span>
                                        <span class="custom-radio">
                                            <input type="radio" value="Nữ" name="gender" <?php echo ($user['gender'] == 'Nữ') ? 'checked' : ''; ?>> Nữ
                                        </span>
                                    </div> 
                                    <br>
                                    <label>Tài khoản</label>
                                    <input type="text" name="username" value="<?php echo $user['username']; ?>" required>
                                    
                                    <label>Họ và tên</label>
                                    <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

                                    <label>Email:</label>
                                    <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

                                    <label>Số điện thoại:</label>
                                    <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>

                                    <label>Ngày tháng năm sinh:</label>
                                    <input type="date" name="birthday" value="<?php echo $user['birthday']; ?>" required>

                                    <label>Địa chỉ:</label>
                                    <input type="text" name="address" value="<?php echo $user['address']; ?>" required>

                                    <br>
                                    <div class="save_button primary_btn default_button">
                                        <button type="submit">Lưu</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
