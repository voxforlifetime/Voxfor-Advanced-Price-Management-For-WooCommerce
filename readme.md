# Voxfor Advanced Price Management for WooCommerce

Transform your WooCommerce pricing workflow with advanced CSV import/export, bulk updates, intelligent markup calculations, and professional price management tools.

[![WordPress Plugin](https://img.shields.io/badge/WordPress-Plugin-blue.svg)](https://wordpress.org/plugins/voxfor-advanced-price-management-for-woocommerce/)
[![WooCommerce Compatible](https://img.shields.io/badge/WooCommerce-8.0%2B-96588a.svg)](https://woocommerce.com/)
[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)](https://php.net/)

## Quick Links

- [Official Website](https://www.voxfor.com/voxfor-advanced-price-management-for-woocommerce.php)
- [Download Plugin](https://wordpress.org/plugins/voxfor-advanced-price-management-for-woocommerce/)
- [Documentation](https://www.voxfor.com/voxfor-advanced-price-management-for-woocommerce.php#documentation)
- [Watch Full Video Guide](https://www.youtube.com/watch?v=quWNwQClFKw)

## Plugin Screenshots

**Main Dashboard Interface**
![Plugin Dashboard](https://ps.w.org/voxfor-advanced-price-management-for-woocommerce/assets/Screenshot-1.png?rev=3341617)

**CSV Import/Export Feature**
![CSV Import Export](https://ps.w.org/voxfor-advanced-price-management-for-woocommerce/assets/Screenshot-2.png?rev=3341617)

**Direct Product Management**
![Direct Product Management](https://ps.w.org/voxfor-advanced-price-management-for-woocommerce/assets/Screenshot-3.png?rev=3341617)

**Price Calculation Preview**
![Price Calculation](https://ps.w.org/voxfor-advanced-price-management-for-woocommerce/assets/Screenshot-4.png?rev=3341617)

**Settings and Configuration**
![Settings Panel](https://ps.w.org/voxfor-advanced-price-management-for-woocommerce/assets/Screenshot-5.png?rev=3341617)

## Overview

Voxfor Advanced Price Management for WooCommerce is the ultimate pricing solution for store owners, wholesalers, and retailers who demand powerful, flexible, and efficient pricing workflows. Whether you're managing hundreds or thousands of products, this plugin revolutionizes your pricing operations with enterprise-grade tools.

**Perfect for:**
- E-commerce stores with extensive product catalogs
- Wholesale businesses with complex pricing structures
- Retailers managing seasonal price adjustments
- Distributors handling multiple supplier price lists
- International stores requiring VAT/tax calculations

Transform your pricing workflow from tedious manual updates to automated, intelligent price management. Eliminate spreadsheet frustrations and embrace streamlined pricing operations that save hours while minimizing errors.

The plugin features a modern, intuitive interface that simplifies complex pricing operations. With real-time previews, intelligent calculations, and comprehensive reporting, you maintain complete control over your product pricing strategy.

## Key Features

### Advanced CSV Management
- **Drag & Drop Import**: Intelligent file validation with error detection
- **Comprehensive Export**: Full backup and analysis capabilities
- **International Support**: UTF-8 encoding for global character sets
- **Smart Reporting**: Detailed processing reports with error tracking

### Direct Product Management
- **Intuitive Bulk Selection**: Advanced search and filtering capabilities
- **Real-time Calculations**: Live price preview before applying changes
- **Product Type Support**: Simple products and variable product variations
- **Professional Interface**: Organized tabbed workflow for efficiency

### Intelligent Price Calculations
- **Configurable Markup**: Percentage-based pricing with instant preview
- **Flexible VAT/Tax**: International compliance with automated calculations
- **Formula Transparency**: Real-time breakdown of calculation methods
- **Change Tracking**: Session-based monitoring of price modifications

### Smart Product Handling
- **Intelligent SKU Management**: Advanced generation and matching algorithms
- **Product Type Detection**: Automatic identification of simple/variable/grouped products
- **Session Protection**: Prevents accidental duplicate updates
- **HPOS Compatibility**: Full support for WooCommerce High-Performance Order Storage

### Professional User Experience
- **Modern Design**: Responsive interface with intuitive navigation
- **Visual Feedback**: Clear progress indicators and status updates
- **Comprehensive Error Handling**: Helpful guidance and troubleshooting
- **Internationalization Ready**: Full translation support for global use

## System Requirements

- **WordPress**: Version 6.0 or higher
- **WooCommerce**: Version 8.0 or higher
- **PHP**: Version 7.4 or higher
- **Browser**: Modern browsers with JavaScript enabled

## Installation

### Automatic Installation (Recommended)
1. Access your WordPress admin dashboard
2. Navigate to **Plugins → Add New**
3. Search for "Voxfor Advanced Price Management"
4. Click **Install Now** followed by **Activate**
5. Go to **WooCommerce → Price Management** to begin

### Manual Installation
1. Download the plugin ZIP file
2. Upload the `voxfor-advanced-price-management` folder to `/wp-content/plugins/`
3. Activate the plugin via the **Plugins** screen in WordPress
4. Navigate to **WooCommerce → Price Management** to configure

### Getting Started
After installation, access the plugin through **WooCommerce → Price Management**. The interface provides two primary sections:
- **CSV Import/Export**: Bulk price updates via CSV files
- **Direct Management**: Individual product selection and updates

## Frequently Asked Questions

### What CSV format is required?
The CSV file must include at least two columns: `SKU` and `Catalog Price`. SKUs should match your WooCommerce product SKUs exactly. Additional columns are ignored, allowing you to use existing supplier price lists without modification. UTF-8 encoding is supported for international characters.

### How do markup and VAT calculations function?
The plugin uses the formula: `Final Price = (Catalog Price + Markup%) + VAT%`. Configure both percentages in settings with real-time preview before applying changes. Example: $100 catalog price with 20% markup and 10% VAT becomes $132.

### Can variable products be updated?
Yes! The plugin supports both simple products and variable product variations. Update individual variations using their specific SKUs for granular pricing control.

### What happens with unmatched SKUs?
Products with unmatched SKUs are automatically skipped and listed in the detailed report. The plugin only updates existing products, never creates new ones, preserving your catalog structure.

### Can price changes be undone?
While there's no automatic undo feature, export your current prices via CSV before bulk changes to create a backup for re-import if needed. The plugin tracks products updated during each session.

### Is it compatible with other WooCommerce extensions?
Yes, the plugin integrates seamlessly with standard WooCommerce pricing and most themes/extensions. It supports WooCommerce High-Performance Order Storage (HPOS) and follows WordPress coding standards.

### How are international characters handled in SKUs?
Full UTF-8 encoding support with intelligent SKU generation that converts special characters to URL-friendly formats (e.g., "Ñoño" becomes "nono") while maintaining accurate product matching.

### Can I preview changes before applying?
Absolutely! Both CSV import and direct management interfaces provide real-time previews of price calculations, showing exactly what new prices will be before confirmation.

## Changelog

### Version 1.1.2
- Added session tracking with visual indicators for updated products
- Prevented duplicate updates during single sessions
- Added "Price Increase" column showing calculated increases
- Improved SKU format to lowercase-with-dash (e.g., sing-161)
- Added session counter and manual session clearing
- Enhanced CSV import interface with format guidance
- Disabled checkboxes for variable products (only variations editable)

### Version 1.1.1
- Added WooCommerce High-Performance Order Storage (HPOS) compatibility
- Made base price field non-editable in Direct Update interface
- Filtered out external and grouped products from Direct Update view

### Version 1.1.0
- Added configurable markup and VAT settings (no longer hardcoded)
- Added Direct Product Management with selection and tabbed UI
- Enabled real-time calculation and visual preview
- Improved product selection UI with Select All functionality
- Enhanced support for simple and variation products

### Version 1.0.1
- Improved error handling and CSV compatibility
- Enhanced UTF-8 encoding and variable product support

### Version 1.0.0
- Initial release with basic CSV import and variation support

## Support & Documentation

For comprehensive documentation, tutorials, and support resources, visit our [official website](https://www.voxfor.com/voxfor-advanced-price-management-for-woocommerce.php). Watch our complete video guide to get started quickly and efficiently.

---

**Ready to revolutionize your WooCommerce pricing workflow?** [Download now](https://wordpress.org/plugins/voxfor-advanced-price-management-for-woocommerce/) and experience professional price management at its finest.
