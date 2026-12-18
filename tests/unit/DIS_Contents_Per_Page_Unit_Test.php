<?php
/**
 * Unit test: DIS_ContentsManager::get_validated_per_page().
 *
 * @package Design_ICT_Site
 */

require_once DIS_TEST_THEME_DIR . '/classes/class-dis-contentsmanager.php';

use Brain\Monkey\Functions;

/**
 * Validation of the public posts_per_page parameter against an allowlist.
 */
class DIS_Contents_Per_Page_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * Query string before the test.
	 *
	 * @var array<string, mixed>
	 */
	private $saved_get;

	/**
	 * Save the query string.
	 */
	protected function set_up() {
		parent::set_up();
		$this->saved_get = $_GET;
	}

	/**
	 * Stub the sanitization functions with their visible effect on these values.
	 *
	 * Not done in set_up(): a function stubbed with when() cannot be given an expect() in the same test.
	 */
	private function stub_sanitizers() {
		Functions\when( 'wp_unslash' )->returnArg();
		Functions\when( 'sanitize_text_field' )->alias( 'trim' );
	}

	/**
	 * Restore the query string.
	 */
	protected function tear_down() {
		$_GET = $this->saved_get;
		parent::tear_down();
	}

	/**
	 * Without the parameter the default is returned, as a string.
	 */
	public function test_missing_parameter_gives_the_default() {
		unset( $_GET['posts_per_page'] );
		$this->stub_sanitizers();
		$this->assertSame( '10', DIS_ContentsManager::get_validated_per_page( DIS_ITEMS_PER_PAGE_VALUES_EVEN, 10 ) );
	}

	/**
	 * An allowed value is returned.
	 */
	public function test_allowed_value_is_accepted() {
		$_GET['posts_per_page'] = '20';
		$this->stub_sanitizers();
		$this->assertSame( '20', DIS_ContentsManager::get_validated_per_page( DIS_ITEMS_PER_PAGE_VALUES_EVEN, '10' ) );
	}

	/**
	 * A value outside the allowlist, such as an oversized page, gives the default.
	 *
	 * @dataProvider provide_rejected_values
	 *
	 * @param mixed $value Requested value.
	 */
	public function test_value_outside_the_allowlist_gives_the_default( $value ) {
		$_GET['posts_per_page'] = $value;
		$this->stub_sanitizers();
		$this->assertSame( '9', DIS_ContentsManager::get_validated_per_page( DIS_ITEMS_PER_PAGE_VALUES_ODD, '9' ) );
	}

	/**
	 * Requested values that must be rejected.
	 *
	 * @return array<string, mixed[]>
	 */
	public static function provide_rejected_values() {
		return array(
			'oversized'          => array( '999999' ),
			'all posts'          => array( '-1' ),
			'from the other set' => array( '10' ),
			'not a number'       => array( 'abc' ),
			'leading zero'       => array( '09' ),
			'empty'              => array( '' ),
		);
	}

	/**
	 * The request value is unslashed and sanitized before the comparison.
	 */
	public function test_request_value_is_sanitized() {
		$_GET['posts_per_page'] = ' 12 ';
		Functions\expect( 'wp_unslash' )->once()->with( ' 12 ' )->andReturnFirstArg();
		Functions\expect( 'sanitize_text_field' )->once()->with( ' 12 ' )->andReturnUsing( 'trim' );
		$this->assertSame( '12', DIS_ContentsManager::get_validated_per_page( DIS_ITEMS_PER_PAGE_VALUES_ODD, '9' ) );
	}
}
