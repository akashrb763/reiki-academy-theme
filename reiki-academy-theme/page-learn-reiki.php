<?php
/**
 * Template Name: Learn Reiki Page Template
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
                <span class="section-subtitle"><?php esc_html_e( 'Traditional Usui Lineage', 'reiki-academy' ); ?></span>
                <h1><?php esc_html_e( 'Learn Reiki', 'reiki-academy' ); ?></h1>
            </div>
        </section>

        <!-- Intro Section -->
        <section class="section">
            <div class="container reveal">
                <div class="editorial-grid">
                    <div class="editorial-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem;">
                        <h2 style="font-family: var(--font-headings); font-weight: 400; font-size: 2.2rem; color: var(--color-maroon); margin-bottom: 1.5rem;"><?php esc_html_e( 'Learn to heal with your hands through Reiki', 'reiki-academy' ); ?></h2>
                        <p><?php esc_html_e( 'Reiki is a gentle system of hands-on energy healing that supports balance on the physical, mental, emotional and spiritual levels. Working with Reiki helps you develop greater awareness, expand your intuition, and increase your compassion.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'People come to Reiki for many reasons. Some seek healing for themselves.  Some wish to help family and friends. Others feel called to deepen their understanding of energy and spiritual practice.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'One of the greatest gifts of Reiki is its simplicity. Anyone can learn. No special gifts or previous experience are required.', 'reiki-academy' ); ?></p>
                    </div>
                    <div class="editorial-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem;">
                        <p><?php esc_html_e( 'I have practiced Reiki since 1990 and founded the American Reiki Academy in Los Angeles where I began practicing in 1992.  Over the years, I have taught thousands of students from all walks of life. My classes are intentionally kept small to allow for personal instruction, hands-on practice, and individual attention.', 'reiki-academy' ); ?></p>
                        <p style="margin-top: 1rem;"><?php esc_html_e( 'Whether your goal is self healing or becoming a Reiki practitioner, I am pleased to offer thorough training within the traditional Usui lineage.', 'reiki-academy' ); ?></p>
                        
                        <div class="quote-block" style="margin-top: 2rem; font-size: 1.25rem;">
                            <p><?php esc_html_e( '"Your Reiki class was the most transformational experience I have had on my spiritual path..."', 'reiki-academy' ); ?></p>
                            <span style="font-size: 0.85rem; font-family: var(--font-body); font-style: normal; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-gold-temple); display: block; margin-top: 0.5rem;">— <?php esc_html_e( 'A. Martin, Yoga Teacher', 'reiki-academy' ); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Training Levels Section -->
        <section class="section section-cream">
            <div class="container reveal">
                <div class="text-center" style="margin-bottom: 4rem;">
                    <span class="section-subtitle"><?php esc_html_e( 'Certification levels', 'reiki-academy' ); ?></span>
                    <h2 class="section-title"><?php esc_html_e( 'Reiki Training Levels', 'reiki-academy' ); ?></h2>
                </div>

                <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2.5rem;">
                    <div class="pricing-card" style="padding: 3rem 2rem; text-align: left;">
                        <h3 style="font-size: 2rem; margin-bottom: 1rem; color: var(--color-maroon);"><?php esc_html_e( 'Reiki Level I', 'reiki-academy' ); ?></h3>
                        <p style="font-weight: 400; margin-bottom: 1.5rem;"><?php esc_html_e( 'Learn to heal yourself and others through Reiki energy and hands-on practice.', 'reiki-academy' ); ?></p>
                        <h4 style="font-family: var(--font-body); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; color: var(--color-gold-temple);"><?php esc_html_e( 'Training includes:', 'reiki-academy' ); ?></h4>
                        <ul class="pricing-features">
                            <li><?php esc_html_e( 'Thorough instruction about Reiki and energy healing', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'The history of Reiki', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'The Reiki principles', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Traditional hand positions', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Self-healing and healing others', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Energy awareness and the chakra system', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Development of sensitivity to subtle energy', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Reiki Level I initiation (four attunements that open the flow of Reiki energy)', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Certification as a Reiki Level I Practitioner through the American Reiki Academy', 'reiki-academy' ); ?></li>
                        </ul>
                    </div>

                    <div class="pricing-card" style="padding: 3rem 2rem; text-align: left;">
                        <h3 style="font-size: 2rem; margin-bottom: 1rem; color: var(--color-maroon);"><?php esc_html_e( 'Reiki Level II', 'reiki-academy' ); ?></h3>
                        <p style="font-weight: 400; margin-bottom: 1.5rem;"><?php esc_html_e( 'Expand your healing practice and learn to work beyond time and space.', 'reiki-academy' ); ?></p>
                        <h4 style="font-family: var(--font-body); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; color: var(--color-gold-temple);"><?php esc_html_e( 'Training includes:', 'reiki-academy' ); ?></h4>
                        <ul class="pricing-features">
                            <li><?php esc_html_e( 'Distance healing', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Emotional and mental healing', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Reiki symbols', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Expanded intuitive awareness', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Introduction to intuitive channeling', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Reiki Level II initiation (two advanced attunements)', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Certification as a Reiki Level II Advanced Practitioner through the American Reiki Academy', 'reiki-academy' ); ?></li>
                        </ul>
                    </div>

                    <div class="pricing-card" style="padding: 3rem 2rem; text-align: left;">
                        <h3 style="font-size: 2rem; margin-bottom: 1rem; color: var(--color-maroon);"><?php esc_html_e( 'Reiki Mastership (Level III)', 'reiki-academy' ); ?></h3>
                        <p style="font-weight: 400; margin-bottom: 1.5rem;"><?php esc_html_e( 'Deepen your relationship with Reiki and learn how to teach and initiate others into the Reiki tradition.', 'reiki-academy' ); ?></p>
                        <h4 style="font-family: var(--font-body); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; color: var(--color-gold-temple);"><?php esc_html_e( 'Training includes:', 'reiki-academy' ); ?></h4>
                        <ul class="pricing-features">
                            <li><?php esc_html_e( 'Master-level teachings', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'The Reiki Master symbol', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Teaching all levels of Reiki', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Initiating students into the Reiki levels', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Master-level initiation', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Developing a Reiki practice', 'reiki-academy' ); ?></li>
                            <li><?php esc_html_e( 'Certification as a Reiki Master through the American Reiki Academy', 'reiki-academy' ); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Training Options Section -->
        <section class="section">
            <div class="container reveal">
                <div class="text-center" style="margin-bottom: 4rem;">
                    <span class="section-subtitle"><?php esc_html_e( 'Choose Your Path', 'reiki-academy' ); ?></span>
                    <h2 class="section-title"><?php esc_html_e( 'Training Options', 'reiki-academy' ); ?></h2>
                </div>

                <div class="pricing-grid" style="max-width: 900px; margin: 0 auto; gap: 2.5rem;">
                    <div class="pricing-card" style="padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1rem;"><?php esc_html_e( 'Live Training', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Reiki classes are offered both in person and online, combining initiation, instruction, hands-on practice, guided study, and ongoing support.', 'reiki-academy' ); ?></p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Inquire About Reiki Level I', 'reiki-academy' ); ?></a>
                    </div>

                    <div class="pricing-card" style="padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 style="font-size: 1.8rem; margin-bottom: 1rem;"><?php esc_html_e( 'Digital Course', 'reiki-academy' ); ?></h3>
                            <p style="font-weight: 300; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;"><?php esc_html_e( 'Study Reiki Level I at your own pace through a comprehensive online course, with Reiki initiation provided upon completion.', 'reiki-academy' ); ?></p>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Join the Digital Reiki I Waitlist', 'reiki-academy' ); ?></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="section section-cream">
            <div class="container reveal">
                <div class="text-center" style="margin-bottom: 4rem;">
                    <span class="section-subtitle"><?php esc_html_e( 'Experiences', 'reiki-academy' ); ?></span>
                    <h2 class="section-title"><?php esc_html_e( 'What Students Say', 'reiki-academy' ); ?></h2>
                </div>

                <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; margin-bottom: 3rem;">
                    <div class="pricing-card" style="padding: 2.5rem; text-align: left; background-color: var(--color-white);">
                        <p style="font-style: italic; font-weight: 300; line-height: 1.6; margin-bottom: 1.5rem;"><?php esc_html_e( '"The Reiki training has been beautiful. I am now using Reiki along with acupuncture, pranic healing and Western medicine. Overall I have had tremendous success with Reiki, the simplest and purest of these modalities. I will always be grateful for experiencing Reiki with Alexandra."', 'reiki-academy' ); ?></p>
                        <h4 style="font-size: 0.9rem; font-family: var(--font-body); font-weight: 600; color: var(--color-maroon); text-align: right;"><?php esc_html_e( '— S. Aviles, M.D., O.M.D.', 'reiki-academy' ); ?></h4>
                    </div>

                    <div class="pricing-card" style="padding: 2.5rem; text-align: left; background-color: var(--color-white);">
                        <p style="font-style: italic; font-weight: 300; line-height: 1.6; margin-bottom: 1.5rem;"><?php esc_html_e( '"The Reiki classes have been a life-altering experience. They have put me on a more spiritual path and brought greater meaning to my life. My intuition has expanded, and through doing healings, I have become more compassionate, with a greater sense of wellbeing and peacefulness in my life."', 'reiki-academy' ); ?></p>
                        <h4 style="font-size: 0.9rem; font-family: var(--font-body); font-weight: 600; color: var(--color-maroon); text-align: right;"><?php esc_html_e( '— M. Brooks, Producer', 'reiki-academy' ); ?></h4>
                    </div>

                    <div class="pricing-card" style="padding: 2.5rem; text-align: left; background-color: var(--color-white);">
                        <p style="font-style: italic; font-weight: 300; line-height: 1.6; margin-bottom: 1.5rem;"><?php esc_html_e( '"I wish to thank the American Reiki Academy and Reiki Master Alexandra for the excellent training I received. I will be so happy to combine my Reiki healing with my work as a yoga teacher."', 'reiki-academy' ); ?></p>
                        <h4 style="font-size: 0.9rem; font-family: var(--font-body); font-weight: 600; color: var(--color-maroon); text-align: right;"><?php esc_html_e( '— S. Jansen, Yoga Teacher', 'reiki-academy' ); ?></h4>
                    </div>

                    <div class="pricing-card" style="padding: 2.5rem; text-align: left; background-color: var(--color-white);">
                        <p style="font-style: italic; font-weight: 300; line-height: 1.6; margin-bottom: 1.5rem;"><?php esc_html_e( '"Your Reiki class was the most transformational experience I have had on my spiritual path... Thank you so much, Alexandra, for the gentleness, patience and pure love you convey so well through your teaching."', 'reiki-academy' ); ?></p>
                        <h4 style="font-size: 0.9rem; font-family: var(--font-body); font-weight: 600; color: var(--color-maroon); text-align: right;"><?php esc_html_e( '— A. Martin, Massage Therapist', 'reiki-academy' ); ?></h4>
                    </div>
                </div>

                <div class="text-center">
                    <a href="https://www.google.com/search?q=American+Reiki+Academy+Los+Angeles+reviews" target="_blank" class="btn btn-secondary"><?php esc_html_e( 'Read more client reviews on Google', 'reiki-academy' ); ?></a>
                </div>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
