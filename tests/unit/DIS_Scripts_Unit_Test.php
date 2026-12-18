<?php
/**
 * Contract test: the Composer and npm scripts cited in the documentation exist.
 *
 * @package Design_ICT_Site
 */

/**
 * Consistency between the documents and composer.json / package.json.
 */
class DIS_Scripts_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * Documents checked. The READMEs of the scanners in tests/e2e/ are left out until their known
	 * mismatch is fixed by the scanner plan (issue "README dello scanner di stato").
	 *
	 * @var string[]
	 */
	const DOCUMENTS = array(
		'AGENTS.md',
		'CLAUDE.md',
		'AGENTS/AI_BOOTSTRAP.md',
		'AGENTS/PROJECT.md',
		'AGENTS/ARCHITECTURE.md',
		'AGENTS/AI_BEHAVIOR.md',
		'AGENTS/CODING_STANDARDS.md',
		'AGENTS/GIT_WORKFLOW.md',
		'AGENTS/CODE_REVIEW.md',
		'README.md',
		'CONTRIBUTING.md',
		'SECURITY.md',
		'tests/phpstan/README.md',
		'tests/README.md',
		'tests/unit/README.md',
	);

	/**
	 * Script names of a JSON manifest.
	 *
	 * @param string $file composer.json or package.json.
	 * @return string[]
	 */
	private function scripts_of( $file ) {
		$manifest = json_decode( $this->read_theme_file( $file ), true );
		$this->assertIsArray( $manifest, "{$file} is not valid JSON" );
		return array_map( 'strval', array_keys( $manifest['scripts'] ) );
	}

	/**
	 * Every `composer run <script>` cited in the documents is defined in composer.json.
	 */
	public function test_cited_composer_scripts_exist() {
		$this->assert_cited_scripts_exist( 'composer run', $this->scripts_of( 'composer.json' ), 'composer.json' );
	}

	/**
	 * Every `npm run <script>` cited in the documents is defined in package.json.
	 */
	public function test_cited_npm_scripts_exist() {
		$this->assert_cited_scripts_exist( 'npm run', $this->scripts_of( 'package.json' ), 'package.json' );
	}

	/**
	 * The scripts of package.json that call Composer use scripts defined in composer.json.
	 */
	public function test_npm_scripts_call_existing_composer_scripts() {
		$composer = $this->scripts_of( 'composer.json' );
		$package  = json_decode( $this->read_theme_file( 'package.json' ), true );
		foreach ( $package['scripts'] as $name => $command ) {
			preg_match_all( '/composer run ([a-z][a-z0-9:_-]*)/', $command, $matches );
			foreach ( $matches[1] as $script ) {
				$this->assertContains( $script, $composer, "npm script {$name} calls composer run {$script}, which is not defined" );
			}
		}
	}

	/**
	 * Check one kind of command in every document.
	 *
	 * @param string   $prefix   Command prefix.
	 * @param string[] $scripts  Defined scripts.
	 * @param string   $manifest Manifest name, for the message.
	 */
	private function assert_cited_scripts_exist( $prefix, $scripts, $manifest ) {
		foreach ( self::DOCUMENTS as $document ) {
			preg_match_all( '/' . preg_quote( $prefix, '/' ) . ' ([a-z][a-z0-9:_-]*)/', $this->read_theme_file( $document ), $matches );
			foreach ( array_unique( $matches[1] ) as $script ) {
				$this->assertContains( $script, $scripts, "{$prefix} {$script} is cited in {$document} but is not defined in {$manifest}" );
			}
		}
	}
}
