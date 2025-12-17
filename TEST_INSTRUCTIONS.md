# Running Tests

This project includes a full PHPUnit-based test suite integrated with the WordPress testing framework and WooCommerce.


## Prerequisites

Before running the tests, ensure the following requirements are met:

- PHP **7.4 or higher** (strict typing enforced)
- WooCommerce installed and loadable
- PHPUnit **9.x or higher** recommended
- WordPress test suite installed

## Install WordPress test suite:
```bash
bash bin/install-wp-tests.sh wordpress_test root '' localhost latest
```

## Set environment variable:
```bash
export WP_TESTS_DIR=/tmp/wordpress-tests-lib
```

## Run All Tests

```bash
vendor/bin/phpunit
```

or if PHPUnit is installed globally:

```bash
phpunit
```

## Run Specific Test File

```bash
vendor/bin/phpunit tests/test-plugin.php
vendor/bin/phpunit tests/test-order-handler.php
vendor/bin/phpunit tests/test-admin-handler.php
```

## Run with Verbose Output

```bash
vendor/bin/phpunit --verbose
```

## Run with Coverage (requires Xdebug)

```bash
vendor/bin/phpunit --coverage-html coverage/
```

##⚠️ Note on strict typing

The refactored version enforces `declare(strict_types=1)` across core classes and tests. Custom tests or extensions must respect strict typing rules.


### Test Isolation

All tests are fully isolated and order-independent.
Hooks, globals, and shared state are reset between tests to prevent cross-test contamination.


##⚠️ Code Coverage

When running coverage with Xdebug, test execution may be significantly slower due to WordPress and WooCommerce bootstrap overhead.


## Common Issues

**Tests fail early during bootstrap**

The refactored bootstrap performs strict environment validation.
Ensure the following before running tests:

- `WP_TESTS_DIR` is defined and points to the WordPress test library
- WooCommerce is available and loadable
- The plugin is located in a valid WordPress plugin directory


**"WooCommerce plugin not found or not active"**

The test suite requires WooCommerce to be installed and loadable.
Tests will fail during bootstrap if WooCommerce is missing.

- Clone WooCommerce into `wp-content/plugins/woocommerce`
- Ensure the path matches what is defined in `tests/bootstrap.php`


**"Class not found"**
- Make sure plugin files are in correct location
- Check namespace usage matches test expectations