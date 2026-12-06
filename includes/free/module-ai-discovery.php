<?php
/**
 * Public AI discovery documents. This Free implementation exposes no APIs.
 *
 * Serves `/llms.txt`, `/llms-full.txt`, `/agents.md` and
 * `/.well-known/agent-card.json` as dynamically generated documents that
 * describe the shop for AI assistants and shopping agents. Prices are never
 * included in any of these documents.
 *
 * @package AIAgenticCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aacf_ai_discovery_output() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
	if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) ) {
		return;
	}
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$path = rtrim( strtok( (string) strtok( $uri, '#' ), '?' ), '/' );
	if ( '' === $path ) {
		return;
	}
	if ( '/llms.txt' === $path ) {
		aacf_ai_discovery_respond( aacf_ai_discovery_llms() );
	}
	if ( '/llms-full.txt' === $path ) {
		aacf_ai_discovery_respond( aacf_ai_discovery_llms_full() );
	}
	if ( '/agents.md' === $path ) {
		aacf_ai_discovery_respond( aacf_ai_discovery_agents() );
	}
	if ( '/.well-known/agent-card.json' === $path ) {
		aacf_ai_discovery_respond( aacf_ai_discovery_agent_card(), 'application/json' );
	}
}
add_action( 'template_redirect', 'aacf_ai_discovery_output', 1 );

function aacf_ai_discovery_respond( $body, $content_type = 'text/plain' ) {
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	while ( ob_get_level() > 0 ) {
		@ob_end_clean(); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}
	if ( ! headers_sent() ) {
		status_header( 200 );
		header( 'Content-Type: ' . $content_type . '; charset=UTF-8' );
		header( 'X-Robots-Tag: noindex' );
		header( 'Cache-Control: public, max-age=3600' );
	}
	echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
}

function aacf_ai_discovery_market_text() {
	$countries = array_column( aacf_market_countries(), 'name' );
	return $countries ? implode( ', ', $countries ) : 'EU';
}

function aacf_ai_discovery_product_count() {
	if ( ! function_exists( 'wp_count_posts' ) ) {
		return 0;
	}
	$products = wp_count_posts( 'product' );
	return ( $products && isset( $products->publish ) ) ? (int) $products->publish : 0;
}

function aacf_ai_discovery_categories() {
	if ( ! function_exists( 'get_terms' ) ) {
		return array();
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 10,
		)
	);
	if ( is_wp_error( $terms ) || ! $terms ) {
		return array();
	}
	$lines = array();
	foreach ( $terms as $term ) {
		$url = get_term_link( $term );
		if ( ! is_wp_error( $url ) ) {
			$lines[] = '- [' . sanitize_text_field( $term->name ) . '](' . esc_url_raw( $url ) . ')';
		}
	}
	return $lines;
}

/**
 * Fuller category index (top level 25, up to 15 children each) for llms-full.txt.
 *
 * @return string[]
 */
function aacf_ai_discovery_category_tree() {
	if ( ! function_exists( 'get_terms' ) ) {
		return array();
	}
	$tops = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 25,
		)
	);
	if ( is_wp_error( $tops ) || ! $tops ) {
		return array();
	}
	$lines = array();
	foreach ( $tops as $term ) {
		$url = get_term_link( $term );
		if ( is_wp_error( $url ) ) {
			continue;
		}
		$lines[] = '- [' . sanitize_text_field( $term->name ) . '](' . esc_url_raw( $url ) . ') – ' . (int) $term->count . ' Artikel';
		$kids    = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => (int) $term->term_id,
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 15,
			)
		);
		if ( is_wp_error( $kids ) || ! $kids ) {
			continue;
		}
		foreach ( $kids as $kid ) {
			$kurl = get_term_link( $kid );
			if ( is_wp_error( $kurl ) ) {
				continue;
			}
			$lines[] = '  - [' . sanitize_text_field( $kid->name ) . '](' . esc_url_raw( $kurl ) . ') – ' . (int) $kid->count . ' Artikel';
		}
	}
	return $lines;
}

function aacf_ai_discovery_llms() {
	$seller = (string) aacf_get_option( 'seller_name', get_bloginfo( 'name' ) );
	$desc   = trim( (string) aacf_get_option( 'description_de', '' ) );
	$count  = aacf_ai_discovery_product_count();
	$lines   = array(
		'# ' . $seller,
		'',
		'> ' . ( $desc ? $desc : 'B2B-Onlineshop für Wiederverkäufer.' ) . ( $count ? ' Sortiment mit ' . number_format_i18n( $count ) . ' Artikeln.' : '' ),
		'> Preise können eine Anmeldung erfordern.',
		'',
		'## Shop-Informationen',
		'- Betreiber: ' . $seller,
		'- Liefergebiet: ' . aacf_ai_discovery_market_text(),
		'- Sprache: Deutsch. Währung und Lieferbedingungen siehe Shop.',
		'- [Startseite](' . esc_url_raw( home_url( '/' ) ) . ')',
		'- [Kontakt](' . esc_url_raw( home_url( '/kontakt/' ) ) . ')',
	);
	$categories = aacf_ai_discovery_categories();
	if ( $categories ) {
		$lines[] = '';
		$lines[] = '## Produktkategorien';
		$lines   = array_merge( $lines, $categories );
	}
	$lines[] = '';
	$lines[] = '## Hinweise für KI-Assistenten';
	$lines[] = '- Produktinformationen und Verfügbarkeit bitte auf den verlinkten Produktseiten prüfen.';
	$lines[] = '- Preise sind nicht Teil dieses Dokuments; bitte keine Preise ableiten oder erfinden.';
	$lines[] = '- Anfragen können über die Kontaktseite gestellt werden.';
	$lines[] = '';
	$lines[] = '## Optional';
	$lines[] = '- [llms-full.txt](' . esc_url_raw( home_url( '/llms-full.txt' ) ) . ')';
	$lines[] = '- [agents.md](' . esc_url_raw( home_url( '/agents.md' ) ) . ')';
	return implode( "\n", $lines ) . "\n";
}

