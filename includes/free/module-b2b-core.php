<?php
/**
 * Free B2B basics for WooCommerce.
 *
 * @package AIAgenticCommerceFree
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aacf_b2b_price_html( $price ) {
	$visibility = (string) aacf_get_option( 'price_visibility', 'login' );
	if ( 'hidden' === $visibility ) {
		return '';
	}
	if ( 'login' === $visibility && ! is_user_logged_in() ) {
		return '<span class="aacf-price-login">' . esc_html__( 'Price after login', 'ai-agentic-commerce' ) . '</span>';
	}
	return $price;
}
add_filter( 'woocommerce_get_price_html', 'aacf_b2b_price_html', 20, 2 );

function aacf_b2b_minimum_state( $cart = null ) {
	$threshold = ! empty( aacf_get_option( 'min_order_enabled' ) )
		? max( 0, (float) aacf_get_option( 'min_order_net', 0 ) )
		: 0;
	if ( $threshold <= 0 || ! function_exists( 'WC' ) ) {
		return array( 'enabled' => false, 'below' => false, 'threshold' => 0, 'current' => 0 );
	}
	if ( ! $cart && WC()->cart instanceof WC_Cart ) {
		$cart = WC()->cart;
	}
	if ( ! $cart instanceof WC_Cart || $cart->is_empty() ) {
		return array( 'enabled' => true, 'below' => false, 'threshold' => $threshold, 'current' => 0 );
	}
	$current = max( 0, (float) $cart->get_subtotal() - (float) $cart->get_discount_total() );
	return array(
		'enabled'   => true,
		'below'     => $current < $threshold,
		'threshold' => $threshold,
		'current'   => $current,
	);
}

function aacf_b2b_minimum_message( $state ) {
	$symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '€';
	return sprintf(
		/* translators: 1: minimum amount, 2: currency, 3: current amount, 4: currency */
		__( 'Minimum order: %1$s %2$s net. Current goods total: %3$s %4$s net (shipping excluded).', 'ai-agentic-commerce' ),
		number_format_i18n( $state['threshold'], 2 ),
		$symbol,
		number_format_i18n( $state['current'], 2 ),
		$symbol
	);
}

function aacf_b2b_validate_minimum_classic() {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return;
	}
	$state = aacf_b2b_minimum_state();
	if ( $state['enabled'] && $state['below'] && function_exists( 'wc_add_notice' ) ) {
		wc_add_notice( aacf_b2b_minimum_message( $state ), 'error' );
	}
}
add_action( 'woocommerce_check_cart_items', 'aacf_b2b_validate_minimum_classic' );

function aacf_b2b_validate_minimum_store_api( $errors, $cart ) {
	$state = aacf_b2b_minimum_state( $cart );
	if ( $state['enabled'] && $state['below'] && is_wp_error( $errors ) ) {
		$errors->add( 'aacf_minimum_order', aacf_b2b_minimum_message( $state ) );
	}
}
add_action( 'woocommerce_store_api_cart_errors', 'aacf_b2b_validate_minimum_store_api', 10, 2 );

function aacf_b2b_shop_note() {
	if ( ! aacf_get_option( 'b2b_only' ) ) {
		return;
	}
	echo '<p class="aacf-b2b-note">' . esc_html__( 'This shop sells to business customers and resellers (B2B).', 'ai-agentic-commerce' ) . '</p>';
}
add_action( 'woocommerce_before_shop_loop', 'aacf_b2b_shop_note', 5 );
