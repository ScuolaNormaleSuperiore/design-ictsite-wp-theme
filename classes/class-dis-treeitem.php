<?php
/**
 * Navigation support for the theme.
 *
 * @package Design_ICT_Site
 */

/**
 * A node of the site map tree.
 */
class DIS_TreeItem {
	/**
	 * Label shown in the site map.
	 *
	 * @var string
	 */
	public string $name;

	/**
	 * Slug of the node.
	 *
	 * @var string
	 */
	public string $slug;

	/**
	 * URL of the node.
	 *
	 * @var string
	 */
	public string $link;

	/**
	 * Whether the link points outside the site.
	 *
	 * @var bool
	 */
	public bool $external;

	/**
	 * Child nodes.
	 *
	 * @var DIS_TreeItem[]
	 */
	public array $children;

	/**
	 * Build a site map node.
	 *
	 * @param string         $name     Label shown in the site map.
	 * @param string         $slug     Slug of the node.
	 * @param string         $link     URL of the node.
	 * @param bool           $external Whether the link points outside the site.
	 * @param DIS_TreeItem[] $children Child nodes.
	 */
	public function __construct( $name, $slug, $link, $external = false, $children = array() ) {
		$this->name     = $name;
		$this->slug     = $slug;
		$this->link     = $link;
		$this->external = $external;
		$this->children = $children;
	}
}
