<?php
// === Min-3 rule with "box_product" bypass ===================================
// Keep this whole block in the same PHP file/snippet.

$BOX_PRODUCT_TYPE = 'box_product'; // fixed slug per your setup
$MIN_ITEMS        = 3;

/**
 * Does the cart contain a "box_product" container line?
 */
function custom_cart_has_box_product( $type_slug ) {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return false;
    }

    foreach ( WC()->cart->get_cart() as $item ) {
        // Prefer the product object already on the cart item
        $product = isset( $item['data'] ) && $item['data'] instanceof WC_Product
            ? $item['data']
            : ( isset( $item['product_id'] ) ? wc_get_product( $item['product_id'] ) : null );

        if ( $product && $product->is_type( $type_slug ) ) {
            return true; // only the container will match this type
        }
    }
    return false;
}

// Block checkout if fewer than MIN_ITEMS, unless a box is present.
add_action( 'template_redirect', function() use ( $BOX_PRODUCT_TYPE, $MIN_ITEMS ) {
    // Skip admin/AJAX/REST
    if ( is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) || defined( 'REST_REQUEST' ) ) {
        return;
    }

    if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) {
        $cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;

        if ( $cart_count < $MIN_ITEMS && ! custom_cart_has_box_product( $BOX_PRODUCT_TYPE ) ) {
            wc_add_notice( "Please add at least $MIN_ITEMS products or a Subscription Box to your box before checking out.", 'error' );
            if ( function_exists( 'WC' ) && WC()->session ) {
                WC()->session->set( 'wc_notices', WC()->session->get( 'wc_notices', array() ) );
            }
            wp_safe_redirect( wc_get_cart_url() );
            exit;
        }
    }
});

// Cart page: show blue notice if under MIN_ITEMS and no box present.
add_action( 'woocommerce_before_cart', function() use ( $BOX_PRODUCT_TYPE, $MIN_ITEMS ) {
    $cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;

    if ( $cart_count < $MIN_ITEMS && ! custom_cart_has_box_product( $BOX_PRODUCT_TYPE ) ) {
        wc_add_notice( "Please add at least $MIN_ITEMS products or a Subscription Box to your box before checking out.", 'notice' );
    }
}, 5 );

// If an error notice exists, strip info notices so only red shows.
add_filter( 'woocommerce_get_notices', function( $notices ) {
    if ( ! empty( $notices['error'] ) ) {
        $notices['notice'] = array();
    }
    return $notices;
}, 99 );

// Mini cart: show info banner if 1–2 items and no box present.
add_action( 'woocommerce_before_mini_cart_contents', function() use ( $BOX_PRODUCT_TYPE, $MIN_ITEMS ) {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return;
    }
    $count = WC()->cart->get_cart_contents_count();

    if ( $count > 0 && $count < $MIN_ITEMS && ! custom_cart_has_box_product( $BOX_PRODUCT_TYPE ) ) {
        echo '<div class="woocommerce-info custom-minicart-notice">';
        echo "Your cart has only $count item" . ( $count === 1 ? '' : 's' ) . ". Please add " . ( $MIN_ITEMS - $count ) . " more to reach $MIN_ITEMS, or a Subscription Box, before checking out!";
        echo '</div>';
    }
});
