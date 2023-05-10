<?php

/**
 * Plugin Name: E2. Whatsapp Widget
 * Author: Erik
 * Version: 1.0
 */

include plugin_dir_path(__FILE__) . 'WhatsappWidget.php';

add_action('widgets_init', function () {
    register_widget('WhatsappWidget');
});
