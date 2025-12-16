<?php

namespace CompanyOrderMetadata;

defined('ABSPATH') || exit;

class OrderHandler {
    
    const META_KEY = '_company_reference_code';
    
    public function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        add_action('woocommerce_checkout_order_created', array($this, 'add_reference_code'), 10, 1);
        add_action('woocommerce_new_order', array($this, 'add_reference_code'), 10, 1);
    }

    public function add_reference_code($order) {
        $order = $this->get_order_object($order);
        
        if (!$order) {
            return;
        }
        
        if ($this->has_reference_code($order)) {
            return;
        }
        
        $reference_code = $this->generate_reference_code($order);
        
        $reference_code = apply_filters(
            'company_order_reference_code',
            $reference_code,
            $order
        );
        
        $this->save_reference_code($order, $reference_code);
    }
    
    private function generate_reference_code($order) {
        $order_id = $order->get_id();
        $year = gmdate('Y', $order->get_date_created()->getTimestamp());
        
        return sprintf('CMP-%d-%s', $order_id, $year);
    }
    
    private function has_reference_code($order) {
        $existing_code = $order->get_meta(self::META_KEY, true);
        return !empty($existing_code);
    }
    
    private function save_reference_code($order, $code) {
        // Use WooCommerce's update_meta_data for HPOS compatibility
        $order->update_meta_data(self::META_KEY, sanitize_text_field($code));
        $order->save();
    }
    
    public function get_reference_code($order) {
        $order = $this->get_order_object($order);
        
        if (!$order) {
            return '';
        }
        
        return $order->get_meta(self::META_KEY, true);
    }
    
    private function get_order_object($order) {
        if (is_numeric($order)) {
            $order = wc_get_order($order);
        }
        
        if (!$order instanceof \WC_Order) {
            return false;
        }
        
        return $order;
    }
}