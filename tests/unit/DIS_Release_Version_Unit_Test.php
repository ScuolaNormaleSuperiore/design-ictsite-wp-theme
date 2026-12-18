<?php
/**
 * Contract test: version and minimum requirements are the same in every file that declares them.
 *
 * @package Design_ICT_Site
 */

/**
 * Consistency of the release metadata.
 */
class DIS_Release_Version_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * First capture group of a pattern in a theme file.
	 *
	 * @param string $file    Path relative to the theme root.
	 * @param string $pattern Regular expression with one capture group.
	 * @return string
	 */
	private function capture( $file, $pattern ) {
		$this->assertSame( 1, preg_match( $pattern, $this->read_theme_file( $file ), $matches ), "Pattern {$pattern} not found in {$file}" );
		return trim( $matches[1] );
	}

	/**
	 * Version and date of the first released entry of CHANGELOG.md, skipping [Unreleased].
	 *
	 * @return string[] Version and date (Y-m-d).
	 */
	private function changelog_release() {
		$this->assertSame( 1, preg_match( '/^## \[(\d+\.\d+\.\d+)\] - (\d{4}-\d{2}-\d{2})$/m', $this->read_theme_file( 'CHANGELOG.md' ), $matches ), 'No released entry in CHANGELOG.md' );
		return array( $matches[1], $matches[2] );
	}

	/**
	 * Minimum version of a dependency in the dependsOn list of publiccode.yml.
	 *
	 * @param string $name Dependency name.
	 * @return string
	 */
	private function publiccode_min( $name ) {
		return $this->capture( 'publiccode.yml', '/- name: ' . preg_quote( $name, '/' ) . '\n(?:\s+\w+: .*\n)*?\s+versionMin: \'?([\d.]+)\'?/' );
	}

	/**
	 * The theme version is the same in VERSION.txt, style.css, package.json, publiccode.yml and CHANGELOG.md.
	 */
	public function test_version_is_the_same_everywhere() {
		$version = trim( $this->read_theme_file( 'VERSION.txt' ) );
		$package = json_decode( $this->read_theme_file( 'package.json' ), true );

		$this->assertMatchesRegularExpression( '/^\d+\.\d+\.\d+$/', $version );
		$this->assertSame( $version, $this->capture( 'style.css', '/^Version:\s*(.+)$/m' ), 'style.css' );
		$this->assertSame( $version, $package['version'], 'package.json' );
		$this->assertSame( $version, $this->capture( 'publiccode.yml', '/^softwareVersion:\s*(.+)$/m' ), 'publiccode.yml' );
		$this->assertSame( $version, $this->changelog_release()[0], 'first released entry of CHANGELOG.md' );
	}

	/**
	 * The releaseDate of publiccode.yml is the date of the first released entry of CHANGELOG.md (decision D1).
	 */
	public function test_release_date_matches_the_changelog() {
		$this->assertSame( $this->changelog_release()[1], $this->capture( 'publiccode.yml', '/^releaseDate:\s*\'?([\d-]+)\'?\s*$/m' ) );
	}

	/**
	 * The minimum WordPress version is the same in style.css, README.md, publiccode.yml and phpcs.xml.dist.
	 */
	public function test_minimum_wordpress_version_is_the_same_everywhere() {
		$version = $this->capture( 'style.css', '/^Requires at least:\s*(.+)$/m' );

		$this->assertSame( $version, $this->capture( 'README.md', '/WordPress >= (\d+(?:\.\d+)*)/' ), 'README.md' );
		$this->assertSame( $version, $this->publiccode_min( 'WordPress' ), 'publiccode.yml' );
		$this->assertSame( $version, $this->capture( 'phpcs.xml.dist', '/name="minimum_supported_wp_version" value="([\d.]+)"/' ), 'phpcs.xml.dist' );
	}

	/**
	 * The minimum PHP version is the same in style.css, README.md, publiccode.yml, composer.json and phpstan.neon.dist.
	 */
	public function test_minimum_php_version_is_the_same_everywhere() {
		$version  = $this->capture( 'style.css', '/^Requires PHP:\s*(.+)$/m' );
		$composer = json_decode( $this->read_theme_file( 'composer.json' ), true );
		list( $major, $minor ) = array_map( 'intval', explode( '.', $version ) );

		$this->assertSame( $version, $this->capture( 'README.md', '/PHP >= (\d+(?:\.\d+)*)/' ), 'README.md' );
		$this->assertSame( $version, $this->publiccode_min( 'PHP' ), 'publiccode.yml' );
		$this->assertSame( "{$version}.0", $composer['config']['platform']['php'], 'platform of composer.json' );
		$this->assertSame( (string) ( $major * 10000 + $minor * 100 ), $this->capture( 'phpstan.neon.dist', '/^\s*phpVersion:\s*(\d+)\s*$/m' ), 'phpVersion of phpstan.neon.dist' );
	}
}
