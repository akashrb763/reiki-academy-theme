<?php
/**
 * Template Name: Pilgrimages Page Template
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
                <span class="section-subtitle"><?php esc_html_e( 'Discover India. Discover Yourself.', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Spiritual Pilgrimages to India', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Intro Section -->
        <section class="section">
            <div class="container reveal">
                <div class="editorial-grid">
                    <div class="editorial-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem;">
                        <div class="quote-block" style="border: none; padding: 0; margin-top: 0; margin-bottom: 2rem; font-size: 1.5rem; font-style: italic; color: var(--color-maroon); font-family: var(--font-headings);">
                            <p><?php esc_html_e( '"For centuries, India has been the symbol of the inner journey."', 'reiki-academy' ); ?></p>
                            <span style="font-family: var(--font-body); font-size: 0.95rem; font-style: normal; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; color: var(--color-gold-temple); display: block; margin-top: 0.5rem;">— <?php esc_html_e( 'Osho', 'reiki-academy' ); ?></span>
                        </div>
                        <p><?php esc_html_e( 'For more than two decades, I have led spiritual pilgrimages to India, sharing places of profound spiritual significance that have deeply influenced my own life and practice.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'Many people tell me they have felt called to India for years before finally making the journey. If India has been quietly calling to you, perhaps this is the time to answer.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( "These pilgrimages are cultural, spiritual, and wellness immersions that invite participants to experience India's sacred temples, ashrams, meditation, chanting, puja, Ayurveda, beautiful natural settings, exceptional cuisine, and the warmth and richness of Indian culture.", 'reiki-academy' ); ?></p>
                    </div>
                    <div class="editorial-img-wrapper">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/pilgrimage_himalayas.png" alt="<?php esc_attr_e( 'Pilgrimage to India', 'reiki-academy' ); ?>" style="width: 100%; height: auto; display: block;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Detailed Experiences -->
        <section class="section section-cream">
            <div class="container reveal text-center" style="max-width: 800px; margin: 0 auto; font-weight: 300; line-height: 1.8; font-size: 1.15rem;">
                <p><?php esc_html_e( 'Along the way, we enjoy carefully selected accommodations, eco-friendly destinations, Ayurvedic spa experiences, and opportunities for rest, reflection, and renewal.', 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem;"><?php esc_html_e( 'Pilgrimages are intentionally small, allowing time for learning, meaningful conversation, personal guidance, and shared experiences throughout our travels.', 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem; font-weight: 400;"><?php esc_html_e( 'Future pilgrimages will be announced through my email community.', 'reiki-academy' ); ?></p>
                
                <div style="margin-top: 3rem;">
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Learn About Future Pilgrimages', 'reiki-academy' ); ?></a>
                </div>
            </div>
        </section>

        <!-- Deep Quotes Section -->
        <section class="section section-beige">
            <div class="container reveal">
                <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 4rem;">
                    <div style="font-weight: 300; line-height: 1.7; font-size: 1.05rem;">
                        <p style="font-style: italic; color: var(--color-maroon); font-family: var(--font-headings); font-size: 1.35rem; line-height: 1.5; margin-bottom: 1rem;"><?php esc_html_e( '"India is not just geography or history. It is not only a nation, a country, a mere piece of land. It is something more: a metaphor, poetry, something invisible but very tangible. It is vibrating with certain energy fields which no other country can claim... You can find truth in this poor country in a way that you cannot find anywhere else... The country is poor, but to those who are sensitive it is the richest place on earth."', 'reiki-academy' ); ?></p>
                        <span style="font-family: var(--font-body); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.15em; color: var(--color-gold-temple);">— <?php esc_html_e( 'Osho', 'reiki-academy' ); ?></span>
                    </div>

                    <div style="font-weight: 300; line-height: 1.7; font-size: 1.05rem;">
                        <p style="font-style: italic; color: var(--color-maroon); font-family: var(--font-headings); font-size: 1.35rem; line-height: 1.5; margin-bottom: 1rem;"><?php esc_html_e( '"In religion, India is the only millionaire. The One Land that all men desire to see, and having seen once, by even a glimpse, would not give that glimpse for all the shows of all the rest of the globe combined."', 'reiki-academy' ); ?></p>
                        <span style="font-family: var(--font-body); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.15em; color: var(--color-gold-temple);">— <?php esc_html_e( 'Mark Twain', 'reiki-academy' ); ?></span>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
