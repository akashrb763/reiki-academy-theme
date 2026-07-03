<?php
/**
 * Reiki Academy Theme functions and definitions
 *
 * @package Reiki_Academy
 */

if ( ! function_exists( 'reiki_academy_setup' ) ) :
  /**
   * Sets up theme defaults and registers support for various WordPress features.
   */
  function reiki_academy_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    /*
     * Let WordPress manage the document title.
     * By adding theme support, we declare that this theme does not use a
     * hard-coded <title> tag in the document head, and WordPress will
     * provide it for us.
     */
    add_theme_support( 'title-tag' );

    /*
     * Enable support for Post Thumbnails on posts and pages.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support( 'post-thumbnails' );

    // Register Navigation Menus.
    register_nav_menus( array(
      'primary-menu' => esc_html__( 'Primary Navigation Menu', 'reiki-academy' ),
      'footer-menu'  => esc_html__( 'Footer Links Menu', 'reiki-academy' ),
    ) );

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support( 'html5', array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script',
    ) );

    // Add support for core custom logo.
    add_theme_support( 'custom-logo', array(
      'height'      => 250,
      'width'       => 250,
      'flex-width'  => true,
      'flex-height' => true,
    ) );
    
    // Add selective refresh support for widgets.
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Enable support for Gutenberg Wide and Full width alignments
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
  }
endif;
add_action( 'after_setup_theme', 'reiki_academy_setup' );

/**
 * Enqueue scripts and styles.
 */
function reiki_academy_scripts() {
  // Enqueue google fonts
  wp_enqueue_style( 'reiki-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap', array(), null );

  // Enqueue core stylesheets
  wp_enqueue_style( 'reiki-main-style', get_template_directory_uri() . '/css/style.css', array(), filemtime( get_template_directory() . '/css/style.css' ) );
  wp_enqueue_style( 'reiki-animations-style', get_template_directory_uri() . '/css/animations.css', array( 'reiki-main-style' ), filemtime( get_template_directory() . '/css/animations.css' ) );
  wp_enqueue_style( 'reiki-theme-meta-style', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );

  // Enqueue Javascript files
  wp_enqueue_script( 'reiki-main-js', get_template_directory_uri() . '/js/main.js', array(), filemtime( get_template_directory() . '/js/main.js' ), true );
  wp_enqueue_script( 'reiki-animations-js', get_template_directory_uri() . '/js/animations.js', array( 'reiki-main-js' ), filemtime( get_template_directory() . '/js/animations.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'reiki_academy_scripts' );

/**
 * Elementor Compatibility helper: Define global colors matching theme palette
 */
function reiki_academy_add_elementor_support() {
  // Theme color settings can be easily read or filtered in custom Elementor controls
  add_theme_support( 'editor-color-palette', array(
    array(
      'name'  => __( 'Warm Ivory', 'reiki-academy' ),
      'slug'  => 'warm-ivory',
      'color' => '#FDFBF7',
    ),
    array(
      'name'  => __( 'Soft Cream', 'reiki-academy' ),
      'slug'  => 'soft-cream',
      'color' => '#FAF6EE',
    ),
    array(
      'name'  => __( 'Sand Beige', 'reiki-academy' ),
      'slug'  => 'sand-beige',
      'color' => '#F1E8D9',
    ),
    array(
      'name'  => __( 'Temple Gold', 'reiki-academy' ),
      'slug'  => 'temple-gold',
      'color' => '#C5A880',
    ),
    array(
      'name'  => __( 'Deep Maroon', 'reiki-academy' ),
      'slug'  => 'deep-maroon',
      'color' => '#5C1D24',
    ),
    array(
      'name'  => __( 'Sacred Copper', 'reiki-academy' ),
      'slug'  => 'sacred-copper',
      'color' => '#A65E44',
    ),
  ) );
}
add_action( 'after_setup_theme', 'reiki_academy_add_elementor_support' );

/**
 * Check if Elementor is currently editing or previewing the page.
 */
function reiki_academy_is_elementor_active() {
  if ( isset( $_GET['elementor-preview'] ) ) {
    return true;
  }
  if ( isset( $_GET['action'] ) && $_GET['action'] === 'elementor' ) {
    return true;
  }
  if ( class_exists( '\\Elementor\\Plugin' ) ) {
    if ( \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
      return true;
    }
  }
  // If the page was built with Elementor in the database, return true to render standard the_content()
  if ( get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) === 'builder' ) {
    return true;
  }
  return false;
}

