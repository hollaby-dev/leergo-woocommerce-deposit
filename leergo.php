<?php
/**
 * Plugin Name: Leergo: Pfand & Bottle Deposit for WooCommerce
 * Plugin URI: https://hollaby.com/leergo/
 * Description: Adds the legal deposit on drinks containers to the cart, the order, the e-mails and a monthly export, with the amounts of each country kept up to date.
 * Version: 0.1.0
 * Requires at least: 7.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 11.2
 * WC tested up to: 11.3
 * Author: Hollaby
 * Author URI: https://hollaby.com/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: leergo
 * Domain Path: /core/languages
 *
 * Source file of the plugin: tools/woo-build.ts renames the namespace of the shared core
 * (Cfb\Consigne) for this plugin, embeds the core, its loader and the rule bundle, and
 * zips the result (docs/03-woocommerce.md 3.9).
 *
 * @package Cfb\Consigne
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/core/autoload.php';

\Cfb\Consigne\Plugin::boot(
	array(
		'file'       => __FILE__,
		'obligation' => 'consigne',
		'prefix'     => 'cfb_consigne',
		'name'       => 'Leergo',
		'site'       => 'https://hollaby.com/leergo/',
		'help'       => array(
			'en' => 'https://hollaby.com/leergo/en/help/',
			'de' => 'https://hollaby.com/leergo/de/help/',
		),
		'bundle'     => __DIR__ . '/rules/rules.bundle.json',
		'setup'      => true,
	)
);
