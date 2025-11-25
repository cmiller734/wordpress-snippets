<?php
add_filter( 'woocommerce_checkout_must_be_logged_in_message', function( $message ) {

	if ( is_user_logged_in() ) {
		return ''; // Hide it for logged-in users
	}

	$myaccount_url = wc_get_page_permalink( 'myaccount' );

	// Use plain HTML and bypass WooCommerce’s auto escaping
	$new_message = sprintf(
		'Please click "Log In" on the navigation bar above to log in or register before completing a purchase. Thank you!',
		esc_url( $myaccount_url )
	);

	return wp_kses_post( $new_message );
}, 20 );