# Unit tests (PHPUnit + Brain Monkey, no WordPress)

Fast tests of pure logic and of the consistency of release files, configurations and documents.
WordPress is not loaded: the few WordPress functions a helper calls are mocked per test with
[Brain Monkey](https://giuseppe-mazzapica.gitbook.io/brain-monkey/).

## Requirements

PHP 8.3+ and `composer install`. Nothing else: no database, no WordPress, no running site.

## Running

```sh
composer run test:unit
composer run test:unit -- --filter DIS_Config_Unit_Test
```

Configuration: `phpunit.xml.dist` (suite `unit`, files `*Test.php` under `tests/unit/`), bootstrap
`tests/bootstrap-unit.php`. The configuration is strict: warnings, risky tests (without assertions) and
output during a test make the run fail.

## How it works

- `tests/bootstrap-unit.php` loads Composer's autoloader and `config-theme.php`, which only defines
  constants. It does **not** load `functions.php`, which registers hooks when it is included.
- The theme has no autoloader: each test file loads the class it tests with `require_once`
  (for example `require_once DIS_TEST_THEME_DIR . '/classes/class-dis-contentsmanager.php';`). The class
  files have no side effects when loaded.
- Every test class extends `DIS_Unit_Test_Case` (`tests/unit/support/class-dis-unit-test-case.php`),
  which starts and resets Brain Monkey around each test, stubs the translation and escaping functions so
  that they return their input, and offers `read_theme_file()` for contract tests.
- Mock a function with `Brain\Monkey\Functions\when( 'fn' )->justReturn( ... )` or `->alias( ... )`, or
  set an expectation with `Functions\expect( 'fn' )->once()->with( ... )`. A function defined with
  `when()` cannot be given an `expect()` later in the same test, so do not stub in `set_up()` a function
  that a test also expects.
- A test that changes a superglobal (`$_GET`) saves it in `set_up()` and restores it in `tear_down()`.
- `tests/unit/support/polylang-doubles.php` declares minimal `PLL_Language` and `PLL_Frontend` classes,
  with only the properties the theme reads or writes. A test that needs them loads the file with
  `require_once`.

## Adding a test

1. Create `tests/unit/DIS_<Area>_Unit_Test.php` with a class of the same name extending
   `DIS_Unit_Test_Case`; one file per area.
2. Name methods `test_<behavior>` and give each a one-line docblock describing the behavior.
3. Test pure logic without mocks; use Brain Monkey only for the simple WordPress functions a helper
   calls. If the code needs `WP_Query`, `$wpdb`, ACF, Polylang, roles or capabilities, it is not a unit
   test: check it by hand and leave it to the integration tests. The exception is the theme's own
   decisions around a plugin object (which language to pick, in which order to switch): a unit test
   may cover them with the doubles in `tests/unit/support/`, but the real effect is still checked by
   hand or by an integration test.
4. Check that the new test fails when the behavior is broken (change the code or the data on purpose,
   run the test, restore).
5. For a bug fix, write the test before the fix and show that it fails (`AGENTS/AI_BEHAVIOR.md`,
   *Test-driven workflow*).
