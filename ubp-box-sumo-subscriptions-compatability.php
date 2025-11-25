<?php
/**
 * UBP Box shortcode + SUMO Subscriptions compatibility (Elementor-safe)
 * Works with: [box_product id="123"]
 */

if (!defined('ABSPATH')) exit;

add_action('plugins_loaded', function () {
    $shortcode_tag = 'box_product'; // <-- your tag

    // Stack for nested/multiple shortcodes on the same page
    $GLOBALS['__ubp_box_stack'] = [];

    // Capture the product ID BEFORE the shortcode runs (reliable, even without shortcode_atts()).
    add_filter('pre_do_shortcode_tag', function ($return, $tag, $atts) use ($shortcode_tag) {
        if ($tag === $shortcode_tag) {
            $pid = 0;
            if (isset($atts['id']))         $pid = (int) $atts['id'];
            if (isset($atts['product_id'])) $pid = (int) $atts['product_id'];
            if ($pid > 0) {
                $stack = $GLOBALS['__ubp_box_stack'] ?? [];
                $stack[] = $pid;
                $GLOBALS['__ubp_box_stack'] = $stack;
            }
        }
        return $return;
    }, 10, 3);

    // Pop the stack after the shortcode has rendered.
    add_filter('do_shortcode_tag', function ($output, $tag) use ($shortcode_tag) {
        if ($tag === $shortcode_tag) {
            $stack = $GLOBALS['__ubp_box_stack'] ?? [];
            if (!empty($stack)) {
                array_pop($stack);
                $GLOBALS['__ubp_box_stack'] = $stack;
            }
        }
        return $output;
    }, 10, 2);

    // Prime global $product BEFORE SUMO's hook runs.
    $prime = function () {
        if (isset($GLOBALS['product']) && $GLOBALS['product'] instanceof WC_Product) return;

        $stack = $GLOBALS['__ubp_box_stack'] ?? [];
        $pid   = end($stack) ?: 0;

        if ($pid && function_exists('wc_setup_product_data')) {
            wc_setup_product_data($pid);
            // Reset after Woo finishes the ATC block.
            add_action('woocommerce_after_add_to_cart_button', function () {
                if (function_exists('wc_reset_product_data')) wc_reset_product_data();
            }, PHP_INT_MAX);
        }
    };

    // Run early so we beat SUMO's default priority (usually 10)
    add_action('woocommerce_before_add_to_cart_button', $prime, 1);

    // (Optional extra belt) Some setups render earlier; prime here too.
    add_action('woocommerce_before_add_to_cart_form', $prime, 1);
});