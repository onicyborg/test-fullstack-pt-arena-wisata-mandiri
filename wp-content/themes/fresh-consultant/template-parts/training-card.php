<?php
$post_id = (int) $args['post_id'];
$summary = fc_training_summary( $post_id );
$categories = wp_list_pluck( fc_training_terms( $post_id, 'kategori_pelatihan' ), 'name' );
$meta = array_filter( array( implode( ', ', $categories ), $summary['city'] ) );
?>
<article class="fc-card">
    <div class="fc-card-media">
        <?php fc_theme_picture( $post_id ); ?>
        <?php if ( $summary['method'] !== '' ) : ?>
            <span class="fc-card-method"><?php echo esc_html( $summary['method'] ); ?></span>
        <?php endif; ?>
    </div>
    <div class="fc-card-body">
        <h3><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>
        <?php if ( $meta ) : ?>
            <p class="fc-card-meta"><?php echo esc_html( implode( ' | ', $meta ) ); ?></p>
        <?php endif; ?>
        <p class="fc-card-date"><?php fc_theme_icon( 'calendar' ); ?> <?php echo esc_html( $summary['date'] ); ?></p>
    </div>
</article>
