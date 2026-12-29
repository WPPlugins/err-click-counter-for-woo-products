<?php
/**
 * Plugin Name:         Click Counter for Woo Products
 * Description:         Tracks and displays the number of clicks on WooCommerce product buttons (e.g., 'Add to cart', external product links).
 * Version:             1.27.3
 * Requires at least:   5.2
 * Requires PHP:        7.4
 * Requires Plugins:    woocommerce
 * Author:              Chout
 * Author URI:          https://profiles.wordpress.org/nmtnguyen56/
 * License:             GPLv2 or later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:         err-click-counter-for-woo-products
 * Domain Path:         /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// REWRITTEN: Use a unique and longer prefix for all constants.
define( 'ERRCCFWP_SETTINGS_SLUG', 'err-click-counter-settings' );
define( 'ERRCCFWP_OPTION_NAME', 'errplugin_click_counter_options' );
define( 'ERRCCFWP_VERSION', '1.27.3' );

add_action('admin_menu', 'errplugin_click_counter_add_settings_page');
function errplugin_click_counter_add_settings_page() {
    add_options_page(
        __('Click Counter Settings', 'err-click-counter-for-woo-products'),
        __('Click Counter', 'err-click-counter-for-woo-products'),
        'manage_options',
        ERRCCFWP_SETTINGS_SLUG,
        'errplugin_click_counter_render_settings_page'
    );
}

add_action('admin_init', 'errplugin_click_counter_register_settings');
function errplugin_click_counter_register_settings() {
    register_setting(
        'errplugin_click_counter_settings_group',
        ERRCCFWP_OPTION_NAME,
        'errplugin_click_counter_sanitize_options'
    );

    add_settings_section(
        'errplugin_click_counter_label_section',
        __('Display Label Settings', 'err-click-counter-for-woo-products'),
        null,
        ERRCCFWP_SETTINGS_SLUG
    );

    add_settings_field(
        'errplugin_click_counter_normal_product_label_field',
        __('Custom Label for Normal Product Actions', 'err-click-counter-for-woo-products'),
        'errplugin_click_counter_normal_product_label_field_render',
        ERRCCFWP_SETTINGS_SLUG,
        'errplugin_click_counter_label_section',
        array('label_for' => 'errplugin_normal_product_label')
    );

    add_settings_field(
        'errplugin_click_counter_label_type_field',
        __('Choose Label for External Product', 'err-click-counter-for-woo-products'),
        'errplugin_click_counter_label_type_field_render',
        ERRCCFWP_SETTINGS_SLUG,
        'errplugin_click_counter_label_section', 
        array('label_for' => 'errplugin_label_type')
    );
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'errplugin_click_counter_add_settings_action_link' );
function errplugin_click_counter_add_settings_action_link( $links ) {
    $settings_url = admin_url( 'options-general.php?page=' . ERRCCFWP_SETTINGS_SLUG );

    $settings_link = array(
        '<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Settings', 'err-click-counter-for-woo-products' ) . '</a>'
    );

    return array_merge( $settings_link, $links ); 
}

function errplugin_click_counter_sanitize_options($input) {
    $new_input = array();

    if ( ! is_array( $input ) ) {
        $input = array();
    }

    if ( isset( $input['normal_product_label'] ) && is_scalar( $input['normal_product_label'] ) ) {
        $label = sanitize_text_field( (string) $input['normal_product_label'] );
        $new_input['normal_product_label'] = function_exists( 'mb_substr' ) ? mb_substr( $label, 0, 100 ) : substr( $label, 0, 100 );
    } else {
        $new_input['normal_product_label'] = 'Added to cart:';
    }

    $allowed_labels = array( 'downloads', 'clicks' );
    if ( isset( $input['label_type'] ) && is_string( $input['label_type'] ) && in_array( $input['label_type'], $allowed_labels, true ) ) {
        $new_input['label_type'] = $input['label_type'];
    } else {
        $new_input['label_type'] = 'clicks';
    }

    return $new_input;
}

function errplugin_click_counter_normal_product_label_field_render() {
    $options = get_option(ERRCCFWP_OPTION_NAME);
    $normal_product_label = isset($options['normal_product_label']) ? $options['normal_product_label'] : __('Added to cart:', 'err-click-counter-for-woo-products');
    ?>
    <input type="text" id="errplugin_normal_product_label" 
           name="errplugin_click_counter_options[normal_product_label]" 
           value="<?php echo esc_attr($normal_product_label); ?>" 
           class="regular-text" />
    <p class="description">
        <?php esc_html_e('Enter the custom label for simple, variable, or grouped products. Example: "Added to cart:" or "Popularity:".', 'err-click-counter-for-woo-products'); ?>
    </p>
    <?php
}

function errplugin_click_counter_label_type_field_render() {
    $options = get_option(ERRCCFWP_OPTION_NAME);
    $current_label_type = isset($options['label_type']) ? $options['label_type'] : 'clicks';
    ?>
    <select id="errplugin_label_type" name="errplugin_click_counter_options[label_type]">
        <option value="clicks" <?php selected($current_label_type, 'clicks'); ?>>
            <?php esc_html_e('Clicks', 'err-click-counter-for-woo-products'); ?>
        </option>
        <option value="downloads" <?php selected($current_label_type, 'downloads'); ?>>
            <?php esc_html_e('Downloads', 'err-click-counter-for-woo-products'); ?>
        </option>
    </select>
    <p class="description">
        <?php esc_html_e('Select the label you want to display before the count for "External product".', 'err-click-counter-for-woo-products'); ?>
    </p>
    <?php
}

function errplugin_click_counter_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div id="err-click-counter-for-woo-products">
        <div>
            <h1><?php echo esc_html(get_admin_page_title()); ?><span class="author">by <a href="https://profiles.wordpress.org/nmtnguyen56/" target="_blank" rel="noopener noreferrer">Err</a></span><span class="donate"><?php errplugin_donate_link_html(); ?></span></h1>
            <form id="err-click-counter-settings-form" method="post" action="options.php"> 
                <?php
                settings_fields('errplugin_click_counter_settings_group'); 
                do_settings_sections(ERRCCFWP_SETTINGS_SLUG);
                submit_button(__('Save Settings', 'err-click-counter-for-woo-products'));
                ?>
            </form>
        </div>
    </div>
<?php }

add_action('admin_enqueue_scripts', 'errplugin_click_counter_admin_settings_scripts');
function errplugin_click_counter_admin_settings_scripts($hook_suffix) {

	$is_settings_page     = ( 'settings_page_' . ERRCCFWP_SETTINGS_SLUG === $hook_suffix );
	$is_plugins_page      = ( 'plugins.php' === $hook_suffix );
	$screen               = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$is_product_list_page = ( 'edit.php' === $hook_suffix && $screen && 'product' === $screen->post_type );

	if ( ! $is_settings_page && ! $is_plugins_page && ! $is_product_list_page ) {
		return;
	}

    if ( $is_product_list_page && errplugin_click_counter_user_can_edit_clicks() ) {
        wp_enqueue_script(
            'errccfwp-admin-quick-edit-script',
            plugins_url( 'assets/js/err-click-counter-for-woo-products-quick-edit.js', __FILE__ ),
            array( 'jquery', 'inline-edit-post' ),
            ERRCCFWP_VERSION,
            true
        );
    }

    if ( $is_settings_page ) {
        wp_enqueue_style(
            'errccfwp-admin-settings-styles',
            plugins_url( 'assets/css/err-click-counter-for-woo-products-admin-settings.css', __FILE__ ),
            array(),
            ERRCCFWP_VERSION
        );

        wp_enqueue_script(
            'errccfwp-admin-settings-script',
            plugins_url( 'assets/js/err-click-counter-for-woo-products-admin-settings.js', __FILE__ ),
            array('jquery'),
            ERRCCFWP_VERSION,
            true
        );

        wp_localize_script('errccfwp-admin-settings-script', 'ErrAdminSettings', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('errplugin_click_counter_settings_nonce'),
            'saving_text' => __('Saving...', 'err-click-counter-for-woo-products'),
            'saved_text'  => __('Settings Saved!', 'err-click-counter-for-woo-products'),
            'error_text'  => __('Error saving settings.', 'err-click-counter-for-woo-products'),
        ));
    }

    // Styles for the donate link on the plugins page.
    if ( $is_plugins_page ) {
        $donate_css = "
            .err-donate-link {
                font-weight: bold;
                background: linear-gradient(90deg, #0066ff, #00a1ff, rgb(255, 0, 179), #0066ff);
                background-size: 200% auto;
                color: #fff;
                -webkit-background-clip: text;
                -moz-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                animation: errGradientText 2s linear infinite;
            }
            @keyframes errGradientText {
                to { background-position: -200% center; }
            }";
        wp_add_inline_style( 'errccfwp-admin-settings-styles', $donate_css );
    }
}

add_action('wp_ajax_errplugin_click_counter_settings_save', 'errplugin_click_counter_settings_handle_save');
function errplugin_click_counter_settings_handle_save() {
    check_ajax_referer('errplugin_click_counter_settings_nonce', 'nonce');

    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => __('You do not have permission to save settings.', 'err-click-counter-for-woo-products')), 403);
        return;
    }

    $options_to_save = array();
    $has_settings    = false;

    if ( isset( $_POST['normal_product_label'] ) || isset( $_POST['label_type'] ) ) {
        $has_settings = true;
        if ( isset( $_POST['normal_product_label'] ) && is_string( $_POST['normal_product_label'] ) ) {
            $options_to_save['normal_product_label'] = sanitize_text_field( wp_unslash( $_POST['normal_product_label'] ) );
        }
        if ( isset( $_POST['label_type'] ) && is_string( $_POST['label_type'] ) ) {
            $options_to_save['label_type'] = sanitize_key( wp_unslash( $_POST['label_type'] ) );
        }
    }

    if ( $has_settings ) {
        $sanitized_options = errplugin_click_counter_sanitize_options( $options_to_save );
        $updated = update_option( ERRCCFWP_OPTION_NAME, $sanitized_options );

        if ( $updated ) {
            wp_send_json_success( array( 'message' => __( 'Settings saved successfully.', 'err-click-counter-for-woo-products' ) ) );
        } else {
            $current_options = get_option( ERRCCFWP_OPTION_NAME );
            if ( $current_options === $sanitized_options ) {
                wp_send_json_success( array(
                    'status'  => 'no_change',
                    'message' => __( 'Settings are already up to date.', 'err-click-counter-for-woo-products' ),
                ) );
            } else {
                wp_send_json_error( array( 'message' => __( 'Could not save settings. Please try again.', 'err-click-counter-for-woo-products' ) ) );
            }
        }
    } else {
        wp_send_json_error( array( 'message' => __( 'No settings data received.', 'err-click-counter-for-woo-products' ) ) );
    }
    wp_die();
}

add_filter( 'manage_edit-product_columns', 'errplugin_add_product_clicks_column' );
function errplugin_add_product_clicks_column( $columns ) {
    $new_columns = array();

    foreach ( $columns as $key => $value ) {
        $new_columns[$key] = $value;
        if ( $key === 'price' ) { 
            $new_columns['product_clicks'] = esc_html__( 'Clicks', 'err-click-counter-for-woo-products' );
        }
    }
    if ( !isset($new_columns['product_clicks']) ) {
        $new_columns['product_clicks'] = esc_html__( 'Clicks', 'err-click-counter-for-woo-products' );
    }

    return $new_columns;
}

add_action( 'manage_product_posts_custom_column', 'errplugin_display_product_clicks_column_content', 10, 2 );
function errplugin_display_product_clicks_column_content( $column_name, $product_id ) {
    if ( $column_name === 'product_clicks' ) {
        $click_count = get_post_meta( $product_id, '_product_click_count', true );
        $count       = ! empty( $click_count ) ? absint( $click_count ) : 0;
        echo '<span class="errccfwp-click-count-value" data-click-count="' . esc_attr( $count ) . '">' . esc_html( $count ) . '</span>';
    }
}

/**
 * Check whether the current user can manually edit product click counts.
 *
 * Allows WordPress Administrators (manage_options) and WooCommerce Shop Managers (manage_woocommerce),
 * plus object-level edit capability when a product ID is specified.
 *
 * @param int $product_id Optional product ID to check object-level edit permission.
 * @return bool
 */
