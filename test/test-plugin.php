<?php
declare(strict_types=1);

namespace CompanyOrderMetadata\Tests;

use CompanyOrderMetadata\Plugin;

final class Test_Plugin extends TestCase
{
    public function test_singleton_instance(): void
    {
        $this->assertSame(
            Plugin::get_instance(),
            Plugin::get_instance()
        );
    }

    public function test_plugin_constants_are_defined(): void
    {
        $this->assertTrue(defined('COMPANY_ORDER_METADATA_VERSION'));
        $this->assertTrue(defined('COMPANY_ORDER_METADATA_FILE'));
        $this->assertTrue(defined('COMPANY_ORDER_METADATA_PATH'));
    }

    public function test_components_load_when_woocommerce_active(): void
    {
        do_action('plugins_loaded');

        $this->assertTrue(class_exists('CompanyOrderMetadata\OrderHandler'));
        $this->assertTrue(class_exists('CompanyOrderMetadata\AdminHandler'));
    }
}
