<?php
declare(strict_types=1);

namespace CompanyOrderMetadata\Tests;

abstract class TestCase extends \WP_UnitTestCase
{
    protected function create_order(): \WC_Order
    {
        if (class_exists(\WC_Helper_Order::class)) {
            return \WC_Helper_Order::create_order();
        }

        $order = new \WC_Order();
        $order->set_status('pending');
        $order->save();

        return $order;
    }

    protected function create_order_with_reference(): \WC_Order
    {
        $order = $this->create_order();
        do_action('woocommerce_checkout_order_created', $order);

        return wc_get_order($order->get_id());
    }
}
