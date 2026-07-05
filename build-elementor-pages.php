<?php
/**
 * Programmatically build native Elementor layouts for all Reiki Academy custom pages.
 * Run this via: wp eval-file build-elementor-pages.php
 */

if ( php_sapi_name() !== 'cli' ) {
    die( 'Direct access not permitted.' );
}

function create_id() {
    return substr(md5(uniqid(rand(), true)), 0, 7);
}

function create_section($settings = array(), $elements = array(), $is_inner = false) {
    $css_classes = isset($settings['_css_classes']) ? $settings['_css_classes'] : '';
    
    $default_settings = array();
    if (strpos($css_classes, 'section-cream') !== false) {
        $default_settings = array(
            'background_background' => 'classic',
            'background_color' => '#FAF6EE'
        );
    } elseif (strpos($css_classes, 'section-beige') !== false) {
        $default_settings = array(
            'background_background' => 'classic',
            'background_color' => '#F1E8D9'
        );
    } elseif (strpos($css_classes, 'hero-wrapper') !== false) {
        $default_settings = array(
            'background_background' => 'classic',
            'background_image' => array(
                'url' => get_template_directory_uri() . '/images/alexandra_portrait_live.jpg'
            ),
            'background_position' => 'center center',
            'background_repeat' => 'no-repeat',
            'background_size' => 'cover',
            'background_overlay_background' => 'classic',
            'background_overlay_color' => 'rgba(250, 246, 238, 0.55)'
        );
    } elseif (strpos($css_classes, 'section') !== false) {
        // Standard section receives the default theme Ivory background
        $default_settings = array(
            'background_background' => 'classic',
            'background_color' => '#FDFBF7'
        );
    }

    if (strpos($css_classes, 'section') !== false || strpos($css_classes, 'hero-wrapper') !== false) {
        $default_settings['padding'] = array(
            'top' => '100', 'right' => '0', 'bottom' => '100', 'left' => '0',
            'unit' => 'px', 'isLinked' => false
        );
    }

    $merged_settings = array_merge($default_settings, $settings);

    return array(
        'id' => create_id(),
        'elType' => 'section',
        'isInner' => $is_inner,
        'settings' => $merged_settings,
        'elements' => $elements
    );
}

function create_column($width = 100, $elements = array(), $settings = array()) {
    $css_classes = isset($settings['_css_classes']) ? $settings['_css_classes'] : '';
    
    $default_settings = array(
        '_column_size' => $width,
        '_inline_size' => $width
    );

    if (strpos($css_classes, 'service-card') !== false) {
        $default_settings = array_merge($default_settings, array(
            'background_background' => 'classic',
            'background_color' => '#ffffff',
            'border_border' => 'solid',
            'border_width' => array(
                'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1',
                'isLinked' => true
            ),
            'border_color' => 'rgba(197, 168, 128, 0.1)',
            'border_radius' => array(
                'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12',
                'isLinked' => true
            ),
            'padding' => array(
                'top' => '48', 'right' => '40', 'bottom' => '48', 'left' => '40',
                'unit' => 'px', 'isLinked' => false
            ),
            'box_shadow_box_shadow' => 'yes',
            'box_shadow_box_shadow_color' => 'rgba(0, 0, 0, 0.01)',
            'box_shadow_box_shadow_blur' => array('size' => 30),
            'box_shadow_box_shadow_vertical' => array('size' => 10)
        ));
    }

    $col_settings = array_merge($default_settings, $settings);

    return array(
        'id' => create_id(),
        'elType' => 'column',
        'isInner' => false,
        'settings' => $col_settings,
        'elements' => $elements
    );
}

function create_widget($type, $settings = array()) {
    $css_classes = isset($settings['_css_classes']) ? $settings['_css_classes'] : '';
    $default_settings = array();

    // 1. Headings styles
    if ($type === 'heading') {
        $header_size = isset($settings['header_size']) ? $settings['header_size'] : 'h2';
        
        if (strpos($css_classes, 'section-subtitle') !== false) {
            $default_settings = array(
                'title_color' => '#C5A880', // --color-gold-temple
                'typography_typography' => 'custom',
                'typography_font_family' => 'Inter',
                'typography_font_size' => array('size' => 13, 'unit' => 'px'),
                'typography_font_weight' => '500',
                'typography_text_transform' => 'uppercase',
                'typography_letter_spacing' => array('size' => 4, 'unit' => 'px'),
                'margin' => array('top' => '0', 'right' => '0', 'bottom' => '16', 'left' => '0', 'unit' => 'px', 'isLinked' => false)
            );
        } elseif (strpos($css_classes, 'quote-text') !== false) {
            $default_settings = array(
                'title_color' => '#5C1D24', // maroon
                'typography_typography' => 'custom',
                'typography_font_family' => 'Cormorant Garamond',
                'typography_font_style' => 'italic',
                'typography_font_size' => array('size' => 24, 'unit' => 'px'),
                'margin' => array('top' => '32', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => false)
            );
        } else {
            // Standard headings default to Cormorant Garamond
            $default_settings = array(
                'title_color' => '#5C1D24', // maroon
                'typography_typography' => 'custom',
                'typography_font_family' => 'Cormorant Garamond',
                'typography_font_weight' => '500'
            );
            
            if ($header_size === 'h1') {
                $default_settings['typography_font_size'] = array('size' => 72, 'unit' => 'px');
                $default_settings['typography_line_height'] = array('size' => 1.1, 'unit' => 'em');
            } elseif ($header_size === 'h2') {
                $default_settings['typography_font_size'] = array('size' => 48, 'unit' => 'px');
                $default_settings['typography_line_height'] = array('size' => 1.25, 'unit' => 'em');
            } elseif ($header_size === 'h3') {
                $default_settings['typography_font_size'] = array('size' => 28, 'unit' => 'px');
                $default_settings['typography_line_height'] = array('size' => 1.3, 'unit' => 'em');
            } elseif ($header_size === 'h4') {
                $default_settings['typography_font_size'] = array('size' => 22, 'unit' => 'px');
            }
        }
    }

    // 2. Buttons styles
    if ($type === 'button') {
        if (strpos($css_classes, 'btn-primary') !== false) {
            $default_settings = array(
                'background_color' => '#5C1D24',
                'text_color' => '#FAF6EE',
                'border_radius' => array('top' => '30', 'right' => '30', 'bottom' => '30', 'left' => '30', 'unit' => 'px', 'isLinked' => true),
                'typography_typography' => 'custom',
                'typography_font_family' => 'Inter',
                'typography_font_size' => array('size' => 14, 'unit' => 'px'),
                'typography_font_weight' => '500',
                'typography_text_transform' => 'uppercase',
                'typography_letter_spacing' => array('size' => 1, 'unit' => 'px'),
                'hover_background_color' => '#2C2A29',
                'hover_color' => '#E6D5B8'
            );
        } elseif (strpos($css_classes, 'btn-secondary') !== false || strpos($css_classes, 'btn') !== false) {
            $default_settings = array(
                'background_color' => 'transparent',
                'text_color' => '#5C1D24',
                'typography_typography' => 'custom',
                'typography_font_family' => 'Inter',
                'typography_font_size' => array('size' => 14, 'unit' => 'px'),
                'typography_font_weight' => '500',
                'typography_text_transform' => 'uppercase',
                'typography_letter_spacing' => array('size' => 1, 'unit' => 'px'),
                'hover_background_color' => '#5C1D24',
                'hover_color' => '#FAF6EE'
            );
        }
    }

    // 3. Text Editor styles
    if ($type === 'text-editor') {
        $default_settings = array(
            'text_color' => '#2C2A29',
            'typography_typography' => 'custom',
            'typography_font_family' => 'Inter',
            'typography_font_weight' => '300',
            'typography_line_height' => array('size' => 1.7, 'unit' => 'em')
        );
    }

    $merged_settings = array_merge($default_settings, $settings);

    return array(
        'id' => create_id(),
        'elType' => 'widget',
        'widgetType' => $type,
        'settings' => $merged_settings,
        'elements' => array()
    );
}

