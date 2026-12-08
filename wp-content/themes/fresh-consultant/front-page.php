<?php
get_header();

$ready = function_exists( 'fc_training_summary' );
$state = $ready ? fc_catalog_state() : array();
$groups = fc_catalog_groups();
$results = array();
if ( $ready ) {
    foreach ( $groups as $group => list( $label, $page_key ) ) {
        if ( $state['sertifikasi'] !== '' && $state['sertifikasi'] !== $group ) {
            $state[ $page_key ] = 1;
            continue;
        }
        list( $query, $state[ $page_key ] ) = fc_catalog_query( $group, $state );
        $results[ $group ] = $query;
    }
}
?>
<main id="konten" class="fc-catalog">
    <section class="fc-hero" aria-labelledby="fc-catalog-title">
        <?php if ( has_header_image() ) : ?>
            <?php $image = get_custom_header(); ?>
            <img class="fc-hero-image fc-hero-custom" src="<?php echo esc_url( get_header_image() ); ?>" width="<?php echo esc_attr( $image->width ); ?>" height="<?php echo esc_attr( $image->height ); ?>" alt="" fetchpriority="high">
        <?php else : ?>
            <img class="fc-hero-image" src="<?php echo esc_url( fc_theme_asset( 'catalog-hero.webp' ) ); ?>" width="1600" height="723" alt="" fetchpriority="high">
        <?php endif; ?>
        <div class="fc-shell fc-hero-content">
            <p>Program Pelatihan</p>
            <h1 id="fc-catalog-title">Kembangkan Kompetensi, Siapkan<br class="fc-desktop-break"> Diri untuk Tantangan Profesional</h1>
        </div>
    </section>

    <div class="fc-shell fc-search-wrap" id="pencarian">
        <?php if ( $ready ) : ?>
            <form class="fc-search" action="<?php echo esc_url( home_url( '/' ) . '#daftar-pelatihan' ); ?>" method="get" role="search" aria-label="Cari dan filter pelatihan">
                <div class="fc-search-row">
                    <label class="fc-search-field">
                        <span class="fc-visually-hidden">Cari pelatihan atau kompetensi</span>
                        <?php fc_theme_icon( 'search' ); ?>
                        <input id="fc-q" name="q" type="search" maxlength="120" placeholder="Cari pelatihan atau kompetensi..." value="<?php echo esc_attr( $state['q'] ); ?>">
                    </label>
                    <button class="fc-button" type="submit">Cari Pelatihan</button>
                </div>
                <div class="fc-filters">
                    <?php foreach ( fc_catalog_filters() as $key => list( $label, $taxonomy ) ) : ?>
                        <?php $terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) ); ?>
                        <label class="fc-filter">
                            <span class="fc-visually-hidden"><?php echo esc_html( $label ); ?></span>
                            <select name="<?php echo esc_attr( $key ); ?>">
                                <option value=""><?php echo esc_html( $label ); ?></option>
                                <?php foreach ( is_array( $terms ) ? $terms : array() as $term ) : ?>
                                    <?php if ( $key === 'sertifikasi' && ! isset( $groups[ $term->slug ] ) ) { continue; } ?>
                                    <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $state[ $key ], $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php fc_theme_icon( 'down' ); ?>
                        </label>
                    <?php endforeach; ?>
                    <label class="fc-filter">
                        <span class="fc-visually-hidden">Urutkan</span>
                        <select name="urut">
                            <?php foreach ( fc_catalog_orders() as $key => $label ) : ?>
                                <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $state['urut'], $key ); ?>><?php echo esc_html( $key === 'tanggal-naik' ? 'Urutkan' : $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php fc_theme_icon( 'down' ); ?>
                    </label>
                    <?php if ( $state['q'] !== '' || $state['urut'] !== 'tanggal-naik' || array_filter( array_intersect_key( $state, fc_catalog_filters() ) ) ) : ?>
                        <a class="fc-reset" href="<?php echo esc_url( home_url( '/' ) . '#pencarian' ); ?>">Reset filter</a>
                    <?php endif; ?>
                </div>
            </form>
        <?php else : ?>
            <p>Katalog belum tersedia.</p>
        <?php endif; ?>
    </div>

    <div id="daftar-pelatihan">
        <?php foreach ( $results as $group => $query ) : ?>
            <?php
            list( $label, $page_key ) = $groups[ $group ];
            $current_page = $state[ $page_key ];
            ?>
            <section class="fc-catalog-group <?php echo $group === 'non-sertifikasi' ? 'fc-catalog-group-tinted' : ''; ?>" id="<?php echo esc_attr( $group ); ?>">
                <div class="fc-shell">
                    <h2><?php echo esc_html( $label ); ?></h2>
                    <?php if ( $query->have_posts() ) : ?>
                        <div class="fc-grid">
                            <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                                <?php get_template_part( 'template-parts/training-card', null, array( 'post_id' => get_the_ID() ) ); ?>
                            <?php endwhile; ?>
                        </div>
                        <?php if ( $query->max_num_pages > 1 ) : ?>
                            <nav class="fc-pagination" aria-label="<?php echo esc_attr( 'Halaman ' . $label ); ?>">
                                <?php
                                $last = (int) $query->max_num_pages;
                                $pages = array_unique( array_merge( array( 1 ), range( max( 1, $current_page - 2 ), min( $last, $current_page + 2 ) ), array( $last ) ) );
                                $previous = 0;
                                ?>
                                <?php if ( $current_page > 1 ) : ?>
                                    <a class="fc-page-arrow" href="<?php echo esc_url( fc_catalog_page_url( $state, $page_key, $current_page - 1, $group ) ); ?>" aria-label="Halaman sebelumnya"><?php fc_theme_icon( 'previous' ); ?></a>
                                <?php else : ?>
                                    <span class="fc-page-arrow" aria-hidden="true"><?php fc_theme_icon( 'previous' ); ?></span>
                                <?php endif; ?>
                                <?php
                                foreach ( $pages as $number ) :
                                    ?>
                                    <?php if ( $number > $previous + 1 ) : ?><span aria-hidden="true">…</span><?php endif; ?>
                                    <?php if ( $number === $current_page ) : ?>
                                        <span aria-current="page"><?php echo esc_html( $number ); ?></span>
                                    <?php else : ?>
                                        <a href="<?php echo esc_url( fc_catalog_page_url( $state, $page_key, $number, $group ) ); ?>" aria-label="<?php echo esc_attr( 'Halaman ' . $number ); ?>"><?php echo esc_html( $number ); ?></a>
                                    <?php endif; ?>
                                    <?php $previous = $number; ?>
                                <?php endforeach; ?>
                                <?php if ( $current_page < $last ) : ?>
                                    <a class="fc-page-arrow" href="<?php echo esc_url( fc_catalog_page_url( $state, $page_key, $current_page + 1, $group ) ); ?>" aria-label="Halaman berikutnya"><?php fc_theme_icon( 'next' ); ?></a>
                                <?php else : ?>
                                    <span class="fc-page-arrow" aria-hidden="true"><?php fc_theme_icon( 'next' ); ?></span>
                                <?php endif; ?>
                            </nav>
                        <?php endif; ?>
                    <?php else : ?>
                        <p>Tidak ada pelatihan yang cocok. <a href="<?php echo esc_url( home_url( '/' ) . '#pencarian' ); ?>">Reset filter</a></p>
                    <?php endif; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</main>
<?php get_footer(); ?>
