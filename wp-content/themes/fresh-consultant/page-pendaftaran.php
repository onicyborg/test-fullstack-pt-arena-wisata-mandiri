<?php
get_header();

$ready = function_exists( 'fc_request_training' );
$parameter = $ready ? fc_request_text( $_GET, 'pelatihan' ) : '';
$id = filter_var( $parameter, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
$training = $ready && $id ? fc_request_training( (int) $id ) : null;
$training_id = $training ? $training->ID : 0;
$state = $ready ? fc_request_feedback( 'pendaftaran', $training_id ) : array();
?>
<main id="konten" class="fc-registration">
    <div class="fc-shell fc-registration-layout">
        <div class="fc-registration-panel">
            <h1>Pendaftaran Pelatihan</h1>
            <p>Lengkapi data secara bertahap</p>
            <img src="<?php echo esc_url( fc_theme_asset( 'registration-panel.webp' ) ); ?>" width="752" height="725" alt="">
        </div>
        <section class="fc-registration-content" id="permintaan" aria-labelledby="fc-registration-title">
            <h2 id="fc-registration-title">Daftarkan kebutuhan pelatihan Anda</h2>
            <?php if ( ! $ready ) : ?>
                <p>Formulir pendaftaran belum tersedia.</p>
            <?php else : ?>
                <?php if ( isset( $_GET['pelatihan'] ) && ! $training ) : ?>
                    <p class="fc-feedback" role="status">Pelatihan dari tautan ini tidak tersedia. Isi judul pelatihan yang kamu perlukan.</p>
                <?php endif; ?>
                <?php fc_form_feedback( $state ); ?>
                <form class="fc-request-form" data-registration data-start="<?php echo esc_attr( fc_registration_first_step( $state ) ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <?php fc_form_hidden( 'pendaftaran', $training_id, $state ); ?>
                    <div class="fc-step-progress" data-progress hidden>
                        <div class="fc-step-bars" aria-hidden="true"><span></span><span></span><span></span></div>
                        <p data-progress-label aria-live="polite"></p>
                    </div>
                    <fieldset data-step="Informasi Pelatihan">
                        <legend>Informasi Pelatihan</legend>
                        <div class="fc-form-grid">
                            <?php fc_form_field( 'title', $state, $training ? get_the_title( $training ) : null ); ?>
                            <?php fc_form_field( 'participants', $state ); ?>
                        </div>
                        <?php fc_form_field( 'company', $state ); ?>
                    </fieldset>
                    <fieldset data-step="Data Kontak">
                        <legend>Data Kontak</legend>
                        <div class="fc-form-grid">
                            <?php fc_form_field( 'name', $state ); ?>
                            <?php fc_form_field( 'email', $state ); ?>
                        </div>
                        <?php fc_form_field( 'phone', $state ); ?>
                        <?php fc_form_field( 'message', $state, null, false ); ?>
                    </fieldset>
                    <fieldset data-step="Tinjau dan Kirim" hidden>
                        <legend>Tinjau dan Kirim</legend>
                        <dl class="fc-request-review" data-review></dl>
                    </fieldset>
                    <div class="fc-request-actions">
                        <button type="button" class="fc-button fc-button-back" data-back hidden>Kembali</button>
                        <button type="button" class="fc-button" data-next hidden>Selanjutnya <?php fc_theme_icon( 'next' ); ?></button>
                        <button type="submit" class="fc-button" data-submit>Kirim Pendaftaran</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php get_footer(); ?>