function errplugin_click_counter_user_can_edit_clicks( $product_id = 0 ) {
    if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'manage_options' ) ) {
        return false;
    }

    $product_id = absint( $product_id );
    if ( $product_id > 0 && ! current_user_can( 'edit_post', $product_id ) ) {
        return false;
    }

    return true;
}

/**
 * Set product click count to a specific non-negative integer and invalidate meta cache.
 *
 * @param int $product_id  Product ID to update.
 * @param int $click_count New click count (clamped to >= 0).
 * @return int|false Updated click count or false on invalid product.
 */
function errplugin_set_product_clicks( $product_id, $click_count ) {
    $product_id = absint( $product_id );
    if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
        return false;
    }

    $click_count = max( 0, intval( $click_count ) );
    update_post_meta( $product_id, '_product_click_count', $click_count );
    wp_cache_delete( $product_id, 'post_meta' );

    return $click_count;
}

/**
 * Register a sidebar meta box on the Product Edit screen to edit click counts.
 * Works across all product types (simple, variable, grouped, external).
 *
 * @param WP_Post $post Current product post object.
 */
add_action( 'add_meta_boxes_product', 'errplugin_add_product_click_count_meta_box' );
function errplugin_add_product_click_count_meta_box( $post ) {
    $post_id = ( $post instanceof WP_Post ) ? $post->ID : 0;
    if ( ! errplugin_click_counter_user_can_edit_clicks( $post_id ) ) {
        return;
    }

    add_meta_box(
        'errccfwp_product_click_count_box',
        esc_html__( 'Click Counter', 'err-click-counter-for-woo-products' ),
        'errplugin_render_product_click_count_meta_box',
        'product',
        'side',
        'default'
    );
}

