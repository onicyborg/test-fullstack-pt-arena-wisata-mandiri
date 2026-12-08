<?php get_header(); ?>
<main class="fc-shell fc-section" id="konten">
    <?php if ( is_404() || ! have_posts() ) : ?>
        <h1>Halaman tidak ditemukan</h1>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke katalog</a>
    <?php else : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</main>
<?php get_footer(); ?>