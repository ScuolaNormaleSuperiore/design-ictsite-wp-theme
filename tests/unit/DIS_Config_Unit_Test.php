<?php
/**
 * Unit test: structure of the configuration tables of config-theme.php.
 *
 * @package Design_ICT_Site
 */

require_once DIS_TEST_THEME_DIR . '/classes/class-dis-contentsmanager.php';

/**
 * Home page sections, required plugins and pagination values.
 */
class DIS_Config_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * Every home page section has its key as id, a name and an existing template part.
	 */
	public function test_home_page_sections_are_complete() {
		$this->assertNotEmpty( DIS_HP_SECTIONS );
		foreach ( DIS_HP_SECTIONS as $key => $section ) {
			$this->assertSame( $key, $section['id'], "Section {$key}: id differs from the key" );
			$this->assertNotSame( '', $section['name'], "Section {$key}: empty name" );
			$this->assertFileExists( DIS_TEST_THEME_DIR . '/' . $section['template'] . '.php', "Section {$key}: missing template part" );
		}
	}

	/**
	 * The list of sections offered in the options keeps the order and the names of DIS_HP_SECTIONS.
	 */
	public function test_section_list_maps_keys_to_names() {
		$this->assertSame( array_combine( array_keys( DIS_HP_SECTIONS ), array_column( DIS_HP_SECTIONS, 'name' ) ), DIS_ContentsManager::get_hp_section_list() );
	}

	/**
	 * Every required plugin has a name, a valid unique slug and a boolean required flag.
	 */
	public function test_required_plugins_are_well_formed() {
		$this->assertNotEmpty( REQUIRED_PLUGINS );
		$slugs = array();
		foreach ( REQUIRED_PLUGINS as $plugin ) {
			$this->assertSame( array( 'name', 'slug', 'required' ), array_keys( $plugin ) );
			$this->assertNotSame( '', $plugin['name'] );
			$this->assertMatchesRegularExpression( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $plugin['slug'] );
			$this->assertIsBool( $plugin['required'] );
			$slugs[] = $plugin['slug'];
		}
		$this->assertSame( array_unique( $slugs ), $slugs, 'Duplicate plugin slug' );
	}

	/**
	 * The "items per page" values are positive integers as strings, in ascending order, without
	 * duplicates, and include the default of their set.
	 *
	 * @dataProvider provide_page_size_sets
	 *
	 * @param string[] $values  Allowed values.
	 * @param int      $default Default value.
	 */
	public function test_page_size_values_are_well_formed( $values, $default ) {
		foreach ( $values as $value ) {
			$this->assertMatchesRegularExpression( '/^[1-9]\d*$/', $value );
		}
		$numbers = array_map( 'intval', $values );
		$sorted  = $numbers;
		sort( $sorted );
		$this->assertSame( $sorted, $numbers, 'Values not in ascending order' );
		$this->assertSame( array_unique( $numbers ), $numbers, 'Duplicate value' );
		$this->assertContains( (string) $default, $values, 'The default is not an allowed value' );
	}

	/**
	 * The two sets of page sizes.
	 *
	 * @return array<string, mixed[]>
	 */
	public static function provide_page_size_sets() {
		return array(
			'even' => array( DIS_ITEMS_PER_PAGE_VALUES_EVEN, DIS_ITEMS_PER_PAGE_EVEN ),
			'odd'  => array( DIS_ITEMS_PER_PAGE_VALUES_ODD, DIS_ITEMS_PER_PAGE_ODD ),
		);
	}
}
