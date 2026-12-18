<?php
/**
 * Contract test: local, private and generated files are ignored by Git.
 *
 * @package Design_ICT_Site
 */

/**
 * Required entries of .gitignore.
 */
class DIS_Git_Ignore_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * Patterns that must appear as lines of .gitignore, with the reason.
	 *
	 * @var array<string, string>
	 */
	const REQUIRED_PATTERNS = array(
		'DEV'                                            => 'private working material (symlink)',
		'AGENTS/ISSUES_TODO.md'                          => 'private backlog',
		'AGENTS/ISSUES_RESOLVED.md'                      => 'private archive',
		'AGENTS/CODE_REVIEW_PROGRESS.md'                 => 'local review state',
		'/vendor/'                                       => 'Composer dependencies',
		'node_modules'                                   => 'npm dependencies',
		'/phpstan.neon'                                  => 'local PHPStan override',
		'/.phpunit.cache/'                               => 'PHPUnit cache',
		'tests/e2e/status-report/reports/*'              => 'scanner reports',
		'tests/e2e/html-report/reports/*'                => 'scanner reports',
		'tests/e2e/pa11y-report/reports/*'               => 'scanner reports',
		'tests/e2e/issues-report/reports/*'              => 'issue snapshots',
		'tests/e2e/pa11y-report/pa11yci.urls.local.json' => 'local site addresses',
	);

	/**
	 * Lines of .gitignore.
	 *
	 * @return string[]
	 */
	private function lines() {
		return array_map( 'trim', explode( "\n", $this->read_theme_file( '.gitignore' ) ) );
	}

	/**
	 * Every required pattern is present in .gitignore.
	 */
	public function test_required_patterns_are_ignored() {
		$lines = $this->lines();
		foreach ( self::REQUIRED_PATTERNS as $pattern => $reason ) {
			$this->assertContains( $pattern, $lines, ".gitignore must contain {$pattern} ({$reason})" );
		}
	}

	/**
	 * composer.lock is versioned, so every clone and the CI use the same tool versions.
	 */
	public function test_composer_lock_is_versioned() {
		$lines = $this->lines();
		$this->assertNotContains( 'composer.lock', $lines );
		$this->assertNotContains( '/composer.lock', $lines );
	}
}
