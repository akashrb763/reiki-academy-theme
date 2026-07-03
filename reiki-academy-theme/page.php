<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Reiki_Academy
 */

get_header();
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="page-header-bg" style="background-image: linear-gradient(to bottom, rgba(250, 246, 238, 0.2), rgba(250, 246, 238, 0.95)), url('<?php echo esc_url( get_template_directory_uri() ); ?>/images/hero_bg.png');"></div>
    <div class="page-header-content fade-in">
      <h1 class="entry-title"><?php the_title(); ?></h1>
    </div>
  </section>

  <!-- Page Content -->
  <main id="primary" class="site-main section">
    <div class="container">
      <?php
      while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          <div class="entry-content">
            <?php
            the_content();

            wp_link_pages(
              array(
                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'reiki-academy' ),
                'after'  => '</div>',
              )
            );
            ?>
          </div>
        </article>
        <?php
      endwhile; // End of the loop.
      ?>
    </div>
  </main>

<?php
get_footer();
