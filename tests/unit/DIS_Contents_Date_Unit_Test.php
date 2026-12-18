<?php
/**
 * Unit test: DIS_ContentsManager::format_long_date(), only the inputs that give no date.
 *
 * The output for a valid date is not fixed here: the open issue on format_long_date() (ext-intl and
 * forced Italian locale) will change it, and its tests are written with that fix.
 *
 * @package Design_ICT_Site
 */

require_once DIS_TEST_THEME_DIR . '/classes/class-dis-contentsmanager.php';

/**
 * Long date formatting of events.
 */
class DIS_Contents_Date_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * An empty date gives an empty string.
	 */
	public function test_empty_date_gives_an_empty_string() {
		$this->assertSame( '', DIS_ContentsManager::format_long_date( '' ) );
		$this->assertSame( '', DIS_ContentsManager::format_long_date( '', false ) );
	}

	/**
	 * A date that is not in the j/n/Y format gives an empty string.
	 *
	 * @dataProvider provide_invalid_dates
	 *
	 * @param string $date Invalid date.
	 */
	public function test_invalid_date_gives_an_empty_string( $date ) {
		$this->assertSame( '', DIS_ContentsManager::format_long_date( $date ) );
	}

	/**
	 * Dates in a format other than j/n/Y.
	 *
	 * @return array<string, string[]>
	 */
	public static function provide_invalid_dates() {
		return array(
			'text'     => array( 'domani' ),
			'iso'      => array( '2026-03-05' ),
			'no year'  => array( '5/3' ),
			'trailing' => array( '5/3/2026 10:00' ),
		);
	}
}
