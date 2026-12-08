<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
    register_post_type( 'permintaan', array(
        'labels' => array(
            'name' => 'Permintaan Pelatihan',
            'singular_name' => 'Permintaan Pelatihan',
            'edit_item' => 'Detail Permintaan',
        ),
        'public' => false, 'publicly_queryable' => false, 'show_ui' => true,
        'show_in_rest' => false, 'show_in_nav_menus' => false, 'exclude_from_search' => true,
        'has_archive' => false, 'rewrite' => false, 'query_var' => false,
        'supports' => false, 'map_meta_cap' => false, 'menu_icon' => 'dashicons-feedback',
        'capabilities' => array(
            'edit_post' => 'manage_options', 'read_post' => 'manage_options',
            'edit_posts' => 'manage_options', 'edit_others_posts' => 'manage_options',
            'edit_private_posts' => 'manage_options', 'edit_published_posts' => 'manage_options',
            'read_private_posts' => 'manage_options', 'publish_posts' => 'manage_options',
            'create_posts' => 'do_not_allow', 'delete_post' => 'do_not_allow',
            'delete_posts' => 'do_not_allow', 'delete_private_posts' => 'do_not_allow',
            'delete_others_posts' => 'do_not_allow',
        ),
    ) );
} );

function fc_request_payload( WP_Post $post ): array {
    $data = json_decode( get_post_field( 'post_content', $post->ID, 'raw' ), true );
    return is_array( $data ) ? $data : array();
}

add_filter( 'the_title', static function ( $title, $id ) {
    return is_admin() && $id && get_post_type( $id ) === 'permintaan'
        ? sprintf( 'Permintaan #%d', $id )
        : $title;
}, 10, 2 );

add_filter( 'manage_permintaan_posts_columns', static function () {
    return array( 'title' => 'Permintaan', 'fc_source' => 'Sumber', 'date' => 'Waktu Masuk' );
} );

add_action( 'manage_permintaan_posts_custom_column', static function ( $column, $id ) {
    if ( $column === 'fc_source' && current_user_can( 'manage_options' ) ) {
        $data = fc_request_payload( get_post( $id ) );
        echo esc_html( $data['source'] ?? '' );
    }
}, 10, 2 );

add_action( 'add_meta_boxes_permintaan', static function () {
    remove_meta_box( 'submitdiv', 'permintaan', 'side' );
    add_meta_box( 'fc_request_data', 'Isi Permintaan', static function ( WP_Post $post ) {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $data = fc_request_payload( $post );
        $fields = array(
            'source' => 'Sumber', 'training_id' => 'ID Pelatihan', 'title' => 'Judul Pelatihan',
            'participants' => 'Jumlah Peserta', 'company' => 'Nama Perusahaan',
            'name' => 'Nama Lengkap', 'email' => 'Email', 'phone' => 'No. HP', 'message' => 'Pesan',
        );
        echo '<dl>';
        printf( '<dt><strong>Waktu Masuk</strong></dt><dd>%s</dd>', esc_html( get_the_date( 'Y-m-d H:i', $post ) ) );
        foreach ( $fields as $key => $label ) {
            if ( isset( $data[ $key ] ) && $data[ $key ] !== '' && $data[ $key ] !== 0 ) {
                printf( '<dt><strong>%s</strong></dt><dd>%s</dd>', esc_html( $label ), nl2br( esc_html( (string) $data[ $key ] ) ) );
            }
        }
        echo '</dl>';
    }, 'permintaan', 'normal', 'high' );
} );

function fc_request_training( int $id ): ?WP_Post {
    if ( $id < 1 ) {
        return null;
    }
    $post = get_post( $id );
    return $post instanceof WP_Post && $post->post_type === 'pelatihan'
        && $post->post_status === 'publish' && $post->post_password === '' ? $post : null;
}

