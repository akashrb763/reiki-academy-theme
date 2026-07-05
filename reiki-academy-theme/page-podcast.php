<?php
/**
 * Template Name: Podcast Page Template
 *
 * @package Reiki_Academy
 */

get_header();

if ( reiki_academy_is_elementor_active() ) {
    while ( have_posts() ) :
        the_post();
        ?>
        <main id="primary" class="site-main">
            <?php the_content(); ?>
        </main>
        <?php
    endwhile;
} else {
    ?>
    <main id="primary" class="site-main">
        <!-- Page Header -->
        <section class="page-header">
            <div class="page-header-bg"></div>
            <div class="page-header-content fade-in">
                <span class="section-subtitle"><?php esc_html_e( 'Conversations & Reflections', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Spiritual Wealth Podcast', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Podcast Grid Section -->
        <section class="section">
            <div class="container reveal">
                <div class="podcast-grid" style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 4rem;">
                    <!-- Episodes List -->
                    <div>
                        <span class="section-subtitle"><?php esc_html_e( 'Featured Episodes', 'reiki-academy' ); ?></span>
                        <h2 style="font-size: 2.5rem; margin-bottom: 2rem;"><?php esc_html_e( 'Listen & Explore', 'reiki-academy' ); ?></h2>
                        
                        <p style="font-weight: 300; line-height: 1.8; font-size: 1.15rem; margin-bottom: 2.5rem; color: var(--color-charcoal);">
                            <?php esc_html_e( "The Spiritual Wealth podcast is an extension of Alexandra's work, offering conversations, guided meditations, and reflections drawn from more than thirty-five years of healing, teaching, and spiritual practice. Whether you're new to Reiki or have been walking the spiritual path for many years, you'll find episodes exploring meditation, Sanskrit mantra, intuition, Vedic Healing, energy healing, and the timeless wisdom of India's spiritual traditions. Listen on your favorite podcast platform or explore featured episodes below.", 'reiki-academy' ); ?>
                        </p>

                        <?php
                        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                        $args = array(
                            'post_type'      => 'podcast',
                            'post_status'    => 'publish',
                            'posts_per_page' => 10,
                            'paged'          => $paged,
                        );
                        $podcast_query = new WP_Query( $args );

                        if ( $podcast_query->have_posts() ) :
                            $index = 0;
                            while ( $podcast_query->have_posts() ) :
                                $podcast_query->the_post();
                                $audio_url = get_post_meta( get_the_ID(), '_podcast_audio_url', true );
                                $duration  = get_post_meta( get_the_ID(), '_podcast_duration', true );
                                $border_style = $index > 0 ? 'border-top: 1px solid var(--color-beige); padding-top: 2rem;' : '';
                                ?>
                                <div class="contact-item" style="margin-bottom: 2rem; <?php echo esc_attr( $border_style ); ?>">
                                    <div class="contact-item-text" style="width: 100%; display: flex; flex-direction: column; gap: 0.5rem;">
                                        <h4 style="font-size: 1.2rem; font-family: var(--font-headings); font-weight: 500; color: var(--color-maroon); margin-bottom: 0;"><?php the_title(); ?></h4>
                                        <?php if ( ! empty( $duration ) ) : ?>
                                            <p style="font-size: 0.85rem; color: #777; margin: 0;"><?php printf( esc_html__( 'Duration: %s', 'reiki-academy' ), esc_html( $duration ) ); ?></p>
                                        <?php endif; ?>
                                        <div style="font-weight: 300; line-height: 1.6; margin-top: 0.5rem; margin-bottom: 1rem;">
                                            <?php the_excerpt(); ?>
                                        </div>
                                        <?php if ( ! empty( $audio_url ) ) : ?>
                                            <a href="<?php echo esc_url( $audio_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="width: fit-content; display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.5rem;">
                                                <span style="font-size: 0.9rem;">▶</span> <?php esc_html_e( 'Play Episode', 'reiki-academy' ); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php
                                $index++;
                            endwhile;
                            wp_reset_postdata();
                            ?>
                            
                            <!-- Pagination -->
                            <div class="pagination-wrapper" style="margin-top: 3rem;">
                                <?php
                                echo paginate_links( array(
                                    'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                                    'format'       => '?paged=%#%',
                                    'current'      => max( 1, get_query_var( 'paged' ) ),
                                    'total'        => $podcast_query->max_num_pages,
                                    'prev_text'    => '&larr; Previous',
                                    'next_text'    => 'Next &rarr;',
                                    'type'         => 'list',
                                ) );
                                ?>
                            </div>
                        <?php else : ?>
                            <div class="text-center" style="padding: 3rem 1rem; border: 1px dashed var(--color-beige); border-radius: var(--border-radius);">
                                <p style="font-weight: 300; color: #777; margin: 0;"><?php esc_html_e( 'No podcast episodes have been published yet. Please check back soon!', 'reiki-academy' ); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Sidebar Subscription -->
                    <div style="background-color: var(--color-cream); padding: 3rem; border-radius: var(--border-radius); border: 1px solid var(--color-beige); height: fit-content;">
                        <h3 style="font-size: 1.6rem; margin-bottom: 1rem; color: var(--color-maroon);"><?php esc_html_e( 'Subscribe to Our Stream', 'reiki-academy' ); ?></h3>
                        <p style="font-weight: 300; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Listen on your favorite directories and streaming networks. We publish new episodes regularly.', 'reiki-academy' ); ?></p>
                        
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <a href="#" class="platform-btn" style="justify-content: center; padding: 1rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.85rem;">
                                <?php esc_html_e( 'Apple Podcasts', 'reiki-academy' ); ?>
                            </a>
                            <a href="#" class="platform-btn" style="justify-content: center; padding: 1rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.85rem;">
                                <?php esc_html_e( 'Spotify', 'reiki-academy' ); ?>
                            </a>
                            <a href="#" class="platform-btn" style="justify-content: center; padding: 1rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.85rem;">
                                <?php esc_html_e( 'YouTube Channel', 'reiki-academy' ); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
