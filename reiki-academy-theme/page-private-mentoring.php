<?php
/**
 * Template Name: Private Mentoring Page Template
 *
 * @package Reiki_Academy
 */

get_header();

while ( have_posts() ) :
    the_post();
    ?>
    <main id="primary" class="site-main">
        <?php the_content(); ?>
    </main>
    <?php
endwhile;

get_footer();
