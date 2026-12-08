<?php
$contact = fc_theme_contact();
$dial = preg_replace( '/[^+0-9]/', '', $contact['phone'] );
?>
<footer class="fc-footer" id="kontak">
    <div class="fc-shell">
        <a class="fc-footer-mark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Fresh Consultant">
            <img src="<?php echo esc_url( fc_theme_asset( 'fresh-consultant-mark.png' ) ); ?>" alt="" width="262" height="139" loading="lazy">
        </a>
        <div class="fc-footer-inner">
            <div class="fc-footer-identity" id="tentang-kami">
                <strong><?php echo esc_html( $contact['company'] ); ?></strong>
                <?php if ( $contact['address'] !== '' ) : ?>
                    <address><?php echo esc_html( $contact['address'] ); ?></address>
                <?php endif; ?>
                <div class="fc-footer-badges">
                    <div>
                        <p>Terdaftar di</p>
                        <img src="<?php echo esc_url( fc_theme_asset( 'alpk3.webp' ) ); ?>" width="143" height="51" alt="ALPK3 Indonesia" loading="lazy">
                    </div>
                    <div>
                        <p>Tersertifikasi</p>
                        <div class="fc-iso-badges">
                            <img src="<?php echo esc_url( fc_theme_asset( 'iso-9001.webp' ) ); ?>" width="53" height="51" alt="ISO 9001:2015" loading="lazy">
                            <img src="<?php echo esc_url( fc_theme_asset( 'iso-45001.webp' ) ); ?>" width="52" height="51" alt="ISO 45001:2018" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h2>Navigasi</h2>
                <nav aria-label="Navigasi kaki halaman">
                    <?php foreach ( fc_theme_navigation() as $label => $url ) : ?>
                        <?php if ( $label !== 'Pelatihan' ) : ?>
                            <a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            </div>
            <div class="fc-footer-contact">
                <h2>Butuh bantuan?</h2>
                <?php if ( preg_match( '/^\+?[0-9]+$/D', $dial ) ) : ?>
                    <a href="<?php echo esc_url( 'tel:' . $dial ); ?>">
                        <span class="fc-contact-icon"><?php fc_theme_icon( 'phone' ); ?></span>
                        <span>Kontak <small><?php echo esc_html( $contact['phone'] ); ?></small></span>
                    </a>
                <?php endif; ?>
                <?php if ( is_email( $contact['email'] ) ) : ?>
                    <a href="<?php echo esc_url( 'mailto:' . $contact['email'] ); ?>">
                        <span class="fc-contact-icon"><?php fc_theme_icon( 'mail' ); ?></span>
                        <span>Email <small><?php echo esc_html( $contact['email'] ); ?></small></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <p class="fc-copyright">Copyright <?php echo esc_html( wp_date( 'Y' ) ); ?>. <?php echo esc_html( $contact['company'] ); ?></p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
