<?php
add_filter( 'woocommerce_cart_totals_coupon_label', function( $label, $coupon ) {
    return 'Discount applied';
}, 10, 2 );