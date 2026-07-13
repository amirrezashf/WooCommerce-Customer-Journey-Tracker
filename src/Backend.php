<?php

namespace CustomerJourneyForWooCommerce;

/**
 * Customer Journey backend related functionality.
 *
 * @since 1.0.0
 */
class Backend {

	/**
	 * Primary key.
	 *
	 * @var string
	 */
	public $primary_key = 'order_id';

	/**
	 * Table Name.
	 *
	 * @var string
	 */
	public $table_name;

	/**
	 * Initialize.
	 */
	public function init() {
		if ( ! is_admin() ) {
			return;
		}

		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_init', array( $this, 'init_metabox' ) );
	}

	/**
	 * Enqueue required CSS for customer journey.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( empty( $screen ) || empty( $screen->id ) ) {
			return;
		}

		if ( 'shop_order' === $screen->id || 'woocommerce_page_wc-orders' === $screen->id ) {
			wp_enqueue_style(
				'customer-journey',
				plugins_url( 'assets/customer-journey.css', CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_PLUGIN_FILE ),
				array(),
				CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_VERSION
			);
		}
	}

	/**
	 * Initialize metabox.
	 */
	public function init_metabox() {
		add_action( 'add_meta_boxes', array( $this, 'add_metabox' ) );
	}

	/**
	 * Add metabox.
	 */
	public function add_metabox() {
		add_meta_box(
			'customer-journey',
			'مسیر کاربر تا ثبت سفارش',
			array( $this, 'render_metabox' ),
			array( 'shop_order', 'woocommerce_page_wc-orders' )
		);
	}

	/**
	 * Displays the customer journey in this metabox.
	 *
	 * @param mixed $post Post object or order object.
	 * @return void.
	 */
	public function render_metabox( $post ) {
		$order_id = 0;
		$order    = false;

		if ( is_object( $post ) && isset( $post->ID ) ) {
			$order_id = absint( $post->ID );
		}

		if ( is_object( $post ) && method_exists( $post, 'get_id' ) ) {
			$order_id = absint( $post->get_id() );
			$order    = $post;
		}

		if ( ! $order_id ) {
			echo '<p style="padding:0 10px 10px;">' . 'سفارش پیدا نشد.' . '</p>';
			return;
		}

		if ( ! $order && function_exists( 'wc_get_order' ) ) {
			$order = wc_get_order( $order_id );
		}

		$get_rows = $this->get_rows( array( 'order_id' => $order_id ) );

		if ( empty( $get_rows ) ) {
			echo '<p style="padding:0 10px 10px;">' . 'برای این سفارش هنوز مسیری ثبت نشده است.' . '</p>';
			return;
		}

		$timezone       = function_exists( 'wp_timezone' ) ? wp_timezone() : null;
		$timestamp_prev = 0;
		$order_time     = 0;

		if ( $order && is_object( $order ) && method_exists( $order, 'get_date_created' ) ) {
			$date_created = $order->get_date_created();
			if ( $date_created ) {
				$order_time = (int) $date_created->getTimestamp();
			}
		}

		if ( ! $order_time && is_object( $post ) && isset( $post->post_date_gmt ) && '0000-00-00 00:00:00' !== $post->post_date_gmt ) {
			$order_time = strtotime( $post->post_date_gmt . ' UTC' );
		}

		if ( ! $order_time && is_object( $post ) && isset( $post->post_date ) ) {
			$order_time = strtotime( $post->post_date );
		}

		echo '<table class="cjforwoo-table" width="100%" cellspacing="0" cellpadding="0">';

		foreach ( $get_rows as $record ) {
			$timestamp = mysql2date( 'U', $record->date, false );

			if ( empty( $timestamp_prev ) || $this->format_wp_date( 'Y-m-d', $timestamp, $timezone ) !== $this->format_wp_date( 'Y-m-d', $timestamp_prev, $timezone ) ) {
				echo '<tr><td colspan="3" class="date">' . esc_html( $this->format_wp_date( get_option( 'date_format' ), $timestamp, $timezone ) ) . '</td></tr>';
			}

			$time     = $this->format_wp_date( get_option( 'time_format' ), $timestamp, $timezone );
			$title    = $record->title;
			$url      = $record->url;
			$path     = function_exists( 'wp_make_link_relative' ) ? wp_make_link_relative( $record->url ) : str_replace( home_url(), '', $record->url );
			$params   = json_decode( $record->parameters, true );
			$duration = ! empty( $record->duration ) ? human_time_diff( max( 0, $timestamp - absint( $record->duration ) ), $timestamp ) : '';
			$status   = 'visit';

			include CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_PLUGIN_PATH . '/templates/metabox.php';

			$timestamp_prev = $timestamp;
		}

		$summary = sprintf(
			/* translators: %1$s - number of steps; %2$s - total time spent. */
			'کاربر %1$s را در %2$s طی کرده است',
			sprintf(
				/* translators: Total number of steps taken. */
				_n( '%s مرحله', '%s مرحله', count( $get_rows ), 'customer-journey' ),
				count( $get_rows )
			),
			( $order_time && ! empty( $get_rows[0]->date ) ) ? human_time_diff( mysql2date( 'U', $get_rows[0]->date, false ), $order_time ) : 'زمان نامشخص'
		);

		$time     = $order_time ? $this->format_wp_date( get_option( 'time_format' ), $order_time, $timezone ) : '';
		$title    = 'ثبت نهایی سفارش';
		$url      = '';
		$path     = $summary;
		$params   = array();
		$duration = ( $order_time && $timestamp_prev ) ? human_time_diff( $timestamp_prev, $order_time ) : '';
		$status   = 'ordered';

		include CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_PLUGIN_PATH . '/templates/metabox.php';

		echo '</table>';
	}