// ----------------------------------------------------
// PAGE LAYOUT DEFINITIONS
// ----------------------------------------------------

$pages_data = array();

// Dynamic Page Resolution & Creation Helper
if ( ! function_exists( 'get_or_create_page' ) ) {
    function get_or_create_page($slugs, $title, $template = '') {
        if (!is_array($slugs)) {
            $slugs = array($slugs);
        }
        
        $page = null;
        foreach ($slugs as $slug) {
            $page = get_page_by_path($slug);
            if ($page) {
                break;
            }
        }
        
        $primary_slug = $slugs[0];
        
        if (!$page) {
            $page_id = wp_insert_post(array(
                'post_title'  => $title,
                'post_name'   => $primary_slug,
                'post_status' => 'publish',
                'post_type'   => 'page',
            ));
        } else {
            $page_id = $page->ID;
            wp_update_post(array(
                'ID'         => $page_id,
                'post_title' => $title,
                'post_name'  => $primary_slug
            ));
        }
        
        if ($template && $page_id) {
            update_post_meta($page_id, '_wp_page_template', $template);
        }
        
        return $page_id;
    }
}

// Find or create all custom pages dynamically
$home_id = get_or_create_page('home', 'Home');
update_option('show_on_front', 'page');
update_option('page_on_front', $home_id);

$about_id = get_or_create_page(array('about', 'about-alexandra'), 'About Alexandra', 'page-about.php');
$healing_sessions_id = get_or_create_page(array('private-sessions', 'healing-sessions', 'services'), 'Private Sessions', 'page-private-sessions.php');
$learn_reiki_id = get_or_create_page(array('learn-reiki', 'training', 'reiki-training'), 'Learn Reiki', 'page-learn-reiki.php');
$learn_vedic_healing_id = get_or_create_page(array('learn-vedic-healing', 'study-vedic-healing', 'vedic-healing'), 'Learn Vedic Healing', 'page-learn-vedic-healing.php');
$meditation_sacred_sound_id = get_or_create_page('meditation-sacred-sound', 'Meditation & Sacred Sound', 'page-meditation-sacred-sound.php');
$pilgrimages_id = get_or_create_page('pilgrimages', 'Pilgrimages', 'page-pilgrimages.php');
$podcast_id = get_or_create_page('podcast', 'Podcast', 'page-podcast.php');
$articles_id = get_or_create_page('articles', 'Articles');
update_option('page_for_posts', $articles_id);
$contact_id = get_or_create_page('contact', 'Contact', 'page-contact.php');


