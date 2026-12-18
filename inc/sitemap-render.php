<?php
/**
 * Navigation support for the theme.
 *
 * @package Design_ICT_Site
 */


if ( ! function_exists( 'dis_render_sitemap_html' ) ) {
	/**
	 * Public renderer for the sitemap HTML output.
	 *
	 * @param DIS_TreeItem[]|null $tree Optional sitemap tree.
	 * @return string
	 */
	function dis_render_sitemap_html( ?array $tree = null ) {
		return DIS_NavigationManager::render_sitemap_html( $tree );
	}
}
