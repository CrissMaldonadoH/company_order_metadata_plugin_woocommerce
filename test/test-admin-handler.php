<?php
declare(strict_types=1);

namespace CompanyOrderMetadata\Tests;

use CompanyOrderMetadata\AdminHandler;
use CompanyOrderMetadata\OrderHandler;

final class Test_AdminHandler extends TestCase
{
    private AdminHandler $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = new AdminHandler();
        wp_set_current_user(1);
    }

    public function test_column_is_added(): void
    {
        $columns = [
            'order_number' => 'Order',
            'order_actions' => 'Actions',
        ];

        $result = $this->admin->add_column($columns);

        $this->assertArrayHasKey('company_reference', $result);
    }

    public function test_column_renders_reference_code(): void
    {
        $order = $this->create_order_with_reference();

        ob_start();
        $this->admin->render_column('company_reference', $order->get_id());
        $output = ob_get_clean();

        $this->assertStringContainsString(
            $order->get_meta(OrderHandler::META_KEY, true),
            $output
        );
    }

    public function test_column_renders_dash_when_empty(): void
    {
        $order = $this->create_order();

        ob_start();
        $this->admin->render_column('company_reference', $order->get_id());
        $output = ob_get_clean();

        $this->assertStringContainsString('—', $output);
    }

    public function test_order_detail_section_is_rendered(): void
    {
        $order = $this->create_order_with_reference();

        ob_start();
        $this->admin->render_order_meta($order);
        $output = ob_get_clean();

        $this->assertStringContainsString(
            $order->get_meta(OrderHandler::META_KEY, true),
            $output
        );
    }

    public function test_output_is_escaped(): void
    {
        $order = $this->create_order();
        $order->update_meta_data(OrderHandler::META_KEY, '<script>alert(1)</script>');
        $order->save();

        ob_start();
        $this->admin->render_column('company_reference', $order->get_id());
        $output = ob_get_clean();

        $this->assertStringNotContainsString('<script>', $output);
        $this->assertStringContainsString('&lt;script&gt;', $output);
    }
}
