<?php
if (!isset($_SESSION['user'])) {
    echo '<meta http-equiv="refresh" content="0;url=index.php?act=dangNhap">';
}
?> 
    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                            <li><a href="index.html">home</a></li>
                            <li>Shopping Cart</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="shopping_cart_area mt-60">
        <div class="container">
            <form action="#">
                <div class="row">
                    <div class="col-12">
                        <div class="table_desc">
                            <div class="cart_page table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="product_remove">Delete</th>
                                            <th class="product_thumb">Image</th>
                                            <th class="product_name">Product</th>
                                            <th class="product-price">Price</th>
                                            <th class="product_quantity">Quantity</th>
                                            <th class="product_total">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        $tong = 0;
                                        $i = 0;
                                        foreach ($_SESSION['mycart'] as $cart) {
                                            $hinh = $img_path . $cart[2];
                                            $sl = $cart['5']+
                                            $ttien = $cart[3] * $cart[4];
                                            $tong += $ttien;
                                            $_SESSION['tong'] = $tong;
                                            $xoasp = '<a href="index.php?act=delcart&idcart=' . $i . '" onclick="return confirm(\' bạn có chắc chắn muốn xoá koo?\')"><i class="fa fa-trash-o"></i></a>';
                                            echo '<tr>
                                                        <td class="product_remove">' . $xoasp . '</td>
                                                        
                                                        <td class="product_thumb">
                                                        <img src=' . $hinh . ' width="80px">
                                                
                                            
                                                        </td>
                                                                   
                                                        <td class="product_name"><a href="#">' . $cart[1] . '</a></td>
                                                        <td class="product-price">' . $cart[3] . '</td>
                                                        <td class="product_quantity"><label>'. $cart[4] .'</label> 
                                                        <td class="product_total">' . $ttien . '</td>


                                                    </tr>';
                                            $i += 1;
                                           
                                        }
                                        $sl=$i;
                                        $_SESSION['sl']=$sl;
                                        echo '';
    
                                        ?>
                                        <!-- <tr>
                                            <td class="product_remove"><a href="#"><i class="fa fa-trash-o"></i></a>
                                            </td>
                                            <td class="product_thumb"><a href="#"><img
                                                        src="public/layout/assets/img/s-product/product.jpg" alt=""></a></td>
                                            <td class="product_name"><a href="#">Handbag fringilla</a></td>
                                            <td class="product-price">£65.00</td>
                                            <td class="product_quantity"><label>Quantity</label> <input min="1"
                                                    max="100" value="1" type="number"></td>
                                            <td class="product_total">£130.00</td>


                                        </tr>

                                        <tr>
                                            <td class="product_remove"><a href="#"><i class="fa fa-trash-o"></i></a>
                                            </td>
                                            <td class="product_thumb"><a href="#"><img
                                                        src="public/layout/assets/img/s-product/product2.jpg" alt=""></a></td>
                                            <td class="product_name"><a href="#">Handbags justo</a></td>
                                            <td class="product-price">£90.00</td>
                                            <td class="product_quantity"><label>Quantity</label> <input min="1"
                                                    max="100" value="1" type="number"></td>
                                            <td class="product_total">£180.00</td>


                                        </tr>
                                        <tr>
                                            <td class="product_remove"><a href="#"><i class="fa fa-trash-o"></i></a>
                                            </td>
                                            <td class="product_thumb"><a href="#"><img
                                                        src="public/layout/assets/img/s-product/product3.jpg" alt=""></a></td>
                                            <td class="product_name"><a href="#">Handbag elit</a></td>
                                            <td class="product-price">£80.00</td>
                                            <td class="product_quantity"><label>Quantity</label> <input min="1"
                                                    max="100" value="1" type="number"></td>
                                            <td class="product_total">£160.00</td>


                                        </tr> -->

                                    </tbody>
                                </table>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <!--coupon code area start-->
                <div class="coupon_area">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="coupon_code left">
                                
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="coupon_code right">
                                <h3>Tổng số tiền</h3>
                                <div class="coupon_inner">
                                    <div class="cart_subtotal">
                                        <p>Tổng</p>
                                        <p><?= $tong?></p>
                                    </div>
                                    <div class="cart_subtotal ">
                                        <p>Vận chuyển</p>
                                        <p class="cart_amount">PREE SHIP</p>
                                    </div>
                                    

                                   
                                    <div class="checkout_btn">
                                        <a href="index.php?act=checkout">Thanh toán</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--coupon code area end-->
            </form>
        </div>
    </div>