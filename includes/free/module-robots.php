<?php
/**
 * Add opt-in allow rules for AI crawlers to dynamic WordPress robots.txt.
 *
 * @package AIAgenticCommerceFree
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aacf_robots_append_ai( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$agents = (array) apply_filters(
		'aacf_robots_ai_agents',
		array( 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot', 'ClaudeBot', 'Google-Extended', 'Applebot-Extended' )
	);
	$agents = array_values( array_filter( array_map( 'sanitize_text_field', $agents ) ) );
	if ( ! $agents ) {
		return $output;
	}
	$body = (string) $output;
	if ( '' !== $body && "\n" !== substr( $body, -1 ) ) {
		$body .= "\n";
	}
	$body .= "\n# AI assistants: public pages may be crawled\n";
	foreach ( $agents as $agent ) {
		$body .= 'User-agent: ' . $agent . "\n";
	}
	$body .= "Allow: /\n";
	return $body;
}
add_filter( 'robots_txt', 'aacf_robots_append_ai', 20, 2 );
