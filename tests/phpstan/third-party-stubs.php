<?php
/**
 * Minimal declarations of the third-party code the theme calls, for PHPStan only.
 *
 * ACF is a required plugin; CMB2 and TGM Plugin Activation are bundled in
 * inc/vendor/, which is excluded from the analysis. Declare only what
 * first-party theme code uses, with exact types. This file is read only by
 * PHPStan (scanFiles in phpstan.neon.dist) and is never loaded by WordPress.
 *
 * @package Design_ICT_Site
 */

// ACF (Advanced Custom Fields).

if ( ! function_exists( 'get_field' ) ) {
	/**
	 * @param string     $selector     Field name or key.
	 * @param mixed      $post_id      Post ID or ACF context.
	 * @param bool       $format_value Whether to format the value.
	 * @param bool       $escape_html  Whether to escape the value.
	 * @return mixed
	 */
	function get_field( $selector, $post_id = false, $format_value = true, $escape_html = false ) {
		return null;
	}
}

if ( ! function_exists( 'update_field' ) ) {
	/**
	 * @param string $selector Field name or key.
	 * @param mixed  $value    Value to store.
	 * @param mixed  $post_id  Post ID or ACF context.
	 * @return int|bool
	 */
	function update_field( $selector, $value, $post_id = false ) {
		return false;
	}
}

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	/**
	 * @param array<string, mixed> $field_group Field group configuration.
	 * @return bool
	 */
	function acf_add_local_field_group( $field_group ) {
		return true;
	}
}

// CMB2, bundled in inc/vendor/CMB2.

if ( ! defined( 'CMB2_VERSION' ) ) {
	// Keep equal to CMB2_Bootstrap_2110::VERSION in inc/vendor/CMB2/init.php.
	define( 'CMB2_VERSION', '2.11.0' );
}

if ( ! class_exists( 'CMB2' ) ) {
	/**
	 * A CMB2 metabox or options box.
	 */
	class CMB2 {
		/** @var string */
		public $cmb_id = '';

		/**
		 * @param string $property Property name.
		 * @param mixed  $fallback Fallback value.
		 * @return mixed
		 */
		public function prop( $property, $fallback = null ) {
			return null;
		}

		/**
		 * @return array<int, string>
		 */
		public function options_page_keys() {
			return array();
		}

		/**
		 * @param array<string, mixed> $field    Field configuration.
		 * @param int                  $position Field position.
		 * @return string|false Field ID, or false on failure.
		 */
		public function add_field( array $field, $position = 0 ) {
			return false;
		}

		/**
		 * @param string               $parent_field_id Parent group field ID.
		 * @param array<string, mixed> $field           Field configuration.
		 * @param int                  $position        Field position.
		 * @return string|array<int, string>|false
		 */
		public function add_group_field( $parent_field_id, array $field, $position = 0 ) {
			return false;
		}
	}
}

if ( ! class_exists( 'CMB2_Boxes' ) ) {
	/**
	 * Registry of the CMB2 boxes.
	 */
	class CMB2_Boxes {
		/**
		 * @return array<string, CMB2>
		 */
		public static function get_all() {
			return array();
		}
	}
}

if ( ! class_exists( 'CMB2_Options_Hookup' ) ) {
	/**
	 * Connects a CMB2 box to an options page. Both properties are protected and read through __get().
	 *
	 * @property-read CMB2   $cmb        The box shown on the options page.
	 * @property-read string $option_key The options page key.
	 */
	class CMB2_Options_Hookup {
		/**
		 * @param string $field Property name: 'object_type', 'option_key' or 'cmb'.
		 * @return mixed
		 */
		public function __get( $field ) {
			return null;
		}

		/** @return void */
		public function options_page_metabox() {}
	}
}

if ( ! function_exists( 'new_cmb2_box' ) ) {
	/**
	 * @param array<string, mixed> $meta_box_config Box configuration.
	 * @return CMB2
	 */
	function new_cmb2_box( array $meta_box_config ) {
		return new CMB2();
	}
}

if ( ! function_exists( 'cmb2_get_option' ) ) {
	/**
	 * @param string $option_key Option group key.
	 * @param string $field_id   Option key.
	 * @param mixed  $default    Fallback value.
	 * @return mixed
	 */
	function cmb2_get_option( $option_key, $field_id = '', $default = false ) {
		return $default;
	}
}

// TGM Plugin Activation, bundled in inc/vendor/TGM-Plugin-Activation.

if ( ! function_exists( 'tgmpa' ) ) {
	/**
	 * @param array<int, array<string, mixed>> $plugins Plugin definitions.
	 * @param array<string, mixed>              $config  TGMPA configuration.
	 * @return void
	 */
	function tgmpa( $plugins, $config = array() ) {}
}
