<?php
declare(strict_types=1);

namespace CompanyOrderMetadata;

defined('ABSPATH') || exit;

final class OrderHandler{
    public const META_KEY = '_company_reference_code';

    public function __construct()
    {
        add_action('woocommerce_checkout_order_created', [$this, 'handle_order'], 10);
        add_action('woocommerce_new_order', [$this, 'handle_order'], 10);
    }

    public function handle_order($order): void
    {
        $order = $this->resolve_order($order);

        if (!$order || $this->has_reference_code($order)) {
            return;
        }

        $code = apply_filters(
            'company_order_reference_code',
            $this->generate_reference_code($order),
            $order
        );

        $order->update_meta_data(self::META_KEY, sanitize_text_field((string) $code));
        $order->save();
    }

    public function get_reference_code($order): string
    {
        $order = $this->resolve_order($order);

        return $order
            ? (string) $order->get_meta(self::META_KEY, true)
            : '';
    }

    private function has_reference_code(\WC_Order $order): bool
    {
        return (bool) $order->get_meta(self::META_KEY, true);
    }

    private function generate_reference_code(\WC_Order $order): string
    {
        $year = $order->get_date_created()
            ? $order->get_date_created()->format('Y')
            : gmdate('Y');

        return sprintf('CMP-%d-%s', $order->get_id(), $year);
    }

    private function resolve_order($order): ?\WC_Order
    {
        if (is_numeric($order)) {
            $order = wc_get_order((int) $order);
        }

        return $order instanceof \WC_Order ? $order : null;
    }
}
