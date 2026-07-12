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
      'color' => '#FAF7F2',
    ),
    array(
      'name'  => __( 'Soft White', 'reiki-academy' ),
      'slug'  => 'soft-white',
      'color' => '#FFFDFC',
    ),
    array(
      'name'  => __( 'Pearl White', 'reiki-academy' ),
      'slug'  => 'pearl-white',
      'color' => '#F9F8F5',
    ),
    array(
      'name'  => __( 'Light Cream', 'reiki-academy' ),
      'slug'  => 'light-cream',
      'color' => '#F8F4EF',
    ),
    array(
      'name'  => __( 'Antique Gold', 'reiki-academy' ),
      'slug'  => 'antique-gold',
      'color' => '#C8A35C',
    ),
    array(
      'name'  => __( 'Soft Champagne', 'reiki-academy' ),
      'slug'  => 'soft-champagne',
      'color' => '#F3E5D4',
    ),
    array(
      'name'  => __( 'Soft Blush Pink', 'reiki-academy' ),
      'slug'  => 'soft-blush-pink',
      'color' => '#E8D7D5',
    ),
    array(
      'name'  => __( 'Light Lotus Pink', 'reiki-academy' ),
      'slug'  => 'light-lotus-pink',
      'color' => '#EFD9DE',
    ),
    array(
      'name'  => __( 'Pale Peach', 'reiki-academy' ),
      'slug'  => 'pale-peach',
      'color' => '#F6E8DF',
    ),
    array(
      'name'  => __( 'Rich Cocoa', 'reiki-academy' ),
      'slug'  => 'rich-cocoa',
      'color' => '#4A403B',
    ),
    array(
      'name'  => __( 'Warm Brown', 'reiki-academy' ),
      'slug'  => 'warm-brown',
      'color' => '#6A5A52',
    ),
    array(
      'name'  => __( 'Light Gold', 'reiki-academy' ),
      'slug'  => 'light-gold',
      'color' => '#D6BB7A',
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

/**
 * Register Article Custom Post Type.
 */
function reiki_academy_register_article_cpt() {
    $labels = array(
        'name'                  => _x( 'Articles', 'Post Type General Name', 'reiki-academy' ),
        'singular_name'         => _x( 'Article', 'Post Type Singular Name', 'reiki-academy' ),
        'menu_name'             => __( 'Articles', 'reiki-academy' ),
        'name_admin_bar'        => __( 'Article', 'reiki-academy' ),
        'archives'              => __( 'Article Archives', 'reiki-academy' ),
        'attributes'            => __( 'Article Attributes', 'reiki-academy' ),
        'parent_item_colon'     => __( 'Parent Article:', 'reiki-academy' ),
        'all_items'             => __( 'All Articles', 'reiki-academy' ),
        'add_new_item'          => __( 'Add New Article', 'reiki-academy' ),
        'add_new'               => __( 'Add New', 'reiki-academy' ),
        'new_item'              => __( 'New Article', 'reiki-academy' ),
        'edit_item'             => __( 'Edit Article', 'reiki-academy' ),
        'update_item'           => __( 'Update Article', 'reiki-academy' ),
        'view_item'             => __( 'View Article', 'reiki-academy' ),
        'view_items'            => __( 'View Articles', 'reiki-academy' ),
        'search_items'          => __( 'Search Article', 'reiki-academy' ),
        'not_found'             => __( 'Not found', 'reiki-academy' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'reiki-academy' ),
        'featured_image'        => __( 'Featured Image', 'reiki-academy' ),
        'set_featured_image'    => __( 'Set featured image', 'reiki-academy' ),
        'remove_featured_image' => __( 'Remove featured image', 'reiki-academy' ),
        'use_featured_image'    => __( 'Use as featured image', 'reiki-academy' ),
        'insert_into_item'      => __( 'Insert into article', 'reiki-academy' ),
        'uploaded_to_this_item' => __( 'Uploaded to this article', 'reiki-academy' ),
        'items_list'            => __( 'Articles list', 'reiki-academy' ),
        'items_list_navigation' => __( 'Articles list navigation', 'reiki-academy' ),
        'filter_items_list'     => __( 'Filter articles list', 'reiki-academy' ),
    );
    $args = array(
        'label'                 => __( 'Article', 'reiki-academy' ),
        'description'           => __( 'Custom post type for Reiki Academy Articles', 'reiki-academy' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-admin-page',
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );
    register_post_type( 'article', $args );
}
add_action( 'init', 'reiki_academy_register_article_cpt', 0 );

/**
 * Register Podcast Custom Post Type.
 */
function reiki_academy_register_podcast_cpt() {
    $labels = array(
        'name'                  => _x( 'Podcasts', 'Post Type General Name', 'reiki-academy' ),
        'singular_name'         => _x( 'Podcast', 'Post Type Singular Name', 'reiki-academy' ),
        'menu_name'             => __( 'Podcasts', 'reiki-academy' ),
        'name_admin_bar'        => __( 'Podcast', 'reiki-academy' ),
        'archives'              => __( 'Podcast Archives', 'reiki-academy' ),
        'attributes'            => __( 'Podcast Attributes', 'reiki-academy' ),
        'parent_item_colon'     => __( 'Parent Podcast:', 'reiki-academy' ),
        'all_items'             => __( 'All Podcasts', 'reiki-academy' ),
        'add_new_item'          => __( 'Add New Podcast', 'reiki-academy' ),
        'add_new'               => __( 'Add New', 'reiki-academy' ),
        'new_item'              => __( 'New Podcast', 'reiki-academy' ),
        'edit_item'             => __( 'Edit Podcast', 'reiki-academy' ),
        'update_item'           => __( 'Update Podcast', 'reiki-academy' ),
        'view_item'             => __( 'View Podcast', 'reiki-academy' ),
        'view_items'            => __( 'View Podcasts', 'reiki-academy' ),
        'search_items'          => __( 'Search Podcast', 'reiki-academy' ),
        'not_found'             => __( 'Not found', 'reiki-academy' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'reiki-academy' ),
        'featured_image'        => __( 'Featured Image', 'reiki-academy' ),
        'set_featured_image'    => __( 'Set featured image', 'reiki-academy' ),
        'remove_featured_image' => __( 'Remove featured image', 'reiki-academy' ),
        'use_featured_image'    => __( 'Use as featured image', 'reiki-academy' ),
        'insert_into_item'      => __( 'Insert into podcast', 'reiki-academy' ),
        'uploaded_to_this_item' => __( 'Uploaded to this podcast', 'reiki-academy' ),
        'items_list'            => __( 'Podcasts list', 'reiki-academy' ),
        'items_list_navigation' => __( 'Podcasts list navigation', 'reiki-academy' ),
        'filter_items_list'     => __( 'Filter podcasts list', 'reiki-academy' ),
    );
    $args = array(
        'label'                 => __( 'Podcast', 'reiki-academy' ),
        'description'           => __( 'Custom post type for Reiki Academy Podcasts', 'reiki-academy' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'excerpt' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 6,
        'menu_icon'             => 'dashicons-microphone',
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false, // Makes sure there is no single post view accessible for podcasts
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );
    register_post_type( 'podcast', $args );
}
add_action( 'init', 'reiki_academy_register_podcast_cpt', 0 );

/**
 * Register Custom Meta Box for Podcast External Audio URL.
 */
function reiki_academy_add_podcast_meta_boxes() {
    add_meta_box(
        'reiki_academy_podcast_meta',
        __( 'Podcast Settings', 'reiki-academy' ),
        'reiki_academy_podcast_meta_box_callback',
        'podcast',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'reiki_academy_add_podcast_meta_boxes' );

function reiki_academy_podcast_meta_box_callback( $post ) {
    wp_nonce_field( 'reiki_academy_save_podcast_meta', 'reiki_academy_podcast_meta_nonce' );

    $value = get_post_meta( $post->ID, '_podcast_audio_url', true );
    $duration = get_post_meta( $post->ID, '_podcast_duration', true );

    echo '<div style="margin-bottom: 15px;">';
    echo '<label for="podcast_audio_url" style="display: block; font-weight: bold; margin-bottom: 5px;">' . esc_html__( 'External Audio URL', 'reiki-academy' ) . '</label>';
    echo '<input type="url" id="podcast_audio_url" name="podcast_audio_url" value="' . esc_attr( $value ) . '" class="widefat" placeholder="https://example.com/audio.mp3 or podcast link" />';
    echo '</div>';

    echo '<div>';
    echo '<label for="podcast_duration" style="display: block; font-weight: bold; margin-bottom: 5px;">' . esc_html__( 'Duration', 'reiki-academy' ) . '</label>';
    echo '<input type="text" id="podcast_duration" name="podcast_duration" value="' . esc_attr( $duration ) . '" class="widefat" placeholder="e.g. 45 min" />';
    echo '</div>';
}

function reiki_academy_save_podcast_meta( $post_id ) {
    if ( ! isset( $_POST['reiki_academy_podcast_meta_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( $_POST['reiki_academy_podcast_meta_nonce'], 'reiki_academy_save_podcast_meta' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( isset( $_POST['post_type'] ) && 'podcast' === $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_page', $post_id ) ) {
            return;
        }
    } else {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
    }

    if ( isset( $_POST['podcast_audio_url'] ) ) {
        $audio_url = esc_url_raw( $_POST['podcast_audio_url'] );
        update_post_meta( $post_id, '_podcast_audio_url', $audio_url );
    }

    if ( isset( $_POST['podcast_duration'] ) ) {
        $duration = sanitize_text_field( $_POST['podcast_duration'] );
        update_post_meta( $post_id, '_podcast_duration', $duration );
    }
}
add_action( 'save_post', 'reiki_academy_save_podcast_meta' );

/**
 * AJAX Contact Form Submission Handler
 */
function reiki_academy_handle_ajax_contact() {
    $name     = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $email    = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $phone    = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
    $interest = isset($_POST['interest']) ? sanitize_text_field($_POST['interest']) : '';
    $message  = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';

    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(array('message' => __('Please fill in all required fields.', 'reiki-academy')));
    }

    if (!is_email($email)) {
        wp_send_json_error(array('message' => __('Please provide a valid email address.', 'reiki-academy')));
    }

    $to = get_option('admin_email');
    $subject = sprintf('[Reiki Academy] New Inquiry from %s - %s', $name, $interest);
    
    $body  = "<h2>New Inquiry Received</h2>";
    $body .= "<p><strong>Name:</strong> " . esc_html($name) . "</p>";
    $body .= "<p><strong>Email:</strong> " . esc_html($email) . "</p>";
    $body .= "<p><strong>Phone:</strong> " . esc_html($phone) . "</p>";
    $body .= "<p><strong>Interest:</strong> " . esc_html($interest) . "</p>";
    $body .= "<p><strong>Message:</strong><br>" . nl2br(esc_html($message)) . "</p>";
    
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    $sent = wp_mail($to, $subject, $body, $headers);
    
    if ($sent) {
        wp_send_json_success(array('message' => __('Thank you! Your message has been sent successfully.', 'reiki-academy')));
    } else {
        wp_send_json_error(array('message' => __('There was an error sending your message. Please try again.', 'reiki-academy')));
    }
}
add_action('wp_ajax_reiki_academy_send_contact', 'reiki_academy_handle_ajax_contact');
add_action('wp_ajax_nopriv_reiki_academy_send_contact', 'reiki_academy_handle_ajax_contact');



