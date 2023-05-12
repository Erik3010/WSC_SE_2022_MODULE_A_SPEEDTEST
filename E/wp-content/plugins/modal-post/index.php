<?php

/**
 * Plugin Name: E8. Modal Post
 * Version: 1.0
 * Author: Erik
 */

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('wsc_section', [
        'title' => 'WorldSkills'
    ]);

    $wp_customize->add_setting('wsc_image', [
        'default' => '',
    ]);

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'wsc_image', [
        'label' => 'Image Selection',
        'section' => 'wsc_section',
        'settings' => 'wsc_image'
    ]));

    $wp_customize->add_setting('wsc_header_title', [
        'default' => ''
    ]);

    $wp_customize->add_control('wsc_header_title', [
        'label' => 'Header Title',
        'type' => 'text',
        'section' => 'wsc_section'
    ]);

    $wp_customize->add_setting('wsc_header_desc', [
        'default' => ''
    ]);

    $wp_customize->add_control('wsc_header_desc', [
        'label' => 'Header Description',
        'type' => 'textarea',
        'section' => 'wsc_section'
    ]);
});
