<!--slider area start-->
<section class="slider_section slider_section_three mb-70">
    <div class="slider_area owl-carousel">
        <div class="single_slider d-flex align-items-center" data-bgimg="public/layout/assets/img/slider/slider4.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="slider_content">
                            <h1>best skin</h1>
                            <h2>qled 75 inch q7f</h2>
                            <p>exclusive offer <span> 20% off </span> this week</p>
                            <a class="button" href="shop.html">shopping now</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="single_slider d-flex align-items-center" data-bgimg="assets/img/slider/slider3.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="slider_content">
                            <h1>Hurry Up!</h1>
                            <h2>IN THE WORD 2022</h2>
                            <p>exclusive offer <span> 20% off </span> this week</p>
                            <a class="button" href="shop.html">shopping now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--slider area end-->

<!--banner area start-->
<div class="banner_area mb-36">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3">
                <div class="single_banner mb-30">
                    <div class="banner_thumb">
                        <a href="shop.html"><img src="public/layout/assets/img/bg/banner1.jpg" alt=""></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="single_banner mb-30">
                    <div class="banner_thumb">
                        <a href="shop.html"><img src="public/layout/assets/img/bg/banner2.jpg" alt=""></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3">
                <div class="single_banner mb-30">
                    <div class="banner_thumb">
                        <a href="shop.html"><img src="public/layout/assets/img/bg/banner3.jpg" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--banner area end-->

