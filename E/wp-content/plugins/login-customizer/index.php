<?php

/**
 * Plugin Name: E4. Login Customizer
 * Version: 1.0
 * Author: Erik
 */

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('custom_login_section', [
        'title' => 'Customize Login',
        // 'priority' =>  30,
    ]);

    $wp_customize->add_setting('custom_bg_type_setting', [
        'default' => 'color'
    ]);

    $wp_customize->add_control('custom_bg_type_setting',  [
        'label' => 'Background Type',
        'type' => 'radio',
        'section' => 'custom_login_section',
        'choices' => ['color' => 'Color', 'image' => 'Image'],
    ]);

    $wp_customize->add_setting('custom_login_bg_color', [
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color'
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'custom_login_bg_color', [
        'label' => 'Background Color',
        'section' => 'custom_login_section',
        'settings' => 'custom_login_bg_color',
        'active_callback' => function ($control) {
            $type_setting = $control->manager->get_setting('custom_bg_type_setting')->value();
            return $type_setting === 'color';
        }
    ]));

    $wp_customize->add_setting('custom_login_bg_image', [
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'custom_login_bg_image', [
        'label' => 'Background Image',
        'section' => 'custom_login_section',
        'settings' => 'custom_login_bg_image',
        'active_callback' => function ($control) {
            $type_setting = $control->manager->get_setting('custom_bg_type_setting')->value();
            return $type_setting === 'image';
        }
    ]));
});

add_action('login_head', function () {
    $bg_color = get_theme_mod('custom_login_bg_color');
    $bg_image = get_theme_mod('custom_login_bg_image');
?>
    <style>
        body.login {
            background-color: <?= $bg_color ?>;
            background-image: url('<?= $bg_image ?>');
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>
<?php });
