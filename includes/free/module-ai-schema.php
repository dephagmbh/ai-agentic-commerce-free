<?php
/**
 * Add configured market and language signals to Organization schema.
 *
 * @package AIAgenticCommerceFree
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aacf_schema_languages() {
	$locale = function_exists( 'get_locale' ) ? get_locale() : 'de_DE';
	$lang   = strtolower( substr( (string) $locale, 0, 2 ) );
	return array_values( array_filter( (array) apply_filters( 'aacf_schema_languages', array( $lang ? $lang : 'de' ) ) ) );
}

function aacf_schema_area_served() {
	$area = array();
	foreach ( aacf_market_countries() as $country ) {
		$area[] = array(
			'@type' => 'Country',
			'name'  => $country['name'],
		);
	}
	return $area;
}

function aacf_schema_inject_geo( $graph ) {
	if ( ! is_array( $graph ) || ! $graph ) {
		return $graph;
	}
	foreach ( $graph as $index => $piece ) {
		if ( ! is_array( $piece ) || empty( $piece['@type'] ) || ! in_array( 'Organization', (array) $piece['@type'], true ) ) {
			continue;
		}
		$graph[ $index ]['areaServed']     = aacf_schema_area_served();
		$graph[ $index ]['knowsLanguage'] = aacf_schema_languages();
	}
	return $graph;
}

function aacf_schema_filter_wpseo( $graph ) {
	return aacf_schema_inject_geo( $graph );
}
add_filter( 'wpseo_schema_graph', 'aacf_schema_filter_wpseo', 21 );

function aacf_schema_filter_rankmath( $data ) {
	if ( is_array( $data ) && isset( $data['@graph'] ) && is_array( $data['@graph'] ) ) {
		$data['@graph'] = aacf_schema_inject_geo( $data['@graph'] );
	}
	return $data;
}
add_filter( 'rank_math/json_ld', 'aacf_schema_filter_rankmath', 21 );

function aacf_schema_fallback_output() {
	if ( is_admin() || wp_doing_ajax() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || class_exists( 'WPSEO_Options' ) || class_exists( 'RankMath' ) ) {
		return;
	}
	$node = array(
		'@context'       => 'https://schema.org',
		'@type'          => 'Organization',
		'name'           => (string) aacf_get_option( 'seller_name', get_bloginfo( 'name' ) ),
		'url'            => home_url( '/' ),
		'areaServed'     => aacf_schema_area_served(),
		'knowsLanguage'  => aacf_schema_languages(),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $node ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'aacf_schema_fallback_output', 20 );
