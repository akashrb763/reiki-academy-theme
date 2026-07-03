<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- Sticky Header Navigation -->
  <header class="site-header" id="site-header">
    <div class="container header-container">
      <div class="logo">
        <?php if ( has_custom_logo() ) : ?>
          <?php the_custom_logo(); ?>
        <?php else : ?>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/logo.png" alt="<?php bloginfo( 'name' ); ?>" class="theme-logo" style="height: 50px; width: auto; display: block;">
          </a>
        <?php endif; ?>
      </div>
      
      <button class="mobile-nav-toggle" aria-label="<?php esc_attr_e( 'Toggle Navigation', 'reiki-academy' ); ?>">
        <span></span>
        <span></span>
        <span></span>
      </button>
      
      <nav class="main-nav">
        <?php
        if ( has_nav_menu( 'primary-menu' ) ) {
          wp_nav_menu( array(
            'theme_location' => 'primary-menu',
            'container'      => false,
            'menu_class'     => 'primary-menu-list',
            'fallback_cb'    => false,
          ) );
        } else {
          // Fallback static menu styled identically
          echo '<ul>';
          echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/about' ) ) . '">About</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/healing-sessions' ) ) . '">Healing Sessions</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/learn-reiki' ) ) . '">Learn Reiki</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/learn-vedic-healing' ) ) . '">Learn Vedic Healing</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/meditation-sacred-sound' ) ) . '">Meditation & Sacred Sound</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/pilgrimages' ) ) . '">Pilgrimages</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/podcast' ) ) . '">Podcast</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/articles' ) ) . '">Articles</a></li>';
          echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">Contact</a></li>';
          echo '</ul>';
        }
        ?>
      </nav>
    </div>
  </header>