<!--product area start-->
<div class="product_area mb-46">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="product_tab_btn3">
                    <ul class="nav" role="tablist">
                        <li>
                            <a class="active" data-bs-toggle="tab" href="#Bestseller" role="tab"
                                aria-controls="Bestseller" aria-selected="true">
                                Iphone
                            </a>
                        </li>
                        <li>
                            <a data-bs-toggle="tab" href="#Products3" role="tab" aria-controls="Products3"
                                aria-selected="false">
                                samsung
                            </a>
                        </li>
                        <li>
                            <a data-bs-toggle="tab" href="#Sale3" role="tab" aria-controls="Sale3"
                                aria-selected="false">
                                xiaomi
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="Bestseller" role="tabpanel">
                <div class="product_carousel product_column5 owl-carousel">
                    <?php

                    foreach ($product_new as $sp) {
                        extract($sp);

                        $hinhs = "uploads/".$product_img;
                        $link = "index.php?act=chitietsp&product_id=" . $product_id;
                        echo '<article class="single_product">
                                    <figure>
                                        <div class="product_thumb">
                                            <a class="primary_img" href="' . $link . '">
                                            <img src="'.$hinhs.'">
                                             
                                            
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
                                                <form action="index.php?act=cart" method="post">
                                                    <input type="hidden" name="product_id" value="' . $product_id . '">
                                                    <input type="hidden" name="product_name" value="' . $product_name . '">
                                                    <input type="hidden" name="product_img" value="' . $product_img . '">
                                                    <input type="hidden" name="product_price" value="' . $product_price . '">
                                                       <input type="hidden" name="product_amount" value="1">
                                                    
                                                    <input type="submit" title="add to cart" name="cart" value="Thêm vào giỏ hàng" class="form-control btn btn-success" >

                                                </form>
                                                
                                            </div>
                                        </div>
                                        <figcaption class="product_content">
                                            <div class="price_box">
                                                <span class="old_price">$86.00</span>
                                                <span class="current_price">$' . $product_price . '</span>
                                            </div>
                                            <h3 class="product_name"><a href="' . $link . '">' . $product_name . '</a></h3>
                                        </figcaption>
                                    </figure>
                                </article>';
                    }
                    ?>
                    <!-- <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product23.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product24.jpg" alt=""></a>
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
                                        <a href="index.php?act=cart" title="add to cart">Add to cart</a>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="price_box">
                                        <span class="old_price">$86.00</span>
                                        <span class="current_price">$79.00</span>
                                    </div>
                                    <h3 class="product_name"><a href="product-details.html">Natus erro at congue massa
                                            commodo sit</a></h3>
                                </figcaption>
                            </figure>
                        </article>
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product21.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product22.jpg" alt=""></a>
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
                                        <a href="index.php?act=cart" title="add to cart">Add to cart</a>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="price_box">
                                        <span class="old_price">$86.00</span>
                                        <span class="current_price">$79.00</span>
                                    </div>
                                    <h3 class="product_name"><a href="product-details.html">Itaque earum velit
                                            elementum</a></h3>
                                </figcaption>
                            </figure>
                        </article>
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="assets/img/product/product19.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product20.jpg" alt=""></a>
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
                                        <a href="index.php?act=cart" title="add to cart">Add to cart</a>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="price_box">
                                        <span class="old_price">$86.00</span>
                                        <span class="current_price">$79.00</span>
                                    </div>
                                    <h3 class="product_name"><a href="product-details.html">Mauris tincidunt eros
                                            posuere placerat</a></h3>
                                </figcaption>
                            </figure>
                        </article>
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product18.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product17.jpg" alt=""></a>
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
                                        <a href="index.php?act=cart" title="add to cart">Add to cart</a>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="price_box">
                                        <span class="old_price">$86.00</span>
                                        <span class="current_price">$79.00</span>
                                    </div>
                                    <h3 class="product_name"><a href="product-details.html">Morbi ornare vestibulum
                                            massa</a></h3>
                                </figcaption>
                            </figure>
                        </article>
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product16.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product15.jpg" alt=""></a>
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
                                        <a href="index.php?act=cart" title="add to cart">Add to cart</a>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="price_box">
                                        <span class="old_price">$86.00</span>
                                        <span class="current_price">$79.00</span>
                                    </div>
                                    <h3 class="product_name"><a href="product-details.html">Porro quisquam eget feugiat
                                            pretium</a></h3>
                                </figcaption>
                            </figure>
                        </article>
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product14.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product13.jpg" alt=""></a>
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
                                        <a href="index.php?act=cart" title="add to cart">Add to cart</a>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="price_box">
                                        <span class="old_price">$86.00</span>
                                        <span class="current_price">$79.00</span>
                                    </div>
                                    <h3 class="product_name"><a href="product-details.html">Laudantium enim fringilla
                                            dignissim ipsum primis</a></h3>
                                </figcaption>
                            </figure>
                        </article>
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product11.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="public/layout/assets/img/product/product12.jpg" alt=""></a>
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
                                        <a href="index.php?act=cart" title="add to cart">Add to cart</a>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="price_box">
                                        <span class="old_price">$86.00</span>
                                        <span class="current_price">$79.00</span>
                                    </div>
                                    <h3 class="product_name"><a href="product-details.html">Natus erro at congue massa
                                            commodo sit</a></h3>
                                </figcaption>
                            </figure>
                        </article> -->
                </div>
            </div>
            <div class="tab-pane fade" id="Products3" role="tabpanel">
                <div class="product_carousel product_column5 owl-carousel">
                    <?php

                    foreach ($product_new1 as $sp) {
                        extract($sp);

                        $hinhs = "uploads/" . $product_img;
                        $link = "index.php?act=chitietsp&product_id=" . $product_id;
                        echo '<article class="single_product">
                <figure>
                    <div class="product_thumb">
                        <a class="primary_img" href="' . $link . '"><img
                            src="' . $hinhs . '" width="100px"></a>
                        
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
                            <form action="index.php?act=cart" method="post">
                                <input type="hidden" name="product_id" value="' . $product_id . '">
                                <input type="hidden" name="product_name" value="' . $product_name . '">
                                <input type="hidden" name="product_img" value="' . $product_img . '">
                                <input type="hidden" name="product_price" value="' . $product_price . '">
                                   <input type="hidden" name="product_amount" value="1">
                                
                                <input type="submit" title="add to cart" name="cart" value="Thêm vào giỏ hàng" class="form-control btn btn-success">

                            </form>
                            
                        </div>
                    </div>
                    <figcaption class="product_content">
                        <div class="price_box">
                            <span class="old_price">$86.00</span>
                            <span class="current_price">$' . $product_price . '</span>
                        </div>
                        <h3 class="product_name"><a href="' . $link . '">' . $product_name . '</a></h3>
                    </figcaption>
                </figure>
            </article>';
                    }
                    ?>


                </div>
            </div>
            <div class="tab-pane fade" id="Sale3" role="tabpanel">
                <div class="product_carousel product_column5 owl-carousel">
                    <?php

                    foreach ($product_new2 as $sp) {
                        extract($sp);

                        $hinhs = "uploads/" . $product_img;
                        $link = "index.php?act=chitietsp&product_id=" . $product_id;
                        echo '<article class="single_product">
                <figure>
                    <div class="product_thumb">
                        <a class="primary_img" href="' . $link . '"><img
                            src="' . $hinhs . '" width="100px"></a>
                        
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
                            <form action="index.php?act=cart" method="post">
                                <input type="hidden" name="product_id" value="' . $product_id . '">
                                <input type="hidden" name="product_name" value="' . $product_name . '">
                                <input type="hidden" name="product_img" value="' . $product_img . '">

                                <input type="hidden" name="product_price" value="' . $product_price . '">
                                   <input type="hidden" name="product_amount" value="1">
                                
                                <input type="submit" title="add to cart" name="cart" value="Thêm vào giỏ hàng" class="form-control btn btn-success">

                            </form>
                            
                        </div>
                    </div>
                    <figcaption class="product_content">
                        <div class="price_box">
                            <span class="old_price">$86.00</span>
                            <span class="current_price">$' . $product_price . '</span>
                        </div>
                        <h3 class="product_name"><a href="' . $link . '">' . $product_name . '</a></h3>
                    </figcaption>
                </figure>
            </article>';
                    }
                    ?>


                </div>
            </div>
        </div>
    </div>
