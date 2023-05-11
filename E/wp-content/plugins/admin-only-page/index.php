<?php

/**
 * Plugin Name: E10. Admin Only Page
 * Version: 1.0
 * Author: Erik
 */

add_action('admin_menu', function () {
    add_menu_page('About Page', 'About', 'administrator', 'about-page', function () {
        echo '<p>Lorem Ipsum</p>';
    });
});
