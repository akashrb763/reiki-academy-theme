<?php
/**
 * The template for displaying the front page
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
        <!-- Hero Section -->
        <section class="hero-wrapper">
            <canvas id="particles-canvas"></canvas>
            <div class="hero-background"></div>
            <div class="hero-content reveal">
                <span class="section-subtitle"><?php esc_html_e( 'Reiki Master • Vedic Healing Master • Clairaudient Channel', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Alexandra Savithri, M.A.', 'reiki-academy' ); ?></h1>
                <h3 style="color: var(--color-gold-temple); margin-bottom: 1.5rem; font-weight: 400;">
                    <?php esc_html_e( 'Founder of the American Reiki Academy', 'reiki-academy' ); ?> • <?php esc_html_e( "Los Angeles' oldest Reiki school", 'reiki-academy' ); ?>
                </h3>
                <p style="font-weight: 400; color: var(--color-gold-temple); margin-bottom: 1rem;">
                    <?php esc_html_e( 'Practicing Reiki Since 1990 • Thousands of Students Trained • Thousands of Healing Sessions', 'reiki-academy' ); ?>
                </p>
                <p>
                    <?php esc_html_e( 'Whether you seek a private session, wish to learn Reiki or Vedic Healing, or hope to deepen your spiritual practice, I invite you to explore the offerings below.', 'reiki-academy' ); ?>
                </p>
                <div class="hero-buttons" style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Request a Private Session', 'reiki-academy' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/learn-reiki' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Learn Reiki', 'reiki-academy' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/learn-vedic-healing' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Learn Vedic Healing', 'reiki-academy' ); ?></a>
                </div>
            </div>
        </section>

        <!-- Welcome Section (Since 1990...) -->
        <section class="section section-cream">
            <div class="container text-center reveal">
                <span class="section-subtitle"><?php esc_html_e( 'Since 1990...', 'reiki-academy' ); ?></span>
                <h2 class="section-title"><?php esc_html_e( 'Since 1990...', 'reiki-academy' ); ?></h2>
                <div style="max-width: 800px; margin: 0 auto; font-size: 1.2rem; line-height: 1.8; font-weight: 300;">
                    <p><?php esc_html_e( "Since 1990, I have devoted my life to healing, teaching, and spiritual practice.", 'reiki-academy' ); ?></p>
                    <p style="margin-top: 1.5rem;"><?php esc_html_e( "Through the American Reiki Academy—Los Angeles' oldest Reiki school—and the Vedic Healing Center, I have trained thousands of students in Reiki and Vedic Healing while offering private sessions and sharing the healing practices that have shaped my own life and work.", 'reiki-academy' ); ?></p>
                    <p style="margin-top: 1.5rem;"><?php esc_html_e( "If you are here, something has drawn you toward healing. Whether you are taking your first steps into healing or have been on the spiritual path for many years, I hope you will find something here that supports your journey, inspires your growth, and enriches your life.", 'reiki-academy' ); ?></p>
                </div>
            </div>
        </section>

        <!-- How I Can Help Section -->
        <section class="section">
            <div class="container reveal">
                <div class="text-center" style="margin-bottom: 4rem;">
                    <span class="section-subtitle"><?php esc_html_e( 'Offerings', 'reiki-academy' ); ?></span>
                    <h2 class="section-title"><?php esc_html_e( 'How I Can Help', 'reiki-academy' ); ?></h2>
                </div>
                
                <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2.5rem;">
                    <div class="pricing-card" style="padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 3rem; color: var(--color-maroon); display: block; margin-bottom: 1rem;">✦</span>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1rem;"><?php esc_html_e( 'Private Sessions', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Choose from in-person healing sessions, Soul Pattern Clearing by Zoom, or clairaudient guidance. Each offers a distinct approach to healing, self-discovery, and spiritual insight.', 'reiki-academy' ); ?></p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/private-sessions' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Learn More', 'reiki-academy' ); ?></a>
                    </div>

                    <div class="pricing-card featured" style="padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 3rem; color: var(--color-maroon); display: block; margin-bottom: 1rem;">ॐ</span>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1rem;"><?php esc_html_e( 'Learn Reiki', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Learn to heal with your hands through Reiki. Study within the traditional Usui lineage through classes and ongoing practice, with certification available at each level.', 'reiki-academy' ); ?></p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/learn-reiki' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Explore Reiki', 'reiki-academy' ); ?></a>
                    </div>

                    <div class="pricing-card" style="padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 3rem; color: var(--color-maroon); display: block; margin-bottom: 1rem;">✥</span>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1rem;"><?php esc_html_e( 'Learn Vedic Healing', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Explore mantra, meditation, pranayama, yantra, sacred ritual, and the daily disciplines of spiritual practice drawn from the ancient teachings of India.', 'reiki-academy' ); ?></p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/learn-vedic-healing' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Discover Vedic Healing', 'reiki-academy' ); ?></a>
                    </div>
                </div>

                <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2.5rem; margin-top: 2.5rem; max-width: 900px; margin-left: auto; margin-right: auto;">
                    <div class="pricing-card" style="padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 3rem; color: var(--color-maroon); display: block; margin-bottom: 1rem;">✦</span>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1rem;"><?php esc_html_e( 'Meditation & Sacred Sound', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Guided meditation and sacred sound gatherings for retreats, organizations, private groups, and community gatherings.', 'reiki-academy' ); ?></p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/meditation-sacred-sound' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Learn More', 'reiki-academy' ); ?></a>
                    </div>

                    <div class="pricing-card" style="padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 3rem; color: var(--color-maroon); display: block; margin-bottom: 1rem;">✦</span>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1rem;"><?php esc_html_e( 'Pilgrimages', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Journey through North and South India on immersive spiritual, cultural, and wellness pilgrimages guided by more than two decades of experience.', 'reiki-academy' ); ?></p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/pilgrimages' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Learn About Pilgrimages', 'reiki-academy' ); ?></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Alexandra Section -->
        <section class="section section-beige">
            <div class="container reveal">
                <div class="editorial-grid">
                    <div class="editorial-img-wrapper">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/alexandra_portrait_live.jpg" alt="<?php esc_attr_e( 'Alexandra Savithri', 'reiki-academy' ); ?>" style="width: 100%; height: auto; display: block;">
                    </div>
                    <div class="editorial-content">
                        <span class="section-subtitle"><?php esc_html_e( 'Founder & Teacher', 'reiki-academy' ); ?></span>
                        <h2 style="font-size: 3rem; margin-bottom: 1.5rem; font-weight: 400;"><?php esc_html_e( 'Alexandra Savithri, M.A.', 'reiki-academy' ); ?></h2>
                        <div style="font-weight: 300; line-height: 1.7; font-size: 1.05rem;">
                            <p><?php esc_html_e( "Reiki Master Alexandra Savithri, M.A., is the Founder of the American Reiki Academy, Los Angeles' oldest Reiki school, and has practiced Reiki since 1990, training thousands of students in all levels of Reiki.", 'reiki-academy' ); ?></p>
                            <p style="margin-top: 1rem;"><?php esc_html_e( "In 1998, she began her studies in Vedic Healing in South India and, at the request of her teacher, Guruji Sri Amritapadananda, began teaching Vedic Healing in Los Angeles and leading spiritual pilgrimages to India in 1999.", 'reiki-academy' ); ?></p>
                            <p style="margin-top: 1rem;"><?php esc_html_e( "A healer, teacher, writer, podcaster, and clairaudient channel, Alexandra has given thousands of healing sessions and taught Vedic Healing to hundreds of students through the Vedic Healing Center.", 'reiki-academy' ); ?></p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn-primary" style="margin-top: 2rem;"><?php esc_html_e( 'Read More About Alexandra', 'reiki-academy' ); ?></a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