/**
 * Render the Click Counter meta box on the Product Edit screen.
 *
 * @param WP_Post $post Current product post object.
 */
function errplugin_render_product_click_count_meta_box( $post ) {
    if ( ! ( $post instanceof WP_Post ) || ! errplugin_click_counter_user_can_edit_clicks( $post->ID ) ) {
        return;
    }

    $click_count = absint( get_post_meta( $post->ID, '_product_click_count', true ) );
    wp_nonce_field( 'errccfwp_save_product_click_count', 'errccfwp_click_count_nonce', false );
    ?>
    <p>
        <label for="errccfwp_product_click_count">
            <strong><?php esc_html_e( 'Click Count', 'err-click-counter-for-woo-products' ); ?></strong>
        </label>
    </p>
    <p>
        <input
            type="number"
            id="errccfwp_product_click_count"
            name="errccfwp_product_click_count"
            value="<?php echo esc_attr( $click_count ); ?>"
            min="0"
            step="1"
            class="widefat"
        />
    </p>
    <p class="description">
        <?php esc_html_e( 'Edit or reset the click count for this product. Enter 0 to reset.', 'err-click-counter-for-woo-products' ); ?>
    </p>
    <?php
}

/**
 * Save the Click Counter meta box value when a product is saved.
 *
 * @param int     $post_id Product post ID.
 * @param WP_Post $post    Product post object.
 */
