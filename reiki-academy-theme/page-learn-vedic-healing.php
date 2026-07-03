<?php
/**
 * Template Name: Learn Vedic Healing Page Template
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
                <span class="section-subtitle"><?php esc_html_e( 'Ancient Wisdom & Tradition', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Vedic Healing', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Main Introduction Section -->
        <section class="section">
            <div class="container reveal">
                <div class="editorial-grid">
                    <div class="editorial-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem;">
                        <p><?php esc_html_e( 'Vedic Healing is a personalized path of sadhana (spiritual practice), healing, and inner development based on the teachings I received through nineteen years of direct study with Guruji Sri Amritapadananda (Professor P. A. Seshan) in South India.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( "Rooted in the traditional gurukul system of learning (a highly personal teacher-student method), these teachings are shared through individual instruction, small group study, and Vedic Healing initiation. Instruction unfolds according to each student's needs, interests, life circumstances, and readiness.", 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( "Whether your interest is personal healing, spiritual practice, or learning methods to support the healing of others, instruction is tailored to your individual path and goals.", 'reiki-academy' ); ?></p>
                    </div>
                    <div class="editorial-img-wrapper">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/pilgrimage_himalayas.png" alt="<?php esc_attr_e( 'Vedic Healing', 'reiki-academy' ); ?>" style="width: 100%; height: auto; display: block;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Teachings & Sadhana Section -->
        <section class="section section-cream">
            <div class="container reveal" style="max-width: 800px; margin: 0 auto; font-weight: 300; line-height: 1.8; font-size: 1.15rem;">
                <p><?php esc_html_e( 'Teachings may include meditation, mantra, pranayama, healing methods, yantra, Sri Chakra, sacred ritual, and other traditional practices that support greater health, abundance, prosperity, meaningful relationships, clarity, purpose, spiritual growth, and a greater flow of positive energy.', 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem;"><?php esc_html_e( 'These teachings are not intended to withdraw us from the world, but to help us live within it more skillfully, wisely, and harmoniously. Through daily sadhana, these ancient Vedic practices become practical tools for navigating life while cultivating inner peace, resilience, greater health, prosperity, meaningful relationships, clarity, purpose, and a deeper relationship with the Divine.', 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem;"><?php esc_html_e( 'Vedic Healing is taught in stages. Over time, understanding deepens, practice becomes more integrated, and what is learned gradually becomes a lifelong spiritual practice.', 'reiki-academy' ); ?></p>
                
                <div class="quote-block" style="border: none; padding: 0; text-align: center; margin-top: 3rem; margin-bottom: 3rem; font-size: 1.5rem; font-style: italic; color: var(--color-maroon); font-family: var(--font-headings);">
                    <p><?php esc_html_e( '“For me, sadhana is medicine, the voice is an instrument of healing, and devotion is a transformative force.”', 'reiki-academy' ); ?></p>
                    <span style="font-family: var(--font-body); font-size: 0.95rem; font-style: normal; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; color: var(--color-gold-temple); display: block; margin-top: 0.5rem;">— <?php esc_html_e( 'Alexandra Savithri', 'reiki-academy' ); ?></span>
                </div>

                <div style="text-align: center;">
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Learn About Vedic Healing', 'reiki-academy' ); ?></a>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
