<?php
/**
 * Navigation support for the theme.
 *
 * @package Design_ICT_Site
 */

/**
 * A step of the breadcrumb.
 */
class DIS_BreadItem {
	/**
	 * Label of the step.
	 *
	 * @var string
	 */
	public string $label;

	/**
	 * URL of the step; empty for the current page.
	 *
	 * @var string
	 */
	public string $url;

	/**
	 * CSS class of the step.
	 *
	 * @var string
	 */
	public string $css_class;

	/**
	 * Build a breadcrumb step.
	 *
	 * @param string $label     Label of the step.
	 * @param string $url       URL of the step; empty for the current page.
	 * @param string $css_class CSS class of the step.
	 */
	public function __construct( $label, $url, $css_class ) {
		$this->label     = $label;
		$this->url       = $url;
		$this->css_class = $css_class;
	}
}
