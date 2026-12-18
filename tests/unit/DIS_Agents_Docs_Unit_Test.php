<?php
/**
 * Contract test: the AI context documents exist and their references are valid.
 *
 * @package Design_ICT_Site
 */

/**
 * Consistency of the AGENTS documentation.
 */
class DIS_Agents_Docs_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * Local files ignored by Git that may be missing on a clone.
	 *
	 * @var string[]
	 */
	const LOCAL_ONLY_FILES = array(
		'AGENTS/ISSUES_TODO.md',
		'AGENTS/ISSUES_RESOLVED.md',
		'AGENTS/CODE_REVIEW_PROGRESS.md',
	);

	/**
	 * Versioned documents of the AI context.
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
	);

	/**
	 * The entry points and the AGENTS documents exist.
	 */
	public function test_documents_exist() {
		foreach ( self::DOCUMENTS as $file ) {
			$this->assertFileExists( DIS_TEST_THEME_DIR . '/' . $file, "{$file} is missing" );
		}
	}

	/**
	 * Every repository file cited between backticks in the AI context exists, except local-only files.
	 *
	 * Paths are written relative to the theme root; `../` prefixes used inside AGENTS/ are resolved to
	 * the root. Paths with placeholders (`<name>`, `*`) are skipped.
	 */
	public function test_cited_repository_files_exist() {
		$folders = 'AGENTS|tests|classes|inc|template-parts|page-templates|admin|SETUP|\.githooks|\.github';
		$root    = 'AGENTS|CLAUDE|README|CHANGELOG|CONTRIBUTING|SECURITY';
		foreach ( self::DOCUMENTS as $document ) {
			preg_match_all( "/`((?:\.\.\/)?(?:{$folders})\/[A-Za-z0-9_\/.<>*-]+\.(?:md|php|sh|js|yml|neon|json))`|`((?:\.\.\/)?(?:{$root})\.md)`/", $this->read_theme_file( $document ), $matches );
			$cited = array_filter( array_merge( $matches[1], $matches[2] ) );
			foreach ( array_unique( $cited ) as $file ) {
				$file = preg_replace( '/^\.\.\//', '', $file );
				if ( in_array( $file, self::LOCAL_ONLY_FILES, true ) || strpbrk( $file, '<*' ) ) {
					continue;
				}
				$this->assertFileExists( DIS_TEST_THEME_DIR . '/' . $file, "{$file} is cited in {$document} but does not exist" );
			}
		}
	}

	/**
	 * Every other AGENTS/*.md document is listed in the File Map of AI_BOOTSTRAP.md.
	 */
	public function test_every_agents_document_is_in_the_file_map() {
		$bootstrap = $this->read_theme_file( 'AGENTS/AI_BOOTSTRAP.md' );
		foreach ( glob( DIS_TEST_THEME_DIR . '/AGENTS/*.md' ) as $path ) {
			$name = basename( $path );
			if ( 'AI_BOOTSTRAP.md' === $name ) {
				continue;
			}
			$this->assertStringContainsString( "`{$name}`", $bootstrap, "AGENTS/{$name} is not in the File Map of AI_BOOTSTRAP.md" );
		}
	}
}