// 1. HOME PAGE
$pages_data[$home_id] = array(
    // 1.1 Hero Section
    create_section(
        array(
            '_css_classes' => 'hero-wrapper'
        ),
        array(
            create_column(100, array(
                create_widget('html', array(
                    'html' => '<canvas id="particles-canvas" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1;"></canvas>'
                )),
                create_widget('heading', array(
                    'title' => 'Reiki Master • Vedic Healing Master • Clairaudient Channel',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Alexandra Savithri, M.A.',
                    'header_size' => 'h1',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Founder of the American Reiki Academy &bull; Los Angeles\' oldest Reiki school',
                    'header_size' => 'h3',
                    'align' => 'center',
                    'style' => 'color: var(--color-gold-temple); margin-bottom: 1.5rem;'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p style="text-align: center; font-size: 1.25rem; font-weight: 300; position: relative; z-index: 2; max-width: 800px; margin: 0 auto 2.5rem auto;">Practicing Reiki Since 1990 • Thousands of Students Trained • Thousands of Healing Sessions<br><br>Whether you seek a private session, wish to learn Reiki or Vedic Healing, or hope to deepen your spiritual practice, I invite you to explore the offerings below.</p>'
                )),
                create_section(
                    array(),
                    array(
                        create_column(33.33, array(
                            create_widget('button', array(
                                'text' => 'Request a Private Session',
                                'align' => 'center',
                                'link' => array('url' => '/contact'),
                                '_css_classes' => 'btn-primary'
                            ))
                        )),
                        create_column(33.33, array(
                            create_widget('button', array(
                                'text' => 'Learn Reiki',
                                'align' => 'center',
                                'link' => array('url' => '/learn-reiki'),
                                '_css_classes' => 'btn-secondary'
                            ))
                        )),
                        create_column(33.33, array(
                            create_widget('button', array(
                                'text' => 'Learn Vedic Healing',
                                'align' => 'center',
                                'link' => array('url' => '/learn-vedic-healing'),
                                '_css_classes' => 'btn-secondary'
                            ))
                        ))
                    ),
                    true
                )
            ))
        )
    ),
    // 1.2 Welcome Section
    create_section(
        array('_css_classes' => 'section section-cream'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Welcome',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Welcome.',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_widget('text-editor', array(
                    'editor' => '<div style="text-align: center; max-width: 800px; margin: 0 auto; font-size: 1.2rem; line-height: 1.8; font-weight: 300;">
                        <p>Since 1990, I have helped people clear energy blocks, access greater peace, awaken their innate healing abilities, and deepen their spiritual practice. As Founder of the American Reiki Academy and the Vedic Healing Center, I draw upon Reiki, Vedic Healing, mantra, meditation, clairaudient channeling, and other healing methods according to each person\'s unique needs and circumstances.</p>
                        <p style="margin-top: 1.5rem;">It is my hope that the offerings shared here bring healing, inspiration, and support to those who feel called to this work.</p>
                    </div>'
                ))
            ))
        )
    ),
    // 1.3 How I Can Help
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Offerings',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'How I Can Help',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_section(
                    array(),
                    array(
                        create_column(33.33, array(
                            create_widget('heading', array('title' => '✦', 'header_size' => 'h2', 'align' => 'center')),
                            create_widget('heading', array('title' => 'Private Sessions', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p style="text-align: center;">Choose from in-person healing sessions, Soul Pattern Clearing by Zoom, or clairaudient guidance. Each offers a distinct approach to healing, self-discovery, and spiritual insight.</p>')),
                            create_widget('button', array('text' => 'Learn More', 'link' => array('url' => '/private-sessions'), 'align' => 'center', '_css_classes' => 'btn-secondary'))
                        ), array('_css_classes' => 'service-card')),
                        create_column(33.33, array(
                            create_widget('heading', array('title' => 'ॐ', 'header_size' => 'h2', 'align' => 'center')),
                            create_widget('heading', array('title' => 'Learn Reiki', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p style="text-align: center;">Learn to heal with your hands through Reiki. Study within the traditional Usui lineage through classes and ongoing practice, with certification available at each level.</p>')),
                            create_widget('button', array('text' => 'Explore Reiki', 'link' => array('url' => '/learn-reiki'), 'align' => 'center', '_css_classes' => 'btn-secondary'))
                        ), array('_css_classes' => 'service-card')),
                        create_column(33.33, array(
                            create_widget('heading', array('title' => '✥', 'header_size' => 'h2', 'align' => 'center')),
                            create_widget('heading', array('title' => 'Learn Vedic Healing', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p style="text-align: center;">Explore mantra, meditation, pranayama, yantra, sacred ritual, and the daily disciplines of spiritual practice drawn from the ancient teachings of India.</p>')),
                            create_widget('button', array('text' => 'Discover Vedic Healing', 'link' => array('url' => '/learn-vedic-healing'), 'align' => 'center', '_css_classes' => 'btn-secondary'))
                        ), array('_css_classes' => 'service-card'))
                    ),
                    true
                ),
                create_section(
                    array(),
                    array(
                        create_column(50, array(
                            create_widget('heading', array('title' => '✦', 'header_size' => 'h2', 'align' => 'center')),
                            create_widget('heading', array('title' => 'Meditation & Sacred Sound', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p style="text-align: center;">Guided meditation and sacred sound experiences for retreats, organizations, private groups, and community gatherings.</p>')),
                            create_widget('button', array('text' => 'Learn More', 'link' => array('url' => '/meditation-sacred-sound'), 'align' => 'center', '_css_classes' => 'btn-secondary'))
                        ), array('_css_classes' => 'service-card')),
                        create_column(50, array(
                            create_widget('heading', array('title' => '✦', 'header_size' => 'h2', 'align' => 'center')),
                            create_widget('heading', array('title' => 'Pilgrimages', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p style="text-align: center;">Journey through North and South India on immersive spiritual, cultural, and wellness pilgrimages guided by more than two decades of experience.</p>')),
                            create_widget('button', array('text' => 'Learn About Pilgrimages', 'link' => array('url' => '/pilgrimages'), 'align' => 'center', '_css_classes' => 'btn-secondary'))
                        ), array('_css_classes' => 'service-card'))
                    ),
                    true
                )
            ))
        )
    ),
    // 1.4 About Alexandra
    create_section(
        array('_css_classes' => 'section section-beige'),
        array(
            create_column(40, array(
                create_widget('image', array(
                    'image' => array(
                        'url' => get_template_directory_uri() . '/images/alexandra_portrait_live.jpg'
                    )
                ))
            )),
            create_column(60, array(
                create_widget('heading', array(
                    'title' => 'About Alexandra',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle'
                )),
                create_widget('heading', array(
                    'title' => 'Guided by Alexandra Savithri, M.A.',
                    'header_size' => 'h2'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p>Reiki Master Alexandra Savithri, M.A., is the Founder of the American Reiki Academy, Los Angeles\' oldest Reiki school, and has practiced and taught Reiki since 1990.</p>
                        <p style="margin-top: 1rem;">In 1998, she began her studies in Vedic Healing in South India, embarking upon a lifelong path of spiritual practice, study, and pilgrimage that continues to shape her work today.</p>
                        <p style="margin-top: 1rem;">A healer, teacher, writer, podcaster, and clairaudient channel, Alexandra has given thousands of healing sessions and trained thousands of students through the American Reiki Academy and the Vedic Healing Center.</p>'
                )),
                create_widget('button', array(
                    'text' => 'Read More About Alexandra',
                    'link' => array('url' => '/about'),
                    'align' => 'left',
                    '_css_classes' => 'btn-primary'
                )),
                create_widget('heading', array(
                    'title' => '"The currents of the Universal Being circulate through me. I am part or particle of God."<br>— Ralph Waldo Emerson',
                    'header_size' => 'blockquote',
                    '_css_classes' => 'quote-text',
                    'style' => 'margin-top: 2rem; font-style: italic; border-left: 3px solid var(--color-gold-temple); padding-left: 1rem;'
                ))
            ))
        )
    ),
);


// 2. ABOUT ALEXANDRA
$pages_data[$about_id] = array(
    // Section 2.1: Page Header
    create_section(
        array('_css_classes' => 'page-header'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Lineage Custodian',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'About Alexandra',
                    'header_size' => 'h1',
                    'align' => 'center'
                ))
            ))
        )
    ),
    // Section 2.2: Biography
    create_section(
        array(
            '_css_id' => 'about',
            '_css_classes' => 'section'
        ),
        array(
            create_column(50, array(
                create_widget('heading', array(
                    'title' => 'About Alexandra',
                    'header_size' => 'h2'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p>Alexandra Savithri, M.A., is Founder of the American Reiki Academy, Los Angeles\' oldest Reiki school, where she has trained thousands of students in all levels of Reiki for more than three decades. She is also Founder of the Vedic Healing Center, where she has taught Vedic Healing, hosted respected swamis and spiritual teachers from India, and led regular spiritual pilgrimages to India since 1999.</p>
                        <p style="margin-top: 1rem;">Her journey into the healing arts began in 1989 when a single Reiki healing changed the course of her life.</p>
                        <p style="margin-top: 1rem;">In 1990, she received her Reiki Level I training in the traditional Usui System of Natural Healing from Reiki Master Margaret Krum, and in 1991 she completed Reiki Level II and Reiki Master training also in the traditional Usui lineage with Reiki Master Roxayne Veasey, D.A.Hom.. Alexandra studied crystal healing, channeling, craniosacral work, and other energy healing modalities under Roxayne who remained both her teacher and spiritual mentor for many years.</p>'
                ))
            )),
            create_column(50, array(
                create_widget('image', array(
                    'image' => array(
                        'url' => get_template_directory_uri() . '/images/alexandra_portrait_live.jpg'
                    )
                ))
            ))
        )
    ),
    // Section 2.3: Offerings & Legacy
    create_section(
        array('_css_classes' => 'section section-cream'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'A Lifetime of Service',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">In 1998, Alexandra traveled to South India, where she studied and was initiated into Vedic Healing by Guruji Sri Amritapadananda (Professor P. A. Seshan). At Guruji\'s request, she began teaching Vedic Healing in Los Angeles in 1999.</p>
                        <p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">For nearly two decades, she returned regularly to India to continue her training with Guruji, receiving advanced instruction in Vedic Healing, including meditation, mantra, and healing practices. Guruji bestowed upon her the spiritual name Savithri Amba.</p>
                        <p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Alexandra holds Bachelor\'s and Master\'s degrees in English and comes from a family of educators. Her work reflects a lifelong commitment to healing, scholarship, and authentic spiritual practice.</p>
                        <p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Since 1990, Alexandra has given thousands of healing sessions, taught Reiki to thousands of students, and shared Vedic Healing with hundreds of students, helping people awaken their innate capacity for healing and discover their own gifts.</p>
                        <p style="max-width: 800px; margin: 0 auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Today, Alexandra offers healing sessions, Reiki training, Vedic Healing, Meditation & Sacred Sound Gatherings, spiritual pilgrimages to India, and a podcast.</p>
                        <p style="max-width: 800px; margin: 0 auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Her work reflects a lifetime of study and practice, as well as a commitment to sharing the traditions that have shaped her own path in honor of the teachers who generously guided hers.</p>'
                ))
            ))
        )
    ),
    // Section 2.5: Emerson Quote
    create_section(
        array('_css_classes' => 'section section-beige'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => '"The currents of the Universal Being circulate through me. I am part or particle of God."',
                    'header_size' => 'h3',
                    'align' => 'center',
                    '_css_classes' => 'quote-text'
                )),
                create_widget('heading', array(
                    'title' => '— Ralph Waldo Emerson',
                    'header_size' => 'span',
                    'align' => 'center',
                    '_css_classes' => 'quote-author'
                ))
            ))
        )
    )
);


