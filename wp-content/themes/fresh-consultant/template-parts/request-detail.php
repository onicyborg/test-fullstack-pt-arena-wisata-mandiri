<?php
$training = fc_request_training( (int) ( $args['post_id'] ?? 0 ) );
if ( ! $training ) {
    return;
}
$state = fc_request_feedback( 'detail', $training->ID );
?>
<aside class="fc-detail-aside" id="permintaan" aria-labelledby="fc-aside-title">
    <h2 class="fc-visually-hidden" id="fc-aside-title">Permintaan Pelatihan</h2>
    <?php fc_form_feedback( $state ); ?>
    <form class="fc-request-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <?php fc_form_hidden( 'detail', $training->ID, $state ); ?>
        <?php foreach ( array( 'name', 'company', 'email', 'phone', 'title', 'message' ) as $key ) : ?>
            <?php fc_form_field( $key, $state, $key === 'title' ? get_the_title( $training ) : null ); ?>
        <?php endforeach; ?>
        <button type="submit" class="fc-button">Daftar Pelatihan Sekarang</button>
    </form>
</aside>