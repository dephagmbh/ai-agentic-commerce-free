<?php
/**
 * Settings page and presentation-only Pro cards.
 *
 * @package AIAgenticCommerceFree
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class AACF_Admin {

	/**
	 * Register settings UI.
	 *
	 * @return void
	 */
	public static function boot() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
	}

	/**
	 * Add the Free settings page.
	 *
	 * @return void
	 */
	public static function menu() {
		add_options_page(
			__( 'Business AI Desk - AI Agentic Commerce', 'ai-agentic-commerce' ),
			__( 'AI Agentic Commerce', 'ai-agentic-commerce' ),
			'manage_options',
			'aacf-settings',
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Register only the options used by Free.
	 *
	 * @return void
	 */
	public static function register_settings() {
		register_setting( 'aacf_settings_group', 'aacf_settings', array( __CLASS__, 'sanitize' ) );
	}

	/**
	 * Sanitize the Free allowlist of settings.
	 *
	 * @param mixed $input Submitted settings.
	 * @return array<string,mixed>
	 */
	public static function sanitize( $input ) {
		$input    = is_array( $input ) ? $input : array();
		$defaults = aacf_default_settings();
		$clean    = array();
		$visibility = isset( $input['price_visibility'] ) ? sanitize_key( $input['price_visibility'] ) : 'login';

		$clean['price_visibility']  = in_array( $visibility, array( 'public', 'hidden', 'login' ), true ) ? $visibility : 'login';
		$clean['min_order_enabled'] = ! empty( $input['min_order_enabled'] );
		$clean['min_order_net']     = isset( $input['min_order_net'] ) ? max( 0, (float) $input['min_order_net'] ) : 0;
		$clean['b2b_only']          = ! empty( $input['b2b_only'] );
		$clean['seller_name']       = isset( $input['seller_name'] ) ? sanitize_text_field( $input['seller_name'] ) : '';
		$clean['description_de']    = isset( $input['description_de'] ) ? sanitize_textarea_field( $input['description_de'] ) : '';
		if ( array_key_exists( 'market_countries_present', $input ) ) {
			$countries = isset( $input['market_countries'] ) ? (array) $input['market_countries'] : array();
		} else {
			$countries = isset( $input['market_countries'] )
				? (array) $input['market_countries']
				: (array) aacf_get_option( 'market_countries', $defaults['market_countries'] );
		}
		$countries = array_map(
			'strtoupper',
			array_map( 'sanitize_key', $countries )
		);
		$clean['market_countries'] = array_values(
			array_unique(
				array_intersect(
					$countries,
					array_keys( aacf_market_country_catalog() )
				)
			)
		);

		if ( '' === $clean['seller_name'] ) {
			$clean['seller_name'] = $defaults['seller_name'];
		}

		return $clean;
	}

	/**
	 * Render settings and locked feature cards.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = array_merge( aacf_default_settings(), (array) get_option( 'aacf_settings', array() ) );
		$locked   = array(
			'AI Pricing',
			'AI Guard',
			'AI Quotes',
			'VIES Verification',
			'Bulk Order Lists',
			'Quote Follow-up',
			'RFQ API',
			'MCP Server',
			'UCP Profile',
			'ChatGPT Product Feed',
			'AI Analytics',
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Business AI Desk - AI Agentic Commerce', 'ai-agentic-commerce' ); ?></h1>
			<p><?php esc_html_e( 'This free edition includes the four core modules below. Pro features are shown for reference only; this package does not contain or run their implementation.', 'ai-agentic-commerce' ); ?></p>

			<h2><?php esc_html_e( 'Free settings', 'ai-agentic-commerce' ); ?></h2>
			<form method="post" action="options.php">
				<?php settings_fields( 'aacf_settings_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="aacf-seller"><?php esc_html_e( 'Shop name', 'ai-agentic-commerce' ); ?></label></th>
						<td><input class="regular-text" id="aacf-seller" name="aacf_settings[seller_name]" value="<?php echo esc_attr( $settings['seller_name'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="aacf-description"><?php esc_html_e( 'German shop description', 'ai-agentic-commerce' ); ?></label></th>
						<td><textarea class="large-text" rows="3" id="aacf-description" name="aacf_settings[description_de]"><?php echo esc_textarea( $settings['description_de'] ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Markets served', 'ai-agentic-commerce' ); ?></th>
						<td>
							<fieldset>
								<input type="hidden" name="aacf_settings[market_countries_present]" value="1">
								<legend class="screen-reader-text"><?php esc_html_e( 'Select countries served by this shop', 'ai-agentic-commerce' ); ?></legend>
								<?php foreach ( aacf_market_country_catalog() as $code => $name ) : ?>
									<label style="display:inline-block;min-width:180px;margin:0 12px 8px 0">
										<input type="checkbox" name="aacf_settings[market_countries][]" value="<?php echo esc_attr( $code ); ?>" <?php checked( in_array( $code, (array) $settings['market_countries'], true ) ); ?>>
										<?php echo esc_html( $name . ' (' . $code . ')' ); ?>
									</label>
								<?php endforeach; ?>
							</fieldset>
							<p class="description"><?php esc_html_e( 'Used only for the Organization areaServed structured-data signal.', 'ai-agentic-commerce' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="aacf-price-visibility"><?php esc_html_e( 'Price visibility', 'ai-agentic-commerce' ); ?></label></th>
						<td>
							<select id="aacf-price-visibility" name="aacf_settings[price_visibility]">
								<option value="login" <?php selected( $settings['price_visibility'], 'login' ); ?>><?php esc_html_e( 'Show after login', 'ai-agentic-commerce' ); ?></option>
								<option value="hidden" <?php selected( $settings['price_visibility'], 'hidden' ); ?>><?php esc_html_e( 'Hide prices', 'ai-agentic-commerce' ); ?></option>
								<option value="public" <?php selected( $settings['price_visibility'], 'public' ); ?>><?php esc_html_e( 'Public prices', 'ai-agentic-commerce' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Minimum order', 'ai-agentic-commerce' ); ?></th>
						<td>
							<label><input type="checkbox" name="aacf_settings[min_order_enabled]" value="1" <?php checked( $settings['min_order_enabled'] ); ?>> <?php esc_html_e( 'Enforce minimum net order value', 'ai-agentic-commerce' ); ?></label>
							<p><label for="aacf-minimum"><?php esc_html_e( 'Amount', 'ai-agentic-commerce' ); ?></label>
								<input id="aacf-minimum" type="number" min="0" step="0.01" name="aacf_settings[min_order_net]" value="<?php echo esc_attr( $settings['min_order_net'] ); ?>"> <?php echo esc_html( function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : 'EUR' ); ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'B2B shop', 'ai-agentic-commerce' ); ?></th>
						<td><label><input type="checkbox" name="aacf_settings[b2b_only]" value="1" <?php checked( $settings['b2b_only'] ); ?>> <?php esc_html_e( 'Show the B2B-only notice on shop pages', 'ai-agentic-commerce' ); ?></label></td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>

			<h2><?php esc_html_e( 'Included Free modules', 'ai-agentic-commerce' ); ?></h2>
			<ul>
				<li><?php esc_html_e( 'B2B essentials: login-to-see-price, minimum order value, B2B notice.', 'ai-agentic-commerce' ); ?></li>
				<li><?php esc_html_e( 'AI discovery: dynamic /llms.txt, /llms-full.txt, /agents.md and /.well-known/agent-card.json.', 'ai-agentic-commerce' ); ?></li>
				<li><?php esc_html_e( 'Market signals: schema.org areaServed and knowsLanguage.', 'ai-agentic-commerce' ); ?></li>
				<li><?php esc_html_e( 'AI crawler allow-rules in the WordPress-generated robots.txt.', 'ai-agentic-commerce' ); ?></li>
			</ul>

			<h2><?php esc_html_e( 'Pro features', 'ai-agentic-commerce' ); ?></h2>
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;max-width:1100px">
				<?php foreach ( $locked as $feature ) : ?>
					<div style="border:1px solid #c3c4c7;background:#fff;padding:14px;opacity:.65">
						<strong><?php echo esc_html( $feature ); ?></strong>
						<p style="margin-bottom:0"><button type="button" class="button" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Locked', 'ai-agentic-commerce' ); ?></button> <?php esc_html_e( 'Unavailable in Free', 'ai-agentic-commerce' ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
