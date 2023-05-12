<?php

define('DIR', get_stylesheet_directory_uri());

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('main-style', get_stylesheet_uri());
    wp_enqueue_script('jquery');
});

add_filter('excerpt_more', function ($content) {
    return "...";
});
