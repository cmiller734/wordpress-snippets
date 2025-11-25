<?php
/**
 * Hide "Related products" only on Box / Advanced Box products.
 */
add_action('wp', function () {
    if ( ! is_product() ) return;

    $product_id = get_queried_object_id();
    if ( ! $product_id ) return;

    $product = wc_get_product( $product_id );
    if ( ! $product ) return;

    $is_box = $product->is_type('box_product');

    if ( $is_box ) {
        // Remove the standard related-products output block
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

        // Extra belt-and-suspenders (covers themes/plugins that re-add via filters)
        add_filter('woocommerce_related_products', '__return_empty_array', 99, 3);
        add_filter('woocommerce_output_related_products_args', function ($args) {
            $args['posts_per_page'] = 0;
            $args['columns'] = 0;
            return $args;
        }, 99);
    }
});