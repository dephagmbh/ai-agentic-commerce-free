<?php
/**
 * Small shared helpers for the standalone Free edition.
 *
 * @package AIAgenticCommerceFree
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return Free-only defaults; no Pro settings or license values are stored.
 *
 * @return array<string,mixed>
 */
function aacf_default_settings() {
	return array(
		'price_visibility'  => 'login',
		'min_order_enabled' => false,
		'min_order_net'     => 500,
		'b2b_only'          => true,
		'seller_name'       => get_bloginfo( 'name' ),
		'description_de'    => '',
		'market_countries'  => array( 'DE', 'AT', 'BE', 'BG', 'CY', 'CZ', 'DK', 'EE', 'ES', 'FI', 'FR', 'GR', 'HR', 'HU', 'IE', 'IT', 'LT', 'LU', 'LV', 'MT', 'NL', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK' ),
	);
}

/**
 * Read a Free setting with safe defaults.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Optional fallback.
 * @return mixed
 */
function aacf_get_option( $key, $default = null ) {
	$defaults = aacf_default_settings();
	$saved    = get_option( 'aacf_settings', array() );
	$saved    = is_array( $saved ) ? $saved : array();
	$settings = array_merge( $defaults, $saved );

	if ( array_key_exists( $key, $settings ) ) {
		return $settings[ $key ];
	}
	return null !== $default ? $default : null;
}

/**
 * Return the supported market-country catalog.
 *
 * @return array<string,string>
 */
function aacf_market_country_catalog() {
	return array(
		'AT' => 'Österreich',
		'BE' => 'Belgien',
		'BG' => 'Bulgarien',
		'CY' => 'Zypern',
		'CZ' => 'Tschechien',
		'DE' => 'Deutschland',
		'DK' => 'Dänemark',
		'EE' => 'Estland',
		'ES' => 'Spanien',
		'FI' => 'Finnland',
		'FR' => 'Frankreich',
		'GR' => 'Griechenland',
		'HR' => 'Kroatien',
		'HU' => 'Ungarn',
		'IE' => 'Irland',
		'IT' => 'Italien',
		'LT' => 'Litauen',
		'LU' => 'Luxemburg',
		'LV' => 'Lettland',
		'MT' => 'Malta',
		'NL' => 'Niederlande',
		'PL' => 'Polen',
		'PT' => 'Portugal',
		'RO' => 'Rumänien',
		'SE' => 'Schweden',
		'SI' => 'Slowenien',
		'SK' => 'Slowakei',
	);
}

/**
 * Get configured service countries in the shape used by Free modules.
 *
 * @return array<int,array{code:string,name:string}>
 */
function aacf_market_countries() {
	$names = aacf_market_country_catalog();
	$codes = (array) aacf_get_option( 'market_countries', array_keys( $names ) );
	$out   = array();

	foreach ( $codes as $code ) {
		$code = strtoupper( trim( (string) $code ) );
		if ( isset( $names[ $code ] ) ) {
			$out[] = array(
				'code' => $code,
				'name' => $names[ $code ],
			);
		}
	}

	return $out;
}
