<?php

/**
 * Plugin Name: E1. Wordpress Logo Plugin
 * Author: Erik
 * Version: 1.0
 */

/**
 * Get site url logo
 * References: https://developer.wordpress.org/reference/functions/get_custom_logo/
 */
function get_custom_logo_url()
{
    $custom_logo_id = get_theme_mod('custom_logo');
    return wp_get_attachment_url($custom_logo_id);
}

/**
 * Change login logo URL
 * References: https://www.isitwp.com/change-login-logo-url/
 */
add_filter('login_headerurl',  function () {
    return get_home_url();
});

add_action('login_head', function () {
    $custom_logo_src = get_custom_logo_url();
?>
    <style>
        #login h1 a {
            background-image: url('<?= $custom_logo_src ?>');
            background-size: 100%;
            width: 125px;
        }
    </style>
<?php });

/**
 * Change admin bar logo
 * References: https://wordpress.stackexchange.com/questions/126303/replace-admin-bar-logo
 */
add_action('wp_before_admin_bar_render', function () {
    $custom_logo_src = get_custom_logo_url(); ?>

    <style>
        #wpadminbar #wp-admin-bar-wp-logo>.ab-item {
            background-image: url('<?= $custom_logo_src ?>');
            background-size: 100%;
            background-position: center;
            background-repeat: no-repeat;
        }

        #wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon::before {
            content: "";
        }
    </style>

<?php });
