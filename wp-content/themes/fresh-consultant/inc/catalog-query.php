<?php
defined( 'ABSPATH' ) || exit;

function fc_catalog_filters() {
    return array(
        'kategori' => array( 'Kategori', 'kategori_pelatihan' ),
        'metode' => array( 'Metode', 'metode_pelatihan' ),
        'sertifikasi' => array( 'Sertifikasi', 'jenis_sertifikasi' ),
        'lokasi' => array( 'Lokasi', 'lokasi_pelatihan' ),
    );
}

function fc_catalog_orders() {
    return array(
        'tanggal-naik' => 'Tanggal terlama',
        'tanggal-turun' => 'Tanggal terbaru',
        'judul-naik' => 'Judul A–Z',
        'judul-turun' => 'Judul Z–A',
    );
}

function fc_catalog_groups() {
    return array(
        'sertifikasi' => array( 'Sertifikasi', 'hal_sertifikasi' ),
        'non-sertifikasi' => array( 'Non Sertifikasi', 'hal_nonsertifikasi' ),
    );
}

function fc_catalog_input( $key ) {
    $value = $_GET[ $key ] ?? '';
    return is_string( $value ) ? sanitize_text_field( wp_unslash( $value ) ) : '';
}

function fc_catalog_state() {
    $state = array( 'q' => mb_substr( fc_catalog_input( 'q' ), 0, 120 ) );
    $order = fc_catalog_input( 'urut' );
    $state['urut'] = isset( fc_catalog_orders()[ $order ] ) ? $order : 'tanggal-naik';

    foreach ( fc_catalog_filters() as $key => list( $label, $taxonomy ) ) {
        $slug = fc_catalog_input( $key );
        $valid_group = $key !== 'sertifikasi' || isset( fc_catalog_groups()[ $slug ] );
        $state[ $key ] = $slug !== '' && $valid_group && get_term_by( 'slug', $slug, $taxonomy ) ? $slug : '';
    }
    foreach ( fc_catalog_groups() as list( $label, $key ) ) {
        $page = fc_catalog_input( $key );
        $state[ $key ] = ctype_digit( $page ) ? max( 1, (int) min( 100000, (float) $page ) ) : 1;
    }
    return $state;
}

function fc_catalog_query( $group, array $state ) {
    $tax_query = array(
        'relation' => 'AND',
        array( 'taxonomy' => 'jenis_sertifikasi', 'field' => 'slug', 'terms' => $group, 'include_children' => false ),
    );
    foreach ( fc_catalog_filters() as $key => list( $label, $taxonomy ) ) {
        if ( $key !== 'sertifikasi' && $state[ $key ] !== '' ) {
            $tax_query[] = array( 'taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => $state[ $key ], 'include_children' => false );
        }
    }
    $page_key = fc_catalog_groups()[ $group ][1];
    $page = $state[ $page_key ];
    $args = array(
        'post_type'           => 'pelatihan',
        'post_status'         => 'publish',
        'posts_per_page'      => 12,
        'paged'               => $page,
        'ignore_sticky_posts' => true,
        's'                   => $state['q'],
        'search_columns'      => array( 'post_title', 'post_content' ),
        'tax_query'           => $tax_query,
    );
    if ( str_starts_with( $state['urut'], 'tanggal-' ) ) {
        $args['meta_query'] = array(
            'has_date'  => array( 'key' => '_fc_has_schedule', 'compare' => 'EXISTS', 'type' => 'NUMERIC' ),
            'date_sort' => array( 'key' => '_fc_primary_date', 'compare' => 'EXISTS' ),
        );
        $args['orderby'] = array(
            'has_date' => 'DESC', 'date_sort' => $state['urut'] === 'tanggal-naik' ? 'ASC' : 'DESC',
            'title' => 'ASC', 'ID' => 'ASC',
        );
    } else {
        $args['orderby'] = array( 'title' => $state['urut'] === 'judul-naik' ? 'ASC' : 'DESC', 'ID' => 'ASC' );
    }

    $query = new WP_Query( $args );
    if ( $page > 1 && ! $query->have_posts() ) {
        // WordPress can omit the total when an out-of-range offset returns no rows.
        $args['paged'] = 1;
        $query = new WP_Query( $args );
        $page = max( 1, $query->max_num_pages );
        if ( $page > 1 ) {
            $args['paged'] = $page;
            $query = new WP_Query( $args );
        }
    }
    return array( $query, $page );
}

function fc_catalog_page_url( array $state, $page_key, $page, $group ) {
    $state[ $page_key ] = $page;
    $parameters = array_filter( $state, static function ( $value ) {
        return $value !== '' && $value !== 1;
    } );
    return add_query_arg( $parameters, home_url( '/' ) ) . '#' . $group;
}