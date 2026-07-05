<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Reiki_Academy
 */

get_header();
?>

<main id="primary" class="site-main section" style="padding-top: 12rem;">
  <div class="container">
    <?php
    if ( have_posts() ) :
      if ( is_home() && ! is_front_page() ) :
        ?>
        <header class="text-center reveal" style="margin-bottom: 4rem;">
          <span class="section-subtitle"><?php esc_html_e( 'Journal & Writings', 'reiki-academy' ); ?></span>
          <h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
        </header>
        <?php
      endif;

      /* Start the Loop */
      while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('reveal'); ?> style="margin-bottom: 5rem; max-width: 800px; margin-left: auto; margin-right: auto;">
          <header class="entry-header" style="margin-bottom: 1.5rem;">
            <?php
            if ( is_singular() ) :
              the_title( '<h1 class="entry-title" style="font-size: 3rem;">', '</h1>' );
            else :
              the_title( '<h2 class="entry-title" style="font-size: 2.5rem;"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
            endif;
            
            if ( 'post' === get_post_type() ) :
              ?>
              <div class="entry-meta" style="font-size: 0.8rem; color: #888; margin-top: 0.5rem;">
                <span><?php echo get_the_date(); ?></span> &nbsp;|&nbsp; 
                <span><?php the_category(', '); ?></span>
              </div>
              <?php
            endif;
            ?>
          </header>

          <div class="entry-content" style="font-weight: 300; line-height: 1.8; font-size: 1.1rem; color: var(--color-charcoal);">
            <?php
            if ( is_singular() ) :
              the_content();
            else :
              $excerpt = get_the_excerpt();
              if ( empty( $excerpt ) ) {
                  $excerpt = get_the_content();
              }
              $excerpt = wp_strip_all_tags( $excerpt );
              $trimmed_excerpt = wp_trim_words( $excerpt, 35, '' );
              echo esc_html( $trimmed_excerpt );
              ?>...<a href="<?php the_permalink(); ?>" style="color: var(--color-maroon); font-weight: 500; text-decoration: underline;"><?php esc_html_e( 'read more', 'reiki-academy' ); ?></a>
            <?php
            endif;
            ?>
          </div>
        </article>
        <?php
      endwhile;

      the_posts_navigation();

    else :
      ?>
      <section class="no-results not-found text-center reveal">
        <header class="page-header-title">
          <h1 class="page-title" style="font-size: 3rem;"><?php esc_html_e( 'Nothing Found', 'reiki-academy' ); ?></h1>
        </header>
        <div class="page-content" style="margin-top: 2rem;">
          <p><?php esc_html_e( 'It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'reiki-academy' ); ?></p>
          <?php get_search_form(); ?>
        </div>
      </section>
      <?php
    endif;
    ?>
  </div>
</main>

<?php
get_footer();
