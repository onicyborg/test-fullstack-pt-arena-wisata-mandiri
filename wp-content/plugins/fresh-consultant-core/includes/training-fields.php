<?php
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes_pelatihan', static function () {
    add_meta_box( 'fc-training-details', 'Training details and schedule', 'fc_training_box', 'pelatihan' );
} );

add_action( 'admin_notices', static function () {
    $post_id = absint( $_GET['post'] ?? 0 );
    if ( ! $post_id || get_post_type( $post_id ) !== 'pelatihan' || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    $key = 'fc_training_error_' . get_current_user_id() . '_' . $post_id;
    $message = get_transient( $key );
    if ( $message ) {
        delete_transient( $key );
        echo '<div class="notice notice-error"><p>' . esc_html( $message ) . '</p></div>';
    }
} );

function fc_training_box( $post ) {
    wp_nonce_field( 'fc_save_training', 'fc_training_nonce' );
    foreach ( fc_training_fields() as $key => $label ) {
        printf(
            '<p><label for="fc_%1$s"><strong>%2$s</strong></label><br><textarea class="widefat" rows="3" id="fc_%1$s" name="fc_training[%1$s]">%3$s</textarea></p>',
            esc_attr( $key ),
            esc_html( $label ),
            esc_textarea( get_post_meta( $post->ID, '_fc_' . $key, true ) )
        );
    }

    foreach ( array( 'method' => array( 'Method', 'metode_pelatihan' ), 'certification' => array( 'Certification', 'jenis_sertifikasi' ) ) as $key => list( $label, $taxonomy ) ) {
        $terms = fc_training_terms( $post->ID, $taxonomy );
        printf( '<p><label for="fc_%1$s"><strong>%2$s</strong></label> ', esc_attr( $key ), esc_html( $label ) );
        echo fc_training_term_dropdown( $taxonomy, 'fc_training[' . $key . ']', 'fc_' . $key, $terms[0]->term_id ?? 0 );
        echo '</p>';
    }
    echo '<p><label for="fc_main_city"><strong>Primary city when no dates are set</strong></label> ';
    echo fc_training_term_dropdown( 'lokasi_pelatihan', 'fc_training[main_city]', 'fc_main_city',
        (int) get_post_meta( $post->ID, '_fc_main_city', true )
    );
    echo '</p><h3>Schedule</h3><p>Leave a row empty to remove it. Save to add more empty rows.</p>';

    $saved_rows = get_post_meta( $post->ID, '_fc_schedule', true );
    $rows = array_merge( is_array( $saved_rows ) ? $saved_rows : array(), array( array(), array() ) );
    foreach ( $rows as $index => $row ) {
        echo '<fieldset style="margin: 0 0 1rem"><legend>Schedule ' . esc_html( $index + 1 ) . '</legend>';
        foreach ( array( 'start' => 'Start', 'end' => 'End', 'place' => 'Venue' ) as $key => $label ) {
            printf( '<label>%1$s <input type="%2$s" name="fc_training[schedule][%3$d][%4$s]" value="%5$s"></label> ',
                esc_html( $label ), $key === 'place' ? 'text' : 'date', $index, esc_attr( $key ), esc_attr( $row[ $key ] ?? '' )
            );
        }
        echo '<label>City ';
        echo fc_training_term_dropdown( 'lokasi_pelatihan', "fc_training[schedule][$index][city]", 'fc_city_' . $index, $row['city'] ?? 0 );
        echo '</label></fieldset>';
    }
}

function fc_training_term_dropdown( $taxonomy, $name, $id, $selected ) {
    return wp_dropdown_categories( array(
        'taxonomy'          => $taxonomy,
        'hide_empty'        => false,
        'show_option_none'  => 'Select',
        'option_none_value' => '0',
        'name'              => $name,
        'id'                => $id,
        'selected'          => $selected,
        'echo'              => false,
    ) );
}

function fc_training_term_id( $value, $taxonomy ) {
    if ( ! is_scalar( $value ) || ! ctype_digit( (string) $value ) ) {
        return 0;
    }
    $term = get_term( (int) $value, $taxonomy );
    return $term instanceof WP_Term ? $term->term_id : 0;
}

function fc_iso_date( $value ) {
    if ( ! is_string( $value ) || ! preg_match( '/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $value, $parts ) ) {
        return false;
    }
    return checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] );
}

