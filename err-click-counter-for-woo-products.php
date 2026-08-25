<?php
/**
 * Plugin Name:         Click Counter for Woo Products
 * Description:         Tracks and displays the number of clicks on WooCommerce product buttons (e.g., 'Add to cart', external product links).
 * Version:             1.27.2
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
define( 'ERRCCFWP_VERSION', '1.27.2' );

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
        '<a href="' . esc_url( $settings_url ) . '">' . __( 'Settings', 'err-click-counter-for-woo-products' ) . '</a>'
    );

    return array_merge( $settings_link, $links ); 
}

function errplugin_click_counter_sanitize_options($input) {
    $new_input = array();
    if (isset($input['normal_product_label'])) {
        $new_input['normal_product_label'] = sanitize_text_field($input['normal_product_label']);
    } else {
        $new_input['normal_product_label'] = 'Added to cart:';
    }
    if (isset($input['label_type'])) {
        $allowed_labels = array('downloads', 'clicks');
        if (in_array($input['label_type'], $allowed_labels, true)) {
            $new_input['label_type'] = sanitize_text_field($input['label_type']);
        } else {
            $new_input['label_type'] = 'clicks';
        }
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

function errplugin_click_counter_render_settings_page() { ?>
    <div id="err-click-counter-for-woo-products">
        <div>
            <h1><?php echo esc_html(get_admin_page_title()); ?><span class="author">by <a href="https://profiles.wordpress.org/nmtnguyen56/" target="_blank" rel="noopener noreferrer">Err</a></span><span class="donate"><?php errplugin_donate_link_html(); ?></span></h1>
            <form id="err-click-counter-settings-form" method="post"> 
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

	$is_settings_page = ( 'settings_page_' . ERRCCFWP_SETTINGS_SLUG === $hook_suffix );
	$is_plugins_page  = ( 'plugins.php' === $hook_suffix );

	if ( ! $is_settings_page && ! $is_plugins_page ) {
		return;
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

    if (isset($_POST['settings'])) {
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitization is performed on the parsed array elements by errplugin_click_counter_sanitize_options().
        $settings_string = wp_unslash($_POST['settings']);
        parse_str($settings_string, $posted_options_wrapper);

        $options_to_save = isset($posted_options_wrapper[ERRCCFWP_OPTION_NAME]) ? $posted_options_wrapper[ERRCCFWP_OPTION_NAME] : array();
        $sanitized_options = errplugin_click_counter_sanitize_options($options_to_save);
        $updated = update_option(ERRCCFWP_OPTION_NAME, $sanitized_options);

        if ($updated) {
            wp_send_json_success(array('message' => __('Settings saved successfully.', 'err-click-counter-for-woo-products')));
        } else {
            $current_options = get_option(ERRCCFWP_OPTION_NAME);
            if ($current_options == $sanitized_options) {
                 wp_send_json_success(array('message' => __('Settings are already up to date.', 'err-click-counter-for-woo-products')));
            } else {
                wp_send_json_error(array('message' => __('Could not save settings. Please try again.', 'err-click-counter-for-woo-products')));
            }
        }
    } else {
        wp_send_json_error(array('message' => __('No settings data received.', 'err-click-counter-for-woo-products')));
    }
    wp_die();
}

add_filter( 'manage_edit-product_columns', 'errplugin_add_product_clicks_column' );
function errplugin_add_product_clicks_column( $columns ) {
    $new_columns = array();

    foreach ( $columns as $key => $value ) {
        $new_columns[$key] = $value;
        if ( $key === 'price' ) { 
            $new_columns['product_clicks'] = __( 'Clicks', 'err-click-counter-for-woo-products' );
        }
    }
    if ( !isset($new_columns['product_clicks']) ) {
        $new_columns['product_clicks'] = __( 'Clicks', 'err-click-counter-for-woo-products' );
    }

    return $new_columns;
}

add_action( 'manage_product_posts_custom_column', 'errplugin_display_product_clicks_column_content', 10, 2 );
function errplugin_display_product_clicks_column_content( $column_name, $product_id ) {
    if ( $column_name === 'product_clicks' ) {
        $click_count = get_post_meta( $product_id, '_product_click_count', true );
        echo !empty( $click_count ) ? intval( $click_count ) : '0';
    }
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

    $orderby = $query->get( 'orderby');
    if ( 'product_clicks_sort' === $orderby ) {
        $query->set( 'meta_key', '_product_click_count' );
        $query->set( 'orderby', 'meta_value_num' );
    }
}

/**
 * Increment product click count atomically and invalidate cache.
 *
 * @param int $product_id Product ID to increment clicks for.
 * @return int|false New click count or false on failure.
 */
function errplugin_increment_product_clicks( $product_id ) {
    global $wpdb;

    $product_id = intval( $product_id );
    if ( ! $product_id || get_post_type( $product_id ) !== 'product' ) {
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
            "UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = %s",
            $product_id,
            $meta_key
        ) );
    } else {
        add_post_meta( $product_id, $meta_key, 1, true );
    }

    // Crucial: Invalidate WordPress post meta cache so get_post_meta() immediately reflects the new value
    wp_cache_delete( $product_id, 'post_meta' );

    $count = get_post_meta( $product_id, $meta_key, true );
    return intval( $count );
}

/**
 * Track add-to-cart events directly on the server to prevent race conditions during page reload.
 */
add_action( 'woocommerce_add_to_cart', 'errplugin_track_woocommerce_add_to_cart', 10, 6 );
function errplugin_track_woocommerce_add_to_cart( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ) {
    static $tracked_products = array();

    $product_id = intval( $product_id );
    if ( ! $product_id ) {
        return;
    }

    if ( ! isset( $tracked_products[ $product_id ] ) ) {
        errplugin_increment_product_clicks( $product_id );
        $tracked_products[ $product_id ] = true;
    }

    // If this was added from a grouped product page, also track the parent grouped product
    if ( isset( $_REQUEST['add-to-cart'] ) ) {
        $parent_id = intval( $_REQUEST['add-to-cart'] );
        if ( $parent_id && $parent_id !== $product_id && ! isset( $tracked_products[ $parent_id ] ) ) {
            $parent_product = function_exists( 'wc_get_product' ) ? wc_get_product( $parent_id ) : null;
            if ( $parent_product && $parent_product->is_type( 'grouped' ) ) {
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

    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $new_count  = errplugin_increment_product_clicks($product_id);

        if (false !== $new_count) {
            wp_send_json_success(array('new_count' => $new_count));
        } else {
            wp_send_json_error('Invalid product ID.');
        }
    } else {
        wp_send_json_error('Missing or invalid product ID.');
    }
    wp_die();
}

add_action('wp_enqueue_scripts', 'errplugin_click_counter_enqueue_assets');
function errplugin_click_counter_enqueue_assets() {

    if (is_singular('product') || is_post_type_archive('product') || is_shop() || is_front_page() || is_home()) { 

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
