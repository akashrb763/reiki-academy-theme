<?php
/**
 * Template Name: Private Sessions Page Template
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
                <span class="section-subtitle"><?php esc_html_e( 'Individual Paths to Alignment', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Private Sessions', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Intro Section -->
        <section class="section">
            <div class="container reveal text-center" style="max-width: 800px; margin: 0 auto;">
                <p style="font-weight: 300; line-height: 1.8; font-size: 1.2rem; color: var(--color-charcoal);">
                    <?php esc_html_e( 'Every person comes with a unique story, intention, and set of circumstances. For this reason, private sessions are offered in three distinct ways, depending on your needs and the nature of the work we will be doing together.', 'reiki-academy' ); ?>
                </p>
            </div>
        </section>

        <!-- Offerings Details -->
        <section class="section section-cream">
            <div class="container reveal">
                <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem;">
                    <!-- In-Person Healing Sessions -->
                    <div class="pricing-card" style="padding: 3rem 2.5rem; text-align: left; display: flex; flex-direction: column; justify-content: space-between; background-color: var(--color-white);">
                        <div>
                            <span style="font-size: 2.5rem; color: var(--color-maroon); display: block; margin-bottom: 1rem;">✦</span>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1.25rem; color: var(--color-maroon);"><?php esc_html_e( 'In-Person Healing Sessions', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; line-height: 1.7; font-size: 0.95rem; margin-bottom: 1.5rem;">
                                <?php esc_html_e( 'These sessions offer a peaceful, restorative experience, weaving together Reiki, Vedic Healing techniques, mantra, meditation, intuitive guidance, and other healing methods cultivated through more than three decades of study and practice.', 'reiki-academy' ); ?>
                            </p>
                            <p style="font-weight: 300; line-height: 1.7; font-size: 0.95rem; margin-bottom: 1.5rem;">
                                <?php esc_html_e( 'Hands-on healing is offered while you rest comfortably on a massage table, having removed your shoes only. Clairaudient guidance may also arise naturally during the session and is shared when appropriate.', 'reiki-academy' ); ?>
                            </p>
                            <p style="font-weight: 400; color: var(--color-maroon); font-size: 0.95rem; margin-bottom: 2rem;">
                                <?php esc_html_e( 'Sessions are approximately one hour.', 'reiki-academy' ); ?>
                            </p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary" style="width: 100%; justify-content: center;"><?php esc_html_e( 'Request an In-Person Healing Session', 'reiki-academy' ); ?></a>
                    </div>

                    <!-- Soul Pattern Clearing (Zoom) -->
                    <div class="pricing-card featured" style="padding: 3rem 2.5rem; text-align: left; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <span style="font-size: 2.5rem; color: var(--color-maroon); display: block; margin-bottom: 1rem;">ॐ</span>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1.25rem;"><?php esc_html_e( 'Soul Pattern Clearing (Zoom)', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; line-height: 1.7; font-size: 0.95rem; margin-bottom: 1.5rem;">
                                <?php esc_html_e( 'Soul Pattern Clearing is a guided process for identifying and releasing unconscious patterns that may be influencing relationships, health, finances, purpose, or other areas of life.', 'reiki-academy' ); ?>
                            </p>
                            <p style="font-weight: 300; line-height: 1.7; font-size: 0.95rem; margin-bottom: 2rem;">
                                <?php esc_html_e( 'Working together by Zoom, we begin with a specific challenge or recurring problem in your life. Through a structured process of guided inquiry, we trace the pattern back to its point of origin, bringing the underlying beliefs, memories, and emotional energy into conscious awareness. As the root pattern is recognized and released, new possibilities begin to emerge. Freed from old patterns, people often find themselves attracting healthier relationships, greater abundance, renewed purpose, and opportunities that once seemed beyond reach.', 'reiki-academy' ); ?>
                            </p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary" style="width: 100%; justify-content: center;"><?php esc_html_e( 'Inquire About Soul Pattern Clearing', 'reiki-academy' ); ?></a>
                    </div>

                    <!-- Clairaudient / Angelic Guidance -->
                    <div class="pricing-card" style="padding: 3rem 2.5rem; text-align: left; display: flex; flex-direction: column; justify-content: space-between; background-color: var(--color-white);">
                        <div>
                            <span style="font-size: 2.5rem; color: var(--color-maroon); display: block; margin-bottom: 1rem;">✥</span>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1.25rem; color: var(--color-maroon);"><?php esc_html_e( 'Clairaudient / Angelic Guidance', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; line-height: 1.7; font-size: 0.95rem; margin-bottom: 1.5rem;">
                                <?php esc_html_e( 'Throughout her years of spiritual practice, Alexandra has received guidance through clairaudience—the inner hearing of spiritual guidance. During these sessions, she shares the impressions, messages, and insights that arise to help illuminate life\'s challenges, relationships, important decisions, and the deeper purpose unfolding within your life.', 'reiki-academy' ); ?>
                            </p>
                            <p style="font-weight: 300; line-height: 1.7; font-size: 0.95rem; margin-bottom: 2rem;">
                                <?php esc_html_e( 'Sessions are offered by telephone or Zoom.', 'reiki-academy' ); ?>
                            </p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-secondary" style="width: 100%; justify-content: center;"><?php esc_html_e( 'Request a Clairaudient Guidance Session', 'reiki-academy' ); ?></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quote Block -->
        <section class="section section-beige">
            <div class="container reveal text-center">
                <div class="quote-block" style="max-width: 800px; margin: 0 auto; border: none; padding: 0;">
                    <p style="font-size: 1.8rem; font-family: var(--font-headings); font-style: italic; color: var(--color-maroon); line-height: 1.5; margin-bottom: 0;">
                        <?php esc_html_e( '“My role is not to heal anyone, but to support each person\'s own capacity for healing, growth, and inner understanding with experience, compassion, and deep respect.”', 'reiki-academy' ); ?>
                    </p>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
