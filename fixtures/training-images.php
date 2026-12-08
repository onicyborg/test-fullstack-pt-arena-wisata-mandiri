<?php
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    exit;
}
if ( ! post_type_exists( 'pelatihan' ) || ! taxonomy_exists( 'kategori_pelatihan' ) ) {
    WP_CLI::error( 'Activate Fresh Consultant Core before importing demo photos.' );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function fc_demo_photo_id( string $filename, string $alt ): int {
    $matches = get_posts( array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_key'       => '_fc_demo_photo',
        'meta_value'     => $filename,
    ) );
    if ( $matches ) {
        return (int) $matches[0];
    }

    $source = __DIR__ . '/images/' . $filename;
    if ( ! is_readable( $source ) ) {
        WP_CLI::error( "Missing demo photo: $source" );
    }
    $temporary = wp_tempnam( $filename );
    if ( ! $temporary ) {
        WP_CLI::error( "Could not create a temporary file for $filename." );
    }
    try {
        $attachment = copy( $source, $temporary )
            ? media_handle_sideload( array( 'name' => $filename, 'tmp_name' => $temporary ), 0, null, array(
                'meta_input' => array(
                    '_fc_demo_photo'            => $filename,
                    '_wp_attachment_image_alt' => $alt,
                ),
            ) )
            : new WP_Error( 'copy_failed', "Could not copy $filename to the temporary file." );
    } finally {
        if ( is_file( $temporary ) ) {
            wp_delete_file( $temporary );
        }
    }
    if ( is_wp_error( $attachment ) ) {
        WP_CLI::error( $attachment->get_error_message() );
    }

    return $attachment;
}

$photos = array(
    'keselamatan' => array( 'pelatihan-keselamatan.webp', 'Instruktur dan peserta memeriksa perlengkapan keselamatan kerja.' ),
    'operasional' => array( 'pelatihan-operasional.webp', 'Instruktur dan peserta berlatih memeriksa stok di gudang.' ),
    'manajemen'   => array( 'pelatihan-manajemen.webp', 'Peserta pelatihan berdiskusi tentang rencana kerja dalam kelompok.' ),
);
$courses = get_posts( array(
    'post_type'      => 'pelatihan',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'meta_query'    => array(
        array( 'key' => '_fc_demo_id', 'compare' => 'EXISTS' ),
    ),
) );
if ( ! $courses ) {
    WP_CLI::error( 'Run fixtures/training-demo.php first.' );
}

$assigned = 0;
$attachments = array();
foreach ( $courses as $course ) {
    if ( get_post_thumbnail_id( $course ) ) {
        continue;
    }
    $terms = get_the_terms( $course, 'kategori_pelatihan' );
    if ( is_wp_error( $terms ) ) {
        WP_CLI::error( $terms->get_error_message() );
    }
    $matching = array_intersect_key( $photos, array_flip( wp_list_pluck( $terms ?: array(), 'slug' ) ) );
    if ( count( $matching ) !== 1 ) {
        WP_CLI::warning( "Skipped $course->post_title because it has no single matching photo category." );
        continue;
    }
    $category = array_key_first( $matching );
    $attachments[ $category ] ??= fc_demo_photo_id( ...$photos[ $category ] );
    if ( ! set_post_thumbnail( $course, $attachments[ $category ] ) ) {
        WP_CLI::error( "Could not set the featured image for $course->post_title." );
    }
    WP_CLI::log( "$course->ID | $category | $course->post_title" );
    ++$assigned;
}

WP_CLI::success( "$assigned demo featured images assigned." );