function fc_store_training( $post_id, array $data ) {
    $method = fc_training_term_id( $data['method'] ?? 0, 'metode_pelatihan' );
    $certification = fc_training_term_id( $data['certification'] ?? 0, 'jenis_sertifikasi' );
    $main_city = fc_training_term_id( $data['main_city'] ?? 0, 'lokasi_pelatihan' );
    $cert_term = $certification ? get_term( $certification, 'jenis_sertifikasi' ) : null;
    if ( ! $method || ! $cert_term instanceof WP_Term || ! in_array( $cert_term->slug, array( 'sertifikasi', 'non-sertifikasi' ), true ) ) {
        return new WP_Error( 'fc_classification', 'Select a method and a valid certification type.' );
    }
    if ( ! empty( $data['main_city'] ) && ! $main_city ) {
        return new WP_Error( 'fc_city', 'Select a valid primary city.' );
    }

    $rows = $data['schedule'] ?? array();
    if ( ! is_array( $rows ) ) {
        return new WP_Error( 'fc_schedule', 'The schedule format is invalid.' );
    }
    $schedule = array();
    foreach ( $rows as $row ) {
        if ( ! is_array( $row ) ) {
            return new WP_Error( 'fc_schedule', 'The schedule format is invalid.' );
        }
        $start = $row['start'] ?? '';
        $end = $row['end'] ?? '';
        $place = $row['place'] ?? '';
        $city = $row['city'] ?? 0;
        if ( $start === '' && $end === '' && $place === '' && empty( $city ) ) {
            continue;
        }
        $city = fc_training_term_id( $city, 'lokasi_pelatihan' );
        if ( ! fc_iso_date( $start ) || ! fc_iso_date( $end ) || $end < $start || ! $city || ! is_string( $place ) ) {
            return new WP_Error( 'fc_schedule', 'Each schedule needs a valid city and an end date on or after the start date.' );
        }
        $schedule[] = array( 'start' => $start, 'end' => $end, 'city' => $city, 'place' => sanitize_text_field( $place ) );
    }

    $sort = $schedule;
    usort( $sort, static function ( $left, $right ) {
        return strcmp( $left['start'], $right['start'] );
    } );
    $locations = $schedule ? array_values( array_unique( array_column( $schedule, 'city' ) ) ) : ( $main_city ? array( $main_city ) : array() );

    foreach ( array( 'metode_pelatihan' => array( $method ), 'jenis_sertifikasi' => array( $certification ), 'lokasi_pelatihan' => $locations ) as $taxonomy => $terms ) {
        $result = wp_set_object_terms( $post_id, $terms, $taxonomy );
        if ( is_wp_error( $result ) ) {
            return $result;
        }
    }
    foreach ( fc_training_fields() as $key => $label ) {
        $value = $data[ $key ] ?? '';
        update_post_meta( $post_id, '_fc_' . $key, wp_slash( sanitize_textarea_field( is_string( $value ) ? $value : '' ) ) );
    }
    update_post_meta( $post_id, '_fc_main_city', $main_city );
    update_post_meta( $post_id, '_fc_schedule', wp_slash( $schedule ) );
    update_post_meta( $post_id, '_fc_has_schedule', $schedule ? 1 : 0 );
    update_post_meta( $post_id, '_fc_primary_date', $sort[0]['start'] ?? '' );
    return true;
}

add_action( 'save_post_pelatihan', 'fc_save_training', 10, 2 );
function fc_save_training( $post_id, $post ) {
    $nonce = $_POST['fc_training_nonce'] ?? '';
    if ( ! is_string( $nonce ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'fc_save_training' )
        || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id )
        || ! isset( $_POST['fc_training'] ) || ! is_array( $_POST['fc_training'] ) ) {
        return;
    }

    $result = fc_store_training( $post_id, wp_unslash( $_POST['fc_training'] ) );
    if ( ! is_wp_error( $result ) ) {
        return;
    }

    set_transient( 'fc_training_error_' . get_current_user_id() . '_' . $post_id, $result->get_error_message(), MINUTE_IN_SECONDS );
    if ( $post->post_status === 'publish' && ! metadata_exists( 'post', $post_id, '_fc_has_schedule' ) ) {
        remove_action( 'save_post_pelatihan', 'fc_save_training', 10 );
        wp_update_post( array( 'ID' => $post_id, 'post_status' => 'draft' ) );
        add_action( 'save_post_pelatihan', 'fc_save_training', 10, 2 );
    }
}