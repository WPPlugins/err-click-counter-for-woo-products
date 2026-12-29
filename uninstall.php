<?php
/**
 * Uninstall Script for Click Counter for Woo Products
 *
 * This file is executed when the plugin is uninstalled (deleted) from the WordPress admin.
 *
 * @package ErrClickCounterForWooProducts
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

delete_option( 'errplugin_click_counter_options' );

global $wpdb;
$meta_key = '_product_click_count';

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query( $wpdb->prepare( 
    "DELETE FROM {$wpdb->postmeta} WHERE meta_key = %s", 
    $meta_key 
) );

// Clean up rate-limit and cooldown transients created by the plugin.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
        $wpdb->esc_like( '_transient_errccfwp_' ) . '%',
        $wpdb->esc_like( '_transient_timeout_errccfwp_' ) . '%'
    )
);