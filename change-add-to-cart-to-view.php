<?php
// Remove Add to Cart on archives for all products
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

// Add "View" button linking to single product page
add_action( 'woocommerce_after_shop_loop_item', 'custom_shop_view_button', 10 );
function custom_shop_view_button() {
    global $product;
    echo '<a href="' . get_permalink( $product->get_id() ) . '" class="button view-product-btn" style="margin-top: 8px;">View Product</a>';
}