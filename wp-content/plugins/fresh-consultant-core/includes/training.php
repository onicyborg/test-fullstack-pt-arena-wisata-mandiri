<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'fc_register_training' );

function fc_register_training() {
    register_post_type( 'pelatihan', array(
        'labels' => array(
            'name'          => 'Pelatihan',
            'singular_name' => 'Pelatihan',
            'add_new_item'  => 'Add Training',
            'edit_item'     => 'Edit Training',
        ),
        'public'        => true,
        'has_archive'   => false,
        'query_var'     => false,
        'rewrite'       => array( 'slug' => 'pelatihan', 'with_front' => false ),
        'supports'      => array( 'title', 'editor', 'thumbnail' ),
        'menu_icon'     => 'dashicons-welcome-learn-more',
    ) );

    $taxonomies = array(
        'kategori_pelatihan' => array( 'Kategori Pelatihan', true ),
        'metode_pelatihan'   => array( 'Metode Pelatihan', false ),
        'jenis_sertifikasi'  => array( 'Jenis Sertifikasi', false ),
        'lokasi_pelatihan'   => array( 'Lokasi Pelatihan', false ),
    );
    foreach ( $taxonomies as $key => list( $label, $native_box ) ) {
        register_taxonomy( $key, 'pelatihan', array(
            'label'             => $label,
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'hierarchical'      => true,
            'meta_box_cb'       => $native_box ? null : false,
            'show_in_quick_edit'=> $native_box,
            'rewrite'           => false,
        ) );
    }
}

function fc_training_fields() {
    return array(
        'certificate'   => 'Certificate information',
        'curriculum'    => 'Curriculum (one module per line: title | description)',
        'requirements'  => 'Requirements',
        'facilities'    => 'Facilities',
        'training_method' => 'Training method description',
    );
}

function fc_training_terms( $post_id, $taxonomy ) {
    $terms = get_the_terms( $post_id, $taxonomy );
    return is_array( $terms ) ? $terms : array();
}

function fc_training_schedule( $post_id ) {
    $rows = get_post_meta( $post_id, '_fc_schedule', true );
    $rows = is_array( $rows ) ? $rows : array();
    usort( $rows, static function ( $left, $right ) {
        return strcmp( $left['start'], $right['start'] );
    } );
    return $rows;
}

function fc_training_summary( $post_id ) {
    $schedule = fc_training_schedule( $post_id );
    $primary  = $schedule[0] ?? null;
    $city_id  = $primary['city'] ?? get_post_meta( $post_id, '_fc_main_city', true );
    $city     = $city_id ? get_term( (int) $city_id, 'lokasi_pelatihan' ) : null;
    $methods  = fc_training_terms( $post_id, 'metode_pelatihan' );
    return array(
        'date'   => $primary ? fc_training_date( $primary['start'], $primary['end'] ) : 'Jadwal belum tersedia',
        'method' => $methods[0]->name ?? '',
        'city'   => $city instanceof WP_Term ? $city->name : '',
    );
}

function fc_training_date( $start, $end ) {
    $formatter = new IntlDateFormatter( 'id_ID', IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'UTC', null, 'd MMMM yyyy' );
    $format = static function ( $date ) use ( $formatter ) {
        return $formatter->format( new DateTimeImmutable( $date, new DateTimeZone( 'UTC' ) ) );
    };
    return $start === $end ? $format( $start ) : $format( $start ) . ' – ' . $format( $end );
}