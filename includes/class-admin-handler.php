<?php
declare(strict_types=1);

namespace CompanyOrderMetadata;

defined('ABSPATH') || exit;

final class AdminHandler
{
    public function __construct()
    {
        add_filter('manage_edit-shop_order_columns', [$this, 'add_column'], 20);
        add_filter('manage_woocommerce_page_wc-orders_columns', [$this, 'add_column'], 20);

        add_action('manage_shop_order_posts_custom_column', [$this, 'render_column'], 10, 2);
        add_action('manage_woocommerce_page_wc-orders_custom_column', [$this, 'render_hpos_column'], 10, 2);

        add_action('woocommerce_admin_order_data_after_order_details', [$this, 'render_order_meta']);
        add_filter('manage_edit-shop_order_sortable_columns', [$this, 'make_sortable']);
    }

    public function add_column(array $columns): array
    {
        $output = [];

        foreach ($columns as $key => $label) {
            if (in_array($key, ['order_actions', 'wc_actions'], true)) {
                $output['company_reference'] = __('Reference Code', 'company-order-metadata');
            }
            $output[$key] = $label;
        }

        return $output;
    }

    public function render_column(string $column, int $post_id): void
    {
        if ($column !== 'company_reference') {
            return;
        }

        $this->render_value(wc_get_order($post_id));
    }

    public function render_hpos_column(string $column, $order): void
    {
        if ($column !== 'company_reference') {
            return;
        }

        $this->render_value($order);
    }

    private function render_value(?\WC_Order $order): void
    {
        if (!$order) {
            return;
        }

        $value = $order->get_meta(OrderHandler::META_KEY, true);

        echo $value
            ? '<code>' . esc_html($value) . '</code>'
            : '<span class="na">—</span>';
    }

    public function render_order_meta(\WC_Order $order): void
    {
        $value = $order->get_meta(OrderHandler::META_KEY, true);

        if (!$value) {
            return;
        }

        echo '<div class="order_data_column">';
        echo '<h3>' . esc_html__('Company Reference', 'company-order-metadata') . '</h3>';
        echo '<code>' . esc_html($value) . '</code>';
        echo '<p class="description">' .
             esc_html__('Automatically generated and read-only.', 'company-order-metadata') .
             '</p></div>';
    }

    public function make_sortable(array $columns): array
    {
        $columns['company_reference'] = 'company_reference';
        return $columns;
    }
}
