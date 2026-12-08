<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', static function () {
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'custom-header', array(
        'width' => 1600, 'height' => 620, 'flex-width' => true, 'flex-height' => true,
    ) );
} );

add_action( 'wp_enqueue_scripts', static function () {
    wp_enqueue_style( 'fresh-consultant', get_stylesheet_uri(), array(), (string) filemtime( get_stylesheet_directory() . '/style.css' ) );
} );

add_action( 'customize_register', static function ( $customizer ) {
    $customizer->add_section( 'fc_contact', array( 'title' => 'Kontak' ) );
    $fields = array(
        'fc_company' => array( 'Nama perusahaan', 'text', 'sanitize_text_field' ),
        'fc_address' => array( 'Alamat', 'textarea', 'sanitize_textarea_field' ),
        'fc_email' => array( 'Email', 'email', 'sanitize_email' ),
        'fc_phone' => array( 'Nomor telepon', 'text', 'sanitize_text_field' ),
    );
    $defaults = fc_theme_contact();
    foreach ( $fields as $id => list( $label, $type, $sanitize ) ) {
        $customizer->add_setting( $id, array( 'sanitize_callback' => $sanitize, 'default' => $defaults[ substr( $id, 3 ) ] ) );
        $customizer->add_control( $id, array( 'label' => $label, 'section' => 'fc_contact', 'type' => $type ) );
    }
} );

require_once get_template_directory() . '/inc/catalog-query.php';
require_once get_template_directory() . '/inc/presentation.php';
require_once get_template_directory() . '/inc/request-view.php';

add_action( 'wp_enqueue_scripts', static function () {
    $scripts = array();
    if ( is_front_page() || is_singular( 'pelatihan' ) ) {
        $scripts['fresh-consultant-motion'] = '/assets/motion.js';
    }
    if ( is_singular( 'pelatihan' ) || is_page( 'pendaftaran' ) ) {
        $scripts['fresh-consultant-request'] = '/assets/request.js';
    }
    foreach ( $scripts as $handle => $file ) {
        wp_enqueue_script( $handle, get_theme_file_uri( $file ), array(),
            (string) filemtime( get_theme_file_path( $file ) ), true );
    }
} );
