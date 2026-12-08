<?php
defined( 'ABSPATH' ) || exit;

function fc_theme_asset( $file ) {
    return get_theme_file_uri( 'assets/' . $file );
}

function fc_theme_icon( $name ) {
    $paths = array(
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/>',
        'down' => '<path d="m6 9 6 6 6-6"/>',
        'next' => '<path d="m9 6 6 6-6 6"/>',
        'previous' => '<path d="m15 6-6 6 6 6"/>',
        'calendar' => '<rect x="4" y="6" width="16" height="14" rx="2"/><path d="M8 3v5m8-5v5M4 11h16"/>',
        'screen' => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/>',
        'pin' => '<path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'check' => '<path d="M21 11v1a9 9 0 1 1-5.4-8.25M8 11.5l4 4L21 6.5"/>',
        'phone' => '<path d="M7 3H4a1 1 0 0 0-1 1 17 17 0 0 0 17 17 1 1 0 0 0 1-1v-3l-5-2-1.6 2a13 13 0 0 1-7.4-7.4L9 8 7 3Zm6 0a8 8 0 0 1 8 8m-8-4a4 4 0 0 1 4 4"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    );
    if ( isset( $paths[ $name ] ) ) {
        echo '<svg class="fc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
    }
}

function fc_theme_navigation() {
    $home = home_url( '/' );
    $items = array(
        'Beranda' => $home,
        'Tentang Kami' => $home . '#tentang-kami',
        'Pelatihan' => $home . '#daftar-pelatihan',
    );
    foreach ( array( 'artikel' => 'Artikel', 'aktivitas' => 'Aktivitas' ) as $slug => $label ) {
        $page = get_page_by_path( $slug );
        if ( $page && $page->post_status === 'publish' ) {
            $items[ $label ] = get_permalink( $page );
        }
    }
    $items['Kontak'] = $home . '#kontak';
    return $items;
}

function fc_theme_contact() {
    return array(
        'company' => (string) get_theme_mod( 'fc_company', 'PT FRESH GALANG MANDIRI' ),
        'address' => (string) get_theme_mod( 'fc_address', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' ),
        'email'   => (string) get_theme_mod( 'fc_email', 'fresh_consultant@yahoo.com' ),
        'phone'   => (string) get_theme_mod( 'fc_phone', '(0274) 422-1986' ),
    );
}

function fc_theme_picture( $post_id, $hero = false ) {
    $attributes = $hero
        ? array( 'class' => 'fc-detail-photo', 'loading' => 'eager', 'fetchpriority' => 'high' )
        : array( 'class' => 'fc-card-photo', 'loading' => 'lazy', 'alt' => '' );
    $photo = get_the_post_thumbnail( $post_id, $hero ? 'large' : 'medium', $attributes );
    if ( $photo ) {
        echo $photo;
        return;
    }

    printf(
        '<img class="%1$s" src="%2$s" width="972" height="709" alt="" loading="%3$s"%4$s>',
        esc_attr( $attributes['class'] ),
        esc_url( fc_theme_asset( 'training-reference.webp' ) ),
        esc_attr( $attributes['loading'] ),
        $hero ? ' fetchpriority="high"' : ''
    );
}
