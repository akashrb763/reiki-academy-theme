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
                <span class="section-subtitle"><?php esc_html_e( 'A podcast exploring Reiki, Vedic Healing, meditation, mantra, and spiritual practice.', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Spiritual Wealth Podcast', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Podcast Grid Section -->
        <section class="section">
            <div class="container reveal">
                <div class="podcast-grid" style="max-width: 800px; margin: 0 auto;">
                    <!-- Episodes List -->
                    <div>
                        <p style="font-weight: 300; line-height: 1.8; font-size: 1.15rem; margin-bottom: 1.5rem; color: var(--color-charcoal);">
                            <?php esc_html_e( "The Spiritual Wealth podcast is an extension of Alexandra's work, offering conversations, guided meditations, and reflections drawn from more than thirty-five years of healing, teaching, and spiritual practice.", 'reiki-academy' ); ?>
                        </p>
                        <p style="font-weight: 300; line-height: 1.8; font-size: 1.15rem; margin-bottom: 1.5rem; color: var(--color-charcoal);">
                            <?php esc_html_e( "Whether you're new to Reiki or have been walking the spiritual path for many years, you'll find episodes exploring meditation, Sanskrit mantra, intuition, Vedic Healing, energy healing, and the timeless wisdom of India's spiritual traditions.", 'reiki-academy' ); ?>
                        </p>
                        <p style="font-weight: 300; line-height: 1.8; font-size: 1.15rem; margin-bottom: 3.5rem; color: var(--color-charcoal);">
                            <?php esc_html_e( "Listen on your favorite podcast platform or explore featured episodes below.", 'reiki-academy' ); ?>
                        </p>
                        
                        <h2 style="font-size: 2.5rem; margin-bottom: 2rem; font-family: var(--font-headings); color: var(--color-maroon);"><?php esc_html_e( 'Featured Episodes', 'reiki-academy' ); ?></h2>

                        <?php
                        $args = array(
                            'post_type'      => 'podcast',
                            'post_status'    => 'publish',
                            'posts_per_page' => 6,
                            'orderby'        => 'date',
                            'order'          => 'DESC',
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
                            
                            <!-- Archive Redirection Section -->
                            <div class="archive-section" style="margin-top: 4rem; text-align: center; padding-top: 3rem; border-top: 1px solid var(--color-beige);">
                                <p style="font-weight: 400; font-size: 1.1rem; color: var(--color-charcoal); margin-bottom: 1.5rem;">
                                    <?php esc_html_e( 'Browse the complete podcast archive.', 'reiki-academy' ); ?>
                                </p>
                                <a href="#" class="btn btn-primary">
                                    <?php esc_html_e( 'Listen to All Episodes', 'reiki-academy' ); ?>
                                </a>
                            </div>
                        <?php else : ?>
                            <div class="text-center" style="padding: 3rem 1rem; border: 1px dashed var(--color-beige); border-radius: var(--border-radius);">
                                <p style="font-weight: 300; color: #777; margin: 0;"><?php esc_html_e( 'No podcast episodes have been published yet. Please check back soon!', 'reiki-academy' ); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
