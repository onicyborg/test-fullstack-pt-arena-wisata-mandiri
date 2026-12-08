<?php get_header(); ?>
<main id="konten" class="fc-detail">
    <?php while (have_posts()) : the_post(); ?>
        <?php
        $post_id = get_the_ID();
        $summary = fc_training_summary($post_id);
        $schedule = fc_training_schedule($post_id);
        $certificate = get_post_meta($post_id, '_fc_certificate', true);
        $sections = array(
            'overview' => 'Overview',
            'kurikulum' => 'Kurikulum',
            'persyaratan' => 'Persyaratan',
            'fasilitas' => 'Fasilitas',
            'training-method' => 'Training Method',
            'jadwal' => 'Jadwal',
        );
        $details = array(
            'persyaratan' => array('requirements', 'Persyaratan Peserta'),
            'fasilitas' => array('facilities', 'Fasilitas'),
            'training-method' => array('training_method', 'Training Method'),
        );
        $category_ids = wp_list_pluck(fc_training_terms($post_id, 'kategori_pelatihan'), 'term_id');
        $related = $category_ids ? get_posts(array(
            'post_type' => 'pelatihan',
            'post_status' => 'publish',
            'posts_per_page' => 3,
            'post__not_in' => array($post_id),
            'orderby' => array('title' => 'ASC', 'ID' => 'ASC'),
            'tax_query' => array(
                array('taxonomy' => 'kategori_pelatihan', 'field' => 'term_id', 'terms' => $category_ids, 'include_children' => false),
            ),
        )) : array();
        ?>
        <section class="fc-detail-hero">
            <div class="fc-shell fc-detail-hero-inner">
                <div>
                    <h1><?php the_title(); ?></h1>
                    <?php if ($certificate !== '') : ?>
                        <p class="fc-certificate"><?php fc_theme_icon('check'); ?> <?php echo esc_html($certificate); ?></p>
                    <?php endif; ?>
                    <?php if (fc_request_training($post_id)) : ?>
                        <a class="fc-button" href="<?php echo esc_url(fc_registration_url($post_id)); ?>">Daftar Pelatihan Sekarang</a>
                    <?php else : ?>
                        <a class="fc-button" href="#jadwal">Lihat Jadwal Pelatihan</a>
                    <?php endif; ?>
                </div>
                <?php fc_theme_picture($post_id, true); ?>
            </div>
        </section>
        <div class="fc-detail-facts">
            <ul class="fc-shell" aria-label="Ringkasan pelatihan">
                <?php foreach (array('date' => array('Jadwal', 'calendar'), 'method' => array('Metode', 'screen'), 'city' => array('Lokasi', 'pin')) as $key => list($label, $icon)) : ?>
                    <?php if ($summary[$key] !== '') : ?>
                        <li>
                            <?php fc_theme_icon($icon); ?>
                            <span class="fc-visually-hidden"><?php echo esc_html($label); ?> </span>
                            <?php echo esc_html($summary[$key]); ?>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="fc-section-nav">
            <nav class="fc-shell" aria-label="Bagian pelatihan">
                <?php foreach ($sections as $anchor => $label) : ?>
                    <a href="#<?php echo esc_attr($anchor); ?>"><?php echo esc_html($label); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
        <div class="fc-shell fc-detail-content">
            <article class="fc-detail-body">
                <section id="overview">
                    <h2>Tentang Pelatihan</h2><?php the_content(); ?>
                </section>
                <section id="kurikulum">
                    <h2>Modul yang Dipelajari</h2>
                    <?php $modules = preg_split('/\R/u', trim(get_post_meta($post_id, '_fc_curriculum', true)), -1, PREG_SPLIT_NO_EMPTY); ?>
                    <?php if (! $modules) : ?><p>Kurikulum belum tersedia.</p><?php endif; ?>
                    <?php foreach ($modules ?: array() as $module) : ?>
                        <?php list($title, $description) = array_pad(array_map('trim', explode('|', $module, 2)), 2, ''); ?>
                        <?php if ($title === '') {
                            continue;
                        } ?>
                        <details open>
                            <summary><?php echo esc_html($title); ?><?php fc_theme_icon('down'); ?></summary>
                            <?php if ($description !== '') : ?>
                                <p><?php fc_theme_icon('check'); ?> <?php echo esc_html($description); ?></p>
                            <?php endif; ?>
                        </details>
                    <?php endforeach; ?>
                </section>
                <?php foreach ($details as $anchor => list($key, $title)) : ?>
                    <?php $lines = preg_split('/\R/u', trim(get_post_meta($post_id, '_fc_' . $key, true)), -1, PREG_SPLIT_NO_EMPTY); ?>
                    <section id="<?php echo esc_attr($anchor); ?>">
                        <h2><?php echo esc_html($title); ?></h2>
                        <?php if ($lines) : ?>
                            <ul class="fc-check-list">
                                <?php foreach ($lines as $line) : ?>
                                    <li><?php fc_theme_icon('check'); ?> <?php echo esc_html($line); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p>Informasi belum tersedia.</p>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
                <section id="jadwal">
                    <h2>Jadwal Pelatihan Tersedia</h2>
                    <?php if ($schedule) : ?>
                        <table class="fc-table">
                            <thead>
                                <tr>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Tempat</th>
                                    <th scope="col">Kota</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schedule as $row) : ?>
                                    <?php $city = get_term($row['city'], 'lokasi_pelatihan'); ?>
                                    <tr>
                                        <td><?php echo esc_html(fc_training_date($row['start'], $row['end'])); ?></td>
                                        <td><?php echo esc_html($row['place'] !== '' ? $row['place'] : 'Belum tersedia'); ?></td>
                                        <td><?php echo esc_html($city instanceof WP_Term ? $city->name : 'Belum tersedia'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <p>Jadwal belum tersedia.</p>
                    <?php endif; ?>
                </section>
            </article>
            <?php get_template_part('template-parts/request-detail', null, array('post_id' => $post_id)); ?>
        </div>
        <?php if ($related) : ?>
            <section class="fc-related" aria-labelledby="fc-related-title">
                <div class="fc-shell">
                    <h2 id="fc-related-title">Pelatihan yang Mungkin Anda Butuhkan</h2>
                    <div class="fc-grid">
                        <?php foreach ($related as $training) : ?>
                            <?php get_template_part('template-parts/training-card', null, array('post_id' => $training->ID)); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>