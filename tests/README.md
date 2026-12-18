# Checks and tests

The theme has one automated test level today, the PHPUnit unit suite, plus site-wide scanners that check
a running site. Integration and end-to-end tests of WordPress behavior are planned with Docker; until
then, behavior that needs WordPress (queries, ACF, Polylang, permissions, AJAX, rendered templates) is
checked by hand on a local site.

| Kind | Folder | Command | Needs | Details |
|---|---|---|---|---|
| Unit and contract tests | `tests/unit/` | `composer run test:unit` | `composer install` only | [unit/README.md](unit/README.md) |
| Static analysis declarations | `tests/phpstan/` | `composer run lint:phpstan` | `composer install` | [phpstan/README.md](phpstan/README.md) |
| Site scanners | `tests/e2e/` | `npm run status:scan`, `npm run html:scan`, `npm run pa11y:scan` | A reachable site, `npm install`, Chromium | `tests/e2e/*/README.md` |

When to write a test and at which level, and the test-first rule for bug fixes, are in
`AGENTS/AI_BEHAVIOR.md` (*Test-driven workflow*).

## Commands

Run from the theme root (PowerShell or Git Bash):

```sh
composer run lint:php       # WordPress Coding Standards (phpcs.xml.dist)
composer run lint:phpstan   # PHPStan at the level of phpstan.neon.dist, no baseline
composer run test:unit      # unit suite
```

Arguments after `--` reach PHPUnit:

```sh
composer run test:unit -- --filter DIS_Release_Version_Unit_Test   # one class
composer run test:unit -- --filter test_allowed_value_is_accepted  # one test
```

If a filter matches nothing, PHPUnit prints `No tests executed!` and exits with `0`: always check the
number of tests run.

## Contract tests

Some unit tests check the consistency of files rather than code. When one fails, a file was updated and
another forgotten: fix the data, not the test.

| Test | What it checks |
|---|---|
| `DIS_Release_Version_Unit_Test` | Version in `VERSION.txt`, `style.css`, `package.json`, `publiccode.yml` and the first released entry of `CHANGELOG.md`; `releaseDate` equal to that entry's date; minimum WordPress and PHP versions in `style.css`, `README.md`, `publiccode.yml`, `phpcs.xml.dist`, `composer.json` and `phpstan.neon.dist` |
| `DIS_PHPStan_Config_Unit_Test` | Level at least 6, no baseline or `ignoreErrors`, the whole theme analyzed: an excluded folder other than tooling and third-party code must hold no PHP file |
| `DIS_Agents_Docs_Unit_Test` | AGENTS documents exist, the files they cite exist, every AGENTS document is in the File Map of `AI_BOOTSTRAP.md` |
| `DIS_Scripts_Unit_Test` | Every `composer run` and `npm run` command cited in the AGENTS documents, `README.md`, `CONTRIBUTING.md`, `SECURITY.md` and `tests/phpstan/README.md` exists; npm scripts call existing Composer scripts. The scanner READMEs are not checked yet (known mismatch, tracked as an issue) |
| `DIS_Git_Ignore_Unit_Test` | Private, local and generated files are ignored; `composer.lock` is versioned |
| `DIS_Per_Page_Defaults_Unit_Test` | In every archive template, the default page size is one of the values it allows |

## Folder map

| Path | Content |
|---|---|
| `bootstrap-unit.php` | Bootstrap of the unit suite: Composer autoloader, constants of `config-theme.php`, base test class |
| `unit/` | Unit tests; `unit/support/` holds `DIS_Unit_Test_Case` |
| `phpstan/` | Declarations of plugins, bundled libraries and runtime constants for PHPStan |
| `e2e/` | Site scanners: `status-report/`, `html-report/`, `pa11y-report/`, and `issues-report/` for issue snapshots |

`tests/` and `phpunit.xml.dist` are excluded from the release archive (`export-ignore` in
`.gitattributes`) and from PHPCS and PHPStan.
