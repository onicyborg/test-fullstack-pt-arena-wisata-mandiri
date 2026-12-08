<?php
defined( 'ABSPATH' ) || exit;

function fc_form_feedback( array $state ): void {
    if ( ! empty( $state['success'] ) ) {
        echo '<p class="fc-feedback fc-feedback-ok" data-request-feedback="success" role="status" tabindex="-1">Permintaan pelatihan diterima.</p>';
    } elseif ( ! empty( $state['errors'] ) ) {
        printf( '<p id="fc-form-error" class="fc-feedback fc-feedback-error" data-request-feedback="error" role="alert" tabindex="-1">%s</p>',
            esc_html( $state['errors']['form'] ?? 'Periksa kolom yang ditandai, lalu kirim kembali.' )
        );
    }
    ?>
    <div class="fc-toast" data-request-toast hidden>
        <div>
            <strong data-toast-title></strong>
            <p data-toast-message></p>
        </div>
        <button type="button" class="fc-toast-close" aria-label="Tutup notifikasi">&times;</button>
    </div>
    <div class="fc-visually-hidden" data-toast-success role="status" aria-atomic="true"></div>
    <div class="fc-visually-hidden" data-toast-error role="alert" aria-atomic="true"></div>
    <?php
}

function fc_form_hidden( string $source, int $id, array $state ): void {
    $token = $state['token'] ?? bin2hex( random_bytes( 16 ) );
    foreach ( array( 'action' => 'fc_training_request', 'source' => $source, 'training_id' => $id, 'request_token' => $token ) as $key => $value ) {
        printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $key ), esc_attr( (string) $value ) );
    }
    wp_nonce_field( fc_request_action( $source, $id, $token ), 'fc_request_nonce', false );
}

function fc_form_field( string $key, array $state, ?string $fixed = null, bool $required = true ): void {
    $fields = array(
        'title' => array( 'Judul Pelatihan', 'text', 150, '' ),
        'participants' => array( 'Jumlah Peserta', 'number', 0, '' ),
        'company' => array( 'Nama Perusahaan', 'text', 150, 'organization' ),
        'name' => array( 'Nama Lengkap', 'text', 150, 'name' ),
        'email' => array( 'Email', 'email', 254, 'email' ),
        'phone' => array( 'No. HP', 'tel', 40, 'tel' ),
        'message' => array( 'Pesan', 'textarea', 2000, '' ),
    );
    list( $label, $type, $max, $autocomplete ) = $fields[ $key ];
    $id = 'fc-field-' . $key;
    $value = $fixed ?? ( $state['values'][ $key ] ?? '' );
    $error = $state['errors'][ $key ] ?? '';
    $attributes = sprintf( 'id="%s" name="%s"', esc_attr( $id ), esc_attr( $key ) );
    if ( $required && $fixed === null ) {
        $attributes .= ' required';
    }
    if ( $fixed !== null ) {
        $attributes .= ' readonly';
    }
    if ( $max > 0 ) {
        $attributes .= ' maxlength="' . esc_attr( $max ) . '"';
    }
    if ( $type === 'number' ) {
        $attributes .= ' min="1" step="1"';
    }
    if ( $autocomplete !== '' ) {
        $attributes .= ' autocomplete="' . esc_attr( $autocomplete ) . '"';
    }
    if ( $error !== '' ) {
        $attributes .= ' aria-invalid="true" aria-describedby="' . esc_attr( $id . '-error' ) . '"';
    }

    echo '<div class="fc-form-field">';
    printf( '<label for="%s">%s%s</label>', esc_attr( $id ), esc_html( $label ),
        $required && $fixed === null ? ' <span class="fc-required" aria-hidden="true">*</span>' : ''
    );
    if ( $type === 'textarea' ) {
        printf( '<textarea %s rows="4">%s</textarea>', $attributes, esc_textarea( (string) $value ) );
    } else {
        printf( '<input type="%s" %s value="%s">', esc_attr( $type ), $attributes, esc_attr( (string) $value ) );
    }
    printf( '<p id="%s" class="fc-field-error"%s>%s</p>',
        esc_attr( $id . '-error' ), $error === '' ? ' hidden' : '', esc_html( $error )
    );
    echo '</div>';
}

function fc_registration_first_step( array $state ): int {
    $errors = $state['errors'] ?? array();
    if ( array_intersect( array_keys( $errors ), array( 'title', 'participants', 'company' ) ) ) {
        return 0;
    }
    if ( array_intersect( array_keys( $errors ), array( 'name', 'email', 'phone', 'message' ) ) ) {
        return 1;
    }
    return isset( $errors['form'] ) ? 2 : 0;
}
