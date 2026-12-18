<?php
/**
 * Bootstrap of the unit test suite.
 *
 * The unit tests run without WordPress. WordPress functions are mocked per test with Brain Monkey
 * (see tests/unit/support/class-dis-unit-test-case.php). functions.php is not loaded, because it
 * registers hooks as soon as it is included: the theme has no autoloader, so the configuration and
 * the class files under test are required here. They have no side effects when loaded.
 *
 * @package Design_ICT_Site
 */

define( 'DIS_TEST_THEME_DIR', str_replace( '\\', '/', dirname( __DIR__ ) ) );

require_once DIS_TEST_THEME_DIR . '/vendor/autoload.php';

// Theme constants (only define() calls).
require_once DIS_TEST_THEME_DIR . '/config-theme.php';

require_once __DIR__ . '/unit/support/class-dis-unit-test-case.php';
