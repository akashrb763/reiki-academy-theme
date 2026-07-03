<?php
/**
 * Template Name: Healing Sessions Page Template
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
                <span class="section-subtitle"><?php esc_html_e( 'Sacred Sound, Channeling & energy work', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Healing Sessions', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Main Content -->
        <section class="section">
            <div class="container reveal">
                <div class="editorial-grid">
                    <div class="editorial-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem;">
                        <p><?php esc_html_e( 'Healing sessions offer a peaceful, restorative experience, weaving together Reiki, Vedic Healing techniques, mantra, meditation, intuitive guidance, clairaudient guidance, and other healing methods cultivated through more than three decades of study and practice.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'The intention is simply to create a space in which your own healing intelligence can emerge naturally.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'As a clairaudient channel, I receive messages or insights during a session that offer clarity and guidance. When appropriate, I share these gently as part of the healing process.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'Sessions may also include Soul Pattern Clearing, a powerful process for identifying and releasing deeply held patterns that may be blocking certain areas of your life.', 'reiki-academy' ); ?></p>
                    </div>
                    <div class="editorial-img-wrapper">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/group_reiki_live.jpg" alt="<?php esc_attr_e( 'Healing Session', 'reiki-academy' ); ?>" style="width: 100%; height: auto; display: block;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Practical Details -->
        <section class="section section-cream">
            <div class="container reveal text-center" style="max-width: 800px; margin: 0 auto;">
                <h2 class="section-title" style="margin-bottom: 2rem;"><?php esc_html_e( 'Session Details', 'reiki-academy' ); ?></h2>
                <div style="font-weight: 300; line-height: 1.8; font-size: 1.15rem; margin-bottom: 2.5rem;">
                    <p><?php esc_html_e( 'In-person sessions include hands-on healing while you rest comfortably on a massage table, having removed shoes only. Soul Pattern Clearing, spiritual mentoring, and clairaudient guidance sessions are offered in person, by phone, or online.', 'reiki-academy' ); ?></p>
                    <p style="margin-top: 1.5rem; font-weight: 400; color: var(--color-maroon);"><?php esc_html_e( 'Sessions are approximately one hour.', 'reiki-academy' ); ?></p>
                </div>
                
                <div class="quote-block" style="border: none; padding: 0; font-size: 1.35rem; font-weight: 300; line-height: 1.6; margin-bottom: 3rem;">
                    <p><?php esc_html_e( 'My role is not to heal anyone, but to facilitate each person’s own healing process with experience, compassion, and deep respect for the wisdom and healing intelligence that already reside within us all.', 'reiki-academy' ); ?></p>
                </div>
                
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Request a Healing Session', 'reiki-academy' ); ?></a>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
