<div class="shop_area shop_reverse mt-60 mb-60">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-12">
                <!--sidebar widget start-->
                <aside class="sidebar_widget">
                    <div class="widget_inner">
                        <div class="widget_list widget_categories">
                            <h2>Product categories</h2>
                            <ul>
                                <?php
                                $displayedCategories = []; // Mảng để lưu trữ các tên danh mục đã hiển thị

                                foreach ($dssp as $key) {
                                    extract($key);

                                    // Kiểm tra nếu tên danh mục chưa được hiển thị
                                    if (!in_array($category_name, $displayedCategories)) {
                                        $link = "index.php?act=danhmuc&category_id=" . $category_id;

                                        echo '
        <ul>
            <li><a href="' . $link . '">' . $category_name . '</a></li>
        </ul>
        ';

                                        // Thêm tên danh mục vào mảng để đánh dấu là đã hiển thị
                                        $displayedCategories[] = $category_name;
                                    }
                                }
                                ?>

                            </ul>
                        </div>
                        


                    </div>
                </aside>
                <!--sidebar widget end-->
            </div>
            <div class="col-lg-9 col-md-12">
                <!--shop wrapper start-->
                <!--shop toolbar start-->



<div class="row">
                <?php
                foreach ($dssp as $key) {
                    extract($key);
                    $link = "index.php?act=chitietsp&product_id=" . $product_id;

                    $hinh = "uploads/" . $product_img;
                    echo '
                                         <div class="col-lg-4 col-md-4 col-12 ">
                    <article class="single_product">
                        <figure>
                            <div class="product_thumb">
                                <a class="primary_img" href="'.$link.'"><img
                                        src="' . $hinh . '" alt=""></a>
                                <a class="secondary_img" href="product-details.html"><img
                                        src="assets/img/product/product4.jpg" alt=""></a>
                                <div class="label_product">
                                    <span class="label_sale">sale</span>
                                </div>
                                <div class="action_links">
                                    <ul>
                                        <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><i
                                                    class="fa fa-heart-o" aria-hidden="true"></i></a></li>
                                        <li class="compare"><a href="#" title="compare"><span
                                                    class="ion-levels"></span></a></li>
                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                data-bs-target="#modal_box" title="quick view"> <span
                                                    class="ion-ios-search-strong"></span></a></li>
                                    </ul>
                                </div>
                                <div class="add_to_cart">
                                    <a href="cart.html" title="add to cart">Add to cart</a>
                                </div>
                            </div>
                            <div class="product_content grid_content">
                                <div class="price_box">
                                    <span class="old_price">' . $product_price . '</span>
                                  
                                </div>
                                <div class="product_ratings">
                                    <ul>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                        <li><a href="#"><i class="ion-android-star-outline"></i></a></li>
                                    </ul>
                                </div>
                                <h3 class="product_name grid_name"><a href="' . $link . '">
                                 ' . $product_name . '
                                      </a></h3>
                            </div>
                            <div class="product_content list_content">
                                <div class="left_caption">
                                    <div class="price_box">
                                        <span class="old_price">$86.00</span>
                                        <span class="current_price">$79.00</span>
                                    </div>
                                  t_ratings">
                                       
                                    <div class="product_desc">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="right_caption">
                                    <div class="add_to_cart">
                                        <a href="cart.html" title="add to cart">Add to cart</a>
                                    </div>
                                  
                                </div>
                            </div>
                        </figure>
                    </article>
                </div>
                                        ';
                }




                ?>
                </div>




            </div>


            <!--shop toolbar end-->
            <!--shop wrapper end-->
        </div>
    </div>
</div>
</div>