</div>
<!--product area end-->

<!--banner area start-->
<div class="banner_area banner_two mb-40">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="single_banner mb-30">
                    <div class="banner_thumb">
                        <a href="shop.html"><img src="public/layout/assets/img/bg/banner4.jpg" alt=""></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="single_banner mb-30">
                    <div class="banner_thumb">
                        <a href="shop.html"><img src="public/layout/assets/img/bg/banner5.jpg" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--banner area end-->

<!--product area start-->


<!--product area end-->

<!--product area start-->
<section class="product_area mb-46">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section_title">
                    <h2>Computer & Laptop</h2>
                </div>
            </div>
        </div>
        <div class="product_slick product_slick_column5">
            <?php
            foreach ($product_new3 as $sp) {
                extract($sp);

                $hinhs = "uploads/" . $product_img;
                $link = "index.php?act=chitietsp&product_id=" . $product_id;

                echo '
                 <article class="single_product">
                <figure>
                    <div class="product_thumb">
                        <a class="primary_img" href="product-details.html"><img
                            
                        <a class="secondary_img" href="' . $link . '"><img
                                src="' . $hinhs . '" alt=""></a>
                        <div class="label_product">
                            <span class="label_sale">sale</span>
                        </div>
                        <div class="action_links">
                            <ul>
                                <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><i
                                            class="fa fa-heart-o" aria-hidden="true"></i></a></li>
                                <li class="compare"><a href="#" title="compare"><span class="ion-levels"></span></a>
                                </li>
                                <li class="quick_button"><a href="#" data-bs-toggle="modal" data-bs-target="#modal_box"
                                        title="quick view"> <span class="ion-ios-search-strong"></span></a></li>
                            </ul>
                        </div>
                        <div class="add_to_cart">
                                                <form action="index.php?act=cart" method="post">
                                                    <input type="hidden" name="product_id" value="' . $product_id . '">
                                                    <input type="hidden" name="product_name" value="' . $product_name . '">
                                                    <input type="hidden" name="product_img" value="' . $product_img . '">
                                                    <input type="hidden" name="product_price" value="' . $product_price . '">
                                                       <input type="hidden" name="product_amount" value="1">
                                                    
                                                    <input type="submit" title="add to cart" name="cart" value="Thêm vào giỏ hàng" class="form-control btn btn-success">

                                                </form>
                                                
                                            </div>
                    </div>
                    <figcaption class="product_content">
                        <div class="price_box">
                            <span class="">' . $product_price . '</span>
                           
                        </div>
                        <h3 class="product_name"><a href="' . $link . '">
                                ' . $product_name . '</a></h3>
                    </figcaption>
                </figure>
            </article>

                
                ';
            }

            ?>


        </div>
    </div>
</section>
<!--product area end-->

<!--banner area start-->
<div class="banner_area mb-70">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="single_banner">
                    <div class="banner_thumb">
                        <a href="shop.html"><img src="public/layout/assets/img/bg/banner8.jpg" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--banner area end-->

<!--custom product area-->

<!--custom product end-->

<!--brand area start-->
<div class="brand_area brand_two mb-70">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="brand_container owl-carousel">
                    <div class="brand_items">
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand1.jpg" alt=""></a>
                        </div>
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand2.jpg" alt=""></a>
                        </div>
                    </div>
                    <div class="brand_items">
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand3.jpg" alt=""></a>
                        </div>
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand4.jpg" alt=""></a>
                        </div>
                    </div>
                    <div class="brand_items">
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand5.jpg" alt=""></a>
                        </div>
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand6.jpg" alt=""></a>
                        </div>
                    </div>
                    <div class="brand_items">
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand7.jpg" alt=""></a>
                        </div>
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand8.jpg" alt=""></a>
                        </div>
                    </div>
                    <div class="brand_items">
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand9.jpg" alt=""></a>
                        </div>
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand10.jpg" alt=""></a>
                        </div>
                    </div>
                    <div class="brand_items">
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand2.jpg" alt=""></a>
                        </div>
                        <div class="single_brand">
                            <a href="#"><img src="public/layout/assets/img/brand/brand3.jpg" alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--brand area end-->

<!--footer area start-->