<?php

/**
 * Plugin Name: Voxfor Advanced Price Management For WooCommerce
 * Description: Advanced WooCommerce price management with CSV import/export, bulk updates, configurable markup & VAT calculations. Supports simple products and variations with intelligent SKU generation and international character support.
 * Version: 1.1.2
 * Author: Voxfor
 * Author URI: https://www.voxfor.com/
 * Text Domain: voxfor-advanced-price-management-for-woocommerce
 * Domain Path: /languages
 * Requires at least: 6.0
 * Tested up to: 6.8
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 8.0
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */


if (! defined('ABSPATH')) {
    exit;
// Exit if accessed directly.
}

// Check if WooCommerce is active
if (! in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    function vapm_woocommerce_not_active_notice()
    {
        ?>
        <div class="notice notice-error">
            <p><?php esc_html_e('Voxfor Advanced Price Management requires WooCommerce to be installed and activated.', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
        </div>
        <?php
    }
    add_action('admin_notices', 'vapm_woocommerce_not_active_notice');
    return;
}

define('VAPM_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('VAPM_PLUGIN_URL', plugin_dir_url(__FILE__));

class VoxforAdvancedPriceManagement
{
    private $updated_products = [];
    private $skipped_products = [];

    public function __construct()
    {
        add_action('admin_menu', [ $this, 'addAdminMenu' ]);
        add_action('admin_init', [ $this, 'handleFileUpload' ]);
        add_action('admin_init', [ $this, 'handleDirectUpdate' ]);
        add_action('admin_init', [ $this, 'registerSettings' ]);

        add_action('before_woocommerce_init', [ $this, 'declareHposCompatibility' ]);
        add_action('wp_ajax_vapm_export_csv', [ $this, 'handleCsvExport' ]);
        add_action('admin_enqueue_scripts', [ $this, 'enqueueAdminScripts' ]);
    }

    public function registerSettings()
    {
        register_setting('vapm_settings', 'vapm_markup_percentage', [
            'type' => 'number',
            'default' => 12,
            'sanitize_callback' => [ $this, 'sanitizePercentage' ]
        ]);
        register_setting('vapm_settings', 'vapm_vat_percentage', [
            'type' => 'number',
            'default' => 18,
            'sanitize_callback' => [ $this, 'sanitizePercentage' ]
        ]);
    }

    public function sanitizePercentage($value)
    {
        $value = floatval($value);
        return max(0, min(100, $value)); // Limit between 0-100%
    }



    public function declareHposCompatibility()
    {
        if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
        }
    }

    public function addAdminMenu()
    {
        add_submenu_page(
            'woocommerce', // Parent slug
            __('Voxfor Advanced Price Management', 'voxfor-advanced-price-management-for-woocommerce'), // Page title
            __('Price Management', 'voxfor-advanced-price-management-for-woocommerce'), // Menu title
            'manage_woocommerce', // Capability
            'voxfor-advanced-price-management', // Menu slug
            [ $this, 'renderAdminPage' ] // Callback function
        );
    }

    public function renderAdminPage()
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Tab switching doesn't require nonce
        $active_tab = isset($_GET['tab']) ? sanitize_text_field(wp_unslash($_GET['tab'])) : 'settings';
        ?>
        <div class="wrap">
            
            <h1><?php esc_html_e('Voxfor Advanced Price Management', 'voxfor-advanced-price-management-for-woocommerce'); ?></h1>
            
            <h2 class="nav-tab-wrapper">
                <a href="?page=voxfor-advanced-price-management&tab=settings" class="nav-tab <?php echo esc_attr($active_tab == 'settings' ? 'nav-tab-active' : ''); ?>">
                    <?php esc_html_e('Settings', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                </a>
                <a href="?page=voxfor-advanced-price-management&tab=csv-import" class="nav-tab <?php echo esc_attr($active_tab == 'csv-import' ? 'nav-tab-active' : ''); ?>">
                    <?php esc_html_e('CSV Import', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                </a>
                <a href="?page=voxfor-advanced-price-management&tab=csv-export" class="nav-tab <?php echo esc_attr($active_tab == 'csv-export' ? 'nav-tab-active' : ''); ?>">
                    <?php esc_html_e('CSV Export', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                </a>
                <a href="?page=voxfor-advanced-price-management&tab=direct-update" class="nav-tab <?php echo esc_attr($active_tab == 'direct-update' ? 'nav-tab-active' : ''); ?>">
                    <?php esc_html_e('Direct Update', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                </a>
            </h2>

            <?php
            switch ($active_tab) {
                case 'settings':
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         $this->renderSettingsTab();
                    break;
                case 'csv-import':
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         $this->renderCsvImportTab();
                    break;
                case 'csv-export':
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         $this->renderCsvExportTab();
                    break;
                case 'direct-update':
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         $this->renderDirectUpdateTab();
                    break;
            }
            ?>

            <?php $this->displayResults(); ?>
        </div>
        <?php
    }

    public function renderSettingsTab()
    {
        $markup_percentage = get_option('vapm_markup_percentage', 12);
        $vat_percentage = get_option('vapm_vat_percentage', 18);
        ?>
        <div class="tab-content">
            <h3><?php esc_html_e('Price Calculation Settings', 'voxfor-advanced-price-management-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('Configure the markup and VAT percentages for price calculations.', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
            
            <form method="post" action="options.php">
                <?php settings_fields('vapm_settings'); ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">
                            <label for="vapm_markup_percentage"><?php esc_html_e('Markup Percentage (%):', 'voxfor-advanced-price-management-for-woocommerce'); ?></label>
                        </th>
                        <td>
                            <input type="number" step="0.01" min="0" max="100" id="vapm_markup_percentage" name="vapm_markup_percentage" value="<?php echo esc_attr($markup_percentage); ?>" />
                            <p class="description"><?php esc_html_e('Enter the markup percentage to be added to the base price (e.g., 12 for 12%)', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">
                            <label for="vapm_vat_percentage"><?php esc_html_e('VAT Percentage (%):', 'voxfor-advanced-price-management-for-woocommerce'); ?></label>
                        </th>
                        <td>
                            <input type="number" step="0.01" min="0" max="100" id="vapm_vat_percentage" name="vapm_vat_percentage" value="<?php echo esc_attr($vat_percentage); ?>" />
                            <p class="description"><?php esc_html_e('Enter the VAT percentage to be added after markup (e.g., 18 for 18%)', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
                        </td>
                    </tr>
                </table>
                
                <div class="price-calculation-preview" style="background: #ffffff;padding: 4px 15px;margin: 0px 0;border-radius: 5px;">
                    <h4><?php esc_html_e('Price Calculation Preview:', 'voxfor-advanced-price-management-for-woocommerce'); ?></h4>
                    <p><?php esc_html_e('Base Price: 100', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
                    <?php /* translators: 1: markup percentage, 2: calculated price after markup */ ?>
                    <p><?php printf(esc_html__('After %1$s%% Markup: %2$s', 'voxfor-advanced-price-management-for-woocommerce'), '<span id="markup-display">' . esc_html($markup_percentage) . '</span>', '<span id="after-markup">112</span>'); ?></p>
                    <?php /* translators: 1: VAT percentage, 2: calculated price after VAT */ ?>
                    <p><?php printf(esc_html__('After %1$s%% VAT: %2$s', 'voxfor-advanced-price-management-for-woocommerce'), '<span id="vat-display">' . esc_html($vat_percentage) . '</span>', '<span id="after-vat">132.16</span>'); ?></p>
                    <p><strong><?php esc_html_e('Final Price (rounded up): ', 'voxfor-advanced-price-management-for-woocommerce'); ?><span id="final-price">133</span></strong></p>
                </div>
                
                <?php submit_button(esc_html__('Save Settings', 'voxfor-advanced-price-management-for-woocommerce')); ?>
            </form>
        </div>
        <?php
    }

    public function renderCsvImportTab()
    {
        $markup_percentage = get_option('vapm_markup_percentage', 12);
        $vat_percentage = get_option('vapm_vat_percentage', 18);
        ?>
        <div class="tab-content">
            <h3><?php esc_html_e('CSV Import', 'voxfor-advanced-price-management-for-woocommerce'); ?></h3>
            <div id="csv-description">
                <?php /* translators: 1: markup percentage, 2: VAT percentage */ ?>
                <p><?php printf(esc_html__('Upload a CSV file with "SKU" and "Catalog Price" columns. Supports both simple products and variable product variations. Prices will be updated after adding %1$s%% markup and then %2$s%% VAT, with the final price rounded up to the nearest whole number.', 'voxfor-advanced-price-management-for-woocommerce'), esc_html($markup_percentage), esc_html($vat_percentage)); ?></p>
            </div>
            <p><strong><?php esc_html_e('Note:', 'voxfor-advanced-price-management-for-woocommerce'); ?></strong> <?php esc_html_e('It is recommended to backup your database before performing the update.', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>

            <form method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin.php?page=voxfor-advanced-price-management&tab=csv-import')); ?>">
                <?php wp_nonce_field('vapm_file_upload_nonce_action', 'vapm_nonce_field'); ?>
                <div style="margin: 20px 0;">
                    <label for="vapm_csv_file" style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">
                        <?php esc_html_e('Select CSV File:', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                    </label>
                    
                    <div class="modern-file-upload" style="position: relative; display: inline-block; width: 100%; max-width: 400px;">
                        <input type="file" id="vapm_csv_file" name="vapm_csv_file" accept=".csv" required style="
                            position: absolute;
                            left: -9999px;
                            opacity: 0;
                        ">
                        <label for="vapm_csv_file" style="
                            display: flex;
                            align-items: center;
                            padding: 12px 20px;
                            background: linear-gradient(95.45deg, #0082F8 0.64%, #1C40F2 98.23%);
                            color: white;
                            border-radius: 8px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            border: 2px dashed transparent;
                            min-height: 30px;
                            width: 220px;
                            text-align: center;
                            justify-content: center;
                            font-weight: 500;
                            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
                        " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(102, 126, 234, 0.3)';">
                            <svg style="width: 24px; height: 24px; margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24">
                                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z" />
                            </svg>
                            <span id="file-label"><?php esc_html_e('Choose CSV File or Drop Here', 'voxfor-advanced-price-management-for-woocommerce'); ?></span>
                        </label>
                        <div id="file-info" style="
                            margin-top: 8px;
                            font-size: 14px;
                            color: #666;
                            display: none;
                        "></div>
                    </div>
                </div>
                
                <div style="margin: 0;padding: 15px;width: 650px;background: #ffffff;border-radius: 6px;">
                    <label for="skip-calculations" style="font-weight: 700;color: #f3000b;">
                        <input type="checkbox" id="skip-calculations" name="skip_calculations" value="1"> 
                        <?php esc_html_e('Use catalog prices as final prices (skip markup and VAT calculations)', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                    </label>
                    <p class="description" style="margin: 8px 0 0 25px;">
                        <span id="mode-description">
                            <?php /* translators: 1: markup percentage, 2: VAT percentage */ ?>
                            <?php printf(esc_html__('When unchecked: CSV prices are treated as base prices and will have %1$s%% markup + %2$s%% VAT applied.<br>When checked: CSV prices are used directly as final product prices.', 'voxfor-advanced-price-management-for-woocommerce'), esc_html($markup_percentage), esc_html($vat_percentage)); ?>
                        </span>
                    </p>
                </div>
                
                <?php submit_button(esc_html__('Upload and Update Prices', 'voxfor-advanced-price-management-for-woocommerce'), 'primary', 'vapm_submit_button'); ?>
            </form>
            
            <div style="background: #f9f9f9; border: 1px solid #e1e1e1; padding: 20px; margin: 20px 0; border-radius: 5px;">
                <h4><?php esc_html_e('CSV File Format Example:', 'voxfor-advanced-price-management-for-woocommerce'); ?></h4>
                <p><?php esc_html_e('Your CSV file should look like this:', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
                
                <?php
                $example_image_path = VAPM_PLUGIN_URL . 'price-update-csv-example.webp';
                $example_image_file = VAPM_PLUGIN_PATH . 'price-update-csv-example.webp';

                if (file_exists($example_image_file)) {
                    ?>
                    <div style="text-align: left; margin: 15px 0;">
                        <?php
                        // Using direct image display for CSV format example - this is a bundled asset
                        ?>
                        <?php // phpcs:ignore PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage -- Bundled example image for CSV format display ?>
                        <img src="<?php echo esc_url($example_image_path); ?>" alt="<?php esc_attr_e('CSV File Format Example', 'voxfor-advanced-price-management-for-woocommerce'); ?>" style="max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 3px;">
                    </div>
                    <?php
                } else {
                    ?>
                    <div style="background: white; padding: 15px; border: 1px solid #ddd; border-radius: 3px; font-family: monospace;">
                        <strong>SKU,Catalog Price</strong><br>
                        woo-hoodie-blue,50<br>
                        woo-hoodie-with-logo,45<br>
                        woo-tshirt,25<br>
                        woo-polo,30
                    </div>
                    <?php
                }
                ?>
                
                <div style="margin-top: 15px;">
                    <p><strong><?php esc_html_e('Requirements:', 'voxfor-advanced-price-management-for-woocommerce'); ?></strong></p>
                    <ul style="margin-left: 20px;">
                        <li><?php esc_html_e('First row must contain column headers: "SKU" and "Catalog Price"', 'voxfor-advanced-price-management-for-woocommerce'); ?></li>
                        <li><?php esc_html_e('SKU column should match your product SKUs exactly', 'voxfor-advanced-price-management-for-woocommerce'); ?></li>
                        <li><?php esc_html_e('Catalog Price should be numeric values only (no currency symbols)', 'voxfor-advanced-price-management-for-woocommerce'); ?></li>
                        <li><?php esc_html_e('Save the file as CSV format (.csv)', 'voxfor-advanced-price-management-for-woocommerce'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    }

    public function renderCsvExportTab()
    {
        ?>
        <div class="tab-content">
            <h3><?php esc_html_e('CSV Export', 'voxfor-advanced-price-management-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('Export product data to CSV file with SKU and current regular prices. Only products with SKUs will be included.', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
            
            <form id="csv-export-form">
                <?php wp_nonce_field('vapm_csv_export_nonce_action', 'vapm_export_nonce_field'); ?>
                
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row"><?php esc_html_e('Export Options:', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                        <td>
                            <fieldset>
                                <label>
                                    <input type="radio" name="export_type" value="all" checked>
                                    <?php esc_html_e('Export all published products', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                                </label><br>
                                
                                <label style="margin-top: 10px; display: block;">
                                    <input type="radio" name="export_type" value="selected">
                                    <?php esc_html_e('Select specific products', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                                </label>
                            </fieldset>
                        </td>
                    </tr>
                </table>
                
                <!-- Product Selection Table (hidden by default) -->
                <div id="product-selection" style="display: none; margin: 20px 0;">
                    <h4><?php esc_html_e('Select Products to Export:', 'voxfor-advanced-price-management-for-woocommerce'); ?></h4>
                    
                    <div style="margin-bottom: 15px;">
                        <label for="select-all-export" style="margin-right: 10px;">
                            <input type="checkbox" id="select-all-export"> <?php esc_html_e('Select All', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                        </label>
                        <button type="button" id="unselect-all-export" class="button"><?php esc_html_e('Unselect All', 'voxfor-advanced-price-management-for-woocommerce'); ?></button>
                    </div>
                    
                    <div class="products-table-wrapper" style="max-height: 500px; overflow-y: auto; border: 1px solid #ccc;">
                        <table class="widefat striped" style="margin: 0;">
                            <thead style="position: sticky; top: 0; background: #f1f1f1; z-index: 10;">
                                <tr>
                                    <th style="width: 40px;"><?php esc_html_e('Select', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                    <th><?php esc_html_e('Product Name', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                    <th><?php esc_html_e('SKU', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                    <th><?php esc_html_e('Type', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                    <th><?php esc_html_e('Current Price', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                </tr>
                            </thead>
                            <tbody id="export-products-tbody">
                                <?php $this->renderExportProductsTable(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div style="margin: 20px 0;">
                    <button type="button" id="export-csv-btn" class="button button-primary">
                        <?php esc_html_e('Export CSV', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                    </button>
                    
                    <div id="export-progress" style="display: none; margin-left: 15px;">
                        <span class="spinner is-active" style="float: none; margin: 0 5px 0 0;"></span>
                        <span id="export-status"><?php esc_html_e('Generating CSV...', 'voxfor-advanced-price-management-for-woocommerce'); ?></span>
                    </div>
                </div>
            </form>
        </div>
        <?php
    }

    public function renderDirectUpdateTab()
    {
        // Handle clear session request
        if (isset($_GET['clear_session']) && sanitize_text_field(wp_unslash($_GET['clear_session'])) == '1') {
// Verify nonce for security
            if (! isset($_GET['_wpnonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'vapm_clear_session')) {
                wp_die(esc_html__('Security error. Please try again.', 'voxfor-advanced-price-management-for-woocommerce'));
            }

            // Check user capability
            if (! current_user_can('manage_woocommerce')) {
                wp_die(esc_html__('You do not have permission to perform this action.', 'voxfor-advanced-price-management-for-woocommerce'));
            }

            delete_transient('vapm_session_updated_products');
            wp_redirect(admin_url('admin.php?page=voxfor-advanced-price-management&tab=direct-update'));
            exit;
        }

        $markup_percentage = get_option('vapm_markup_percentage', 12);
        $vat_percentage = get_option('vapm_vat_percentage', 18);
// Get products for display (exclude external and grouped products)
        $args = [
            'status' => 'publish',
            'limit' => 100, // Limit for performance, add pagination later if needed
            'orderby' => 'name',
            'order' => 'ASC',
            'type' => ['simple', 'variable'] // Only show simple and variable products
        ];
        $products = wc_get_products($args);
        ?>
        <div class="tab-content">
            <h3><?php esc_html_e('Direct Price Update', 'voxfor-advanced-price-management-for-woocommerce'); ?></h3>
            <?php /* translators: 1: markup percentage, 2: VAT percentage */ ?>
            <p><?php printf(esc_html__('Select products to update their prices. Base prices will be updated after adding %1$s%% markup and then %2$s%% VAT, with the final price rounded up to the nearest whole number.', 'voxfor-advanced-price-management-for-woocommerce'), esc_html($markup_percentage), esc_html($vat_percentage)); ?></p>
            <p><strong><?php esc_html_e('Note:', 'voxfor-advanced-price-management-for-woocommerce'); ?></strong> <?php esc_html_e('It is recommended to backup your database before performing the update.', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>

            <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=voxfor-advanced-price-management&tab=direct-update')); ?>">
                <?php wp_nonce_field('vapm_direct_update_nonce_action', 'vapm_direct_nonce_field'); ?>
                
                <div style="margin-bottom: 20px;">
                    <label for="select-all" style="margin-right: 10px;">
                        <input type="checkbox" id="select-all"> <?php esc_html_e('Select All', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                    </label>
                    <button type="button" id="unselect-all" class="button"><?php esc_html_e('Unselect All', 'voxfor-advanced-price-management-for-woocommerce'); ?></button>
                    
                    <?php
                    $updated_count = count(get_transient('vapm_session_updated_products') ?: []);
                    if ($updated_count > 0) :
                        ?>
                        <span style="margin-left: 20px; color: #28a745; font-weight: bold;">
                            <?php /* translators: %d: number of products updated */ ?>
                            <?php printf(esc_html(_n('%d product updated in this session', '%d products updated in this session', $updated_count, 'voxfor-advanced-price-management-for-woocommerce')), esc_html($updated_count)); ?>
                        </span>
                        <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=voxfor-advanced-price-management&tab=direct-update&clear_session=1'), 'vapm_clear_session')); ?>" 
                           class="button button-secondary" style="margin-left: 10px;"
                           onclick="return confirm('<?php esc_html_e('Are you sure you want to clear the session? This will allow you to update all products again.', 'voxfor-advanced-price-management-for-woocommerce'); ?>')">
                            <?php esc_html_e('Clear Session', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                        </a>
                        <?php
                    endif; ?>
                </div>
                    
                    <div style="margin-bottom: 20px;padding: 15px;width: 650px;background: #ffffff;border-radius: 6px;">
                        <label for="generate-skus" style="font-weight: 700;color: #f3000b;">
                            <input type="checkbox" id="generate-skus" name="generate_skus" value="1"> 
                            <?php esc_html_e('Generate SKUs for products without SKU (existing SKUs will not be modified)', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                        </label>
                        <p class="description" style="margin: 5px 0 0 25px;"><?php esc_html_e('This will create unique SKUs for products that currently have no SKU. Products with existing SKUs will not be affected.', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
                    </div>
                </div>

                <div class="products-table-wrapper" style="max-height: 500px; overflow-y: auto; border: 1px solid #ccc; margin-bottom: 50px;">
                    <table class="widefat striped" style="margin: 0;">
                        <thead style="position: sticky; top: 0; background: #f1f1f1; z-index: 10;">
                            <tr>
                                <th style="width: 40px;">
                                    <?php esc_html_e('Select', 'voxfor-advanced-price-management-for-woocommerce'); ?>
                                </th>
                                <th><?php esc_html_e('Product Name', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                <th><?php esc_html_e('SKU', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                <th><?php esc_html_e('Type', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                <th><?php esc_html_e('Current Price', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                <th><?php esc_html_e('Price Increase', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                                <th><?php esc_html_e('Calculated Final Price', 'voxfor-advanced-price-management-for-woocommerce'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (empty($products)) {
                                echo '<tr><td colspan="7">' . esc_html__('No products found.', 'voxfor-advanced-price-management-for-woocommerce') . '</td></tr>';
                            } else {
                                foreach ($products as $product) {
                                    $this->renderProductRow($product, $markup_percentage, $vat_percentage);
        // Also show variations for variable products
                                    if ($product->get_type() === 'variable') {
                                        $variations = $product->get_available_variations();
                                        foreach ($variations as $variation_data) {
                                            $variation = wc_get_product($variation_data['variation_id']);
                                            if ($variation) {
                                                $this->renderProductRow($variation, $markup_percentage, $vat_percentage, true);
                                            }
                                        }
                                    }
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin: 20px 0 50px 0;">
                    <?php submit_button(esc_html__('Update Selected Products', 'voxfor-advanced-price-management-for-woocommerce'), 'primary', 'vapm_direct_update_button'); ?>
                </div>
            </form>
        </div>
        <?php
    }

    public function renderProductRow($product, $markup_percentage, $vat_percentage, $is_variation = false)
    {
        $product_id = $product->get_id();
        $product_name = $product->get_name();
        $sku = $product->get_sku();
        $current_price = $product->get_regular_price();
        $product_type = $product->get_type();
// Check if this product was already updated in this session
        $updated_products_in_session = get_transient('vapm_session_updated_products') ?: [];
        $is_already_updated = in_array($product_id, $updated_products_in_session);
        if ($is_variation) {
            $parent_product = wc_get_product($product->get_parent_id());
            if ($parent_product) {
                $product_name = '— ' . $parent_product->get_name() . ' - ' . $product->get_attribute_summary();
            }
        }

        // Calculate what the final price would be if current price was used as base
        $base_price = $current_price ?: 0;
        $after_markup = $base_price * (1 + $markup_percentage / 100);
        $after_vat = $after_markup * (1 + $vat_percentage / 100);
        $calculated_final = ceil($after_vat);
// Calculate the amount that will be added to current price
        $price_increase = $calculated_final - $base_price;
        ?>
        <tr class="<?php echo esc_attr(empty($sku) ? 'no-sku-row' : ''); ?> <?php echo esc_attr($is_already_updated ? 'updated-product-row' : ''); ?>">
            <td>
                <?php if ($product_type === 'variable') :
                    ?>
                    <input type="checkbox" disabled style="opacity: 0.3;" title="<?php esc_attr_e('Variable products cannot be updated directly. Update their variations instead.', 'voxfor-advanced-price-management-for-woocommerce'); ?>">
                    <?php
                elseif ($is_already_updated) :
                    ?>
                    <input type="checkbox" disabled style="display: none;" title="<?php esc_attr_e('This product has already been updated in this session.', 'voxfor-advanced-price-management-for-woocommerce'); ?>">
                    <span style="color: #28a745; font-weight: bold; font-size: 14px; margin-left: 5px;">✓</span>
                    <?php
                else :
                    ?>
                    <input type="checkbox" class="product-checkbox" name="selected_products[]" value="<?php echo esc_attr($product_id); ?>">
                    <?php
                endif; ?>
            </td>
            <td><?php echo esc_html($product_name); ?></td>
            <td><?php echo esc_html($sku ?: esc_html__('No SKU', 'voxfor-advanced-price-management-for-woocommerce')); ?></td>
            <td><?php echo esc_html(ucfirst($product_type)); ?></td>
            <td><?php echo wp_kses_post(wc_price($current_price)); ?></td>
            <td>
                <span><?php echo wp_kses_post(wc_price($price_increase)); ?></span>
                <input type="hidden" name="base_prices[<?php echo esc_attr($product_id); ?>]" value="<?php echo esc_attr($current_price); ?>">
            </td>
            <td class="calculated-price"><?php echo esc_html($calculated_final); ?></td>
        </tr>
        <?php
    }

    public function handleDirectUpdate()
    {
        // Check if our direct update form was submitted
        if (!isset($_POST['vapm_direct_update_button'])) {
            return;
        }

        if (! isset($_POST['vapm_direct_nonce_field']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['vapm_direct_nonce_field'])), 'vapm_direct_update_nonce_action')) {
            wp_die(esc_html__('Security error. Please try again.', 'voxfor-advanced-price-management-for-woocommerce'));
            return;
        }

        if (! current_user_can('manage_woocommerce')) {
            wp_die(esc_html__('You do not have permission to perform this action.', 'voxfor-advanced-price-management-for-woocommerce'));
        }

        $selected_products = isset($_POST['selected_products']) ? array_map('intval', wp_unslash($_POST['selected_products'])) : [];
        $base_prices = isset($_POST['base_prices']) ? array_map('sanitize_text_field', wp_unslash($_POST['base_prices'])) : [];
        $generate_skus = isset($_POST['generate_skus']) && sanitize_text_field(wp_unslash($_POST['generate_skus'])) == '1';

        if (empty($selected_products)) {
            add_action('admin_notices', function () {
                ?>
                <div class="notice notice-warning is-dismissible">
                    <p><?php esc_html_e('No products selected for update.', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
                </div>
                <?php
            });
            return;
        }

        $this->updated_products = [];
        $this->skipped_products = [];
// Get current settings
        $markup_percentage = get_option('vapm_markup_percentage', 12);
        $vat_percentage = get_option('vapm_vat_percentage', 18);
        foreach ($selected_products as $product_id) {
            $product = wc_get_product($product_id);
            if (! $product) {
                $this->skipped_products[] = [
                    /* translators: %d: Product ID number */
                    'input_identifier' => sprintf(esc_html__('Product ID %d', 'voxfor-advanced-price-management-for-woocommerce'), $product_id),
                    'sku' => '',
                    'reason' => esc_html__('Product not found.', 'voxfor-advanced-price-management-for-woocommerce'),
                    'original_price_from_file' => '',
                    'calculated_new_price' => '',
                    'old_wc_price' => ''
                ];
                continue;
            }

            $base_price = isset($base_prices[$product_id]) ? floatval($base_prices[$product_id]) : 0;
            if ($base_price <= 0) {
                $this->skipped_products[] = [
                /* translators: %d: Product ID number */
                'input_identifier' => sprintf(esc_html__('Product ID %d', 'voxfor-advanced-price-management-for-woocommerce'), $product_id),
                'sku' => $product->get_sku(),
                'reason' => esc_html__('Base price must be greater than 0.', 'voxfor-advanced-price-management-for-woocommerce'),
                'original_price_from_file' => $base_price,
                'calculated_new_price' => '',
                'old_wc_price' => $product->get_regular_price()
                ];
                continue;
            }

            // Calculate new price using configurable percentages
            $final_price = $this->calculateFinalPrice($base_price, $markup_percentage, $vat_percentage);
            $old_price = $product->get_regular_price();
            $product_type = $product->get_type();
            $product_name = $product->get_name();
            $current_sku = $product->get_sku();
            $sku_generated = false;
// Generate SKU if product doesn't have one and option is enabled
            if (empty($current_sku) && $generate_skus) {
                $new_sku = $this->generateUniqueSku($product_name, $product_id);
                $product->set_sku($new_sku);
                $current_sku = $new_sku;
                $sku_generated = true;
            }

            // Handle different product types (same logic as CSV import)
            if ($product_type === 'variation') {
                $variation = $product;
                $parent_product = wc_get_product($variation->get_parent_id());
                if ($parent_product) {
                    $product_name = $parent_product->get_name() . ' - ' . $variation->get_attribute_summary();
                }

                $variation->set_regular_price($final_price);
                $variation->save();
            } elseif ($product_type === 'simple') {
                $product->set_regular_price($final_price);
                $product->save();
            } else {
                $this->skipped_products[] = [
                /* translators: %d: Product ID number */
                'input_identifier' => sprintf(esc_html__('Product ID %d', 'voxfor-advanced-price-management-for-woocommerce'), $product_id),
                'sku' => $product->get_sku(),
                /* translators: %s: product type (e.g., "grouped", "external") */
                'reason' => sprintf(esc_html__('Unsupported product type: %s. Only simple products and variations are supported.', 'voxfor-advanced-price-management-for-woocommerce'), $product_type),
                'original_price_from_file' => $base_price,
                'calculated_new_price' => $final_price,
                'old_wc_price' => $old_price
                ];
                continue;
            }

            $this->updated_products[] = [
                /* translators: %d: Product ID number */
                'input_identifier' => sprintf(esc_html__('Product ID %d', 'voxfor-advanced-price-management-for-woocommerce'), $product_id),
                'product_id' => $product_id,
                'product_name' => $product_name,
                'sku' => $current_sku . ( $sku_generated ? ' ' . esc_html__('(Generated)', 'voxfor-advanced-price-management-for-woocommerce') : '' ),
                'original_price_from_file' => $base_price,
                'price_after_markup' => round($base_price * (1 + $markup_percentage / 100), 2),
                'final_price' => $final_price,
                'old_wc_price' => $old_price
            ];
        }

        set_transient('vapm_updated_products', $this->updated_products, 60 * 5);
        set_transient('vapm_skipped_products', $this->skipped_products, 60 * 5);
// Store updated product IDs for this session to prevent re-updating
        $updated_product_ids = array_column($this->updated_products, 'product_id');
        $existing_updated_ids = get_transient('vapm_session_updated_products') ?: [];
        $all_updated_ids = array_unique(array_merge($existing_updated_ids, $updated_product_ids));
        set_transient('vapm_session_updated_products', $all_updated_ids, 60 * 30);
// 30 minutes

                        wp_redirect(admin_url('admin.php?page=voxfor-advanced-price-management&tab=direct-update&vapm_processed=1'));
        exit;
    }

    public function calculateFinalPrice($base_price, $markup_percentage, $vat_percentage)
    {
        $price_after_markup = $base_price * (1 + $markup_percentage / 100);
        $price_after_vat = $price_after_markup * (1 + $vat_percentage / 100);
        return ceil($price_after_vat);
    }

    public function generateUniqueSku($product_name = '', $product_id = '')
    {
        if (! empty($product_name)) {
// Remove HTML tags first
            $clean_name = wp_strip_all_tags($product_name);
// Transliterate to ASCII (converts Hebrew/Arabic/etc to closest ASCII equivalents)
            if (function_exists('iconv')) {
                $transliterated = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $clean_name);
                $base_sku = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $transliterated));
            } else {
            // Fallback if iconv not available - try basic character replacement
                $replacements = [
                    // Hebrew characters (common ones)
                    'א' => 'a', 'ב' => 'b', 'ג' => 'g', 'ד' => 'd', 'ה' => 'h', 'ו' => 'v', 'ז' => 'z',
                    'ח' => 'ch', 'ט' => 't', 'י' => 'y', 'כ' => 'k', 'ל' => 'l', 'מ' => 'm', 'ן' => 'n',
                    'נ' => 'n', 'ס' => 's', 'ע' => 'a', 'פ' => 'p', 'ץ' => 'tz', 'צ' => 'tz', 'ק' => 'q',
                    'ר' => 'r', 'ש' => 'sh', 'ת' => 't', 'ך' => 'k', 'ם' => 'm', 'ף' => 'p',
                    // Arabic characters (common ones)
                    'ا' => 'a', 'ب' => 'b', 'ت' => 't', 'ث' => 'th', 'ج' => 'j', 'ح' => 'h', 'خ' => 'kh',
                    'د' => 'd', 'ذ' => 'th', 'ر' => 'r', 'ز' => 'z', 'س' => 's', 'ش' => 'sh', 'ص' => 's',
                    'ض' => 'd', 'ط' => 't', 'ظ' => 'z', 'ع' => 'a', 'غ' => 'gh', 'ف' => 'f', 'ق' => 'q',
                    'ك' => 'k', 'ل' => 'l', 'م' => 'm', 'ن' => 'n', 'ه' => 'h', 'و' => 'w', 'ي' => 'y'
                ];
                $transliterated = strtr($clean_name, $replacements);
                $base_sku = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $transliterated));
            }

            // If transliteration resulted in empty string, use fallback
            if (empty($base_sku)) {
                $base_sku = 'prod';
            } else {
                $base_sku = substr($base_sku, 0, 6);
            // Increase to 6 characters for better identification
            }
        } else {
            $base_sku = 'prod';
        }

        // Always add product ID for guaranteed uniqueness
        if ($product_id) {
            $base_sku .= '-' . $product_id;
        }

        // If SKU already exists, add a number suffix
        $counter = 1;
        $new_sku = $base_sku;
        while (wc_get_product_id_by_sku($new_sku)) {
            $new_sku = $base_sku . '-' . $counter;
            $counter++;
        // Safety net to prevent infinite loop
            if ($counter > 999) {
                $new_sku = $base_sku . '-' . time();
// Use timestamp as last resort
                break;
            }
        }

        return $new_sku;
    }

    public function handleFileUpload()
    {
        // Check if our form was submitted
        if (!isset($_POST['vapm_submit_button'])) {
            return;
        }

        if (! isset($_POST['vapm_nonce_field']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['vapm_nonce_field'])), 'vapm_file_upload_nonce_action')) {
            wp_die(esc_html__('Security error. Please try again.', 'voxfor-advanced-price-management-for-woocommerce'));
            return;
        }

        if (! current_user_can('manage_woocommerce')) {
            wp_die(esc_html__('You do not have permission to perform this action.', 'voxfor-advanced-price-management-for-woocommerce'));
        }

        if (isset($_FILES['vapm_csv_file']) && isset($_FILES['vapm_csv_file']['error']) && $_FILES['vapm_csv_file']['error'] == UPLOAD_ERR_OK) {
            $file_tmp_name = isset($_FILES['vapm_csv_file']['tmp_name']) ? sanitize_text_field($_FILES['vapm_csv_file']['tmp_name']) : '';
            $file_name = isset($_FILES['vapm_csv_file']['name']) ? sanitize_file_name($_FILES['vapm_csv_file']['name']) : '';
            $file_type = mime_content_type($file_tmp_name);
// More reliable way to get MIME type

            // Validate file type
            $allowed_mime_types = ['text/csv', 'application/csv', 'application/vnd.ms-excel', 'text/plain'];
            if (! in_array($file_type, $allowed_mime_types) || ! preg_match('/\.(csv)$/i', $file_name)) {
                add_action('admin_notices', function () use ($file_type, $file_name) {
                    ?>
                    <div class="notice notice-error is-dismissible">
                       <?php /* translators: 1: file type detected, 2: file name */ ?>
                        <p><?php printf(esc_html__('Invalid file type (%1$s) or file name (%2$s) not suitable. Please upload CSV files only.', 'voxfor-advanced-price-management-for-woocommerce'), esc_html($file_type), esc_html($file_name)); ?></p>
                    </div>
                    <?php
                });
                return;
            }

            // Check if skip calculations checkbox is checked
            $skip_calculations = isset($_POST['skip_calculations']) && sanitize_text_field(wp_unslash($_POST['skip_calculations'])) == '1';
            $this->processCsv($file_tmp_name, $skip_calculations);
            set_transient('vapm_updated_products', $this->updated_products, 60 * 5);
            set_transient('vapm_skipped_products', $this->skipped_products, 60 * 5);
            set_transient('vapm_skip_calculations_mode', $skip_calculations, 60 * 5);
            wp_redirect(admin_url('admin.php?page=voxfor-advanced-price-management&tab=csv-import&vapm_processed=1'));
            exit;
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce already verified at method start
        } elseif (isset($_FILES['vapm_csv_file']) && isset($_FILES['vapm_csv_file']['error']) && $_FILES['vapm_csv_file']['error'] != UPLOAD_ERR_NO_FILE) {
            add_action('admin_notices', function () {
                // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce already verified at method start
                $error_code = isset($_FILES['vapm_csv_file']['error']) ? intval($_FILES['vapm_csv_file']['error']) : UPLOAD_ERR_NO_FILE;
                $upload_errors = array(
                    UPLOAD_ERR_INI_SIZE   => esc_html__('File is too large (according to php.ini settings).', 'voxfor-advanced-price-management-for-woocommerce'),
                    UPLOAD_ERR_FORM_SIZE  => esc_html__('File is too large (according to form settings).', 'voxfor-advanced-price-management-for-woocommerce'),
                    UPLOAD_ERR_PARTIAL    => esc_html__('File was uploaded partially.', 'voxfor-advanced-price-management-for-woocommerce'),
                    UPLOAD_ERR_NO_TMP_DIR => esc_html__('Missing temporary directory.', 'voxfor-advanced-price-management-for-woocommerce'),
                    UPLOAD_ERR_CANT_WRITE => esc_html__('Failed to write file.', 'voxfor-advanced-price-management-for-woocommerce'),
                    UPLOAD_ERR_EXTENSION  => esc_html__('PHP extension stopped the file upload.', 'voxfor-advanced-price-management-for-woocommerce'),
                );
                $error_message = $upload_errors[$error_code] ?? esc_html__('An unknown error occurred during file upload.', 'voxfor-advanced-price-management-for-woocommerce');
                ?>
                <div class="notice notice-error is-dismissible">
                    <p><?php echo esc_html($error_message); ?></p>
                </div>
                <?php
            });
        } elseif (isset($_POST['vapm_submit_button']) && (!isset($_FILES['vapm_csv_file']) || (isset($_FILES['vapm_csv_file']['error']) && intval($_FILES['vapm_csv_file']['error']) == UPLOAD_ERR_NO_FILE))) {
            add_action('admin_notices', function () {
                ?>
                <div class="notice notice-warning is-dismissible">
                    <p><?php esc_html_e('No file selected for upload.', 'voxfor-advanced-price-management-for-woocommerce'); ?></p>
                </div>
                <?php
            });
        }
    }

    private function processCsv($file_path, $skip_calculations = false)
    {
        $this->updated_products = [];
        $this->skipped_products = [];
        $processed_skus = []; // To track SKUs already processed from the file

            // Attempt to increase execution time and memory limit for larger files.
    // Use with caution and ideally configure server settings if consistently needed.
    // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, Squiz.PHP.DiscouragedFunctions.Discouraged -- Required for large CSV processing
        @set_time_limit(300); // 5 minutes
    // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, Squiz.PHP.DiscouragedFunctions.Discouraged -- Required for large CSV processing
        @ini_set('memory_limit', '256M');
// Initialize WordPress filesystem
        if (! function_exists('WP_Filesystem')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }
        WP_Filesystem();
        global $wp_filesystem;
// Read CSV file using WordPress filesystem
        $file_contents = $wp_filesystem->get_contents($file_path);
        if ($file_contents === false) {
            $this->setProcessingError(esc_html__('Unable to read the CSV file.', 'voxfor-advanced-price-management-for-woocommerce'));
            return;
        }

        // Parse CSV content
        $lines = explode("\n", $file_contents);
        if (empty($lines)) {
            $this->setProcessingError(esc_html__('The CSV file appears to be empty.', 'voxfor-advanced-price-management-for-woocommerce'));
            return;
        }

        // Parse first line as header
        $header = str_getcsv($lines[0]);
        if ($header === false || empty($header)) {
            $this->setProcessingError(esc_html__('Could not read the header row in the CSV file or it is empty.', 'voxfor-advanced-price-management-for-woocommerce'));
            return;
        }

        $header = array_map(function ($h) {

            $bom = pack('H*', 'EFBBBF');
// UTF-8 BOM
            $h = preg_replace("/^$bom/", '', $h);
            return trim($h);
        }, $header);
        $sku_column_key = array_search('SKU', $header);
        $price_column_key = array_search('Catalog Price', $header);
        if ($sku_column_key === false || $price_column_key === false) {
            $missing_cols = [];
            if ($sku_column_key === false) {
                $missing_cols[] = '"SKU"';
            }
            if ($price_column_key === false) {
                $missing_cols[] = '"Catalog Price"';
            }
            /* translators: 1: missing column names, 2: found header names */
            $message = sprintf(esc_html__('The CSV file must contain columns: %1$s. Please check the file and try again. Found headers: %2$s', 'voxfor-advanced-price-management-for-woocommerce'), implode(', ', $missing_cols), implode(', ', array_map('esc_html', $header)));
            $this->setProcessingError($message);
            return;
        }

        $row_number = 1;
        // Process each line after header
        for ($i = 1; $i < count($lines); $i++) {
            $row_number++;
            $line = trim($lines[$i]);
// Skip empty lines
            if (empty($line)) {
                continue;
            }

            $row = str_getcsv($line);
            if ($row === false || empty($row)) {
                continue;
            }

            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            if (count($row) <= max($sku_column_key, $price_column_key)) {
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => '',
                    'reason' => esc_html__('Invalid number of columns in row.', 'voxfor-advanced-price-management-for-woocommerce'),
                    'original_price_from_file' => '',
                    'calculated_new_price' => '',
                    'old_wc_price' => ''
                 ];
                continue;
            }

            $sku = trim($row[$sku_column_key]);
            $price_str = trim($row[$price_column_key]);
            if (empty($sku)) {
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => '',
                    'reason' => esc_html__('Empty SKU.', 'voxfor-advanced-price-management-for-woocommerce'),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => '',
                    'old_wc_price' => ''
                ];
                continue;
            }

            // Check for empty price first
            if (empty($price_str)) {
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => $sku,
                    'reason' => esc_html__('Empty price in CSV file.', 'voxfor-advanced-price-management-for-woocommerce'),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => '',
                    'old_wc_price' => ''
                ];
                continue;
            }

            // Check if we've already processed this SKU
            if (isset($processed_skus[$sku])) {
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => $sku,
                    /* translators: %d: previous row number where this SKU was already processed */
                    'reason' => sprintf(esc_html__('Duplicate SKU in file. Already updated from row %d.', 'voxfor-advanced-price-management-for-woocommerce'), $processed_skus[$sku]),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => '',
                    'old_wc_price' => ''
                ];
                continue;
            }

            // Clean up price string and convert to numeric
            $price_clean = preg_replace('/[^\d.]/', '', str_replace(',', '.', $price_str));
            if (empty($price_clean) || !is_numeric($price_clean)) {
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => $sku,
                    /* translators: %s: invalid price value from CSV file */
                    'reason' => sprintf(esc_html__('Invalid price: "%s"', 'voxfor-advanced-price-management-for-woocommerce'), $price_str),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => '',
                    'old_wc_price' => ''
                ];
                continue;
            }

            $price = floatval($price_clean);
            if ($price <= 0) {
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => $sku,
                    /* translators: %s: price value that was found in CSV file */
                    'reason' => sprintf(esc_html__('Price must be greater than 0. Found: %s', 'voxfor-advanced-price-management-for-woocommerce'), $price),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => '',
                    'old_wc_price' => ''
                ];
                continue;
            }

            // Get current settings for calculation
            $markup_percentage = get_option('vapm_markup_percentage', 12);
            $vat_percentage = get_option('vapm_vat_percentage', 18);
// Calculate the new price based on skip_calculations setting
            if ($skip_calculations) {
// Use CSV price directly as final price
                $final_price = $price;
                $price_after_markup = $price;
// No markup applied
            } else {
            // Apply markup and VAT calculations
                $final_price = $this->calculateFinalPrice($price, $markup_percentage, $vat_percentage);
                $price_after_markup = $price * (1 + $markup_percentage / 100);
            }

            // Find the product by SKU
            $product_id = wc_get_product_id_by_sku($sku);
            if (! $product_id) {
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => $sku,
                    'reason' => esc_html__('No product found with this SKU.', 'voxfor-advanced-price-management-for-woocommerce'),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => $final_price,
                    'old_wc_price' => ''
                ];
                continue;
            }

            $product = wc_get_product($product_id);
            if (! $product) {
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => $sku,
                    /* translators: %d: product ID that could not be loaded */
                    'reason' => sprintf(esc_html__('Error loading product (ID: %d).', 'voxfor-advanced-price-management-for-woocommerce'), $product_id),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => $final_price,
                    'old_wc_price' => ''
                ];
                continue;
            }

            // Handle different product types
            $old_price = $product->get_regular_price();
            $product_type = $product->get_type();
            $product_name = $product->get_name();
// Check if this is a variation or simple product
            if ($product_type === 'variation') {
// For variations, we need to handle them properly
                $variation = $product;
// This is already a WC_Product_Variation object
                $parent_product = wc_get_product($variation->get_parent_id());
                if ($parent_product) {
                    $product_name = $parent_product->get_name() . ' - ' . $variation->get_attribute_summary();
                }

                $variation->set_regular_price($final_price);
                $variation->save();
            } elseif ($product_type === 'simple') {
            // Handle simple products
                $product->set_regular_price($final_price);
                $product->save();
            } elseif ($product_type === 'variable') {
            // This shouldn't happen if SKU belongs to variation, but handle just in case
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => $sku,
                    'reason' => esc_html__('Variable product found but SKU should belong to a variation. Please use variation SKUs.', 'voxfor-advanced-price-management-for-woocommerce'),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => $final_price,
                    'old_wc_price' => $old_price
                ];
                continue;
            } else {
            // Handle other product types (grouped, external, etc.)
                $this->skipped_products[] = [
                    /* translators: %d: row number in CSV file */
                    'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                    'sku' => $sku,
                    /* translators: %s: product type name that is not supported */
                    'reason' => sprintf(esc_html__('Unsupported product type: %s. Only simple products and variations are supported.', 'voxfor-advanced-price-management-for-woocommerce'), $product_type),
                    'original_price_from_file' => $price_str,
                    'calculated_new_price' => $final_price,
                    'old_wc_price' => $old_price
                ];
                continue;
            }

            $this->updated_products[] = [
                /* translators: %d: row number in CSV file */
                'input_identifier' => sprintf(esc_html__('Row %d', 'voxfor-advanced-price-management-for-woocommerce'), $row_number),
                'product_id' => $product_id,
                'product_name' => $product_name, // Use the properly formatted name
                'sku' => $sku,
                'original_price_from_file' => $price_str,
                'price_after_markup' => $skip_calculations ? $price : round($price_after_markup, 2),
                'final_price' => $final_price,
                'old_wc_price' => $old_price,
                'skip_calculations_mode' => $skip_calculations
            ];
// Record that we've processed this SKU
            $processed_skus[$sku] = $row_number;
        }
    }

    private function setProcessingError($message)
    {
        add_action('admin_notices', function () use ($message) {
            ?>
            <div class="notice notice-error is-dismissible">
                <p><?php echo esc_html($message); ?></p>
            </div>
            <?php
        });
    }

    public function displayResults()
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Results display doesn't require nonce
        if (!isset($_GET['vapm_processed']) || sanitize_text_field(wp_unslash($_GET['vapm_processed'])) != 1) {
            return;
        }

        $updated_products = get_transient('vapm_updated_products');
        $skipped_products = get_transient('vapm_skipped_products');
        $skip_calculations_mode = get_transient('vapm_skip_calculations_mode');
        $markup_percentage = get_option('vapm_markup_percentage', 12);
        $vat_percentage = get_option('vapm_vat_percentage', 18);
        if (!empty($updated_products)) {
            echo '<div class="updated notice notice-success is-dismissible"><p>';
        /* translators: %d: number of products updated */
            printf(esc_html__('Successfully updated %d products!', 'voxfor-advanced-price-management-for-woocommerce'), count($updated_products));
            if ($skip_calculations_mode) {
                echo '<br>' . esc_html__('Mode: Catalog prices used directly as final prices (no calculations applied).', 'voxfor-advanced-price-management-for-woocommerce');
            } else {
    /* translators: 1: markup percentage, 2: VAT percentage */
                printf('<br>' . esc_html__('Mode: Markup (%1$s%%) and VAT (%2$s%%) calculations applied.', 'voxfor-advanced-price-management-for-woocommerce'), esc_html($markup_percentage), esc_html($vat_percentage));
            }
            echo '</p></div>';
            echo '<h2>' . esc_html__('Updated Products:', 'voxfor-advanced-price-management-for-woocommerce') . '</h2>';
            echo '<div class="updated-products-table-wrapper" style="max-height: 500px; overflow-y: auto; margin-bottom: 20px;">';
            echo '<table class="widefat striped">';
            if ($skip_calculations_mode) {
            // Simplified table for direct price mode
                        echo '<thead>
                    <tr>
                        <th>' . esc_html__('Identifier', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('ID', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('Product Name', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('SKU', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('CSV Price (Applied)', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('Previous Price on Site', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                    </tr>
                </thead>';
            } else {
            // Full table for calculation mode
                        echo '<thead>
                    <tr>
                        <th>' . esc_html__('Identifier', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('ID', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('Product Name', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('SKU', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' . esc_html__('Base Price from CSV', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                        <th>' .
                    /* translators: %s: markup percentage value */
                    sprintf(esc_html__('After %s%% Markup', 'voxfor-advanced-price-management-for-woocommerce'), esc_html($markup_percentage)) . '</th>
                        <th>' .
                    /* translators: %s: VAT percentage value */
                    sprintf(esc_html__('Final Price (incl. %s%% VAT)', 'voxfor-advanced-price-management-for-woocommerce'), esc_html($vat_percentage)) . '</th>
                        <th>' . esc_html__('Previous Price on Site', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                    </tr>
                </thead>';
            }

            echo '<tbody>';
            foreach ($updated_products as $product) {
                echo '<tr>';
                echo '<td>' . esc_html($product['input_identifier']) . '</td>';
                echo '<td>' . esc_html($product['product_id']) . '</td>';
                echo '<td>' . esc_html($product['product_name']) . '</td>';
                echo '<td>' . esc_html($product['sku']) . '</td>';
                echo '<td>' . esc_html($product['original_price_from_file']) . '</td>';
                if (! $skip_calculations_mode) {
                    echo '<td>' . esc_html($product['price_after_markup']) . '</td>';
                    echo '<td>' . esc_html($product['final_price']) . '</td>';
                } else {
    // In skip mode, final_price = original_price_from_file
                }

                echo '<td>' . esc_html($product['old_wc_price']) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</div>';
        }

        if (!empty($skipped_products)) {
            echo '<div class="error notice notice-warning is-dismissible"><p>';
/* translators: %d: number of products skipped */
            printf(esc_html__('Skipped %d products!', 'voxfor-advanced-price-management-for-woocommerce'), count($skipped_products));
            echo '</p></div>';
            echo '<h2>' . esc_html__('Products Not Updated:', 'voxfor-advanced-price-management-for-woocommerce') . '</h2>';
            echo '<div class="skipped-products-table-wrapper" style="max-height: 500px; overflow-y: auto;">';
            echo '<table class="widefat striped">';
            echo '<thead>
                <tr>
                    <th>' . esc_html__('Identifier', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                    <th>' . esc_html__('SKU', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                    <th>' . esc_html__('Skip Reason', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                    <th>' . esc_html__('Original Price in File', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                    <th>' . esc_html__('Calculated Price (if calculated)', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                    <th>' . esc_html__('Previous Price on Site (if found)', 'voxfor-advanced-price-management-for-woocommerce') . '</th>
                </tr>
            </thead>';
            echo '<tbody>';
            foreach ($skipped_products as $product) {
                echo '<tr>';
                echo '<td>' . esc_html($product['input_identifier']) . '</td>';
                echo '<td>' . esc_html($product['sku']) . '</td>';
                echo '<td>' . esc_html($product['reason']) . '</td>';
                echo '<td>' . esc_html($product['original_price_from_file']) . '</td>';
                echo '<td>' . esc_html($product['calculated_new_price']) . '</td>';
                echo '<td>' . esc_html($product['old_wc_price']) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</div>';
        }

        if (empty($updated_products) && empty($skipped_products)) {
            echo '<div class="error notice notice-error is-dismissible"><p>';
            esc_html_e('No processing results found. The operation may have failed or there may be an issue with the uploaded file.', 'voxfor-advanced-price-management-for-woocommerce');
            echo '</p></div>';
        }

        // Clear the transients to avoid showing stale data
        delete_transient('vapm_updated_products');
        delete_transient('vapm_skipped_products');
    }

    public function renderExportProductsTable()
    {
        // Get products for export selection (only products with SKUs)
        $args = [
            'status' => 'publish',
            'limit' => 100, // Limit for performance
            'orderby' => 'name',
            'order' => 'ASC',
            'type' => ['simple', 'variable']
        ];
        $products = wc_get_products($args);
        if (empty($products)) {
            echo '<tr><td colspan="5">' . esc_html__('No products found.', 'voxfor-advanced-price-management-for-woocommerce') . '</td></tr>';
            return;
        }

        foreach ($products as $product) {
            $this->renderExportProductRow($product);
// Also show variations for variable products
            if ($product->get_type() === 'variable') {
                $variations = $product->get_available_variations();
                foreach ($variations as $variation_data) {
                    $variation = wc_get_product($variation_data['variation_id']);
                    if ($variation && $variation->get_sku()) {
        // Only show variations with SKU
                        $this->renderExportProductRow($variation, true);
                    }
                }
            }
        }
    }

    public function renderExportProductRow($product, $is_variation = false)
    {
        $product_id = $product->get_id();
        $product_name = $product->get_name();
        $sku = $product->get_sku();
        $current_price = $product->get_regular_price();
        $product_type = $product->get_type();
// Skip products without SKU
        if (empty($sku)) {
            return;
        }

        if ($is_variation) {
            $parent_product = wc_get_product($product->get_parent_id());
            if ($parent_product) {
                $product_name = '— ' . $parent_product->get_name() . ' - ' . $product->get_attribute_summary();
            }
        }
        ?>
        <tr>
            <td>
                <?php if ($product_type === 'variable' && ! $is_variation) :
                    ?>
                    <input type="checkbox" disabled style="opacity: 0.3;" title="<?php esc_attr_e('Variable products cannot be exported directly. Their variations will be included if they have SKUs.', 'voxfor-advanced-price-management-for-woocommerce'); ?>">
                    <?php
                else :
                    ?>
                    <input type="checkbox" class="export-product-checkbox" name="selected_products[]" value="<?php echo esc_attr($product_id); ?>">
                    <?php
                endif; ?>
            </td>
            <td><?php echo esc_html($product_name); ?></td>
            <td><?php echo esc_html($sku); ?></td>
            <td><?php echo esc_html(ucfirst($product_type)); ?></td>
            <td><?php echo wp_kses_post(wc_price($current_price)); ?></td>
        </tr>
        <?php
    }

    public function handleCsvExport()
    {
        // Verify nonce
        if (! isset($_POST['vapm_export_nonce_field']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['vapm_export_nonce_field'])), 'vapm_csv_export_nonce_action')) {
            wp_send_json_error(esc_html__('Security error. Please try again.', 'voxfor-advanced-price-management-for-woocommerce'));
        }

        // Check user capability
        if (! current_user_can('manage_woocommerce')) {
            wp_send_json_error(esc_html__('You do not have permission to perform this action.', 'voxfor-advanced-price-management-for-woocommerce'));
        }

        $export_type = isset($_POST['export_type']) ? sanitize_text_field(wp_unslash($_POST['export_type'])) : 'all';
        $products_to_export = [];

        // Increase execution time and memory for larger exports
        // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, Squiz.PHP.DiscouragedFunctions.Discouraged -- Required for large export processing
        @set_time_limit(300);
        // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, Squiz.PHP.DiscouragedFunctions.Discouraged -- Required for large export processing
        @ini_set('memory_limit', '256M');
        try {
            switch ($export_type) {
                case 'all':
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     $products_to_export = $this->getAllExportableProducts();

                    break;
                case 'selected':
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     $selected_products = isset($_POST['selected_products']) ? array_map('intval', wp_unslash($_POST['selected_products'])) : [];
                    if (empty($selected_products)) {
                        wp_send_json_error(esc_html__('No products selected for export.', 'voxfor-advanced-price-management-for-woocommerce'));
                    }
                    $products_to_export = $this->getSelectedProductsForExport($selected_products);

                    break;
            }

            if (empty($products_to_export)) {
                wp_send_json_error(esc_html__('No products found matching the export criteria.', 'voxfor-advanced-price-management-for-woocommerce'));
            }

            // Generate CSV content
            $csv_content = $this->generateCsvContent($products_to_export);
        // Create temporary file
            $filename = 'products-export-' . gmdate('Y-m-d-H-i-s') . '.csv';
            $upload_dir = wp_upload_dir();
            $file_path = trailingslashit($upload_dir['path']) . $filename;
        // Write CSV to file
            if (file_put_contents($file_path, $csv_content) === false) {
                wp_send_json_error(esc_html__('Failed to create export file.', 'voxfor-advanced-price-management-for-woocommerce'));
            }

            // Create download URL
            $download_url = trailingslashit($upload_dir['url']) . $filename;
            wp_send_json_success([
                'download_url' => $download_url,
                'filename' => $filename,
                'product_count' => count($products_to_export)
            ]);
        } catch (Exception $e) {
        /* translators: %s: error message from exception */
            wp_send_json_error(sprintf(esc_html__('Export failed: %s', 'voxfor-advanced-price-management-for-woocommerce'), esc_html($e->getMessage())));
        }
    }

    private function getAllExportableProducts()
    {
        $products = [];

        // Get all simple products with SKU
        $simple_products = wc_get_products([
            'status' => 'publish',
            'type' => 'simple',
            'limit' => -1,
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Required to filter products with SKU for export
            'meta_query' => [
                [
                    'key' => '_sku',
                    'value' => '',
                    'compare' => '!='
                ]
            ]
        ]);
        foreach ($simple_products as $product) {
            if ($product->get_sku()) {
                $products[] = [
                    'sku' => $product->get_sku(),
                    'price' => $product->get_regular_price(),
                    'name' => $product->get_name(),
                    'type' => 'simple'
                ];
            }
        }

        // Get all variable products and their variations with SKU
        $variable_products = wc_get_products([
            'status' => 'publish',
            'type' => 'variable',
            'limit' => -1
        ]);
        foreach ($variable_products as $variable_product) {
        // Add variable product itself if it has SKU
            if ($variable_product->get_sku()) {
                $products[] = [
                    'sku' => $variable_product->get_sku(),
                    'price' => $variable_product->get_regular_price(),
                    'name' => $variable_product->get_name(),
                    'type' => 'variable'
                ];
            }

            // Add variations with SKU
            $variations = $variable_product->get_available_variations();
            foreach ($variations as $variation_data) {
                $variation = wc_get_product($variation_data['variation_id']);
                if ($variation && $variation->get_sku()) {
                    $products[] = [
                        'sku' => $variation->get_sku(),
                        'price' => $variation->get_regular_price(),
                        'name' => $variable_product->get_name() . ' - ' . $variation->get_attribute_summary(),
                        'type' => 'variation'
                    ];
                }
            }
        }

        return $products;
    }

    private function getSelectedProductsForExport($selected_ids)
    {
        $products = [];
        foreach ($selected_ids as $product_id) {
            $product = wc_get_product(intval($product_id));
            if ($product && $product->get_sku()) {
                $name = $product->get_name();
                if ($product->get_type() === 'variation') {
                    $parent = wc_get_product($product->get_parent_id());
                    if ($parent) {
                        $name = $parent->get_name() . ' - ' . $product->get_attribute_summary();
                    }
                }

                $products[] = [
                    'sku' => $product->get_sku(),
                    'price' => $product->get_regular_price(),
                    'name' => $name,
                    'type' => $product->get_type()
                ];
            }
        }

        return $products;
    }



    private function generateCsvContent($products)
    {
        $csv_content = "SKU,Catalog Price\n";
        foreach ($products as $product) {
            $sku = str_replace('"', '""', $product['sku']);
        // Escape quotes
            $price = $product['price'] ?: '0';
            $csv_content .= '"' . $sku . '",' . $price . "\n";
        }

        return $csv_content;
    }

    public function enqueueAdminScripts($hook)
    {
        // Only load on our plugin's admin page
        if ('woocommerce_page_voxfor-advanced-price-management' !== $hook) {
            return;
        }

        // Enqueue jQuery (WordPress core)
        wp_enqueue_script('jquery');
// Register and enqueue admin styles
        wp_register_style(
            'vapm-admin-styles',
            false, // No external file, will use inline
            [],
            '1.1.2'
        );
        wp_enqueue_style('vapm-admin-styles');
// Add inline CSS
        wp_add_inline_style('vapm-admin-styles', $this->getAdminCss());
// Register and enqueue admin scripts
        wp_register_script(
            'vapm-admin-scripts',
            false, // No external file, will use inline
            [ 'jquery' ],
            '1.1.2',
            true
        );
        wp_enqueue_script('vapm-admin-scripts');
// Localize script with translatable strings
        wp_localize_script('vapm-admin-scripts', 'vapm_strings', [
            'choose_file' => esc_html__('Choose CSV File or Drop Here', 'voxfor-advanced-price-management-for-woocommerce'),
            'file_size' => esc_html__('File size: ', 'voxfor-advanced-price-management-for-woocommerce'),
            'csv_only' => esc_html__('Please select a CSV file only.', 'voxfor-advanced-price-management-for-woocommerce'),
            'direct_mode_desc' => esc_html__('Upload a CSV file with "SKU" and "Catalog Price" columns. The catalog prices will be used directly as final product prices without any calculations.', 'voxfor-advanced-price-management-for-woocommerce'),
            /* translators: 1: markup percentage, 2: VAT percentage */
            'calculation_mode_desc' => sprintf(esc_html__('Upload a CSV file with "SKU" and "Catalog Price" columns. Supports both simple products and variable product variations. Prices will be updated after adding %1$s%% markup and then %2$s%% VAT, with the final price rounded up to the nearest whole number.', 'voxfor-advanced-price-management-for-woocommerce'), esc_html(get_option('vapm_markup_percentage', 12)), esc_html(get_option('vapm_vat_percentage', 18))),
            'select_products' => esc_html__('Please select at least one product to export.', 'voxfor-advanced-price-management-for-woocommerce'),
            'generating' => esc_html__('Generating CSV...', 'voxfor-advanced-price-management-for-woocommerce'),
            'download_starting' => esc_html__('Download starting...', 'voxfor-advanced-price-management-for-woocommerce'),
            'export_failed' => esc_html__('Export failed: ', 'voxfor-advanced-price-management-for-woocommerce'),
            'unknown_error' => esc_html__('Unknown error', 'voxfor-advanced-price-management-for-woocommerce'),
            'network_error' => esc_html__('Export failed: Network error', 'voxfor-advanced-price-management-for-woocommerce')
        ]);
// Add inline JavaScript
        wp_add_inline_script('vapm-admin-scripts', $this->getAdminJs());
    }

    private function getAdminCss()
    {
        return '
            .no-sku-row {
                background-color: #ffebee !important;
            }
            .updated-product-row {
                background-color: #e8f5e8 !important;
            }
            .updated-product-row:hover {
                background-color: #d4edda !important;
            }
            #wpfooter {
                position: relative;
            }
            
            /* Modern table styling */
            .products-table-wrapper {
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                border: none !important;
            }
            .products-table-wrapper table {
                border-collapse: separate;
                border-spacing: 0;
            }
            .products-table-wrapper thead th {
                background: linear-gradient(95.45deg, #0082F8 0.64%, #1C40F2 98.23%);
                color: white;
                font-weight: 600;
                padding: 15px 12px;
                text-align: left;
                font-size: 14px;
                border: none;
                position: sticky;
                top: 0;
                z-index: 10;
            }
            .widefat thead tr th {
                color: #ffffff;
            }
            .products-table-wrapper tbody tr {
                transition: all 0.2s ease;
                border-bottom: 1px solid #f1f3f4;
            }
            .products-table-wrapper tbody tr:hover {
                background-color: #f8f9fb !important;
                transform: translateY(-1px);
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            }
            .products-table-wrapper tbody td {
                padding: 12px;
                border: none;
                vertical-align: middle;
                font-size: 14px;
            }
            .products-table-wrapper tbody tr:last-child td {
                border-bottom: none;
            }
            .products-table-wrapper input[type="checkbox"] {
                width: 18px;
                height: 18px;
                accent-color: #0082F8;
                cursor: pointer;
            }
            .price-calculation-preview h4 {
                font-size: 22px;
                margin: 15px 0px;
            }
            .price-calculation-preview p {
                font-size: 16px;
                margin: 10px 0px;
            }
            
            /* Results table header styling */
            .updated-products-table-wrapper .widefat thead tr th {
                color: #000;
            }

            .skipped-products-table-wrapper .widefat thead tr th {
                color: #000;
            }
        ';
    }

    private function getAdminJs()
    {
        return '
            // Settings tab price preview functionality
            function initSettingsPreview() {
                function updatePreview() {
                    var markup = parseFloat(jQuery("#vapm_markup_percentage").val()) || 0;
                    var vat = parseFloat(jQuery("#vapm_vat_percentage").val()) || 0;
                    var basePrice = 100;
                    
                    var afterMarkup = basePrice * (1 + markup / 100);
                    var afterVat = afterMarkup * (1 + vat / 100);
                    var finalPrice = Math.ceil(afterVat);
                    
                    jQuery("#markup-display").text(markup);
                    jQuery("#vat-display").text(vat);
                    jQuery("#after-markup").text(afterMarkup.toFixed(2));
                    jQuery("#after-vat").text(afterVat.toFixed(2));
                    jQuery("#final-price").text(finalPrice);
                }
                
                jQuery("#vapm_markup_percentage, #vapm_vat_percentage").on("input", updatePreview);
            }

            // CSV Import tab functionality
            function initCsvImport() {
                const fileInput = jQuery("#vapm_csv_file");
                const fileLabel = jQuery("#file-label");
                const fileInfo = jQuery("#file-info");
                const labelElement = jQuery("label[for=\"vapm_csv_file\"]").last();
                
                function resetFileInput() {
                    fileLabel.html("<svg style=\"width: 24px; height: 24px; margin-right: 8px; fill: currentColor;\" viewBox=\"0 0 24 24\"><path d=\"M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z\" /></svg>" + vapm_strings.choose_file);
                    fileInfo.hide();
                    labelElement.css({
                        "background": "linear-gradient(95.45deg, #0082F8 0.64%, #1C40F2 98.23%)",
                        "border-color": "transparent"
                    });
                }
                
                // Handle file selection
                fileInput.on("change", function() {
                    const file = this.files[0];
                    if (file) {
                        fileLabel.html("<svg style=\"width: 24px; height: 24px; margin-right: 8px; fill: currentColor;\" viewBox=\"0 0 24 24\"><path d=\"M21,7L9,19L3.5,13.5L4.91,12.09L9,16.17L19.59,5.59L21,7Z\" /></svg>" + file.name);
                        fileInfo.html(vapm_strings.file_size + (file.size / 1024).toFixed(1) + " KB").show();
                        labelElement.css({
                            "background": "linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%)",
                            "border-color": "#56ab2f"
                        });
                    } else {
                        resetFileInput();
                    }
                });
                
                // Drag and drop functionality
                labelElement.on("dragover dragenter", function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    jQuery(this).css({
                        "border-color": "#0082F8",
                        "background": "linear-gradient(95.45deg, rgba(0, 130, 248, 0.1) 0.64%, rgba(28, 64, 242, 0.1) 98.23%)",
                        "color": "#0082F8"
                    });
                });
                
                labelElement.on("dragleave", function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (!fileInput[0].files.length) {
                        resetFileInput();
                    }
                });
                
                labelElement.on("drop", function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const files = e.originalEvent.dataTransfer.files;
                    if (files.length > 0) {
                        const file = files[0];
                        if (file.type === "text/csv" || file.name.toLowerCase().endsWith(".csv")) {
                            fileInput[0].files = files;
                            fileInput.trigger("change");
                        } else {
                            alert(vapm_strings.csv_only);
                            resetFileInput();
                        }
                    }
                });
                
                // CSV description update based on skip calculations
                function updateDescription() {
                    var isChecked = jQuery("#skip-calculations").is(":checked");
                    
                    if (isChecked) {
                        jQuery("#csv-description p").html(vapm_strings.direct_mode_desc);
                    } else {
                        jQuery("#csv-description p").html(vapm_strings.calculation_mode_desc);
                    }
                }
                
                jQuery("#skip-calculations").change(updateDescription);
            }

            // CSV Export tab functionality  
            function initCsvExport() {
                // Handle export type radio button changes
                jQuery("input[name=\"export_type\"]").change(function() {
                    var exportType = jQuery(this).val();
                    jQuery("#product-selection").toggle(exportType === "selected");
                });
                
                // Select/Unselect all for export
                jQuery("#select-all-export").change(function() {
                    jQuery(".export-product-checkbox").prop("checked", this.checked);
                });
                
                jQuery("#unselect-all-export").click(function() {
                    jQuery(".export-product-checkbox").prop("checked", false);
                    jQuery("#select-all-export").prop("checked", false);
                });
                
                // Handle export button click
                jQuery("#export-csv-btn").click(function() {
                    var exportType = jQuery("input[name=\"export_type\"]:checked").val();
                    var formData = new FormData();
                    
                    formData.append("action", "vapm_export_csv");
                    formData.append("vapm_export_nonce_field", jQuery("#vapm_export_nonce_field").val());
                    formData.append("export_type", exportType);
                    
                    if (exportType === "selected") {
                        var selectedProducts = [];
                        jQuery(".export-product-checkbox:checked").each(function() {
                            selectedProducts.push(jQuery(this).val());
                        });
                        
                        if (selectedProducts.length === 0) {
                            alert(vapm_strings.select_products);
                            return;
                        }
                        
                        selectedProducts.forEach(function(productId) {
                            formData.append("selected_products[]", productId);
                        });
                    }
                    
                    // Show progress
                    jQuery("#export-csv-btn").prop("disabled", true);
                    jQuery("#export-progress").show();
                    jQuery("#export-status").text(vapm_strings.generating);
                    
                    // Send AJAX request
                    jQuery.ajax({
                        url: ajaxurl,
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {
                                jQuery("#export-status").text(vapm_strings.download_starting);
                                
                                // Create download link and trigger download
                                var link = document.createElement("a");
                                link.href = response.data.download_url;
                                link.download = response.data.filename;
                                document.body.appendChild(link);
                                link.click();
                                document.body.removeChild(link);
                                
                                setTimeout(function() {
                                    jQuery("#export-progress").hide();
                                    jQuery("#export-csv-btn").prop("disabled", false);
                                }, 2000);
                            } else {
                                alert(vapm_strings.export_failed + (response.data || vapm_strings.unknown_error));
                                jQuery("#export-progress").hide();
                                jQuery("#export-csv-btn").prop("disabled", false);
                            }
                        },
                        error: function() {
                            alert(vapm_strings.network_error);
                            jQuery("#export-progress").hide();
                            jQuery("#export-csv-btn").prop("disabled", false);
                        }
                    });
                });
            }

            // Direct Update tab functionality
            function initDirectUpdate() {
                // Select/Unselect all functionality
                jQuery("#select-all").change(function() {
                    jQuery(".product-checkbox").prop("checked", this.checked);
                });
                
                jQuery("#unselect-all").click(function() {
                    jQuery(".product-checkbox").prop("checked", false);
                    jQuery("#select-all").prop("checked", false);
                });
            }

            // Initialize all functionality when document is ready
            jQuery(document).ready(function() {
                initSettingsPreview();
                initCsvImport();
                initCsvExport();
                initDirectUpdate();
            });
        ';
    }
}

// Initialize the plugin
$voxfor_price_management = new VoxforAdvancedPriceManagement();
