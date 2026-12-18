<?php
/**
 * Theme constants whose runtime definitions PHPStan cannot infer.
 *
 * functions.php defines these by calling WordPress functions, so their value is
 * unknown during static analysis. This file is read only by PHPStan
 * (scanFiles in phpstan.neon.dist) and is never loaded by WordPress.
 *
 * @package Design_ICT_Site
 */

// The theme root, as plugin_dir_path( __FILE__ ) returns it, with the trailing slash.
// It must be a real path, otherwise PHPStan cannot resolve the require_once calls built on it.
define( 'DIS_THEME_PATH', dirname( __DIR__, 2 ) . '/' );
define( 'DIS_THEME_URL', '' );