add_action( 'save_post_product', 'errplugin_save_product_meta_box_click_count', 20, 2 );
function errplugin_save_product_meta_box_click_count( $post_id, $post ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
        return;
    }

    if ( ! ( $post instanceof WP_Post ) || 'product' !== $post->post_type ) {
        return;
    }

    if (
        ! isset( $_POST['errccfwp_click_count_nonce'] ) ||
        ! is_string( $_POST['errccfwp_click_count_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['errccfwp_click_count_nonce'] ) ), 'errccfwp_save_product_click_count' )
    ) {
        return;
    }

    if ( ! errplugin_click_counter_user_can_edit_clicks( $post_id ) ) {
        return;
    }

    if ( ! isset( $_POST['errccfwp_product_click_count'] ) || ! is_scalar( $_POST['errccfwp_product_click_count'] ) ) {
        return;
    }

    $raw_value = trim( sanitize_text_field( wp_unslash( (string) $_POST['errccfwp_product_click_count'] ) ) );
    if ( '' === $raw_value ) {
        $click_count = 0;
    } elseif ( is_numeric( $raw_value ) ) {
        $click_count = max( 0, intval( $raw_value ) );
    } else {
        return;
    }

    errplugin_set_product_clicks( $post_id, $click_count );
}

/**
 * Render the Clicks input inside WooCommerce Product Quick Edit.
 */
add_action( 'woocommerce_product_quick_edit_end', 'errplugin_render_product_quick_edit_click_count' );
function errplugin_render_product_quick_edit_click_count() {
    if ( ! errplugin_click_counter_user_can_edit_clicks() ) {
        return;
    }
    ?>
    <br class="clear" />
    <label class="errccfwp_click_count_field">
        <span class="title"><?php esc_html_e( 'Clicks', 'err-click-counter-for-woo-products' ); ?></span>
        <span class="input-text-wrap">
            <input type="number" name="errccfwp_product_click_count" class="text errccfwp_product_click_count" min="0" step="1" value="" />
        </span>
    </label>
    <br class="clear" />
    <?php
    wp_nonce_field( 'errccfwp_quick_edit_click_count', 'errccfwp_quick_edit_nonce', false );
}

/**
 * Save the Clicks input when a product is saved via Quick Edit.
 *
 * @param WC_Product $product Product object being saved.
 */
add_action( 'woocommerce_product_quick_edit_save', 'errplugin_save_product_quick_edit_click_count' );
function errplugin_save_product_quick_edit_click_count( $product ) {
    if ( ! is_a( $product, 'WC_Product' ) ) {
        return;
    }

    $product_id = $product->get_id();
    if ( ! errplugin_click_counter_user_can_edit_clicks( $product_id ) ) {
        return;
    }

    if (
        ! isset( $_POST['errccfwp_quick_edit_nonce'] ) ||
        ! is_string( $_POST['errccfwp_quick_edit_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['errccfwp_quick_edit_nonce'] ) ), 'errccfwp_quick_edit_click_count' )
    ) {
        return;
    }

    if ( ! isset( $_POST['errccfwp_product_click_count'] ) || ! is_scalar( $_POST['errccfwp_product_click_count'] ) ) {
        return;
    }

    $raw_value = trim( sanitize_text_field( wp_unslash( (string) $_POST['errccfwp_product_click_count'] ) ) );
    if ( '' === $raw_value || ! is_numeric( $raw_value ) ) {
        return;
    }

    $click_count = max( 0, intval( $raw_value ) );
    errplugin_set_product_clicks( $product_id, $click_count );
}

add_filter( 'manage_edit-product_sortable_columns', 'errplugin_make_product_clicks_column_sortable' );
function errplugin_make_product_clicks_column_sortable( $sortable_columns ) {
    $sortable_columns['product_clicks'] = 'product_clicks_sort'; 
    return $sortable_columns;
}

add_action( 'pre_get_posts', 'errplugin_product_clicks_column_orderby' );
function errplugin_product_clicks_column_orderby( $query ) {
    if ( ! is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( 'product' !== $query->get( 'post_type' ) ) {
        return;
    }

    $orderby = $query->get( 'orderby' );
    if ( 'product_clicks_sort' === $orderby ) {
        $query->set( 'meta_key', '_product_click_count' );
        $query->set( 'orderby', 'meta_value_num' );
    }
}

/**
 * Get an anonymized client identifier for rate limiting without storing raw IP addresses.
 *
 * @return string Hashed client identifier.
 */
function errplugin_click_counter_get_client_id() {
    $raw_ip = '';
    if ( isset( $_SERVER['REMOTE_ADDR'] ) && is_string( $_SERVER['REMOTE_ADDR'] ) ) {
        $candidate = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
        if ( filter_var( $candidate, FILTER_VALIDATE_IP ) ) {
            $raw_ip = $candidate;
        }
    }

    /**
     * Filters the client IP address used for AJAX click rate limiting.
     *
     * @param string $raw_ip Validated client IP from REMOTE_ADDR.
     */
    $client_ip = apply_filters( 'errccfwp_client_ip', $raw_ip );
    if ( ! is_string( $client_ip ) || ! filter_var( $client_ip, FILTER_VALIDATE_IP ) ) {
        $client_ip = 'unknown';
    }

    $user_id = get_current_user_id();
    $seed    = ( $user_id > 0 ) ? 'user:' . $user_id . '|' . $client_ip : 'ip:' . $client_ip;

    return wp_hash( $seed );
}

/**
 * Check and enforce per-client burst rate limit on the public AJAX click endpoint.
 *
 * @param string $client_id Anonymized client identifier.
 * @return bool True if allowed, false if rate limit exceeded.
 */
function errplugin_click_counter_check_rate_limit( $client_id ) {
    $max_requests = absint( apply_filters( 'errccfwp_rate_limit_max', 30 ) );
    $window_secs  = absint( apply_filters( 'errccfwp_rate_limit_window', 60 ) );

    if ( 0 === $max_requests || 0 === $window_secs ) {
        return true;
    }

    $transient_key = 'errccfwp_rl_' . substr( $client_id, 0, 20 );
    $now           = time();
    $bucket        = get_transient( $transient_key );

    if ( ! is_array( $bucket ) || ! isset( $bucket['count'], $bucket['expires'] ) || $bucket['expires'] <= $now ) {
        set_transient(
            $transient_key,
            array(
                'count'   => 1,
                'expires' => $now + $window_secs,
            ),
            $window_secs
        );
        return true;
    }

    if ( intval( $bucket['count'] ) >= $max_requests ) {
        return false;
    }

    $bucket['count'] = intval( $bucket['count'] ) + 1;
    $remaining       = max( 1, intval( $bucket['expires'] ) - $now );
    set_transient( $transient_key, $bucket, $remaining );

    return true;
}

/**
 * Increment product click count atomically and invalidate cache.
 *
 * @param int $product_id Product ID to increment clicks for.
 * @return int|false New click count or false on failure.
 */
function errplugin_increment_product_clicks( $product_id ) {
    global $wpdb;

    $product_id = absint( $product_id );
    if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
        return false;
    }

    $meta_key = '_product_click_count';

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
    $exists = $wpdb->get_var( $wpdb->prepare(
        "SELECT meta_id FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s LIMIT 1",
        $product_id,
        $meta_key
    ) );

    if ( $exists ) {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->query( $wpdb->prepare(
            "UPDATE {$wpdb->postmeta} SET meta_value = CAST(meta_value AS UNSIGNED) + 1 WHERE post_id = %d AND meta_key = %s",
            $product_id,
            $meta_key
        ) );
    } else {
        add_post_meta( $product_id, $meta_key, 1, true );
    }

    // Crucial: Invalidate WordPress post meta cache so get_post_meta() immediately reflects the new value
    wp_cache_delete( $product_id, 'post_meta' );

    $count = get_post_meta( $product_id, $meta_key, true );
    return absint( $count );
}

/**
 * Track add-to-cart events directly on the server to prevent race conditions during page reload.
 */
add_action( 'woocommerce_add_to_cart', 'errplugin_track_woocommerce_add_to_cart', 10, 6 );
function errplugin_track_woocommerce_add_to_cart( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ) {
    static $tracked_products = array();

    $product_id = absint( $product_id );
    if ( ! $product_id ) {
        return;
    }

    if ( ! isset( $tracked_products[ $product_id ] ) ) {
        errplugin_increment_product_clicks( $product_id );
        $tracked_products[ $product_id ] = true;
    }

    // If this was added from a grouped product page, also track the parent grouped product.
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- WooCommerce validates and processes add-to-cart prior to firing this hook.
    if ( isset( $_REQUEST['add-to-cart'] ) && is_scalar( $_REQUEST['add-to-cart'] ) ) {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $parent_id = absint( wp_unslash( $_REQUEST['add-to-cart'] ) );
        if ( $parent_id && $parent_id !== $product_id && ! isset( $tracked_products[ $parent_id ] ) ) {
            $parent_product = function_exists( 'wc_get_product' ) ? wc_get_product( $parent_id ) : null;
            if (
                $parent_product &&
                'publish' === $parent_product->get_status() &&
                ! post_password_required( $parent_id ) &&
                $parent_product->is_type( 'grouped' ) &&
                in_array( $product_id, array_map( 'absint', $parent_product->get_children() ), true )
            ) {
                errplugin_increment_product_clicks( $parent_id );
                $tracked_products[ $parent_id ] = true;
            }
        }
    }
}

add_action('wp_ajax_errplugin_increment_click_count', 'errplugin_handle_increment_click_count');
add_action('wp_ajax_nopriv_errplugin_increment_click_count', 'errplugin_handle_increment_click_count'); 
function errplugin_handle_increment_click_count() {
    check_ajax_referer('errplugin_click_counter_nonce', 'nonce');

    $client_id = errplugin_click_counter_get_client_id();
    if ( ! errplugin_click_counter_check_rate_limit( $client_id ) ) {
        wp_send_json_error(
            array( 'message' => __( 'Too many requests. Please try again later.', 'err-click-counter-for-woo-products' ) ),
            429
        );
    }

    $product_id = ( isset( $_POST['product_id'] ) && is_scalar( $_POST['product_id'] ) ) ? absint( wp_unslash( $_POST['product_id'] ) ) : 0;
    if ( ! $product_id ) {
        wp_send_json_error(
            array( 'message' => __( 'Invalid product ID.', 'err-click-counter-for-woo-products' ) ),
            400
        );
    }

    $product = function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : null;
    if (
        ! $product ||
        'publish' !== $product->get_status() ||
        post_password_required( $product_id ) ||
        ! $product->is_type( 'external' )
    ) {
        wp_send_json_error(
            array( 'message' => __( 'Invalid product ID.', 'err-click-counter-for-woo-products' ) ),
            400
        );
    }

    $cooldown_secs = absint( apply_filters( 'errccfwp_click_cooldown_seconds', 3 ) );
    if ( $cooldown_secs > 0 ) {
        $cooldown_key = 'errccfwp_cd_' . substr( wp_hash( $client_id . '|' . $product_id ), 0, 20 );
        if ( false !== get_transient( $cooldown_key ) ) {
            $current_count = absint( get_post_meta( $product_id, '_product_click_count', true ) );
            wp_send_json_success(
                array(
                    'new_count'    => $current_count,
                    'rate_limited' => true,
                )
            );
        }
        set_transient( $cooldown_key, 1, $cooldown_secs );
    }

    $new_count = errplugin_increment_product_clicks( $product_id );

    if ( false !== $new_count ) {
        wp_send_json_success( array( 'new_count' => $new_count ) );
    } else {
        wp_send_json_error(
            array( 'message' => __( 'Invalid product ID.', 'err-click-counter-for-woo-products' ) ),
            400
        );
    }
    wp_die();
}

add_action('wp_enqueue_scripts', 'errplugin_click_counter_enqueue_assets');
function errplugin_click_counter_enqueue_assets() {

    if ( is_singular( 'product' ) || is_post_type_archive( 'product' ) || ( function_exists( 'is_shop' ) && is_shop() ) || is_front_page() || is_home() ) { 

        wp_enqueue_style( 'err-click-counter-styles', plugin_dir_url( __FILE__ ) . 'assets/css/err-click-counter-for-woo-products.css',
            array(),
            ERRCCFWP_VERSION,
            'all'
        );

        wp_enqueue_script('err-click-counter-script', plugin_dir_url( __FILE__ ) . 'assets/js/err-click-counter-for-woo-products.js',
            array('jquery'),
            ERRCCFWP_VERSION,
            true
        );
        wp_localize_script('err-click-counter-script', 'ErrClickCounter', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('errplugin_click_counter_nonce')
        ));

    } 

}

add_action('woocommerce_after_add_to_cart_form', 'errplugin_click_count_html', 10);
function errplugin_click_count_html() {
    global $product;

    if ( !is_a($product, 'WC_Product') ) {
        return;
    }

    $options = get_option(ERRCCFWP_OPTION_NAME);

    if ( $product->is_type('external') ) { 
        $label_type = isset($options['label_type']) ? $options['label_type'] : 'clicks';
        $label_prefix = '';
        if ($label_type === 'clicks') {
            $label_prefix = __('Clicks: ', 'err-click-counter-for-woo-products');
        } elseif ($label_type === 'downloads') {
            $label_prefix = __('Downloads: ', 'err-click-counter-for-woo-products');
        }
        
        $product_id = $product->get_id();
        $click_count = get_post_meta($product_id, '_product_click_count', true);
        $display_count = ($click_count === '' || false === $click_count) ? 0 : intval($click_count); 
        
        echo '<p class="err-click-count err-click-count-display" data-product-id="' . esc_attr($product_id) . '" data-product-type="external" data-label-prefix="' . esc_attr($label_prefix) . '">' . esc_html($label_prefix) . esc_html($display_count) . '</p>';
    
    } elseif ( $product->is_type(array('simple', 'variable', 'grouped')) ) {

        $product_id = $product->get_id();
        $user_custom_label_from_options = isset($options['normal_product_label']) ? trim($options['normal_product_label']) : __('Added to cart:', 'err-click-counter-for-woo-products');

        $raw_label_for_display = '';
        if ( !empty($user_custom_label_from_options) ) {
            $raw_label_for_display = $user_custom_label_from_options;
            if (substr($raw_label_for_display, -1) !== ' ') {
                $raw_label_for_display .= ' ';
            }
        }

        $raw_label_for_data_attribute = $raw_label_for_display;

        $click_count = get_post_meta($product_id, '_product_click_count', true);
        $display_count = ($click_count === '' || false === $click_count) ? 0 : intval($click_count);

        echo '<p class="err-click-count err-click-count-display" 
                data-product-id="' . esc_attr($product_id) . '" 
                data-product-type="normal"
                data-label-prefix="' . esc_attr($raw_label_for_data_attribute) . '">'
            . esc_html($raw_label_for_display) . esc_html($display_count)
            . '</p>';

    } else {
        return;
    }
}

/* Donate */
function errplugin_donate_link_html() {
	$donate_url = 'https://chout.id.vn/donate';
	printf(
		'<a href="%1$s" target="_blank" rel="noopener noreferrer" class="err-donate-link" aria-label="%2$s"><span>%3$s 🚀</span></a>',
		esc_url( $donate_url ),
		esc_attr__( 'Donate to support this plugin', 'err-click-counter-for-woo-products' ),
		esc_html__( 'Donate', 'err-click-counter-for-woo-products' )
	);
}
