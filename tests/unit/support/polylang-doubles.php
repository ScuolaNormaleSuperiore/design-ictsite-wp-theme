<?php
/**
 * Minimal doubles of the Polylang classes the theme touches.
 *
 * Polylang is not loaded in the unit suite. These classes declare only the public properties that
 * the code under test reads or writes, with the same names as in Polylang 3.9.3.
 *
 * @package Design_ICT_Site
 */

if ( ! class_exists( 'PLL_Language' ) ) {
	/**
	 * Double of a Polylang language.
	 */
	class PLL_Language {
		/**
		 * Language slug.
		 *
		 * @var string
		 */
		public $slug;

		/**
		 * WordPress locale.
		 *
		 * @var string
		 */
		public $locale;

		/**
		 * Builds a language.
		 *
		 * @param string $slug   Language slug.
		 * @param string $locale WordPress locale.
		 */
		public function __construct( $slug, $locale ) {
			$this->slug   = $slug;
			$this->locale = $locale;
		}
	}
}

if ( ! class_exists( 'PLL_Frontend' ) ) {
	/**
	 * Double of the Polylang front-end instance returned by PLL().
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
