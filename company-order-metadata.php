<?php
/**
 * Plugin Name: Company Order Metadata
 * Plugin URI: https://company-order-metadata.com/plugin
 * Description: Adds custom internal reference codes to WooCommerce orders with extensibility hooks for enterprise workflows.
 * Version: 1.0.0
 * Author: CrissMaldonadoH
 * Author URI: https://www.crissmaldonadoh.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: company-order-metadata
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 8.5
 */

namespace CompanyOrderMetadata;

defined('ABSPATH') || exit;

if (!defined('COMPANY_ORDER_METADATA_VERSION')) {
    define('COMPANY_ORDER_METADATA_VERSION', '1.0.0');
}

if (!defined('COMPANY_ORDER_METADATA_FILE')) {
    define('COMPANY_ORDER_METADATA_FILE', __FILE__);
}

if (!defined('COMPANY_ORDER_METADATA_PATH')) {
    define('COMPANY_ORDER_METADATA_PATH', plugin_dir_path(__FILE__));
}

final class Plugin {
    
    private static $instance = null;
    private $order_handler = null;    
    private $admin_handler = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        add_action('plugins_loaded', array($this, 'check_dependencies'));
        add_action('before_woocommerce_init', array($this, 'declare_hpos_compatibility'));
        register_activation_hook(COMPANY_ORDER_METADATA_FILE, array($this, 'activate'));
    }
    
    public function check_dependencies() {
        if (!$this->is_woocommerce_active()) {
            add_action('admin_notices', array($this, 'woocommerce_missing_notice'));
            return;
        }
        
        $this->load_dependencies();
        $this->init_components();
    }
    

    private function is_woocommerce_active() {
        return class_exists('WooCommerce');
    }
    
    private function load_dependencies() {
        require_once COMPANY_ORDER_METADATA_PATH . 'includes/class-order-handler.php';
        require_once COMPANY_ORDER_METADATA_PATH . 'includes/class-admin-handler.php';
    }
    
    private function init_components() {
        $this->order_handler = new OrderHandler();
        $this->admin_handler = new AdminHandler();
    }
    
    public function declare_hpos_compatibility() {
        if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                'custom_order_tables',
                COMPANY_ORDER_METADATA_FILE,
                true
            );
        }
    }
    
    public function activate() {
        if (!$this->is_woocommerce_active()) {
            deactivate_plugins(plugin_basename(COMPANY_ORDER_METADATA_FILE));
            wp_die(
                esc_html__('This plugin requires WooCommerce to be installed and active.', 'company-order-metadata'),
                esc_html__('Plugin Activation Error', 'company-order-metadata'),
                array('back_link' => true)
            );
        }
    }
    
    public function woocommerce_missing_notice() {
        $message = sprintf(
            esc_html__('Company Order Metadata requires %s to be installed and active.', 'company-order-metadata'),
            '<strong>' . esc_html__('WooCommerce', 'company-order-metadata') . '</strong>'
        );
        
        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            wp_kses_post($message)
        );
    }
    
    private function __clone() {}
    
    public function __wakeup() {
        throw new \Exception('Cannot unserialize singleton');
    }
}

Plugin::get_instance();
