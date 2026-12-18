<?php
/**
 * Unit test: DIS_MultiLangManager::switch_language().
 *
 * @package Design_ICT_Site
 */

use Brain\Monkey\Functions;

require_once DIS_TEST_THEME_DIR . '/classes/class-dis-multilangmanager.php';
require_once __DIR__ . '/support/polylang-doubles.php';

/**
 * Language switch used by the per-language XML sitemaps (sitemap-{lang}.xml).
 */
class DIS_MultiLang_Switch_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * The Polylang front-end double.
	 *
	 * @var PLL_Frontend
	 */
	private $polylang;

	/**
	 * Italian language double.
	 *
	 * @var PLL_Language
	 */
	private $italian;

	/**
	 * English language double.
	 *
	 * @var PLL_Language
	 */
	private $english;

	/**
	 * Front end in Italian, with Italian and English defined.
	 */
	protected function set_up() {
		parent::set_up();

		$this->italian           = new PLL_Language( 'it', 'it_IT' );
		$this->english           = new PLL_Language( 'en', 'en_US' );
		$this->polylang          = new PLL_Frontend();
		$this->polylang->curlang = $this->italian;
	}

	/**
	 * Clears the cache of the post type data that the switch resets.
	 */
	protected function tear_down() {
		unset( $GLOBALS['dis_ct_data'] );
		parent::tear_down();
	}

	/**
	 * Stubs PLL() and the list of the language objects.
	 *
	 * @param object $polylang The value returned by PLL().
	 */
	private function stub_polylang( $polylang ) {
		Functions\when( 'PLL' )->justReturn( $polylang );
		Functions\expect( 'pll_languages_list' )
			->zeroOrMoreTimes()
			->with( array( 'fields' => '' ) )
			->andReturn( array( $this->italian, $this->english ) );
	}

	/**
	 * The requested language becomes the current one, for Polylang and for the theme strings.
	 */
	public function test_switches_polylang_and_locale_to_the_requested_language() {
		$this->stub_polylang( $this->polylang );
		Functions\expect( 'switch_to_locale' )->once()->with( 'en_US' )->andReturn( true );

		$this->assertTrue( DIS_MultiLangManager::switch_language( 'en' ) );
		$this->assertSame( $this->english, $this->polylang->curlang );
	}

	/**
	 * The locale is switched while Polylang still has the old language.
	 *
	 * Polylang filters 'locale' with its current language, and switch_to_locale() does nothing
	 * when determine_locale() already returns the requested locale: switching Polylang first
	 * would leave the theme strings in the old language.
	 */
	public function test_switches_the_locale_before_the_polylang_language() {
		$this->stub_polylang( $this->polylang );
		$language_at_switch = null;
		Functions\expect( 'switch_to_locale' )->once()->andReturnUsing(
			function () use ( &$language_at_switch ) {
				$language_at_switch = $this->polylang->curlang;
				return true;
			}
		);

		DIS_MultiLangManager::switch_language( 'en' );

		$this->assertSame( $this->italian, $language_at_switch );
	}

	/**
	 * The post type data is rebuilt in the new language: its translated slugs are cached for the request.
	 */
	public function test_resets_the_cached_post_type_data() {
		$this->stub_polylang( $this->polylang );
		Functions\when( 'switch_to_locale' )->justReturn( true );
		$GLOBALS['dis_ct_data'] = array( 'cached' => true );

		DIS_MultiLangManager::switch_language( 'en' );

		$this->assertArrayNotHasKey( 'dis_ct_data', $GLOBALS );
	}

	/**
	 * An unknown language changes nothing.
	 */
	public function test_unknown_language_changes_nothing() {
		$this->stub_polylang( $this->polylang );
		Functions\expect( 'switch_to_locale' )->never();

		$this->assertFalse( DIS_MultiLangManager::switch_language( 'fr' ) );
		$this->assertSame( $this->italian, $this->polylang->curlang );
	}

	/**
	 * Outside the front end (admin, REST) Polylang has no current language to switch.
	 */
	public function test_outside_the_front_end_changes_nothing() {
		$this->stub_polylang( new stdClass() );
		Functions\expect( 'switch_to_locale' )->never();

		$this->assertFalse( DIS_MultiLangManager::switch_language( 'en' ) );
	}
}
