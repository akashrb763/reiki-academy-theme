<?php
/**
 * The template for displaying all single article posts
 *
 * @package Reiki_Academy
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <!-- Article Header -->
        <section class="page-header" style="position: relative;">
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="page-header-bg" style="background-image: linear-gradient(to bottom, rgba(250, 246, 238, 0.3), rgba(250, 246, 238, 0.95)), url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>'); background-size: cover; background-position: center;"></div>
            <?php else : ?>
                <div class="page-header-bg" style="background-image: linear-gradient(to bottom, rgba(250, 246, 238, 0.3), rgba(250, 246, 238, 0.95)), url('<?php echo esc_url( get_template_directory_uri() ); ?>/images/hero_bg.png'); background-size: cover; background-position: center;"></div>
            <?php endif; ?>
            
            <div class="page-header-content fade-in" style="max-width: 800px; margin: 0 auto; text-align: center;">
                <span class="section-subtitle"><?php echo get_the_date(); ?></span>
                <h1 class="entry-title" style="font-size: 3rem; margin-top: 1rem; color: var(--color-maroon); font-family: var(--font-headings);"><?php the_title(); ?></h1>
            </div>
        </section>

        <!-- Article Content -->
        <section class="section">
            <div class="container" style="max-width: 800px; margin: 0 auto; padding-top: 2rem; padding-bottom: 4rem;">
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <div class="entry-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem; color: var(--color-charcoal);">
                        <?php
                        the_content();

                        wp_link_pages(
                            array(
                                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'reiki-academy' ),
                                'after'  => '</div>',
                            )
                        );
                        ?>
                    </div>
                    
                    <footer class="entry-footer" style="margin-top: 4rem; border-top: 1px solid var(--color-beige); padding-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
                        <a href="<?php echo esc_url( home_url( '/articles' ) ); ?>" class="btn btn-secondary">&larr; <?php esc_html_e( 'Back to Articles', 'reiki-academy' ); ?></a>
                    </footer>
                </article>
            </div>
        </section>
        <?php
    endwhile; // End of the loop.
    ?>
</main>

<?php
get_footer();
