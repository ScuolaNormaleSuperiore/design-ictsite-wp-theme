<?php
/**
 * Nav Menu API: Header_Walker_Nav_Menu class
 *
 * @package WordPress
 * @subpackage Nav_Menus
 * @since 4.6.0
 */

/**
 * Custom class used to implement an HTML list of nav menu items.
 *
 * @since 3.0.0
 *
 * @see Walker
 */
class DIS_Useful_Links_Walker extends Walker_Nav_Menu {
	/**
	 * Outputs one menu item.
	 *
	 * @param string                                     $output Used to append additional content (passed by reference).
	 * @param WP_Post&object{url: string, title: string} $item   Menu item, with the properties added by wp_setup_nav_menu_item().
	 * @param int                                        $depth  Depth of the menu item.
	 * @param stdClass|null                              $args   Arguments of wp_nav_menu().
	 * @param int                                        $id     ID of the current menu item.
	 * @return void
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$output     .= '<li>';
		$custom_data = '';
		if ( $item->url ) {
			$output .= '<a class="text-underline-hover" href="' . esc_url( $item->url ) . '" ' . $custom_data . '>';
		} else {
			$output .= '<a class="text-underline-hover" href="#" ' . $custom_data . '>';
		}
		$output .= esc_html( $item->title );
		$output .= '</a>';
		$output .= '</li>';
	}
}

if ( ! class_exists( 'Useful_Links_Walker', false ) ) {
	class_alias( DIS_Useful_Links_Walker::class, 'Useful_Links_Walker' );
}