function fc_registration_url( int $training_id = 0 ): string {
    $page = get_page_by_path( 'pendaftaran' );
    $url = $page && $page->post_status === 'publish' ? get_permalink( $page ) : home_url( '/pendaftaran/' );
    return $training_id ? add_query_arg( 'pelatihan', $training_id, $url ) : $url;
}

function fc_request_text( array $input, string $key ): string {
    return isset( $input[ $key ] ) && is_string( $input[ $key ] )
        ? trim( wp_unslash( $input[ $key ] ) ) : '';
}

function fc_request_action( string $source, int $id, string $token ): string {
    return sprintf( 'fc_request:%s:%d:%s', $source, $id, $token );
}

function fc_request_validate( array $input, string $source, ?WP_Post $training ): array {
    $errors = array();
    $data = array( 'source' => $source, 'training_id' => $training ? $training->ID : 0 );
    foreach ( array( 'title' => 150, 'company' => 150, 'name' => 150, 'email' => 254, 'phone' => 40, 'message' => 2000 ) as $key => $max ) {
        $raw = $key === 'title' && $training ? get_the_title( $training ) : fc_request_text( $input, $key );
        $required = $key !== 'message' || $source === 'detail';
        $value = $key === 'message' ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
        $data[ $key ] = mb_substr( $value, 0, $max );
        if ( array_key_exists( $key, $input ) && ! is_string( $input[ $key ] ) && ! ( $key === 'title' && $training ) ) {
            $errors[ $key ] = 'Masukkan satu nilai untuk kolom ini.';
        } elseif ( mb_strlen( $raw ) > $max && ! ( $key === 'title' && $training ) ) {
            $errors[ $key ] = sprintf( 'Maksimal %d karakter.', $max );
        } elseif ( $required && $value === '' ) {
            $errors[ $key ] = 'Kolom ini wajib diisi.';
        } elseif ( $key === 'email' && ! is_email( $raw ) ) {
            $errors[ $key ] = 'Masukkan alamat email yang valid.';
        } elseif ( $key === 'phone' ) {
            $digits = preg_replace( '/[^0-9]/', '', $raw );
            if ( ! preg_match( '/^\+?[0-9 ()-]+$/D', $raw ) || strlen( $digits ) < 7 || strlen( $digits ) > 15 ) {
                $errors[ $key ] = 'Masukkan nomor telepon dengan 7–15 digit.';
            }
        }
    }
    if ( $source === 'pendaftaran' ) {
        $raw = fc_request_text( $input, 'participants' );
        $count = filter_var( $raw, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
        $data['participants'] = $count !== false ? $count : mb_substr( sanitize_text_field( $raw ), 0, 20 );
        if ( $count === false ) {
            $errors['participants'] = 'Masukkan jumlah peserta minimal 1.';
        }
    }
    return array( $data, $errors );
}

function fc_request_store( array $data, string $token ) {
    global $wpdb;
    $key = hash( 'sha256', $token );
    $lock = 'fc_' . substr( hash( 'sha256', DB_NAME . ':' . $wpdb->posts . ':' . $key ), 0, 55 );
    $acquired = $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) );
    if ( '1' !== (string) $acquired ) {
        return new WP_Error( 'fc_request_busy', 'Permintaan belum tersimpan. Coba kirim lagi.' );
    }
    try {
        // Gunakan pembacaan langsung agar dua proses melihat entri terbaru setelah memperoleh kunci.
        $existing = $wpdb->get_var( $wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status = %s AND post_name = %s LIMIT 1",
            'permintaan', 'private', $key
        ) );
        if ( $existing ) {
            return (int) $existing;
        }
        $json = wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
        if ( $json === false ) {
            return new WP_Error( 'fc_request_json', 'Permintaan belum tersimpan. Periksa isian dan coba lagi.' );
        }
        return wp_insert_post( wp_slash( array(
            'post_type' => 'permintaan', 'post_status' => 'private', 'post_name' => $key,
            'post_title' => 'Permintaan Pelatihan', 'post_content' => $json,
            'comment_status' => 'closed', 'ping_status' => 'closed',
        ) ), true );
    } finally {
        $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
    }
}

