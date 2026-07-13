<?php

namespace CustomerJourneyForWooCommerce;

class Frontend {
	public function init() {
		add_action( 'wp_head', array( $this, 'enqueues' ) );
	}

	public function enqueues() {
		wp_enqueue_script(
			'customer-journey',
			plugins_url( 'assets/customer-journey.min.js', CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_PLUGIN_FILE ),
			array(),
			CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_VERSION
		);

		$data = array(
			'is_ssl'          => is_ssl(),
			'max_steps'       => 60,
			'cookie_lifetime' => 7,
		);

		if ( is_singular() ) {
			$data['page_id'] = get_the_ID();
		}

		wp_add_inline_script( 'customer-journey', 'const customer_journey = ' . wp_json_encode( $data ) . ';', 'before' );
	}
}
