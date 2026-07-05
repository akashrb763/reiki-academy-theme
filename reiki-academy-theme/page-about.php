<?php
/**
 * Template Name: About Page Template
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
                <span class="section-subtitle"><?php esc_html_e( 'Founder of the American Reiki Academy', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'About Alexandra', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Biography Section -->
        <section class="section">
            <div class="container reveal">
                <div class="editorial-grid">
                    <div class="editorial-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem;">
                        <p><?php esc_html_e( "Alexandra Savithri, M.A., is the Founder of the American Reiki Academy, Los Angeles' oldest Reiki school, where she has trained thousands of students in all levels of Reiki for more than three decades.  She is also the Founder of the Vedic Healing Center, where she has taught Vedic Healing, hosted respected swamis and spiritual teachers from India, and led spiritual pilgrimages to India since 1999.", 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'Her journey into the healing arts began in 1989 when a single Reiki healing changed the course of her life.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'In 1990, Alexandra received her Reiki Level I training in the traditional Usui System of Natural Healing from Reiki Master Margaret Krum, followed by Reiki Level II and Reiki Master training in the same lineage with Reiki Master Roxayne Veasey, D.A.Hom. She also studied crystal healing, channeling, craniosacral work, soul pattern clearing, and other energy healing modalities under Roxayne who remained both her teacher and spiritual mentor for many years.', 'reiki-academy' ); ?></p>
                    </div>
                    <div class="editorial-img-wrapper">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/alexandra_portrait_live.jpg" alt="<?php esc_attr_e( 'Alexandra Savithri', 'reiki-academy' ); ?>" style="width: 100%; height: auto; display: block;">
                    </div>
                </div>
            </div>
        </section>

        <!-- India & Teachings Section -->
        <section class="section section-cream">
            <div class="container reveal" style="max-width: 800px; margin: 0 auto; font-weight: 300; line-height: 1.8; font-size: 1.1rem;">
                <p><?php esc_html_e( 'In 1998, Alexandra traveled to South India, where she studied and was initiated into Vedic Healing by Guruji Sri Amritapadananda (Professor P. A. Seshan). She began teaching Vedic Healing in Los Angeles and leading spiritual pilgrimages to India in 1999.', 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem;"><?php esc_html_e( 'For nearly two decades, she returned regularly to India to continue her training with Guruji, receiving advanced instruction in Vedic Healing, including meditation, mantra, and healing practices. In recognition of her dedication and service, Guruji bestowed upon her the spiritual name Savithri Amba.', 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem;"><?php esc_html_e( "Alexandra holds Bachelor's and Master's degrees in English and comes from a family of educators. Her work reflects a lifelong commitment to healing, scholarship, and authentic spiritual practice.", 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem;"><?php esc_html_e( 'Since 1990, Alexandra has given thousands of healing sessions, and taught both Reiki and Vedic Healing to thousands of students, helping people awaken their innate capacity for healing and discover their own innate healing gifts.', 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem;"><?php esc_html_e( 'Today, Alexandra offers private sessions, Reiki training, Vedic Healing instruction, Meditation & Sacred Sound Gatherings, pilgrimages to India, and the Spiritual Wealth podcast.', 'reiki-academy' ); ?></p>
                <p style="margin-top: 1.5rem;"><?php esc_html_e( 'Her work reflects a lifetime of study and practice and a commitment to sharing the healing practices that have shaped her own life in honor of the teachers who so generously guided hers.', 'reiki-academy' ); ?></p>
            </div>
        </section>

        <!-- Emerson Quote Section -->
        <section class="section section-beige">
            <div class="container reveal text-center">
                <div class="quote-block" style="max-width: 700px; margin: 0 auto; border: none; padding: 0;">
                    <p style="font-size: 2rem; font-family: var(--font-headings); font-style: italic; color: var(--color-maroon); line-height: 1.4; margin-bottom: 1rem;">
                        <?php esc_html_e( '"The currents of the Universal Being circulate through me. I am part or particle of God."', 'reiki-academy' ); ?>
                    </p>
                    <span style="font-family: var(--font-body); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.15em; color: var(--color-gold-temple);">
                        — <?php esc_html_e( 'Ralph Waldo Emerson', 'reiki-academy' ); ?>
                    </span>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