function fc_request_flash( array $data ): bool {
    $key = bin2hex( random_bytes( 24 ) );
    if ( ! set_transient( 'fc_request_' . $key, $data, 5 * MINUTE_IN_SECONDS ) ) {
        return false;
    }
    $saved = setcookie( 'fc_request_feedback', $key, array(
        'expires' => time() + 5 * MINUTE_IN_SECONDS, 'path' => '/',
        'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax',
    ) );
    if ( ! $saved ) {
        delete_transient( 'fc_request_' . $key );
    }
    return $saved;
}

function fc_request_feedback( string $source, int $id ): array {
    $key = fc_request_text( $_COOKIE, 'fc_request_feedback' );
    if ( ! preg_match( '/^[a-f0-9]{48}$/D', $key ) ) {
        return array();
    }
    $state = get_transient( 'fc_request_' . $key );
    if ( ! is_array( $state ) || $state['source'] !== $source || $state['id'] !== $id ) {
        return array();
    }
    if ( ! $state['success'] ) {
        delete_transient( 'fc_request_' . $key );
    }
    return $state;
}

add_action( 'template_redirect', static function () {
    if ( is_singular( 'pelatihan' ) || is_page( 'pendaftaran' ) ) {
        nocache_headers();
    }
} );

add_action( 'admin_post_fc_training_request', 'fc_request_handle' );
add_action( 'admin_post_nopriv_fc_training_request', 'fc_request_handle' );
function fc_request_handle() {
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
        wp_die( 'Gunakan formulir pelatihan untuk membuat permintaan.', '', array( 'response' => 405 ) );
    }
    nocache_headers();
    $source = fc_request_text( $_POST, 'source' );
    $token = fc_request_text( $_POST, 'request_token' );
    $nonce = fc_request_text( $_POST, 'fc_request_nonce' );
    $id = filter_var( fc_request_text( $_POST, 'training_id' ), FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 0 ) ) );
    if ( ! in_array( $source, array( 'detail', 'pendaftaran' ), true ) || $id === false
        || ! preg_match( '/^[a-f0-9]{32}$/D', $token )
        || ! wp_verify_nonce( $nonce, fc_request_action( $source, $id, $token ) ) ) {
        wp_die( 'Formulir kedaluwarsa atau tidak valid. Buka kembali halaman pelatihan.', '', array( 'response' => 403 ) );
    }

    $training = fc_request_training( $id );
    if ( ( $id > 0 || $source === 'detail' ) && ! $training ) {
        wp_die( 'Pelatihan ini tidak tersedia.', '', array( 'response' => 400 ) );
    }

    list( $values, $errors ) = fc_request_validate( $_POST, $source, $training );
    $state = array( 'source' => $source, 'id' => $id, 'success' => false, 'errors' => $errors, 'values' => $values, 'token' => $token );
    if ( ! $errors ) {
        $saved = fc_request_store( $values, $token );
        if ( is_wp_error( $saved ) || ! $saved ) {
            $state['errors']['form'] = is_wp_error( $saved ) && $saved->get_error_code() === 'fc_request_busy'
                ? $saved->get_error_message() : 'Permintaan belum tersimpan. Coba kirim lagi.';
        } else {
            $state = array( 'source' => $source, 'id' => $id, 'success' => true );
        }
    }
    if ( ! fc_request_flash( $state ) ) {
        wp_die( $state['success'] ? 'Permintaan diterima.' : 'Formulir tidak dapat ditampilkan ulang. Buka kembali halaman pelatihan.', '',
            array( 'response' => $state['success'] ? 200 : 503 ) );
    }
    $return = $source === 'detail' ? get_permalink( $training ) : fc_registration_url( $id );
    wp_safe_redirect( $return . '#permintaan', 303 );
    exit;
}