// 3. LEARN REIKI
$pages_data[$learn_reiki_id] = array(
    // Section 3.1: Page Header
    create_section(
        array('_css_classes' => 'page-header'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Traditional Usui Lineage',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Learn Reiki',
                    'header_size' => 'h1',
                    'align' => 'center'
                ))
            ))
        )
    ),
    // Section 3.2: Intro
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(50, array(
                create_widget('heading', array(
                    'title' => 'Learn to heal with your hands.',
                    'header_size' => 'h2'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p>Reiki is a gentle system of hands-on energy healing that supports balance on the physical, emotional, mental, and spiritual levels. It is also a lifelong spiritual practice that develops awareness, intuition, and compassion.</p>
                        <p style="margin-top: 1rem;">People come to Reiki for many reasons. Some seek healing. Some wish to help family and friends. Others feel called to deepen their understanding of energy and spiritual practice.</p>
                        <p style="margin-top: 1rem;">One of the greatest gifts of Reiki is its simplicity. Anyone can learn. No special gifts or previous experience are required.</p>'
                ))
            )),
            create_column(50, array(
                create_widget('heading', array(
                    'title' => 'Ancient Art, Traditional Lineage',
                    'header_size' => 'h3'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p>I have practiced Reiki since 1990 and founded the American Reiki Academy in Los Angeles in 1992. Over the years, I have taught thousands of students from all walks of life. My classes are intentionally kept small to allow for personal instruction, hands-on practice, and individual attention.</p>
                        <p style="margin-top: 1rem;">Whether your goal is personal healing or professional practice, training is offered within a traditional lineage with an emphasis on direct experience, confidence, and integrity.</p>'
                ))
            ))
        )
    ),
    // Section 3.3: A. Martin Testimonial
    create_section(
        array('_css_classes' => 'section section-cream'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => '"Your Reiki class was the most transformational experience I have had on my spiritual path..."',
                    'header_size' => 'h3',
                    'align' => 'center',
                    '_css_classes' => 'quote-text'
                )),
                create_widget('heading', array(
                    'title' => '— A. Martin, Yoga Teacher',
                    'header_size' => 'span',
                    'align' => 'center',
                    '_css_classes' => 'quote-author'
                ))
            ))
        )
    ),
    // Section 3.4: Reiki Training Levels
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Certification Levels',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Reiki Training Levels',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_section(
                    array(),
                    array(
                        create_column(33.33, array(
                            create_widget('heading', array('title' => 'Reiki Level I', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p>Learn to heal yourself and others through Reiki energy and hands-on practice. Training includes:</p>
                                <ul>
                                    <li>The history of Reiki</li>
                                    <li>The Reiki principles</li>
                                    <li>Traditional hand positions</li>
                                    <li>Self-healing and healing others</li>
                                    <li>Energy awareness and the chakra system</li>
                                    <li>Development of sensitivity to subtle energy</li>
                                    <li>Reiki Level I initiation (four attunements that open the flow of Reiki energy)</li>
                                    <li>Certification as a Reiki Level I Practitioner through the American Reiki Academy</li>
                                </ul>'))
                        ), array('_css_classes' => 'service-card')),
                        create_column(33.33, array(
                            create_widget('heading', array('title' => 'Reiki Level II', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p>Expand your healing practice and learn to work beyond time and space. Training includes:</p>
                                <ul>
                                    <li>Distance healing</li>
                                    <li>Emotional and mental healing</li>
                                    <li>Reiki symbols</li>
                                    <li>Expanded intuitive awareness</li>
                                    <li>Introduction to intuitive channeling</li>
                                    <li>Reiki Level II initiation (two advanced attunements)</li>
                                    <li>Certification as a Reiki Level II Advanced Practitioner through the American Reiki Academy</li>
                                </ul>'))
                        ), array('_css_classes' => 'service-card')),
                        create_column(33.33, array(
                            create_widget('heading', array('title' => 'Reiki Mastership (Level III)', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p>Deepen your relationship with Reiki and learn how to teach and initiate others into the Reiki tradition. Training includes:</p>
                                <ul>
                                    <li>Master-level teachings</li>
                                    <li>The Reiki Master symbol</li>
                                    <li>Teaching all levels of Reiki</li>
                                    <li>Initiating students into the Reiki levels</li>
                                    <li>Master-level initiation</li>
                                    <li>Developing a Reiki practice</li>
                                    <li>Certification as a Reiki Master through the American Reiki Academy</li>
                                </ul>'))
                        ), array('_css_classes' => 'service-card'))
                    ),
                    true
                )
            ))
        )
    ),
    // Section 3.5: Training Options
    create_section(
        array('_css_classes' => 'section section-cream'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Study Formats',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Training Options',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_section(
                    array(),
                    array(
                        create_column(50, array(
                            create_widget('heading', array('title' => 'Live Training', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p style="text-align: center;">Reiki classes are offered both in person and online, combining initiation, instruction, hands-on practice, guided study, and ongoing support.</p>')),
                            create_widget('button', array('text' => 'Inquire About Reiki Level I', 'link' => array('url' => '/contact'), 'align' => 'center', '_css_classes' => 'btn btn-primary'))
                        ), array('_css_classes' => 'service-card')),
                        create_column(50, array(
                            create_widget('heading', array('title' => 'Digital Course', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('text-editor', array('editor' => '<p style="text-align: center;">Study Reiki Level I at your own pace through a comprehensive online course, with Reiki initiation provided upon completion.</p>')),
                            create_widget('button', array('text' => 'Join the Digital Reiki I Waitlist', 'link' => array('url' => '/contact'), 'align' => 'center', '_css_classes' => 'btn btn-secondary'))
                        ), array('_css_classes' => 'service-card'))
                    ),
                    true
                )
            ))
        )
    ),
    // Section 3.6: What Students Say
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Testimonials',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'What Students Say',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_section(
                    array(),
                    array(
                        create_column(50, array(
                            create_widget('text-editor', array('editor' => '<p style="font-style: italic;">"The Reiki training has been beautiful. I am now using Reiki along with acupuncture, pranic healing and Western medicine. Overall I have had tremendous success with Reiki, the simplest and purest of these modalities. I will always be grateful for experiencing Reiki with Alexandra."</p><p style="text-align: right; font-weight: 500;">— S. Aviles, M.D., O.M.D.</p>'))
                        )),
                        create_column(50, array(
                            create_widget('text-editor', array('editor' => '<p style="font-style: italic;">"The Reiki classes have been a life-altering experience. They have put me on a more spiritual path and brought greater meaning to my life. My intuition has expanded, and through doing healings, I have become more compassionate, with a greater sense of wellbeing and peacefulness in my life."</p><p style="text-align: right; font-weight: 500;">— M. Brooks, Producer</p>'))
                        ))
                    ),
                    true
                ),
                create_section(
                    array(),
                    array(
                        create_column(50, array(
                            create_widget('text-editor', array('editor' => '<p style="font-style: italic;">"I wish to thank the American Reiki Academy and Reiki Master Alexandra for the excellent training I received. I will be so happy to combine my Reiki healing with my work as a yoga teacher."</p><p style="text-align: right; font-weight: 500;">— S. Jansen, Yoga Teacher</p>'))
                        )),
                        create_column(50, array(
                            create_widget('text-editor', array('editor' => '<p style="font-style: italic;">"Your Reiki class was the most transformational experience I have had on my spiritual path... Thank you so much, Alexandra, for the gentleness, patience and pure love you convey so well through your teaching."</p><p style="text-align: right; font-weight: 500;">— A. Martin, Massage Therapist</p>'))
                        ))
                    ),
                    true
                ),
                create_widget('button', array(
                    'text' => 'Read More Reviews on Google',
                    'link' => array('url' => 'https://www.google.com/search?q=American+Reiki+Academy+Los+Angeles+reviews'),
                    'align' => 'center',
                    '_css_classes' => 'btn-secondary'
                ))
            ))
        )
    )
);


