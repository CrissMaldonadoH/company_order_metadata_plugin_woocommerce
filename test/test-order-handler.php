<?php
declare(strict_types=1);

namespace CompanyOrderMetadata\Tests;

use CompanyOrderMetadata\OrderHandler;

final class Test_OrderHandler extends TestCase
{
    private OrderHandler $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = new OrderHandler();
    }

    public function test_reference_code_is_generated(): void
    {
        $order = $this->create_order();

        do_action('woocommerce_checkout_order_created', $order);

        $order = wc_get_order($order->get_id());
        $this->assertNotEmpty(
            $order->get_meta(OrderHandler::META_KEY, true)
        );
    }

    public function test_reference_code_format(): void
    {
        $order = $this->create_order();
        $year  = gmdate('Y');

        do_action('woocommerce_checkout_order_created', $order);

        $code = $order->get_meta(OrderHandler::META_KEY, true);

        $this->assertMatchesRegularExpression(
            sprintf('/^CMP-%d-%s$/', $order->get_id(), $year),
            $code
        );
    }

    public function test_reference_code_is_idempotent(): void
    {
        $order = $this->create_order();

        do_action('woocommerce_checkout_order_created', $order);
        $first = $order->get_meta(OrderHandler::META_KEY, true);

        do_action('woocommerce_checkout_order_created', $order);
        $second = $order->get_meta(OrderHandler::META_KEY, true);

        $this->assertSame($first, $second);
    }

    public function test_get_reference_code_accepts_order_id(): void
    {
        $order = $this->create_order();

        do_action('woocommerce_checkout_order_created', $order);

        $code = $this->handler->get_reference_code($order->get_id());

        $this->assertIsString($code);
        $this->assertStringStartsWith('CMP-', $code);
    }

    public function test_invalid_order_returns_empty_string(): void
    {
        $this->assertSame('', $this->handler->get_reference_code(999999));
    }

    public function test_filter_can_modify_reference_code(): void
    {
        add_filter(
            'company_order_reference_code',
            fn (string $code): string => 'MOD-' . $code
        );

        $order = $this->create_order();
        do_action('woocommerce_checkout_order_created', $order);

        $this->assertStringStartsWith(
            'MOD-CMP-',
            $order->get_meta(OrderHandler::META_KEY, true)
        );

        remove_all_filters('company_order_reference_code');
    }
}
