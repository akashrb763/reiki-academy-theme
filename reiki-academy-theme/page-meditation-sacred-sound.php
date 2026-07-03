<?php
/**
 * Template Name: Meditation & Sacred Sound Page Template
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
                <span class="section-subtitle"><?php esc_html_e( 'Guided Meditation • Sacred Sound • Mantra • Silence', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Meditation, Mantra & Sacred Sound Gatherings', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Description Section -->
        <section class="section">
            <div class="container reveal">
                <div class="editorial-grid">
                    <div class="editorial-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem;">
                        <p><?php esc_html_e( 'For many years, Alexandra has led regular Meditation, Mantra & Sacred Sound Gatherings, drawing upon a lifetime of meditation, Reiki, Vedic Healing, mantra, and spiritual practice.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'Each gathering weaves together guided meditation, live voice, Sanskrit mantra, the gentle resonance of the tambura, vintage Indian bells, crystal singing bowls, and periods of contemplative silence. Simple vocal practices may also be included, inviting participants to experience the voice as an instrument of meditation and inner awareness. Elements of Reiki or Vedic Healing may also be woven naturally into the experience when appropriate.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'Through these gatherings, Alexandra invites people to slow down, listen deeply, and reconnect with a quieter place within.', 'reiki-academy' ); ?></p>
                    </div>
                    <div class="editorial-img-wrapper">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/group_reiki_live.jpg" alt="<?php esc_attr_e( 'Meditation Gathering', 'reiki-academy' ); ?>" style="width: 100%; height: auto; display: block;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Action / Details Section -->
        <section class="section section-cream">
            <div class="container reveal text-center" style="max-width: 800px; margin: 0 auto;">
                <h2 style="font-family: var(--font-headings); font-weight: 400; font-size: 2.5rem; color: var(--color-maroon); margin-bottom: 1.5rem;"><?php esc_html_e( 'Bring a Gathering to Your Community or Organization', 'reiki-academy' ); ?></h2>
                <p style="font-weight: 300; line-height: 1.8; font-size: 1.1rem; margin-bottom: 3rem;"><?php esc_html_e( 'Gatherings are available for retreats, yoga studios, wellness centers, private groups, and special events. Each gathering is thoughtfully adapted to the needs of the group.', 'reiki-academy' ); ?></p>
                
                <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2.5rem;">
                    <div class="pricing-card" style="padding: 3rem 2rem;">
                        <h3 style="font-size: 1.8rem; margin-bottom: 1.5rem;"><?php esc_html_e( 'Join a Gathering', 'reiki-academy' ); ?></h3>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Be Notified of Upcoming Gatherings', 'reiki-academy' ); ?></a>
                    </div>
                    
                    <div class="pricing-card" style="padding: 3rem 2rem;">
                        <h3 style="font-size: 1.8rem; margin-bottom: 1.5rem;"><?php esc_html_e( 'Bring a Gathering', 'reiki-academy' ); ?></h3>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Request Booking Information', 'reiki-academy' ); ?></a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
