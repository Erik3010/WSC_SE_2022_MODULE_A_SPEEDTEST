<?php

/**
 * Plugin Name: E3. Currency Exchange Rate Widget
 * Version: 1.0
 * Author: Erik
 */

include plugin_dir_path(__FILE__) . 'CurrencyExchangeRateWidget.php';

add_action('widgets_init', function () {
    // for registering widget area
    // to diplay it we need to call dynamic_sidebar(widget_id) at the theme file
    register_sidebar([
        'name' => 'Sidebar Widget',
        'id' => 'sidebar-widget',
    ]);
    register_widget('CurrencyExchangeRateWidget');
});
