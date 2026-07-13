<?php

namespace CustomerJourneyForWooCommerce;

defined( 'ABSPATH' ) || exit;

final class Plugin {
	protected static $instance = null;

	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function init() {
		add_action( 'plugins_loaded', array( $this, 'load_classes' ) );
		add_action( 'woocommerce_new_order', array( $this, 'process' ) );
	}

	public function load_classes() {
		$classes = array( 'Frontend', 'Backend' );
		foreach ( $classes as $class ) {
			if ( \class_exists( __NAMESPACE__ . '\\' . $class ) ) {
				$class = __NAMESPACE__ . '\\' . $class;
				$obj   = new $class();
				$obj->init();
			}
		}
		do_action( 'customer_journey_for_woocommerce_loaded' );
	}

	public function process( $order_id ) {
		if ( empty( $_COOKIE['_cjforwoo'] ) ) {
			return;
		}

		$raw_cookie = wp_unslash( $_COOKIE['_cjforwoo'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$journey    = json_decode( $raw_cookie, true );

		if ( ! is_array( $journey ) || empty( $journey ) ) {
			return;
		}

		ksort( $journey, SORT_NUMERIC );

		$count          = 1;
		$timestamp_prev = 0;

		foreach ( $journey as $timestamp => $record ) {
			$item = $this->get_record_data( $record, $timestamp, $count );
			++$count;
			if ( empty( $item ) ) {
				continue;
			}
			$item = array_merge(
				array(
					'order_id' => absint( $order_id ),
					'duration' => ! empty( $timestamp_prev ) ? max( 0, absint( $timestamp ) - absint( $timestamp_prev ) ) : 0,
				),
				$item
			);
			$this->add( $item );
			$timestamp_prev = absint( $timestamp );
		}

		setcookie( '_cjforwoo', '', time() - 3600, '/' );
	}

	private function get_record_data( $record, $timestamp, $step ) {
		if ( empty( $record ) || strpos( $record, '|#|' ) === false ) {
			return array();
		}

		$record = rawurldecode( (string) $record );
		$parts  = explode( '|#|', $record );
		$url    = esc_url_raw( strtok( $parts[0], '?' ) );

		if ( empty( $url ) ) {
			return array();
		}

		if ( 1 !== (int) $step && false === strpos( $url, home_url() ) ) {
			return array();
		}

		$item = array(
			'post_id'    => ! empty( $parts[2] ) ? absint( $parts[2] ) : 0,
			'url'        => $url,
			'parameters' => '',
			'title'      => ! empty( $parts[1] ) ? sanitize_text_field( $parts[1] ) : '',
			'external'   => strpos( $parts[0], home_url() ) === false,
			'step'       => (int) $step,
			'date'       => gmdate( 'Y-m-d H:i:s', absint( $timestamp ) ),
		);

		parse_str( (string) wp_parse_url( $parts[0], PHP_URL_QUERY ), $params );
		if ( ! empty( $params ) ) {
			$parameters = array();
			foreach ( $params as $key => $value ) {
				$parameters[ sanitize_key( $key ) ] = is_array( $value ) ? array_map( 'sanitize_text_field', $value ) : sanitize_text_field( $value );
			}
			$item['parameters'] = wp_json_encode( $parameters );
		}

		if ( 1 === (int) $step && false !== strpos( $item['title'], '{ReferrerPageTitle}' ) ) {
			$item['title'] = str_replace( '{ReferrerPageTitle}', 'ارجاع‌دهنده', $item['title'] );
		}

		return $item;
	}

	public function add( $items ) {
		global $wpdb;
		$data = (array) wp_parse_args( $items, $this->get_column_defaults() );
		do_action( 'customer_journey_for_woocommerce_pre_insert_to_db', $data );
		$column_formats = $this->get_columns();
		$data           = array_change_key_case( $data );
		$data           = array_intersect_key( $data, $column_formats );
		$data_keys      = array_keys( $data );
		$column_formats = array_merge( array_flip( $data_keys ), $column_formats );
		$wpdb->insert( $wpdb->prefix . 'cjforwoo', $data, $column_formats );
		do_action( 'customer_journey_for_woocommerce_post_insert_to_db', $wpdb->insert_id, $data );
		return $wpdb->insert_id;
	}

	public function get_columns() {
		return array(
			'id'         => '%d',
			'order_id'   => '%d',
			'post_id'    => '%d',
			'url'        => '%s',
			'parameters' => '%s',
			'external'   => '%d',
			'title'      => '%s',
			'duration'   => '%d',
			'step'       => '%d',
			'date'       => '%s',
		);
	}

	public function get_column_defaults() {
		return array(
			'order_id'   => '',
			'post_id'    => '',
			'url'        => '',
			'parameters' => '',
			'external'   => '',
			'title'      => '',
			'duration'   => '',
			'step'       => '',
			'date'       => gmdate( 'Y-m-d H:i:s' ),
		);
	}
}
