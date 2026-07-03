<?php
/**
 * Template Name: Contact Page Template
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
                <span class="section-subtitle"><?php esc_html_e( 'Connect with Us', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Contact & Booking', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="section">
            <div class="container reveal">
                <div class="contact-grid" style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 4rem; align-items: start;">
                    <!-- Contact Details Column -->
                    <div class="contact-info-column">
                        <span class="section-subtitle"><?php esc_html_e( 'Reach Out', 'reiki-academy' ); ?></span>
                        <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;"><?php esc_html_e( 'We Welcome Your Inquiry', 'reiki-academy' ); ?></h2>
                        <div style="font-weight: 300; line-height: 1.8; font-size: 1.05rem; margin-bottom: 2rem;">
                            <p><?php esc_html_e( 'Thank you for your inquiry.', 'reiki-academy' ); ?></p>
                            <p><?php esc_html_e( "Whether you're interested in a healing session, Reiki training, Vedic Healing, Meditation, Mantra & Sacred Sound Gatherings, or an upcoming pilgrimage, please complete the form below.", 'reiki-academy' ); ?></p>
                            <p><?php esc_html_e( 'I personally respond to all inquiries and will be in touch within 1–2 business days.', 'reiki-academy' ); ?></p>
                        </div>

                        <div class="contact-details" style="display: flex; flex-direction: column; gap: 1.5rem;">
                            <div class="contact-item" style="display: flex; gap: 1rem;">
                                <span class="contact-icon" style="color: var(--color-maroon); font-size: 1.2rem;">📍</span>
                                <div class="contact-item-text">
                                    <h4 style="font-family: var(--font-body); font-size: 0.95rem; font-weight: 600; margin-bottom: 0.25rem;"><?php esc_html_e( 'Primary Sanctuary', 'reiki-academy' ); ?></h4>
                                    <p style="font-size: 0.9rem; color: #666; margin: 0;"><?php esc_html_e( 'Tapovan, Rishikesh, Uttarakhand 249192, India', 'reiki-academy' ); ?></p>
                                </div>
                            </div>
                            <div class="contact-item" style="display: flex; gap: 1rem;">
                                <span class="contact-icon" style="color: var(--color-maroon); font-size: 1.2rem;">✉</span>
                                <div class="contact-item-text">
                                    <h4 style="font-family: var(--font-body); font-size: 0.95rem; font-weight: 600; margin-bottom: 0.25rem;"><?php esc_html_e( 'Email Communication', 'reiki-academy' ); ?></h4>
                                    <p style="font-size: 0.9rem; color: #666; margin: 0;"><?php esc_html_e( 'info@reikiacademy.com', 'reiki-academy' ); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form Column -->
                    <div class="contact-form-wrapper" style="background-color: var(--color-white); padding: 3rem; border-radius: var(--border-radius); border: 1px solid var(--color-beige); box-shadow: 0 10px 30px rgba(0,0,0,0.01);">
                        <form class="contact-form" id="themeContactForm">
                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label class="form-label" for="con-name" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; margin-bottom: 0.5rem;"><?php esc_html_e( 'Name', 'reiki-academy' ); ?></label>
                                <input type="text" id="con-name" name="con-name" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border-radius: 30px; border: 1px solid var(--color-beige);" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label class="form-label" for="con-email" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; margin-bottom: 0.5rem;"><?php esc_html_e( 'Email', 'reiki-academy' ); ?></label>
                                <input type="email" id="con-email" name="con-email" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border-radius: 30px; border: 1px solid var(--color-beige);" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label class="form-label" for="con-phone" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; margin-bottom: 0.5rem;"><?php esc_html_e( 'Phone (optional)', 'reiki-academy' ); ?></label>
                                <input type="tel" id="con-phone" name="con-phone" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border-radius: 30px; border: 1px solid var(--color-beige);">
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label class="form-label" for="con-interest" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; margin-bottom: 0.5rem;"><?php esc_html_e( "I'm interested in:", 'reiki-academy' ); ?></label>
                                <select id="con-interest" name="con-interest" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border-radius: 30px; border: 1px solid var(--color-beige); background-color: var(--color-white);">
                                    <option value="Healing Session"><?php esc_html_e( 'Healing Session', 'reiki-academy' ); ?></option>
                                    <option value="Soul Pattern Clearing"><?php esc_html_e( 'Soul Pattern Clearing', 'reiki-academy' ); ?></option>
                                    <option value="Spiritual Mentoring"><?php esc_html_e( 'Spiritual Mentoring', 'reiki-academy' ); ?></option>
                                    <option value="Clairaudient / Angelic Guidance"><?php esc_html_e( 'Clairaudient / Angelic Guidance', 'reiki-academy' ); ?></option>
                                    <option value="Reiki Level I"><?php esc_html_e( 'Reiki Level I', 'reiki-academy' ); ?></option>
                                    <option value="Reiki Level II"><?php esc_html_e( 'Reiki Level II', 'reiki-academy' ); ?></option>
                                    <option value="Reiki Master"><?php esc_html_e( 'Reiki Master', 'reiki-academy' ); ?></option>
                                    <option value="Vedic Healing"><?php esc_html_e( 'Vedic Healing', 'reiki-academy' ); ?></option>
                                    <option value="Meditation, Mantra & Sacred Sound"><?php esc_html_e( 'Meditation, Mantra & Sacred Sound', 'reiki-academy' ); ?></option>
                                    <option value="India Pilgrimages"><?php esc_html_e( 'India Pilgrimages', 'reiki-academy' ); ?></option>
                                    <option value="Other"><?php esc_html_e( 'Other', 'reiki-academy' ); ?></option>
                                </select>
                            </div>

                            <div class="form-group" style="margin-bottom: 2rem;">
                                <label class="form-label" for="con-message" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; margin-bottom: 0.5rem;"><?php esc_html_e( 'Message', 'reiki-academy' ); ?></label>
                                <textarea id="con-message" name="con-message" class="form-input" style="width: 100%; padding: 0.75rem 1.5rem; border-radius: 15px; border: 1px solid var(--color-beige); min-height: 120px;" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;"><?php esc_html_e( 'Send Message', 'reiki-academy' ); ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
