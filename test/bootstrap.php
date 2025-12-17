<?php
declare(strict_types=1);

use RuntimeException;

defined('ABSPATH') || define('ABSPATH', true);

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

$tests_dir = getenv('WP_TESTS_DIR')
    ?: rtrim(sys_get_temp_dir(), '/\\') . '/wordpress-tests-lib';

if (!is_dir($tests_dir)) {
    throw new RuntimeException(
        'WP_TESTS_DIR not found. Set the WP_TESTS_DIR environment variable.'
    );
}

require_once $tests_dir . '/includes/functions.php';

tests_add_filter('muplugins_loaded', static function (): void {
    load_woocommerce();
    load_plugin_under_test();
});

require_once $tests_dir . '/includes/bootstrap.php';

load_woocommerce_test_helpers();

function load_woocommerce(): void
{
    $candidates = [
        WP_PLUGIN_DIR . '/woocommerce/woocommerce.php',
        dirname(__DIR__, 3) . '/woocommerce/woocommerce.php',
    ];

    foreach ($candidates as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }

    throw new RuntimeException(
        'WooCommerce plugin not found. Required for integration tests.'
    );
}

function load_plugin_under_test(): void
{
    $plugin_file = dirname(__DIR__) . '/company-order-metadata.php';

    if (!file_exists($plugin_file)) {
        throw new RuntimeException('Plugin file not found: company-order-metadata.php');
    }

    require_once $plugin_file;
}

function load_woocommerce_test_helpers(): void
{
    $base_paths = [
        WP_PLUGIN_DIR . '/woocommerce',
        dirname(__DIR__, 3) . '/woocommerce',
    ];

    foreach ($base_paths as $base) {
        $framework = $base . '/tests/legacy/framework/class-wc-unit-test-case.php';
        $order     = $base . '/tests/legacy/framework/helpers/class-wc-helper-order.php';
        $product   = $base . '/tests/legacy/framework/helpers/class-wc-helper-product.php';

        if (file_exists($framework)) {
            require_once $framework;
        }

        if (file_exists($order)) {
            require_once $order;
        }

        if (file_exists($product)) {
            require_once $product;
        }
    }
}
