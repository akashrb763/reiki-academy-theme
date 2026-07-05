<?php
/**
 * Template Name: Articles Page Template
 *
 * @package Reiki_Academy
 */

get_header();
?>

<main id="primary" class="site-main">
    <!-- Page Header -->
    <section class="page-header">
        <div class="page-header-bg"></div>
        <div class="page-header-content fade-in">
            <span class="section-subtitle"><?php esc_html_e( 'Reflections & Wisdom', 'reiki-academy' ); ?></span>
            <h1><?php esc_html_e( 'Articles', 'reiki-academy' ); ?></h1>
        </div>
    </section>

    <!-- Intro / Description Section -->
    <section class="section" style="padding-bottom: 2rem;">
        <div class="container reveal text-center" style="max-width: 800px; margin: 0 auto;">
            <p style="font-weight: 300; line-height: 1.8; font-size: 1.2rem; color: var(--color-charcoal);">
                <?php esc_html_e( 'Drawing upon more than three decades of teaching and practice, Alexandra shares articles exploring the timeless principles, practical wisdom, and spiritual traditions that have shaped her work. Whether you\'re seeking a deeper understanding of Reiki, meditation, mantra, Vedic Healing, intuition, or the spiritual path, these writings are offered to inform, inspire, and support your own practice.', 'reiki-academy' ); ?>
            </p>
        </div>
    </section>

    <!-- Articles Feed Section -->
    <section class="section section-cream">
        <div class="container reveal">
            <?php
            // Query for blog posts
            $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
            $args = array(
                'post_type'      => 'article',
                'post_status'    => 'publish',
                'posts_per_page' => 6,
                'paged'          => $paged,
            );
            $articles_query = new WP_Query( $args );

            if ( $articles_query->have_posts() ) :
                ?>
                <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem;">
                    <?php
                    while ( $articles_query->have_posts() ) :
                        $articles_query->the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'pricing-card' ); ?> style="padding: 2.5rem; text-align: left; background-color: var(--color-white); display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="post-thumbnail" style="margin-bottom: 1.5rem; border-radius: var(--border-radius); overflow: hidden;">
                                        <?php the_post_thumbnail( 'medium_large', array( 'style' => 'width: 100%; height: auto; display: block;' ) ); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="entry-meta" style="font-size: 0.8rem; color: #888; margin-bottom: 0.75rem;">
                                    <span><?php echo get_the_date(); ?></span>
                                </div>

                                <h3 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--color-maroon); font-family: var(--font-headings); font-weight: 500;">
                                    <a href="<?php the_permalink(); ?>" style="color: inherit; text-decoration: none;"><?php the_title(); ?></a>
                                </h3>

                                <div class="entry-excerpt" style="font-weight: 300; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;">
                                    <?php
                                    $excerpt = get_the_excerpt();
                                    if ( empty( $excerpt ) ) {
                                        $excerpt = get_the_content();
                                    }
                                    $excerpt = wp_strip_all_tags( $excerpt );
                                    $trimmed_excerpt = wp_trim_words( $excerpt, 30, '' );
                                    echo esc_html( $trimmed_excerpt );
                                    ?>...<a href="<?php the_permalink(); ?>" style="color: var(--color-maroon); font-weight: 500; text-decoration: underline;"><?php esc_html_e( 'read more', 'reiki-academy' ); ?></a>
                                </div>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary" style="width: 100%; justify-content: center;"><?php esc_html_e( 'Read Full Article', 'reiki-academy' ); ?></a>
                        </article>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper" style="margin-top: 4rem; text-align: center;">
                    <?php
                    echo paginate_links( array(
                        'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                        'format'       => '?paged=%#%',
                        'current'      => max( 1, get_query_var( 'paged' ) ),
                        'total'        => $articles_query->max_num_pages,
                        'prev_text'    => '&larr; Previous',
                        'next_text'    => 'Next &rarr;',
                        'type'         => 'list',
                    ) );
                    ?>
                </div>

            <?php else : ?>
                <!-- Placeholder / Empty State -->
                <div class="text-center" style="max-width: 600px; margin: 4rem auto; padding: 4rem 2rem; background-color: var(--color-white); border-radius: var(--border-radius); border: 1px solid var(--color-beige);">
                    <span style="font-size: 3rem; color: var(--color-maroon); display: block; margin-bottom: 1.5rem;">✦</span>
                    <h3 style="font-size: 1.8rem; margin-bottom: 1rem; color: var(--color-maroon); font-family: var(--font-headings);"><?php esc_html_e( 'Reflections Coming Soon', 'reiki-academy' ); ?></h3>
                    <p style="font-weight: 300; line-height: 1.6; color: #666;">
                        <?php esc_html_e( 'Alexandra is currently writing articles which will be published here in the future. Please check back soon.', 'reiki-academy' ); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
get_footer();