	/**
	 * Get rows from the database.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args  Optional args.
	 * @param bool  $count Flag to return count instead of results.
	 *
	 * @return array|int
	 */
	public function get_rows( $args = array(), $count = false ) {

		global $wpdb;

		$this->table_name = $this->resolve_table_name();

		$defaults = array(
			'number'   => 999,
			'offset'   => 0,
			'id'       => 0,
			'order_id' => 0,
			'post_id'  => 0,
			'orderby'  => 'id',
			'order'    => 'ASC',
		);

		$args = wp_parse_args( $args, $defaults );

		if ( $args['number'] < 1 ) {
			$args['number'] = PHP_INT_MAX;
		}

		$order_id = absint( $args['order_id'] );
		if ( ! $order_id ) {
			return $count ? 0 : array();
		}

		$args['orderby'] = ! array_key_exists( $args['orderby'], $this->get_columns() ) ? $this->primary_key : $args['orderby'];
		$args['offset']  = absint( $args['offset'] );
		$args['number']  = absint( $args['number'] );
		$args['order']   = ( 'ASC' === strtoupper( $args['order'] ) ) ? 'ASC' : 'DESC';

		if ( true === $count ) {
			return absint( $wpdb->get_var( $wpdb->prepare( "SELECT COUNT({$this->primary_key}) FROM {$this->table_name} WHERE order_id = %d", $order_id ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.NoCaching
		}

		$query = $wpdb->prepare(
			"SELECT * FROM {$this->table_name} WHERE order_id = %d ORDER BY {$args['orderby']} {$args['order']} LIMIT %d, %d",
			$order_id,
			$args['offset'],
			$args['number']
		);

		return $wpdb->get_results( $query ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.NoCaching
	}

	/**
	 * Get table columns.
	 *
	 * @since 1.0.0
	 */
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

	/**
	 * Resolve table name safely.
	 *
	 * @return string
	 */
	private function resolve_table_name() {
		global $wpdb;

		$site_table = $wpdb->prefix . 'cjforwoo';
		$base_table = $wpdb->base_prefix . 'cjforwoo';

		if ( $site_table === $base_table ) {
			return $site_table;
		}

		$site_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $site_table ) );
		if ( $site_exists === $site_table ) {
			return $site_table;
		}

		$base_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $base_table ) );
		if ( $base_exists === $base_table ) {
			return $base_table;
		}

		return $site_table;
	}

	/**
	 * Format WP date with backward compatibility.
	 *
	 * @param string       $format    Date format.
	 * @param int          $timestamp Timestamp.
	 * @param \DateTimeZone $timezone  Timezone object.
	 * @return string
	 */
	private function format_wp_date( $format, $timestamp, $timezone ) {
		if ( function_exists( 'wp_date' ) ) {
			return wp_date( $format, $timestamp, $timezone );
		}

		return date_i18n( $format, $timestamp, true );
	}
}
