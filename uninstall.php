<?php
/**
 * Uninstall Script for Click Counter for Woo Products
 *
 * This file is executed when the plugin is uninstalled (deleted) from the WordPress admin.
 *
 * @package ErrClickCounterForWooProducts
 */

// Bỏ qua cảnh báo biến toàn cục
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

delete_option( 'errplugin_click_counter_options' );

global $wpdb;
$meta_key = '_product_click_count';

$all_posts_with_meta = get_posts( array(
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'meta_key'       => $meta_key,
    'fields'         => 'ids',
) );

if ( ! empty( $all_posts_with_meta ) ) {
    foreach ( $all_posts_with_meta as $post_id ) {
        delete_post_meta( $post_id, $meta_key );
    }
}