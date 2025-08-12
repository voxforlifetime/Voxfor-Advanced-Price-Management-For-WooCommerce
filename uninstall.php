<?php

/**
 * Fired when the plugin is uninstalled.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Voxfor_Advanced_Price_Management
 */

// If uninstall not called from WordPress, then exit.
if (! defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Clean up any options or transients created by the plugin
delete_transient('vapm_updated_products');
delete_transient('vapm_skipped_products');

// Note: We're not deleting any product data as that would be destructive
// We're only cleaning up temporary data used by the plugin itself