// 4. PRIVATE SESSIONS
$pages_data[$healing_sessions_id] = array(
    // Section 4.1: Page Header
    create_section(
        array('_css_classes' => 'page-header'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Individual Paths to Alignment',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Private Sessions',
                    'header_size' => 'h1',
                    'align' => 'center'
                ))
            ))
        )
    ),
    // Section 4.2: Intro
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(100, array(
                create_widget('text-editor', array(
                    'editor' => '<div style="text-align: center; max-width: 800px; margin: 0 auto; font-size: 1.2rem; line-height: 1.8; font-weight: 300;">
                        <p>Every person comes with a unique story, intention, and set of circumstances. For this reason, private sessions are offered in three distinct ways, depending on your needs and the nature of the work we will be doing together.</p>
                    </div>'
                ))
            ))
        )
    ),
    // Section 4.3: Offerings Details
    create_section(
        array('_css_classes' => 'section section-cream'),
        array(
            create_column(33.33, array(
                create_widget('heading', array('title' => '✦', 'header_size' => 'h2', 'align' => 'center')),
                create_widget('heading', array('title' => 'In-Person Healing Sessions', 'header_size' => 'h3', 'align' => 'center')),
                create_widget('text-editor', array('editor' => '<p>These sessions offer a peaceful, restorative experience, weaving together Reiki, Vedic Healing techniques, mantra, meditation, intuitive guidance, and other healing methods cultivated through more than three decades of study and practice.</p>
                    <p style="margin-top: 1rem;">Hands-on healing is offered while you rest comfortably on a massage table, having removed your shoes only. Clairaudient guidance may also arise naturally during the session and is shared when appropriate.</p>
                    <p style="margin-top: 1rem; font-weight: 400; color: var(--color-maroon);">Sessions are approximately one hour.</p>')),
                create_widget('button', array('text' => 'Request an In-Person Healing Session', 'link' => array('url' => '/contact'), 'align' => 'center', '_css_classes' => 'btn-primary'))
            ), array('_css_classes' => 'service-card')),
            create_column(33.33, array(
                create_widget('heading', array('title' => 'ॐ', 'header_size' => 'h2', 'align' => 'center')),
                create_widget('heading', array('title' => 'Soul Pattern Clearing (Zoom)', 'header_size' => 'h3', 'align' => 'center')),
                create_widget('text-editor', array('editor' => '<p>Soul Pattern Clearing is a guided process for identifying and releasing unconscious patterns that may be influencing relationships, health, finances, purpose, or other areas of life.</p>
                    <p style="margin-top: 1rem;">Working together by Zoom, we begin with a specific challenge or recurring problem in your life. Through a structured process of guided inquiry, we trace the pattern back to its point of origin, bringing the underlying beliefs, memories, and emotional energy into conscious awareness.</p>
                    <p style="margin-top: 1rem;">As the root pattern is recognized and released, new possibilities begin to emerge. Freed from old patterns, people often find themselves attracting healthier relationships, greater abundance, renewed purpose, and opportunities that once seemed beyond reach.</p>')),
                create_widget('button', array('text' => 'Inquire About Soul Pattern Clearing', 'link' => array('url' => '/contact'), 'align' => 'center', '_css_classes' => 'btn-primary'))
            ), array('_css_classes' => 'service-card')),
            create_column(33.33, array(
                create_widget('heading', array('title' => '✦', 'header_size' => 'h2', 'align' => 'center')),
                create_widget('heading', array('title' => 'Clairaudient / Angelic Guidance', 'header_size' => 'h3', 'align' => 'center')),
                create_widget('text-editor', array('editor' => '<p>Throughout her years of spiritual practice, Alexandra has received guidance through clairaudience—the inner hearing of spiritual guidance. During these sessions, she shares the impressions, messages, and insights that arise to help illuminate life\'s challenges, relationships, important decisions, and the deeper purpose unfolding within your life.</p>
                    <p style="margin-top: 1rem;">Sessions are offered by telephone or Zoom.</p>')),
                create_widget('button', array('text' => 'Request a Clairaudient Guidance Session', 'link' => array('url' => '/contact'), 'align' => 'center', '_css_classes' => 'btn-secondary'))
            ), array('_css_classes' => 'service-card'))
        )
    ),
    // Section 4.4: Quote
    create_section(
        array('_css_classes' => 'section section-beige'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => '“My role is not to heal anyone, but to support each person\'s own capacity for healing, growth, and inner understanding with experience, compassion, and deep respect.”',
                    'header_size' => 'h3',
                    'align' => 'center',
                    '_css_classes' => 'quote-text'
                ))
            ))
        )
    )
);


// 5. LEARN VEDIC HEALING
$pages_data[$learn_vedic_healing_id] = array(
    // Section 5.1: Page Header
    create_section(
        array('_css_classes' => 'page-header'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Ancient Wisdom & Tradition',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Vedic Healing',
                    'header_size' => 'h1',
                    'align' => 'center'
                ))
            ))
        )
    ),
    // Section 5.2: Overview & Lineage
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(50, array(
                create_widget('heading', array(
                    'title' => 'Vedic Healing teachings',
                    'header_size' => 'h2'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p>Vedic Healing is a personalized path of sadhana (spiritual practice), healing, and inner development based on the teachings I received through nineteen years of direct study with Guruji Sri Amritapadananda (Professor P. A. Seshan) in South India.</p>
                        <p style="margin-top: 1rem;">Rooted in the traditional gurukul system of learning (a highly personal teacher-student method), these teachings are shared through individual instruction, small group study, and Vedic Healing initiation. Instruction unfolds according to each student\'s needs, interests, life circumstances, and readiness.</p>
                        <p style="margin-top: 1rem;">Whether your interest is personal healing, spiritual practice, or learning methods to support the healing of others, instruction is tailored to your individual path and goals.</p>'
                ))
            )),
            create_column(50, array(
                create_widget('image', array(
                    'image' => array(
                        'url' => get_template_directory_uri() . '/images/pilgrimage_himalayas.png'
                    )
                ))
            ))
        )
    ),
    // Section 5.3: Teachings & Practices
    create_section(
        array('_css_classes' => 'section section-cream'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Traditional Sadhana',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Teachings may include meditation, mantra, pranayama, healing methods, yantra, Sri Chakra, sacred ritual, and other traditional practices that support greater health, abundance, prosperity, meaningful relationships, clarity, purpose, spiritual growth, and a greater flow of positive energy.</p>
                        <p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">These teachings are not intended to withdraw us from the world, but to help us live within it more skillfully, wisely, and harmoniously. Through daily sadhana, these ancient Vedic practices become practical tools for navigating life while cultivating inner peace, resilience, greater health, prosperity, meaningful relationships, clarity, purpose, and a deeper relationship with the Divine.</p>
                        <p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Vedic Healing is taught in stages. Over time, understanding deepens, practice becomes more integrated, and what is learned gradually becomes a lifelong spiritual practice.</p>
                        <p style="max-width: 800px; margin: 0 auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300; text-align: center; color: var(--color-maroon); font-style: italic; margin-top: 2rem;">“For me, sadhana is medicine, the voice is an instrument of healing, and devotion is a transformative force.” - Alexandra Savithri</p>'
                )),
                create_widget('button', array(
                    'text' => 'Learn About Vedic Healing',
                    'link' => array('url' => '/contact'),
                    'align' => 'center',
                    '_css_classes' => 'btn-primary'
                ))
            ))
        )
    )
);


