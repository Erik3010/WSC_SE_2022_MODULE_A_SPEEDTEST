<?php

/**
 * Plugin Name: Get Movie Data
 * Author: Erik
 * Version: 1.0
 */

add_action('admin_menu', function () {
    add_menu_page('Get Movie Data', 'Get Movie Data', 'manage_options', 'get_movie-data', function () { ?>
        <h1>Get Movie Data</h1>
        <button class="button button-primary">Get movie data</button>
<?php });
});
