<?php

namespace CompanyOrderMetadata;

defined('ABSPATH') || exit;


class AdminHandler {
   
    public function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        add_filter('manage_edit-shop_order_columns', array($this, 'add_order_column'), 20);
        add_filter('manage_woocommerce_page_wc-orders_columns', array($this, 'add_order_column'), 20);
        add_action('manage_shop_order_posts_custom_column', array($this, 'render_order_column'), 10, 2);
        add_action('manage_woocommerce_page_wc-orders_custom_column', array($this, 'render_hpos_order_column'), 10, 2);
        add_action('woocommerce_admin_order_data_after_order_details', array($this, 'display_reference_code'));
        add_filter('manage_edit-shop_order_sortable_columns', array($this, 'make_column_sortable'));
    }
    
    public function add_order_column($columns) {
        // Insert before order actions column
        $new_columns = array();
        
        foreach ($columns as $key => $value) {
            if ('order_actions' === $key || 'wc_actions' === $key) {
                $new_columns['company_reference'] = __('Reference Code', 'company-order-metadata');
            }
            $new_columns[$key] = $value;
        }
        
        return $new_columns;
    }
    
    public function render_order_column($column, $post_id) {
        if ('company_reference' !== $column) {
            return;
        }
        
        $order = wc_get_order($post_id);
        if (!$order) {
            return;
        }
        
        $this->output_reference_code($order);
    }
    
    public function render_hpos_order_column($column, $order) {
        if ('company_reference' !== $column) {
            return;
        }
        
        $this->output_reference_code($order);
    }
    
    private function output_reference_code($order) {
        $reference_code = $order->get_meta(OrderHandler::META_KEY, true);
        
        if (empty($reference_code)) {
            echo '<span class="na">—</span>';
            return;
        }
        
        printf(
            '<code style="font-size: 11px; padding: 2px 6px; background: #f0f0f1; border-radius: 3px;">%s</code>',
            esc_html($reference_code)
        );
    }
    
    public function display_reference_code($order) {
        $reference_code = $order->get_meta(OrderHandler::META_KEY, true);
        
        if (empty($reference_code)) {
            return;
        }
        
        ?>
        <div class="order_data_column" style="clear: both; padding-top: 12px;">
            <h3 style="margin-bottom: 10px;"><?php esc_html_e('Company Reference', 'company-order-metadata'); ?></h3>
            <p class="form-field form-field-wide">
                <strong><?php esc_html_e('Internal Reference Code:', 'company-order-metadata'); ?></strong><br>
                <code style="font-size: 14px; padding: 4px 8px; background: #f0f0f1; border-radius: 3px; display: inline-block; margin-top: 5px;">
                    <?php echo esc_html($reference_code); ?>
                </code>
            </p>
            <p class="description" style="margin-top: 5px;">
                <?php esc_html_e('This code is automatically generated and cannot be edited.', 'company-order-metadata'); ?>
            </p>
        </div>
        <?php
    }
    
    public function make_column_sortable($columns) {
        $columns['company_reference'] = 'company_reference';
        return $columns;
    }
}