// 6. MEDITATION & SACRED SOUND
$pages_data[$meditation_sacred_sound_id] = array(
    // Section 6.1: Page Header
    create_section(
        array('_css_classes' => 'page-header'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Guided Meditation • Sacred Sound • Mantra • Silence',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Meditation, Mantra & Sacred Sound Gatherings',
                    'header_size' => 'h1',
                    'align' => 'center'
                ))
            ))
        )
    ),
    // Section 6.2: Core Details
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(60, array(
                create_widget('heading', array(
                    'title' => 'Meditation, Mantra & Sacred Sound',
                    'header_size' => 'h2'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p>For many years, Alexandra has led regular Meditation, Mantra & Sacred Sound gatherings, drawing upon more than thirty-five years of teaching meditation, Reiki, Vedic Healing, mantra, and spiritual practice.</p>
                        <p style="margin-top: 1rem;">Many of these gatherings are offered in the spirit of satsang, a Sanskrit word meaning "to gather in the company of truth." Traditionally, satsang brings people together through meditation, mantra, sacred sound, reflection, and shared spiritual practice in an atmosphere of peace, sincerity, and community.</p>
                        <p style="margin-top: 1rem;">Each gathering weaves together guided meditation, live voice, Sanskrit mantra, the gentle resonance of the tambura, vintage Indian temple bells, crystal singing bowls, and periods of contemplative silence. Some gatherings also include simple vocal practices that invite participants to experience the voice itself as an instrument of meditation, resonance, and inner awareness. Elements of Reiki or Vedic Healing may also be woven naturally into the experience when appropriate.</p>'
                ))
            )),
            create_column(40, array(
                create_widget('image', array(
                    'image' => array(
                        'url' => get_template_directory_uri() . '/images/group_reiki_live.jpg'
                    )
                ))
            ))
        )
    ),
    // Section 6.3: Experience
    create_section(
        array('_css_classes' => 'section section-cream'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Slow Down, Listen Deeply',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Rooted in the ancient traditions of India, these gatherings are not performances, but opportunities to slow down, listen deeply, and reconnect with a quieter place within. Whether through meditation, mantra, silence, breath, or sacred sound, each experience is designed to cultivate presence, clarity, and a greater sense of inner peace.</p>
                        <p style="max-width: 800px; margin: 0 auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Meditation, Mantra & Sacred Sound gatherings are available for retreats, conferences, yoga studios, wellness centers, healthcare organizations, corporations, private groups, community gatherings, and special events. Each experience is thoughtfully adapted to the audience, setting, and intention of the gathering.</p>
                        <p style="max-width: 800px; margin: 0 auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Whether offered as a public gathering or a private event, the intention remains the same: to create a peaceful and welcoming environment where people can pause, reflect, reconnect, and experience the restorative power of meditation, mantra, and sacred sound.</p>'
                )),
                create_section(
                    array(),
                    array(
                        create_column(50, array(
                            create_widget('heading', array('title' => 'Interested in attending a gathering?', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('button', array('text' => 'Be Notified of Upcoming Gatherings', 'link' => array('url' => '/contact'), 'align' => 'center', '_css_classes' => 'btn btn-primary'))
                        )),
                        create_column(50, array(
                            create_widget('heading', array('title' => 'Interested in bringing a gathering?', 'header_size' => 'h3', 'align' => 'center')),
                            create_widget('button', array('text' => 'Request Booking Information', 'link' => array('url' => '/contact'), 'align' => 'center', '_css_classes' => 'btn btn-secondary'))
                        ))
                    ),
                    true
                )
            ))
        )
    )
);


