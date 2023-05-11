<?php

/**
 * Plugin Name: E3. Currency Exchange Rate Widget
 * Version: 1.0
 * Author: Erik
 */

include plugin_dir_path(__FILE__) . 'CurrencyExchangeRateWidget.php';

add_action('init', function () {
    register_widget('CurrencyExchangeRateWidget');
});
