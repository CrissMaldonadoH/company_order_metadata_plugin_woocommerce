<?php
declare(strict_types=1);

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

final class Plugin
{
    private static ?self $instance = null;

    private ?OrderHandler $order_handler = null;
    private ?AdminHandler $admin_handler = null;

    public static function get_instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct()
    {
        $this->register_hooks();
    }

    private function register_hooks(): void
    {
        add_action('plugins_loaded', [$this, 'boot']);
        add_action('before_woocommerce_init', [$this, 'declare_hpos_compatibility']);
        register_activation_hook(COMPANY_ORDER_METADATA_FILE, [$this, 'activate']);
    }

    public function boot(): void
    {
        if (!$this->is_woocommerce_active()) {
            add_action('admin_notices', [$this, 'woocommerce_missing_notice']);
            return;
        }

        $this->load_dependencies();
        $this->init_components();
    }

    private function is_woocommerce_active(): bool
    {
        return class_exists(\WooCommerce::class);
    }

    private function load_dependencies(): void
    {
        require_once COMPANY_ORDER_METADATA_PATH . 'includes/class-order-handler.php';
        require_once COMPANY_ORDER_METADATA_PATH . 'includes/class-admin-handler.php';
    }

    private function init_components(): void
    {
        $this->order_handler = new OrderHandler();
        $this->admin_handler = new AdminHandler();
    }

    public function declare_hpos_compatibility(): void
    {
        if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                'custom_order_tables',
                COMPANY_ORDER_METADATA_FILE,
                true
            );
        }
    }

    public function activate(): void
    {
        if (!$this->is_woocommerce_active()) {
            deactivate_plugins(plugin_basename(COMPANY_ORDER_METADATA_FILE));
            wp_die(
                esc_html__('This plugin requires WooCommerce to be installed and active.', 'company-order-metadata'),
                esc_html__('Plugin Activation Error', 'company-order-metadata'),
                ['back_link' => true]
            );
        }
    }

    public function woocommerce_missing_notice(): void
    {
        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            wp_kses_post(
                sprintf(
                    __('Company Order Metadata requires %s.', 'company-order-metadata'),
                    '<strong>WooCommerce</strong>'
                )
            )
        );
    }

    private function __clone() {}
    public function __wakeup(): void
    {
        throw new \LogicException('Cannot unserialize singleton');
    }
}

Plugin::get_instance();
