<?php
$links = fc_theme_navigation();
$contact_url = function_exists('fc_registration_url') ? fc_registration_url() : home_url('/') . '#kontak';
$search_anchor = function_exists('fc_training_summary') ? '#fc-q' : '#pencarian';
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(is_front_page() ? 'fc-catalog-page' : ''); ?>>
    <?php wp_body_open(); ?>
    <a class="fc-skip" href="#konten">Lewati ke konten</a>
    <header class="fc-header">
        <div class="fc-shell fc-header-inner">
            <div class="fc-brand">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Fresh Consultant">
                        <img class="fc-logo-fallback" src="<?php echo esc_url(fc_theme_asset('fresh-consultant-mark.png')); ?>" alt="" width="262" height="139">
                    </a>
                <?php endif; ?>
            </div>
            <nav class="fc-desktop-nav" aria-label="Navigasi utama">
                <?php foreach ($links as $label => $url) : ?>
                    <?php if ($label === 'Pelatihan') : ?>
                        <details class="fc-training-nav">
                            <summary>Pelatihan <?php fc_theme_icon('down'); ?></summary>
                            <div>
                                <a href="<?php echo esc_url($url); ?>">Semua Pelatihan</a>
                                <a href="<?php echo esc_url(home_url('/') . '#sertifikasi'); ?>">Sertifikasi</a>
                                <a href="<?php echo esc_url(home_url('/') . '#non-sertifikasi'); ?>">Non Sertifikasi</a>
                            </div>
                        </details>
                    <?php else : ?>
                        <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
            <div class="fc-header-actions">
                <a class="fc-search-link" href="<?php echo esc_url(home_url('/') . $search_anchor); ?>" aria-label="Cari pelatihan">
                    <?php fc_theme_icon('search'); ?>
                </a>
                <a class="fc-button fc-contact-link" href="<?php echo esc_url( $contact_url ); ?>">Hubungi Kami</a>
            </div>
            <details class="fc-nav">
                <summary><?php fc_theme_icon('menu'); ?> Menu</summary>
                <nav aria-label="Navigasi utama">
                    <?php foreach ($links as $label => $url) : ?>
                        <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
                    <?php endforeach; ?>
                    <a href="<?php echo esc_url( $contact_url ); ?>">Hubungi Kami</a>
                </nav>
            </details>
        </div>
    </header>