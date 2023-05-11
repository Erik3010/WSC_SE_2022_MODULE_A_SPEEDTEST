<?php

/**
 * Plugin Name: E9. Plugin Activation
 * Version: 1.0
 * Author: Erik
 */

function plugin_activated()
{
    global $wpdb;

    $sql = "CREATE TABLE IF NOT EXISTS myplugin_data (
        id int NOT NULL AUTO_INCREMENT,
        value text,
        created_at TIMESTAMP,
        PRIMARY KEY (id)
    )";
    $wpdb->query($sql);
}

function plugin_deactivated()
{
    global $wpdb;
    $wpdb->query("DROP TABLE IF EXISTS myplugin_data");
}

register_activation_hook(__FILE__, 'plugin_activated');
register_deactivation_hook(__FILE__, 'plugin_deactivated');