// 7. PILGRIMAGES
$pages_data[$pilgrimages_id] = array(
    // Section 7.1: Page Header
    create_section(
        array('_css_classes' => 'page-header'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Discover India. Discover Yourself.',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Spiritual Pilgrimages to India',
                    'header_size' => 'h1',
                    'align' => 'center'
                ))
            ))
        )
    ),
    // Section 7.2: Intro & Quote
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(50, array(
                create_widget('heading', array(
                    'title' => 'A Journey Inward',
                    'header_size' => 'h2'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p>For more than two decades, I have led spiritual pilgrimages to India, sharing places of profound spiritual significance that have deeply influenced my own life and practice.</p>
                        <p style="margin-top: 1rem;">Many people tell me they have felt called to India for years before finally making the journey. If India has been quietly calling to you, perhaps this is the time to answer.</p>
                        <p style="margin-top: 1rem;">These pilgrimages are cultural, spiritual, and wellness immersions that invite participants to experience India\'s sacred temples, ashrams, meditation, chanting, puja, Ayurveda, beautiful natural settings, exceptional cuisine, and the warmth and richness of Indian culture.</p>'
                ))
            )),
            create_column(50, array(
                create_widget('heading', array(
                    'title' => '"For centuries, India has been the symbol of the inner journey."',
                    'header_size' => 'h3',
                    'align' => 'center',
                    '_css_classes' => 'quote-text'
                )),
                create_widget('heading', array(
                    'title' => '— Osho',
                    'header_size' => 'span',
                    'align' => 'center',
                    '_css_classes' => 'quote-author'
                ))
            ))
        )
    ),
    // Section 7.3: Details
    create_section(
        array('_css_classes' => 'section section-cream'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Immersive Experiential Travel',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p style="max-width: 800px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Along the way, we enjoy carefully selected accommodations, eco-friendly destinations, Ayurvedic spa experiences, and opportunities for rest, reflection, and renewal.</p>
                        <p style="max-width: 800px; margin: 0 auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Pilgrimages are intentionally small, allowing time for learning, meaningful conversation, personal guidance, and shared experiences throughout our travels.</p>
                        <p style="max-width: 800px; margin: 0 auto; font-size: 1.15rem; line-height: 1.8; font-weight: 300;">Future pilgrimages will be announced through my email community.</p>'
                )),
                create_widget('button', array(
                    'text' => 'Learn About Future Pilgrimages',
                    'link' => array('url' => '/contact'),
                    'align' => 'center',
                    '_css_classes' => 'btn-primary'
                ))
            ))
        )
    ),
    // Section 7.4: Quotes
    create_section(
        array('_css_classes' => 'section section-beige'),
        array(
            create_column(50, array(
                create_widget('text-editor', array(
                    'editor' => '<p style="font-style: italic;">"India is not just geography or history. It is not only a nation, a country, a mere piece of land. It is something more: a metaphor, poetry, something invisible but very tangible. It is vibrating with certain energy fields which no other country can claim... You can find truth in this poor country in a way that you cannot find anywhere else... The country is poor, but to those who are sensitive it is the richest place on earth."</p><p style="text-align: right; font-weight: 500;">— Osho</p>'
                ))
            )),
            create_column(50, array(
                create_widget('text-editor', array(
                    'editor' => '<p style="font-style: italic;">"In religion, India is the only millionaire. The One Land that all men desire to see, and having seen once, by even a glimpse, would not give that glimpse for all the shows of all the rest of the globe combined."</p><p style="text-align: right; font-weight: 500;">— Mark Twain</p>'
                ))
            ))
        )
    )
);


// 8. PODCAST PAGE
$pages_data[$podcast_id] = array(
    create_section(
        array('_css_classes' => 'page-header'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Sacred Resonance',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle'
                )),
                create_widget('heading', array(
                    'title' => 'The Podcast & Media',
                    'header_size' => 'h1'
                ))
            ))
        )
    ),
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(60, array(
                create_widget('heading', array(
                    'title' => 'Latest Episodes',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle'
                )),
                create_widget('heading', array(
                    'title' => 'Listen & Learn',
                    'header_size' => 'h2'
                )),
                create_widget('icon-box', array(
                    'title_text' => 'Episode 1: Demystifying Prana & Reiki Life-Force',
                    'description_text' => 'Duration: 45 min | Released: June 2026. Join Alexandra as she discusses the energetic bridges between traditional Usui Reiki and Vedic Prana.',
                    'selected_icon' => array(
                        'value' => 'fas fa-microphone',
                        'library' => 'fa-solid'
                    ),
                    'icon_position' => 'left'
                )),
                create_widget('button', array(
                    'text' => 'Play Episode 1',
                    'link' => array('url' => get_template_directory_uri() . '/audio/episode1.mp3'),
                    'align' => 'left'
                )),
                create_widget('icon-box', array(
                    'title_text' => 'Episode 2: The Advaita Vedanta Perspective on Healing',
                    'description_text' => 'Duration: 52 min | Released: June 2026. Exploring the truth that the healer and the healed are manifestations of the one Life Force.',
                    'selected_icon' => array(
                        'value' => 'fas fa-microphone',
                        'library' => 'fa-solid'
                    ),
                    'icon_position' => 'left'
                )),
                create_widget('button', array(
                    'text' => 'Play Episode 2',
                    'link' => array('url' => get_template_directory_uri() . '/audio/episode2.mp3'),
                    'align' => 'left'
                )),
                create_widget('icon-box', array(
                    'title_text' => 'Episode 3: Living as an Angelic Channel in the Modern World',
                    'description_text' => 'Duration: 38 min | Released: June 2026. Practical wisdom for maintaining clarity, energetic boundaries, and connection to the angelic realm.',
                    'selected_icon' => array(
                        'value' => 'fas fa-microphone',
                        'library' => 'fa-solid'
                    ),
                    'icon_position' => 'left'
                )),
                create_widget('button', array(
                    'text' => 'Play Episode 3',
                    'link' => array('url' => get_template_directory_uri() . '/audio/episode3.mp3'),
                    'align' => 'left'
                ))
            )),
            create_column(40, array(
                create_widget('heading', array(
                    'title' => 'Subscribe to Our Stream',
                    'header_size' => 'h3'
                )),
                create_widget('text-editor', array(
                    'editor' => '<p>Listen on your favorite directories and streaming networks. We publish new episodes bi-weekly.</p>'
                )),
                create_widget('button', array(
                    'text' => 'Apple Podcasts',
                    'link' => array('url' => '#'),
                    'align' => 'center',
                    '_css_classes' => 'platform-btn'
                )),
                create_widget('button', array(
                    'text' => 'Spotify',
                    'link' => array('url' => '#'),
                    'align' => 'center',
                    '_css_classes' => 'platform-btn'
                )),
                create_widget('button', array(
                    'text' => 'YouTube Channel',
                    'link' => array('url' => '#'),
                    'align' => 'center',
                    '_css_classes' => 'platform-btn'
                ))
            ))
        )
    )
);


