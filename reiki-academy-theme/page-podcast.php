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
                <span class="section-subtitle"><?php esc_html_e( 'Sacred Resonance', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'The Podcast & Media', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Podcast Grid Section -->
        <section class="section">
            <div class="container reveal">
                <div class="podcast-grid" style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 4rem;">
                    <!-- Episodes List -->
                    <div>
                        <span class="section-subtitle"><?php esc_html_e( 'Latest Episodes', 'reiki-academy' ); ?></span>
                        <h2 style="font-size: 2.5rem; margin-bottom: 2rem;"><?php esc_html_e( 'Listen & Learn', 'reiki-academy' ); ?></h2>
                        
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <div class="contact-item-text">
                                <h4 style="font-size: 1.2rem; font-family: var(--font-headings); font-weight: 500; color: var(--color-maroon);"><?php esc_html_e( 'Episode 1: Demystifying Prana & Reiki Life-Force', 'reiki-academy' ); ?></h4>
                                <p style="font-size: 0.85rem; color: #777; margin: 0.25rem 0 0.75rem 0;"><?php esc_html_e( 'Duration: 45 min | Released: June 2026', 'reiki-academy' ); ?></p>
                                <p style="font-weight: 300; line-height: 1.6;"><?php esc_html_e( 'Join Alexandra as she discusses the energetic bridges between traditional Usui Reiki and Vedic Prana.', 'reiki-academy' ); ?></p>
                                <a href="#" class="btn btn-secondary" style="margin-top: 1rem;"><?php esc_html_e( 'Play Episode 1', 'reiki-academy' ); ?></a>
                            </div>
                        </div>

                        <div class="contact-item" style="margin-bottom: 2rem; border-top: 1px solid var(--color-beige); padding-top: 2rem;">
                            <div class="contact-item-text">
                                <h4 style="font-size: 1.2rem; font-family: var(--font-headings); font-weight: 500; color: var(--color-maroon);"><?php esc_html_e( 'Episode 2: The Advaita Vedanta Perspective on Healing', 'reiki-academy' ); ?></h4>
                                <p style="font-size: 0.85rem; color: #777; margin: 0.25rem 0 0.75rem 0;"><?php esc_html_e( 'Duration: 52 min | Released: June 2026', 'reiki-academy' ); ?></p>
                                <p style="font-weight: 300; line-height: 1.6;"><?php esc_html_e( 'Exploring the truth that the healer and the healed are manifestations of the one Life Force.', 'reiki-academy' ); ?></p>
                                <a href="#" class="btn btn-secondary" style="margin-top: 1rem;"><?php esc_html_e( 'Play Episode 2', 'reiki-academy' ); ?></a>
                            </div>
                        </div>

                        <div class="contact-item" style="margin-bottom: 2rem; border-top: 1px solid var(--color-beige); padding-top: 2rem;">
                            <div class="contact-item-text">
                                <h4 style="font-size: 1.2rem; font-family: var(--font-headings); font-weight: 500; color: var(--color-maroon);"><?php esc_html_e( 'Episode 3: Living as an Angelic Channel in the Modern World', 'reiki-academy' ); ?></h4>
                                <p style="font-size: 0.85rem; color: #777; margin: 0.25rem 0 0.75rem 0;"><?php esc_html_e( 'Duration: 38 min | Released: June 2026', 'reiki-academy' ); ?></p>
                                <p style="font-weight: 300; line-height: 1.6;"><?php esc_html_e( 'Practical wisdom for maintaining clarity, energetic boundaries, and connection to the angelic realm.', 'reiki-academy' ); ?></p>
                                <a href="#" class="btn btn-secondary" style="margin-top: 1rem;"><?php esc_html_e( 'Play Episode 3', 'reiki-academy' ); ?></a>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Subscription -->
                    <div style="background-color: var(--color-cream); padding: 3rem; border-radius: var(--border-radius); border: 1px solid var(--color-beige); height: fit-content;">
                        <h3 style="font-size: 1.6rem; margin-bottom: 1rem; color: var(--color-maroon);"><?php esc_html_e( 'Subscribe to Our Stream', 'reiki-academy' ); ?></h3>
                        <p style="font-weight: 300; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Listen on your favorite directories and streaming networks. We publish new episodes bi-weekly.', 'reiki-academy' ); ?></p>
                        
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
