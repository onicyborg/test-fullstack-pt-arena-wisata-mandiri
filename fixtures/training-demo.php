<?php
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    exit;
}
if ( ! function_exists( 'fc_store_training' ) || ! post_type_exists( 'pelatihan' ) ) {
    WP_CLI::error( 'Activate Fresh Consultant Core and complete steps 2 and 3.' );
}

function fc_demo_term( $taxonomy, $slug, $name ) {
    $term = term_exists( $slug, $taxonomy );
    if ( ! $term ) {
        $term = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
    }
    if ( is_wp_error( $term ) ) {
        WP_CLI::error( $term->get_error_message() );
    }
    return (int) $term['term_id'];
}

$categories = array(
    'keselamatan' => fc_demo_term( 'kategori_pelatihan', 'keselamatan', 'Keselamatan Kerja' ),
    'operasional' => fc_demo_term( 'kategori_pelatihan', 'operasional', 'Operasional' ),
    'manajemen'   => fc_demo_term( 'kategori_pelatihan', 'manajemen', 'Manajemen' ),
);
$category_overrides = array(
    'Komunikasi Tim'       => 'manajemen',
    'Pertolongan Pertama'  => 'keselamatan',
    'Rapat Operasional'    => 'operasional',
    'Budaya Keselamatan'   => 'keselamatan',
);
$category_order = array_keys( $categories );
$methods = array(
    fc_demo_term( 'metode_pelatihan', 'online', 'Online' ),
    fc_demo_term( 'metode_pelatihan', 'tatap-muka', 'Tatap Muka' ),
);
$cities = array(
    fc_demo_term( 'lokasi_pelatihan', 'jakarta', 'Jakarta' ),
    fc_demo_term( 'lokasi_pelatihan', 'bandung', 'Bandung' ),
    fc_demo_term( 'lokasi_pelatihan', 'surabaya', 'Surabaya' ),
);
$programs = array(
    'sertifikasi' => array(
        'Keselamatan Dasar', 'Keselamatan Listrik', 'Penanganan Bahan Berbahaya',
        'Operator Gudang', 'Audit Mutu Operasional', 'Pengawasan Proses',
        'Manajemen Risiko', 'Audit Internal', 'Manajemen Keselamatan',
        'Pemeriksaan Alat Kerja', 'Tanggap Darurat', 'Komunikasi Tim', 'Pertolongan Pertama',
    ),
    'non-sertifikasi' => array(
        'Orientasi K3', 'Ergonomi Kantor', 'Pengenalan Alat Pelindung',
        'Administrasi Gudang', 'Dasar Pengelolaan Stok', 'Pengantar Mutu',
        'Perencanaan Tim', 'Dasar Supervisi', 'Pengelolaan Proyek',
        'Pencegahan Insiden', 'Simulasi Evakuasi', 'Rapat Operasional', 'Budaya Keselamatan',
    ),
);

foreach ( $programs as $group => $titles ) {
    $label = $group === 'sertifikasi' ? 'Sertifikasi' : 'Non Sertifikasi';
    $certification = fc_demo_term( 'jenis_sertifikasi', $group, $label );
    foreach ( $titles as $index => $title ) {
        $key = $group . '-' . ( $index + 1 );
        $slug = 'demo-' . sanitize_title( $title );
        $matches = get_posts( array(
            'post_type'      => 'pelatihan',
            'post_status'    => array( 'publish', 'draft', 'private', 'pending', 'future', 'trash' ),
            'posts_per_page' => 2,
            'fields'         => 'ids',
            'meta_key'       => '_fc_demo_id',
            'meta_value'     => $key,
        ) );
        if ( count( $matches ) > 1 || ( $matches && get_post_status( $matches[0] ) === 'trash' ) ) {
            WP_CLI::error( "Review the existing demo record for $key before running the fixture again." );
        }
        $post = array(
            'post_type'    => 'pelatihan',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_excerpt' => 'Data demo',
            'post_content' => 'Data demo untuk menguji katalog pelatihan. Simulasi ini menggunakan contoh kasus dan latihan yang berkaitan dengan ' . $title . '.',
        );
        if ( $matches ) {
            $post['ID'] = $matches[0];
            $post_id = wp_update_post( wp_slash( $post ), true );
        } else {
            $post['post_status'] = 'draft';
            $post['meta_input'] = array( '_fc_demo_id' => $key );
            $post_id = wp_insert_post( wp_slash( $post ), true );
        }
        if ( is_wp_error( $post_id ) ) {
            WP_CLI::error( $post_id->get_error_message() );
        }
        $city = $cities[ $index % count( $cities ) ];
        $start = new DateTimeImmutable( '2030-05-12', new DateTimeZone( 'UTC' ) );
        $start = $start->modify( '+' . intdiv( $index, 2 ) . ' days' );
        $schedule = array();
        if ( $index < 12 ) {
            $schedule[] = array(
                'start' => $start->format( 'Y-m-d' ),
                'end'   => $start->modify( '+1 day' )->format( 'Y-m-d' ),
                'city'  => $city,
                'place' => '',
            );
        }
        if ( $index === 0 ) {
            array_unshift( $schedule, array(
                'start' => '2030-06-15', 'end' => '2030-06-16', 'city' => $cities[1], 'place' => '',
            ) );
            $schedule[] = array(
                'start' => '2030-05-12', 'end' => '2030-05-12', 'city' => $cities[2], 'place' => '',
            );
        }

        $stored = fc_store_training( $post_id, array(
            'method'          => $methods[ $index % count( $methods ) ],
            'certification'   => $certification,
            'main_city'       => $city,
            'schedule'        => $schedule,
            'certificate'     => $group === 'sertifikasi' ? 'Contoh informasi sertifikat untuk data demo.' : '',
            'curriculum'      => "Pengantar | Kenali konsep utama.\nLatihan | Bahas satu studi kasus.",
            'requirements'    => 'Belum ada persyaratan khusus untuk data demo ini.',
            'facilities'      => 'Contoh materi latihan.',
            'training_method' => 'Pembahasan konsep dan latihan berbasis kasus.',
        ) );
        $category = $category_overrides[ $title ] ?? $category_order[ intdiv( $index, 3 ) % count( $categories ) ];
        $assigned = wp_set_object_terms( $post_id, $categories[ $category ], 'kategori_pelatihan' );
        if ( is_wp_error( $stored ) || is_wp_error( $assigned ) ) {
            WP_CLI::error( ( is_wp_error( $stored ) ? $stored : $assigned )->get_error_message() );
        }
        $published = wp_update_post( array( 'ID' => $post_id, 'post_status' => 'publish' ), true );
        if ( is_wp_error( $published ) ) {
            WP_CLI::error( $published->get_error_message() );
        }
        WP_CLI::log( "$label | $post_id | $title" );
    }
}
WP_CLI::success( '26 demo records processed.' );
