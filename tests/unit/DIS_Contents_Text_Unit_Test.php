<?php
/**
 * Unit test: DIS_ContentsManager::clean_and_truncate_text() and truncate_text().
 *
 * @package Design_ICT_Site
 */

require_once DIS_TEST_THEME_DIR . '/classes/class-dis-contentsmanager.php';

use Brain\Monkey\Functions;

/**
 * Cleaning and truncation of the excerpts shown in lists, in the Open Graph description and in the
 * autocomplete snippets.
 */
class DIS_Contents_Text_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * Stub wp_strip_all_tags() with the same visible effect on simple markup.
	 */
	protected function set_up() {
		parent::set_up();
		Functions\when( 'wp_strip_all_tags' )->alias(
			static function ( $text ) {
				return trim( strip_tags( $text ) );
			}
		);
	}

	/**
	 * The HTML tags are removed and a short text is returned unchanged.
	 */
	public function test_short_text_is_only_stripped_of_tags() {
		$this->assertSame( 'Testo breve', DIS_ContentsManager::clean_and_truncate_text( '<p>Testo <b>breve</b></p>', 20 ) );
	}

	/**
	 * A text longer than the limit is cut at the last space within the limit, with an ellipsis.
	 */
	public function test_long_text_is_cut_at_the_last_space() {
		$this->assertSame( 'uno due...', DIS_ContentsManager::clean_and_truncate_text( 'uno due tre quattro', 9 ) );
	}

	/**
	 * The limit counts characters, not bytes: an accented text within the limit is not cut.
	 */
	public function test_accented_text_within_the_limit_is_not_cut() {
		$text = 'Perché è così aa';
		$this->assertSame( 16, mb_strlen( $text ) );
		$this->assertSame( $text, DIS_ContentsManager::clean_and_truncate_text( $text, 17 ) );
	}

	/**
	 * An accented text over the limit is cut at the last space within the limit in characters.
	 */
	public function test_accented_text_over_the_limit_is_cut_by_characters() {
		$this->assertSame( 'è già...', DIS_ContentsManager::clean_and_truncate_text( 'è già più là', 9 ) );
	}

	/**
	 * With $split the text is cut at exactly $size characters, never inside a multibyte character.
	 */
	public function test_split_cuts_at_size_characters() {
		$result = DIS_ContentsManager::clean_and_truncate_text( 'più là', 3, true );
		$this->assertTrue( mb_check_encoding( $result, 'UTF-8' ), 'The cut produced invalid UTF-8' );
		$this->assertSame( 'più...', $result );
	}

	/**
	 * A text without spaces within the limit is cut at the limit, with an ellipsis like every other cut text.
	 */
	public function test_text_without_spaces_is_cut_at_the_limit_with_an_ellipsis() {
		$this->assertSame( 'àbcdè...', DIS_ContentsManager::truncate_text( 'àbcdèfghì', 5 ) );
	}

	/**
	 * A text exactly as long as the limit is not cut.
	 */
	public function test_text_as_long_as_the_limit_is_not_cut() {
		$this->assertSame( 'così', DIS_ContentsManager::truncate_text( 'così', 4 ) );
	}

	/**
	 * truncate_text() does not strip anything: decoded text such as `<username>` in the autocomplete
	 * snippets is kept.
	 */
	public function test_truncate_text_keeps_angle_brackets() {
		$this->assertSame( 'ssh <username>@host...', DIS_ContentsManager::truncate_text( 'ssh <username>@host -p 22', 22 ) );
	}
}
