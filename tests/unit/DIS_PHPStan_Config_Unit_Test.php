<?php
/**
 * Contract test: PHPStan analyzes the theme code at the agreed level, without a baseline.
 *
 * @package Design_ICT_Site
 */

/**
 * Coverage of phpstan.neon.dist.
 */
class DIS_PHPStan_Config_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * Minimum PHPStan level of the project (AGENTS/CODING_STANDARDS.md).
	 */
	const MINIMUM_LEVEL = 6;

	/**
	 * Excluded paths that hold third-party, generated, tooling or documentation files, not theme code.
	 *
	 * @var string[]
	 */
	const TOOLING_EXCLUSIONS = array( 'vendor/*', 'inc/vendor/*', 'node_modules/*', 'tests/*', 'languages/*', 'SETUP/*', 'DEV/*', 'DOC/*', 'AGENTS/*' );

	/**
	 * Configuration with the comments removed.
	 *
	 * @return string
	 */
	private function config() {
		return preg_replace( '/^\s*#.*$/m', '', $this->read_theme_file( 'phpstan.neon.dist' ) );
	}

	/**
	 * The level is not lower than the agreed minimum.
	 */
	public function test_level_is_at_least_the_agreed_minimum() {
		$this->assertSame( 1, preg_match( '/^  level:\s*(\d+)\s*$/m', $this->config(), $matches ), 'level not found' );
		$this->assertGreaterThanOrEqual( self::MINIMUM_LEVEL, (int) $matches[1], 'The PHPStan level was lowered below the project minimum.' );
	}

	/**
	 * No baseline and no error suppression.
	 */
	public function test_there_is_no_baseline_or_ignore_list() {
		$config = $this->config();

		$this->assertStringNotContainsString( 'baseline', strtolower( $config ) );
		$this->assertStringNotContainsString( 'ignoreErrors', $config );
		$this->assertFileDoesNotExist( DIS_TEST_THEME_DIR . '/phpstan-baseline.neon' );
	}

	/**
	 * The whole theme is analyzed, and every exclusion other than tooling holds no PHP file.
	 */
	public function test_theme_code_is_not_excluded() {
		$config = $this->config();
		$this->assertSame( 1, preg_match( '/^  paths:\n    - \.\n/m', $config ), 'paths must be the theme root' );
		$this->assertSame( 1, preg_match( '/^    analyseAndScan:\n((?:      - .+\n)+)/m', $config, $matches ), 'excludePaths not found' );
		preg_match_all( '/^      - (.+)$/m', $matches[1], $entries );

		foreach ( array_map( 'trim', $entries[1] ) as $excluded ) {
			if ( in_array( $excluded, self::TOOLING_EXCLUSIONS, true ) ) {
				continue;
			}
			$dir = DIS_TEST_THEME_DIR . '/' . rtrim( $excluded, '/*' );
			$this->assertDirectoryExists( $dir, "Excluded path {$excluded} does not exist" );
			foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
				$this->assertNotSame( 'php', $file->getExtension(), "{$excluded} is excluded from PHPStan but contains {$file->getFilename()}" );
			}
		}
	}
}
