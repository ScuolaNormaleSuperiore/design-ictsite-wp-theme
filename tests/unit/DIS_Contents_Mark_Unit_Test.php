<?php
/**
 * Unit test: DIS_ContentsManager::add_mark_to_text().
 *
 * @package Design_ICT_Site
 */

require_once DIS_TEST_THEME_DIR . '/classes/class-dis-contentsmanager.php';

/**
 * Highlighting of the search string in the results of the site, FAQ and documentation searches.
 */
class DIS_Contents_Mark_Unit_Test extends DIS_Unit_Test_Case {

	/**
	 * Without a search string the text is returned unchanged.
	 */
	public function test_empty_search_leaves_the_text_unchanged() {
		$this->assertSame( 'Rete wifi', DIS_ContentsManager::add_mark_to_text( 'Rete wifi', '' ) );
	}

	/**
	 * Every occurrence is marked, ignoring case and keeping the original case.
	 */
	public function test_every_occurrence_is_marked_keeping_its_case() {
		$this->assertSame( '<mark>WiFi</mark> e <mark>wifi</mark>', DIS_ContentsManager::add_mark_to_text( 'WiFi e wifi', 'wifi' ) );
	}

	/**
	 * Regular expression characters in the search string are matched literally.
	 */
	public function test_special_characters_are_matched_literally() {
		$this->assertSame( 'Corso di <mark>C++</mark> (base)', DIS_ContentsManager::add_mark_to_text( 'Corso di C++ (base)', 'C++' ) );
		$this->assertSame( 'a.b <mark>a/b</mark>', DIS_ContentsManager::add_mark_to_text( 'a.b a/b', 'a/b' ) );
	}

	/**
	 * Accented search strings are marked in a text with the same case.
	 */
	public function test_accented_search_is_marked() {
		$this->assertSame( 'Perché <mark>così</mark>', DIS_ContentsManager::add_mark_to_text( 'Perché così', 'così' ) );
	}
}
