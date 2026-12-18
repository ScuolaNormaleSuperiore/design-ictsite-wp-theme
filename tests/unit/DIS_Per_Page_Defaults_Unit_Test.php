<?php
/**
 * Contract test: the default page size of every archive template is one of the values it allows.
 *
 * @package Design_ICT_Site
 */

/**
 * Pagination defaults of the page templates.
 */
class DIS_Per_Page_Defaults_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * In every template that validates posts_per_page, the default comes from the same family
	 * (EVEN or ODD) as the allowlist, and the allowlist contains it: otherwise the "items per page"
	 * selector would not show the value the page is using.
	 */
	public function test_default_is_in_the_allowed_values() {
		$templates = glob( DIS_TEST_THEME_DIR . '/page-templates/*.php' );
		$checked   = 0;
		foreach ( $templates as $path ) {
			$name = 'page-templates/' . basename( $path );
			$code = $this->read_theme_file( $name );
			if ( ! str_contains( $code, 'get_validated_per_page(' ) ) {
				continue;
			}
			$this->assertSame( 1, preg_match( '/\$dis_posts_per_page\s*=\s*strval\(\s*DIS_ITEMS_PER_PAGE_(EVEN|ODD)\s*\)/', $code, $default ), "{$name}: default not found" );
			$this->assertSame( 1, preg_match( '/\$dis_per_page_values\s*=\s*DIS_ITEMS_PER_PAGE_VALUES_(EVEN|ODD)\s*;/', $code, $allowed ), "{$name}: allowlist not found" );
			$this->assertSame( $default[1], $allowed[1], "{$name}: default and allowlist belong to different families" );
			$this->assertContains( strval( constant( 'DIS_ITEMS_PER_PAGE_' . $default[1] ) ), constant( 'DIS_ITEMS_PER_PAGE_VALUES_' . $allowed[1] ), "{$name}: default not in the allowlist" );
			++$checked;
		}
		$this->assertGreaterThan( 0, $checked, 'No template validates posts_per_page' );
	}
}