// 9. CONTACT PAGE
$pages_data[$contact_id] = array(
    create_section(
        array('_css_classes' => 'page-header'),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Connect with Us',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle'
                )),
                create_widget('heading', array(
                    'title' => 'Contact & Booking',
                    'header_size' => 'h1'
                ))
            ))
        )
    ),
    create_section(
        array('_css_classes' => 'section'),
        array(
            create_column(100, array(
                create_widget('text-editor', array(
                    'editor' => '<div style="text-align: center; max-width: 700px; margin: 0 auto 3rem auto; font-size: 1.1rem; line-height: 1.8; font-weight: 300;">
                        <p>Greetings, friend. Thank you for your inquiry.</p>
                        <p style="margin-top: 1rem;">Whether you\'re interested in a healing session, Reiki training, Vedic Healing, Meditation, Mantra & Sacred Sound Gatherings, or an upcoming pilgrimage, please complete the form below.</p>
                        <p style="margin-top: 1rem;">I personally respond to all inquiries and will be in touch within 1–2 business days.</p>
                        <p style="margin-top: 1.5rem; font-weight: 400; font-family: var(--font-headings); font-size: 1.3rem; color: var(--color-maroon);">With light, Alexandra</p>
                    </div>'
                )),
                create_widget('form', array(
                    'form_name' => 'Contact Form',
                    'form_fields' => array(
                        array('type' => 'text', 'field_label' => 'Name', 'placeholder' => 'Name', 'required' => 'yes', 'id' => 'con-name', '_id' => 'con-name'),
                        array('type' => 'email', 'field_label' => 'Email', 'placeholder' => 'Email', 'required' => 'yes', 'id' => 'con-email', '_id' => 'con-email'),
                        array('type' => 'tel', 'field_label' => 'Phone (optional)', 'placeholder' => 'Phone (optional)', 'required' => 'no', 'id' => 'con-phone', '_id' => 'con-phone'),
                        array('type' => 'select', 'field_label' => 'I\'m interested in:', 'field_options' => "Healing Session\nSoul Pattern Clearing\nSpiritual Mentoring\nClairaudient / Angelic Guidance\nReiki Level I\nReiki Level II\nReiki Master\nVedic Healing\nMeditation, Mantra & Sacred Sound\nIndia Pilgrimages\nOther", 'id' => 'con-interest', '_id' => 'con-interest'),
                        array('type' => 'textarea', 'field_label' => 'Message', 'placeholder' => 'Message', 'required' => 'yes', 'id' => 'con-message', '_id' => 'con-message')
                    ),
                    'submit_button_text' => 'Send Message'
                ))
            ))
        )
    ),
    create_section(
        array(),
        array(
            create_column(100, array(
                create_widget('heading', array(
                    'title' => 'Location Map',
                    'header_size' => 'span',
                    '_css_classes' => 'section-subtitle',
                    'align' => 'center'
                )),
                create_widget('heading', array(
                    'title' => 'Our Sacred Location',
                    'header_size' => 'h2',
                    'align' => 'center'
                )),
                create_widget('google_maps', array(
                    'address' => 'Tapovan, Rishikesh, Uttarakhand 249192, India',
                    'zoom' => array(
                        'size' => 15
                    )
                ))
            ))
        )
    )
);


// ----------------------------------------------------
// DATABASE UPDATE
// ----------------------------------------------------

foreach ($pages_data as $post_id => $content_structure) {
    // Convert layout to JSON
    $json_data = json_encode($content_structure, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    
    if ($json_data === false) {
        echo "✗ Failed to encode JSON for post ID $post_id\n";
        continue;
    }

    // WordPress metadata slashing requirement
    $slashed_json = wp_slash($json_data);

    // Update post meta fields
    update_post_meta($post_id, '_elementor_data', $slashed_json);
    update_post_meta($post_id, '_elementor_edit_mode', 'builder');
    update_post_meta($post_id, '_elementor_template_type', 'wp-page');
    update_post_meta($post_id, '_elementor_version', '4.1.3');

    // Remove CSS or other metadata that could conflict
    delete_post_meta($post_id, '_elementor_css');

    // Update the main post_content to an empty string so Elementor takes full control
    $post_arr = array(
        'ID'           => $post_id,
        'post_content' => '', // Clean post_content so Elementor takes full control
    );
    wp_update_post($post_arr);

    echo "✓ Successfully imported fully native Elementor structure for post ID $post_id\n";
}

// ----------------------------------------------------
// PAGE RENAMING & NAVIGATION MENU BUILDER
// ----------------------------------------------------

echo "\n✦ Rebuilding primary navigation menu...\n";
$menu_name = 'Primary Navigation Menu';
$menu_exists = wp_get_nav_menu_object($menu_name);

if (!$menu_exists) {
    $menu_id = wp_create_nav_menu($menu_name);
} else {
    $menu_id = $menu_exists->term_id;
    // Clear existing menu items
    $menu_items = wp_get_nav_menu_items($menu_id);
    if ($menu_items) {
        foreach ($menu_items as $item) {
            wp_delete_post($item->ID, true);
        }
    }
}

$menu_structure = array(
    array('title' => 'Home', 'object_id' => $home_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'About', 'object_id' => $about_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'Private Sessions', 'object_id' => $healing_sessions_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'Learn Reiki', 'object_id' => $learn_reiki_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'Learn Vedic Healing', 'object_id' => $learn_vedic_healing_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'Meditation & Sacred Sound', 'object_id' => $meditation_sacred_sound_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'Pilgrimages', 'object_id' => $pilgrimages_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'Podcast', 'object_id' => $podcast_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'Articles', 'object_id' => $articles_id, 'object' => 'page', 'type' => 'post_type'),
    array('title' => 'Contact', 'object_id' => $contact_id, 'object' => 'page', 'type' => 'post_type')
);

foreach ($menu_structure as $menu_item) {
    if ($menu_item['type'] === 'post_type') {
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'     => $menu_item['title'],
            'menu-item-object-id' => $menu_item['object_id'],
            'menu-item-object'    => $menu_item['object'],
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ));
    } else {
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'  => $menu_item['title'],
            'menu-item-url'    => $menu_item['url'],
            'menu-item-type'   => 'custom',
            'menu-item-status' => 'publish',
        ));
    }
}

// Assign to primary-menu location
$locations = get_theme_mod('nav_menu_locations');
if (!is_array($locations)) {
    $locations = array();
}
$locations['primary-menu'] = $menu_id;
set_theme_mod('nav_menu_locations', $locations);

echo "✓ Successfully rebuilt and assigned navigation menu!\n";
