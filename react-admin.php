<?php
/**
 * Plugin Name: My Admin Panel Plugin
 * Description: Example admin panel using React, Tailwind, and shadcn in WordPress.
 * Version: 1.0
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Register admin menu
add_action( 'admin_menu', function () {
    add_menu_page(
        'My Admin Panel',
        'My Admin Panel',
        'manage_options',
        'my-admin-panel',
        function () {
            echo '<div class="rar" id="react-admin-root"></div>';
        },
        'dashicons-admin-generic',
        60
    );
});
// Enqueue scripts/styles
add_action( 'admin_enqueue_scripts', function ($hook) {
    if ( $hook !== 'toplevel_page_my-admin-panel' ) return;

    $script_asset = require plugin_dir_path(__FILE__) . 'build/index.asset.php';

    wp_enqueue_script(
        'my-admin-panel-js',
        plugin_dir_url(__FILE__) . 'build/index.js',
        $script_asset['dependencies'],
        $script_asset['version'],
        true
    );

    wp_enqueue_style(
        'my-admin-panel-css',
        plugin_dir_url(__FILE__) . 'build/index.css',
        [],
        filemtime( plugin_dir_path(__FILE__) . 'build/index.css' )
    );

    wp_localize_script( 'my-admin-panel-js', 'MyAdminPanelData', [
        'restUrl' => esc_url_raw( rest_url( 'my-admin-panel/v1/settings' ) ),
        'nonce'   => wp_create_nonce( 'wp_rest' ),
    ]);
} );

// Register default option
add_action( 'init', function () {
    if ( false === get_option( 'my_admin_panel_settings' ) ) {
        add_option( 'my_admin_panel_settings', [
            'website_name' => '',
            'tagline'      => '',
            'advanced_opt' => '',
        ] );
    }
});

// REST API endpoint for settings
add_action( 'rest_api_init', function () {
    register_rest_route( 'my-admin-panel/v1', '/settings', [
        [
            'methods'  => 'GET',
            'callback' => function () {
                return get_option( 'my_admin_panel_settings' );
            },
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            }
        ],
        [
            'methods'  => 'POST',
            'callback' => function ( $request ) {
                $params = $request->get_json_params();
                update_option( 'my_admin_panel_settings', [
                    'website_name' => sanitize_text_field( $params['website_name'] ?? '' ),
                    'tagline'      => sanitize_text_field( $params['tagline'] ?? '' ),
                    'advanced_opt' => sanitize_text_field( $params['advanced_opt'] ?? '' ),
                ] );
                return [ 'success' => true ];
            },
            'permission_callback' => function () {
                return current_user_can( 'manage_options' );
            }
        ]
    ] );
});