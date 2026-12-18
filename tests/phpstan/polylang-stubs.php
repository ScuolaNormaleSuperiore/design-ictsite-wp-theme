<?php
/**
 * Polylang API declarations used by the theme, for PHPStan only.
 *
 * Polylang is a required plugin but is not loaded during static analysis.
 * Signatures follow src/api.php of Polylang 3.9.3. Declare only the functions
 * that first-party theme code calls, and the members of the PLL_Language and
 * PLL_Frontend classes that it reads or writes. This file is read only by PHPStan
 * (scanFiles in phpstan.neon.dist) and is never loaded by WordPress.
 *
 * @package Design_ICT_Site
 */

if ( ! function_exists( 'pll_the_languages' ) ) {
	/**
	 * @param array<string, mixed> $args Switcher arguments.
	 * @return string|array<string, array<string, mixed>>|void Switcher markup, or raw elements when 'raw' is set.
	 */
	function pll_the_languages( $args = array() ) {
		return '';
	}
}

if ( ! function_exists( 'pll_current_language' ) ) {
	/**
	 * @param string $field Language field to return.
	 * @return string|int|bool|string[]|object The requested field, or false when there is no current language.
	 */
	function pll_current_language( $field = 'slug' ) {
		return '';
	}
}

if ( ! function_exists( 'pll_default_language' ) ) {
	/**
	 * @param string $field Language field to return.
	 * @return string|int|bool|string[]|object The requested field, or false when there is no default language.
	 */
	function pll_default_language( $field = 'slug' ) {
		return '';
	}
}

if ( ! function_exists( 'pll_home_url' ) ) {
	/**
	 * @param string $lang Language code; defaults to the current language.
	 * @return string
	 */
	function pll_home_url( $lang = '' ) {
		return '';
	}
}

if ( ! function_exists( 'pll_languages_list' ) ) {
	/**
	 * @param array<string, mixed> $args Query arguments; an empty 'fields' returns language objects.
	 * @return array<int, mixed>
	 */
	function pll_languages_list( $args = array() ) {
		return array();
	}
}

if ( ! function_exists( 'pll_set_post_language' ) ) {
	/**
	 * @param int           $id   Post ID.
	 * @param object|string $lang Language object or slug.
	 * @return bool
	 */
	function pll_set_post_language( $id, $lang ) {
		return true;
	}
}

if ( ! function_exists( 'pll_set_term_language' ) ) {
	/**
	 * @param int           $id   Term ID.
	 * @param object|string $lang Language object or slug.
	 * @return bool
	 */
	function pll_set_term_language( $id, $lang ) {
		return true;
	}
}

if ( ! function_exists( 'pll_save_post_translations' ) ) {
	/**
	 * @param array<string, int> $arr Post IDs keyed by language code.
	 * @return array<string, int>
	 */
	function pll_save_post_translations( $arr ) {
		return array();
	}
}

if ( ! function_exists( 'pll_save_term_translations' ) ) {
	/**
	 * @param array<string, int> $arr Term IDs keyed by language code.
	 * @return array<string, int>
	 */
	function pll_save_term_translations( $arr ) {
		return array();
	}
}

if ( ! function_exists( 'pll_get_post_language' ) ) {
	/**
	 * @param int    $post_id Post ID.
	 * @param string $field   Language field to return.
	 * @return string|int|bool|string[]|object The requested field, or false when the post has no language.
	 */
	function pll_get_post_language( $post_id, $field = 'slug' ) {
		return '';
	}
}

if ( ! function_exists( 'pll_get_post_translations' ) ) {
	/**
	 * @param int $post_id Post ID.
	 * @return array<string, int> Translation post IDs keyed by language code.
	 */
	function pll_get_post_translations( $post_id ) {
		return array();
	}
}

if ( ! function_exists( 'PLL' ) ) {
	/**
	 * Polylang instance; its class depends on the context (PLL_Frontend on the front end).
	 *
	 * @return object
	 */
	function PLL() { // phpcs:ignore WordPress.NamingConventions.ValidFunctionName -- Polylang's own name.
		return new stdClass();
	}
}

if ( ! class_exists( 'PLL_Language' ) ) {
	/**
	 * A language, as returned by pll_languages_list( array( 'fields' => '' ) ).
	 * Only the properties the theme reads.
	 */
	class PLL_Language {
		/**
		 * Language slug.
		 *
		 * @var string
		 */
		public $slug = '';

		/**
		 * WordPress locale.
		 *
		 * @var string
		 */
		public $locale = '';
	}
}

if ( ! class_exists( 'PLL_Frontend' ) ) {
	/**
	 * The Polylang instance on the front end. Only the properties the theme uses.
	 */
	class PLL_Frontend {
		/**
		 * Current language.
		 *
		 * @var PLL_Language|null
		 */
		public $curlang;
	}
}
