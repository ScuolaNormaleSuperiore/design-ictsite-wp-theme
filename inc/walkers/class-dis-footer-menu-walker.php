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
class DIS_Footer_Menu_Walker extends Walker_Nav_Menu {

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
		// if ( $item->post_name == 'privacy-policy' || stripos( $item->title, 'privacy' ) !== false ) {
		// $custom_data = 'data-element="privacy-policy-link"';
		// } else if ( $item->post_name == 'dichiarazione-di-accessibilita' || stripos( $item->title, 'accessibilità' ) !== false ) {
		// $custom_data = 'data-element="accessibility-link"';
		// }.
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

if ( ! class_exists( 'Footer_Menu_Walker', false ) ) {
	class_alias( DIS_Footer_Menu_Walker::class, 'Footer_Menu_Walker' );
}