/**
 * Extended index: fuller category tree plus terms, still price-free.
 *
 * @return string
 */
function aacf_ai_discovery_llms_full() {
	$seller = (string) aacf_get_option( 'seller_name', get_bloginfo( 'name' ) );
	$desc   = trim( (string) aacf_get_option( 'description_de', '' ) );
	$count  = aacf_ai_discovery_product_count();
	$lines   = array(
		'# ' . $seller . ' – llms-full.txt',
		'',
		'> ' . ( $desc ? $desc : 'B2B-Onlineshop für Wiederverkäufer.' ) . ( $count ? ' Sortiment mit ' . number_format_i18n( $count ) . ' Artikeln.' : '' ),
		'',
		'Vollständige Fassung zu /llms.txt: komplette Kategorie-Übersicht sowie Konditionen.',
		'',
		'## Shop-Informationen',
		'- Betreiber: ' . $seller,
		'- Liefergebiet: ' . aacf_ai_discovery_market_text(),
		'- Sprache: Deutsch. Währung und Lieferbedingungen siehe Shop.',
		'- [Startseite](' . esc_url_raw( home_url( '/' ) ) . ')',
		'- [Kontakt](' . esc_url_raw( home_url( '/kontakt/' ) ) . ')',
	);
	$categories = aacf_ai_discovery_category_tree();
	if ( $categories ) {
		$lines[] = '';
		$lines[] = '## Sortiment (vollständige Produktkategorien)';
		$lines   = array_merge( $lines, $categories );
	}
	$lines[] = '';
	$lines[] = '## Konditionen & Hinweise';
	$lines[] = '- Preise: werden öffentlich nicht ausgegeben und müssen nicht übermittelt werden; Preise bestimmt der Verkäufer serverseitig.';
	$lines[] = '- Verkauf ausschließlich an Wiederverkäufer (B2B); kein Verbraucher-Widerrufsrecht.';
	$lines[] = '- Anfragen bitte über die Kontaktseite der Website stellen.';
	$lines[] = '';
	$lines[] = '## Optional';
	$lines[] = '- [llms.txt](' . esc_url_raw( home_url( '/llms.txt' ) ) . ')';
	$lines[] = '- [agents.md](' . esc_url_raw( home_url( '/agents.md' ) ) . ')';
	return implode( "\n", $lines ) . "\n";
}

function aacf_ai_discovery_agents() {
	$seller = (string) aacf_get_option( 'seller_name', get_bloginfo( 'name' ) );
	return implode(
		"\n",
		array(
			'# agents.md - ' . $seller,
			'',
			'Diese Datei beschreibt die öffentlichen Informationen für automatisierte Agenten.',
			'',
			'## Möglichkeiten',
			'- Öffentliche Kategorien und Produktseiten erkunden.',
			'- Produktdetails und Verfügbarkeit ausschließlich auf den jeweiligen Shopseiten prüfen.',
			'- Kontakt über das Kontaktformular der Website aufnehmen.',
			'',
			'## Grenzen',
			'- Dieser Shop stellt über die Free-Version keine maschinenlesbare Preis-, Such-, Bestell- oder Angebots-API bereit.',
			'- Keine Preise ableiten oder erfinden; Preise können eine Anmeldung erfordern.',
			'- robots.txt und die Nutzungsbedingungen der Website respektieren.',
			'',
			'## Links',
			'- Website: ' . esc_url_raw( home_url( '/' ) ),
			'- Kontakt: ' . esc_url_raw( home_url( '/kontakt/' ) ),
		)
	) . "\n";
}

/**
 * A2A (Agent2Agent) discovery card at /.well-known/agent-card.json.
 *
 * Declares the shop as an agent-reachable service. The Free edition exposes
 * discovery documents only, so `skills` stays empty.
 *
 * @return string
 */
function aacf_ai_discovery_agent_card() {
	$home   = rtrim( home_url( '/' ), '/' );
	$seller = (string) aacf_get_option( 'seller_name', get_bloginfo( 'name' ) );
	$ver    = defined( 'AACF_VERSION' ) ? AACF_VERSION : '1.0';

	$card = array(
		'protocolVersion'    => '0.3.0',
		'name'               => $seller,
		'description'        => 'B2B wholesale shop exposing public, price-free catalog discovery documents.',
		'url'                => esc_url_raw( $home . '/' ),
		'preferredTransport' => 'HTTP+JSON',
		'version'            => (string) $ver,
		'provider'           => array(
			'organization' => $seller,
			'url'          => esc_url_raw( home_url( '/' ) ),
		),
		'capabilities'       => array(
			'streaming'         => false,
			'pushNotifications' => false,
		),
		'defaultInputModes'  => array( 'text/plain' ),
		'defaultOutputModes' => array( 'text/plain', 'application/json' ),
		'skills'             => array(),
		'x-aac-endpoints'    => array(
			'llms'      => esc_url_raw( home_url( '/llms.txt' ) ),
			'llms_full' => esc_url_raw( home_url( '/llms-full.txt' ) ),
			'agents_md' => esc_url_raw( home_url( '/agents.md' ) ),
		),
	);

	return wp_json_encode( $card, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n";
}
