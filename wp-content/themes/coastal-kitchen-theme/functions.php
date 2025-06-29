<?php
/**
 * Coastal Kitchen Bistro Theme functions and definitions
 *
 * @package Coastal_Kitchen_Bistro
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Define theme constants
 */
define( 'COASTAL_THEME_VERSION', '1.0.0' );
define( 'COASTAL_THEME_DIR', trailingslashit( get_stylesheet_directory() ) );
define( 'COASTAL_THEME_URI', trailingslashit( get_stylesheet_directory_uri() ) );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function coastal_kitchen_theme_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Add image sizes for menu items, staff, and general use
    add_image_size( 'menu-item-thumbnail', 500, 375, true );
    add_image_size( 'staff-thumbnail', 400, 400, true );
    add_image_size( 'hero-banner', 1920, 800, true );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'coastal-kitchen' ),
        'footer'  => esc_html__( 'Footer Menu', 'coastal-kitchen' ),
        'social'  => esc_html__( 'Social Links Menu', 'coastal-kitchen' ),
    ) );

    // Switch default core markup to output valid HTML5.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Set up the WordPress core custom background feature.
    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );

    // Add theme support for selective refresh for widgets.
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 250,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Add support for full and wide align images.
    add_theme_support( 'align-wide' );

    // Add support for responsive embeds.
    add_theme_support( 'responsive-embeds' );

    // Add support for block styles.
    add_theme_support( 'wp-block-styles' );
}
add_action( 'after_setup_theme', 'coastal_kitchen_theme_setup' );

/**
 * Enqueue scripts and styles.
 */
function coastal_kitchen_enqueue_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style(
        'coastal-kitchen-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap',
        array(),
        COASTAL_THEME_VERSION
    );

    // Enqueue Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css',
        array(),
        '6.0.0'
    );

    // Enqueue parent theme style
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        COASTAL_THEME_VERSION
    );

    // Enqueue child theme style
    wp_enqueue_style(
        'coastal-kitchen-style',
        get_stylesheet_uri(),
        array( 'parent-style' ),
        COASTAL_THEME_VERSION
    );

    // Enqueue custom JavaScript
    wp_enqueue_script(
        'coastal-kitchen-scripts',
        COASTAL_THEME_URI . 'js/main.js',
        array( 'jquery' ),
        COASTAL_THEME_VERSION,
        true
    );

    // Localize script for Ajax requests
    wp_localize_script(
        'coastal-kitchen-scripts',
        'coastalKitchenData',
        array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'coastal-kitchen-nonce' ),
        )
    );

    // Conditionally load script for reservation page
    if ( is_page_template( 'templates/template-reservation.php' ) ) {
        wp_enqueue_script(
            'coastal-kitchen-reservations',
            COASTAL_THEME_URI . 'js/reservations.js',
            array( 'jquery' ),
            COASTAL_THEME_VERSION,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'coastal_kitchen_enqueue_scripts' );

/**
 * Register widget areas.
 */
function coastal_kitchen_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'coastal-kitchen' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'coastal-kitchen' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget Area 1', 'coastal-kitchen' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Add widgets here to appear in footer column 1.', 'coastal-kitchen' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget Area 2', 'coastal-kitchen' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Add widgets here to appear in footer column 2.', 'coastal-kitchen' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget Area 3', 'coastal-kitchen' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Add widgets here to appear in footer column 3.', 'coastal-kitchen' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'coastal_kitchen_widgets_init' );

/**
 * Register Custom Post Types
 */
function coastal_kitchen_register_post_types() {
    // Menu Items Custom Post Type
    $menu_labels = array(
        'name'               => _x( 'Menu Items', 'post type general name', 'coastal-kitchen' ),
        'singular_name'      => _x( 'Menu Item', 'post type singular name', 'coastal-kitchen' ),
        'menu_name'          => _x( 'Menu Items', 'admin menu', 'coastal-kitchen' ),
        'name_admin_bar'     => _x( 'Menu Item', 'add new on admin bar', 'coastal-kitchen' ),
        'add_new'            => _x( 'Add New', 'menu item', 'coastal-kitchen' ),
        'add_new_item'       => __( 'Add New Menu Item', 'coastal-kitchen' ),
        'new_item'           => __( 'New Menu Item', 'coastal-kitchen' ),
        'edit_item'          => __( 'Edit Menu Item', 'coastal-kitchen' ),
        'view_item'          => __( 'View Menu Item', 'coastal-kitchen' ),
        'all_items'          => __( 'All Menu Items', 'coastal-kitchen' ),
        'search_items'       => __( 'Search Menu Items', 'coastal-kitchen' ),
        'parent_item_colon'  => __( 'Parent Menu Items:', 'coastal-kitchen' ),
        'not_found'          => __( 'No menu items found.', 'coastal-kitchen' ),
        'not_found_in_trash' => __( 'No menu items found in Trash.', 'coastal-kitchen' ),
    );

    $menu_args = array(
        'labels'             => $menu_labels,
        'description'        => __( 'Restaurant menu items', 'coastal-kitchen' ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'menu-item' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-food',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'menu_item', $menu_args );

    // Staff Profiles Custom Post Type
    $staff_labels = array(
        'name'               => _x( 'Staff', 'post type general name', 'coastal-kitchen' ),
        'singular_name'      => _x( 'Staff Member', 'post type singular name', 'coastal-kitchen' ),
        'menu_name'          => _x( 'Staff', 'admin menu', 'coastal-kitchen' ),
        'name_admin_bar'     => _x( 'Staff Member', 'add new on admin bar', 'coastal-kitchen' ),
        'add_new'            => _x( 'Add New', 'staff member', 'coastal-kitchen' ),
        'add_new_item'       => __( 'Add New Staff Member', 'coastal-kitchen' ),
        'new_item'           => __( 'New Staff Member', 'coastal-kitchen' ),
        'edit_item'          => __( 'Edit Staff Member', 'coastal-kitchen' ),
        'view_item'          => __( 'View Staff Member', 'coastal-kitchen' ),
        'all_items'          => __( 'All Staff', 'coastal-kitchen' ),
        'search_items'       => __( 'Search Staff', 'coastal-kitchen' ),
        'parent_item_colon'  => __( 'Parent Staff:', 'coastal-kitchen' ),
        'not_found'          => __( 'No staff members found.', 'coastal-kitchen' ),
        'not_found_in_trash' => __( 'No staff members found in Trash.', 'coastal-kitchen' ),
    );

    $staff_args = array(
        'labels'             => $staff_labels,
        'description'        => __( 'Restaurant staff members', 'coastal-kitchen' ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'staff' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 6,
        'menu_icon'          => 'dashicons-groups',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'staff', $staff_args );

    // Events Custom Post Type
    $event_labels = array(
        'name'               => _x( 'Events', 'post type general name', 'coastal-kitchen' ),
        'singular_name'      => _x( 'Event', 'post type singular name', 'coastal-kitchen' ),
        'menu_name'          => _x( 'Events', 'admin menu', 'coastal-kitchen' ),
        'name_admin_bar'     => _x( 'Event', 'add new on admin bar', 'coastal-kitchen' ),
        'add_new'            => _x( 'Add New', 'event', 'coastal-kitchen' ),
        'add_new_item'       => __( 'Add New Event', 'coastal-kitchen' ),
        'new_item'           => __( 'New Event', 'coastal-kitchen' ),
        'edit_item'          => __( 'Edit Event', 'coastal-kitchen' ),
        'view_item'          => __( 'View Event', 'coastal-kitchen' ),
        'all_items'          => __( 'All Events', 'coastal-kitchen' ),
        'search_items'       => __( 'Search Events', 'coastal-kitchen' ),
        'parent_item_colon'  => __( 'Parent Events:', 'coastal-kitchen' ),
        'not_found'          => __( 'No events found.', 'coastal-kitchen' ),
        'not_found_in_trash' => __( 'No events found in Trash.', 'coastal-kitchen' ),
    );

    $event_args = array(
        'labels'             => $event_labels,
        'description'        => __( 'Restaurant events and special occasions', 'coastal-kitchen' ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'event' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 7,
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'event', $event_args );

    // Testimonials Custom Post Type
    $testimonial_labels = array(
        'name'               => _x( 'Testimonials', 'post type general name', 'coastal-kitchen' ),
        'singular_name'      => _x( 'Testimonial', 'post type singular name', 'coastal-kitchen' ),
        'menu_name'          => _x( 'Testimonials', 'admin menu', 'coastal-kitchen' ),
        'name_admin_bar'     => _x( 'Testimonial', 'add new on admin bar', 'coastal-kitchen' ),
        'add_new'            => _x( 'Add New', 'testimonial', 'coastal-kitchen' ),
        'add_new_item'       => __( 'Add New Testimonial', 'coastal-kitchen' ),
        'new_item'           => __( 'New Testimonial', 'coastal-kitchen' ),
        'edit_item'          => __( 'Edit Testimonial', 'coastal-kitchen' ),
        'view_item'          => __( 'View Testimonial', 'coastal-kitchen' ),
        'all_items'          => __( 'All Testimonials', 'coastal-kitchen' ),
        'search_items'       => __( 'Search Testimonials', 'coastal-kitchen' ),
        'parent_item_colon'  => __( 'Parent Testimonials:', 'coastal-kitchen' ),
        'not_found'          => __( 'No testimonials found.', 'coastal-kitchen' ),
        'not_found_in_trash' => __( 'No testimonials found in Trash.', 'coastal-kitchen' ),
    );

    $testimonial_args = array(
        'labels'             => $testimonial_labels,
        'description'        => __( 'Customer testimonials and reviews', 'coastal-kitchen' ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'testimonial' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 8,
        'menu_icon'          => 'dashicons-format-quote',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'testimonial', $testimonial_args );
}
add_action( 'init', 'coastal_kitchen_register_post_types' );

/**
 * Register Custom Taxonomies
 */
function coastal_kitchen_register_taxonomies() {
    // Menu Category Taxonomy
    $menu_cat_labels = array(
        'name'              => _x( 'Menu Categories', 'taxonomy general name', 'coastal-kitchen' ),
        'singular_name'     => _x( 'Menu Category', 'taxonomy singular name', 'coastal-kitchen' ),
        'search_items'      => __( 'Search Menu Categories', 'coastal-kitchen' ),
        'all_items'         => __( 'All Menu Categories', 'coastal-kitchen' ),
        'parent_item'       => __( 'Parent Menu Category', 'coastal-kitchen' ),
        'parent_item_colon' => __( 'Parent Menu Category:', 'coastal-kitchen' ),
        'edit_item'         => __( 'Edit Menu Category', 'coastal-kitchen' ),
        'update_item'       => __( 'Update Menu Category', 'coastal-kitchen' ),
        'add_new_item'      => __( 'Add New Menu Category', 'coastal-kitchen' ),
        'new_item_name'     => __( 'New Menu Category Name', 'coastal-kitchen' ),
        'menu_name'         => __( 'Menu Categories', 'coastal-kitchen' ),
    );

    $menu_cat_args = array(
        'hierarchical'      => true,
        'labels'            => $menu_cat_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'menu-category' ),
        'show_in_rest'      => true,
    );

    register_taxonomy( 'menu_category', array( 'menu_item' ), $menu_cat_args );

    // Dietary Restrictions Taxonomy
    $dietary_labels = array(
        'name'              => _x( 'Dietary Restrictions', 'taxonomy general name', 'coastal-kitchen' ),
        'singular_name'     => _x( 'Dietary Restriction', 'taxonomy singular name', 'coastal-kitchen' ),
        'search_items'      => __( 'Search Dietary Restrictions', 'coastal-kitchen' ),
        'all_items'         => __( 'All Dietary Restrictions', 'coastal-kitchen' ),
        'parent_item'       => __( 'Parent Dietary Restriction', 'coastal-kitchen' ),
        'parent_item_colon' => __( 'Parent Dietary Restriction:', 'coastal-kitchen' ),
        'edit_item'         => __( 'Edit Dietary Restriction', 'coastal-kitchen' ),
        'update_item'       => __( 'Update Dietary Restriction', 'coastal-kitchen' ),
        'add_new_item'      => __( 'Add New Dietary Restriction', 'coastal-kitchen' ),
        'new_item_name'     => __( 'New Dietary Restriction Name', 'coastal-kitchen' ),
        'menu_name'         => __( 'Dietary Restrictions', 'coastal-kitchen' ),
    );

    $dietary_args = array(
        'hierarchical'      => false,
        'labels'            => $dietary_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'dietary-restriction' ),
        'show_in_rest'      => true,
    );

    register_taxonomy( 'dietary_restriction', array( 'menu_item' ), $dietary_args );

    // Staff Department Taxonomy
    $department_labels = array(
        'name'              => _x( 'Departments', 'taxonomy general name', 'coastal-kitchen' ),
        'singular_name'     => _x( 'Department', 'taxonomy singular name', 'coastal-kitchen' ),
        'search_items'      => __( 'Search Departments', 'coastal-kitchen' ),
        'all_items'         => __( 'All Departments', 'coastal-kitchen' ),
        'parent_item'       => __( 'Parent Department', 'coastal-kitchen' ),
        'parent_item_colon' => __( 'Parent Department:', 'coastal-kitchen' ),
        'edit_item'         => __( 'Edit Department', 'coastal-kitchen' ),
        'update_item'       => __( 'Update Department', 'coastal-kitchen' ),
        'add_new_item'      => __( 'Add New Department', 'coastal-kitchen' ),
        'new_item_name'     => __( 'New Department Name', 'coastal-kitchen' ),
        'menu_name'         => __( 'Departments', 'coastal-kitchen' ),
    );

    $department_args = array(
        'hierarchical'      => true,
        'labels'            => $department_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'department' ),
        'show_in_rest'      => true,
    );

    register_taxonomy( 'department', array( 'staff' ), $department_args );

    // Event Type Taxonomy
    $event_type_labels = array(
        'name'              => _x( 'Event Types', 'taxonomy general name', 'coastal-kitchen' ),
        'singular_name'     => _x( 'Event Type', 'taxonomy singular name', 'coastal-kitchen' ),
        'search_items'      => __( 'Search Event Types', 'coastal-kitchen' ),
        'all_items'         => __( 'All Event Types', 'coastal-kitchen' ),
        'parent_item'       => __( 'Parent Event Type', 'coastal-kitchen' ),
        'parent_item_colon' => __( 'Parent Event Type:', 'coastal-kitchen' ),
        'edit_item'         => __( 'Edit Event Type', 'coastal-kitchen' ),
        'update_item'       => __( 'Update Event Type', 'coastal-kitchen' ),
        'add_new_item'      => __( 'Add New Event Type', 'coastal-kitchen' ),
        'new_item_name'     => __( 'New Event Type Name', 'coastal-kitchen' ),
        'menu_name'         => __( 'Event Types', 'coastal-kitchen' ),
    );

    $event_type_args = array(
        'hierarchical'      => true,
        'labels'            => $event_type_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'event-type' ),
        'show_in_rest'      => true,
    );

    register_taxonomy( 'event_type', array( 'event' ), $event_type_args );
}
add_action( 'init', 'coastal_kitchen_register_taxonomies' );

/**
 * Add ACF Options Page
 */
if ( function_exists( 'acf_add_options_page' ) ) {
    acf_add_options_page( array(
        'page_title'    => 'Restaurant Settings',
        'menu_title'    => 'Restaurant Settings',
        'menu_slug'     => 'restaurant-settings',
        'capability'    => 'manage_options',
        'redirect'      => false,
        'icon_url'      => 'dashicons-store',
        'position'      => 59,
    ) );

    acf_add_options_sub_page( array(
        'page_title'    => 'Contact Information',
        'menu_title'    => 'Contact Info',
        'parent_slug'   => 'restaurant-settings',
    ) );

    acf_add_options_sub_page( array(
        'page_title'    => 'Social Media',
        'menu_title'    => 'Social Media',
        'parent_slug'   => 'restaurant-settings',
    ) );

    acf_add_options_sub_page( array(
        'page_title'    => 'Reservation Settings',
        'menu_title'    => 'Reservations',
        'parent_slug'   => 'restaurant-settings',
    ) );
}

/**
 * Add Schema.org markup for SEO
 */
function coastal_kitchen_schema_markup() {
    // Only run on the front page
    if ( is_front_page() ) {
        // Restaurant Schema
        $schema = array(
            '@context'  => 'http://schema.org',
            '@type'     => 'Restaurant',
            'name'      => 'Coastal Kitchen Bistro',
            'image'     => get_stylesheet_directory_uri() . '/images/coastal-kitchen-logo.png',
            'url'       => home_url(),
            'telephone' => '+1-555-123-4567',
            'address'   => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => '123 Oceanfront Ave',
                'addressLocality' => 'Seattle',
                'addressRegion'   => 'WA',
                'postalCode'      => '98101',
                'addressCountry'  => 'US',
            ),
            'geo' => array(
                '@type'     => 'GeoCoordinates',
                'latitude'  => '47.6062',
                'longitude' => '-122.3321',
            ),
            'priceRange'          => '$$',
            'servesCuisine'       => 'Modern American, Seafood',
            'acceptsReservations' => 'Yes',
            'openingHours'        => array(
                'Mo-Th 11:00-22:00',
                'Fr-Sa 11:00-23:00',
                'Su 10:00-21:00',
            ),
            'menu'                => home_url( '/menu/' ),
        );

        echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
    }

    // Menu Item Schema for menu item single pages
    if ( is_singular( 'menu_item' ) ) {
        global $post;

        // Get ACF fields if available
        $price = get_field( 'price', $post->ID ) ?: '$15.00';
        $description = get_the_excerpt() ?: get_the_title();

        $schema = array(
            '@context'     => 'http://schema.org',
            '@type'        => 'MenuItem',
            'name'         => get_the_title(),
            'description'  => $description,
            'offers'       => array(
                '@type'         => 'Offer',
                'price'         => preg_replace( '/[^0-9.]/', '', $price ),
                'priceCurrency' => 'USD',
            ),
            'menuAddOn'    => array(),
        );

        // Get dietary restrictions
        $dietary_terms = get_the_terms( $post->ID, 'dietary_restriction' );
        if ( $dietary_terms && ! is_wp_error( $dietary_terms ) ) {
            $schema['suitableForDiet'] = array();
            foreach ( $dietary_terms as $term ) {
                $diet_type = '';
                switch ( strtolower( $term->name ) ) {
                    case 'vegetarian':
                        $diet_type = 'VegetarianDiet';
                        break;
                    case 'vegan':
                        $diet_type = 'VeganDiet';
                        break;
                    case 'gluten free':
                        $diet_type = 'GlutenFreeDiet';
                        break;
                }
                if ( $diet_type ) {
                    $schema['suitableForDiet'][] = 'http://schema.org/' . $diet_type;
                }
            }
        }

        echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
    }
}
add_action( 'wp_head', 'coastal_kitchen_schema_markup' );

/**
 * Add custom meta tags for SEO
 */
function coastal_kitchen_meta_tags() {
    // Default values
    $description = get_bloginfo( 'description' );
    $keywords = 'restaurant, seafood, modern american, coastal cuisine, seattle';
    $og_image = get_stylesheet_directory_uri() . '/images/coastal-kitchen-social.jpg';

    // Customize based on page type
    if ( is_singular() ) {
        global $post;
        
        // Use excerpt as description if available
        if ( has_excerpt() ) {
            $description = wp_strip_all_tags( get_the_excerpt(), true );
        }
        
        // Get featured image for OG image
        if ( has_post_thumbnail() ) {
            $og_image = get_the_post_thumbnail_url( $post->ID, 'large' );
        }
        
        // Get keywords from tags or categories
        $tags = get_the_tags();
        if ( $tags ) {
            $tag_names = array();
            foreach ( $tags as $tag ) {
                $tag_names[] = $tag->name;
            }
            $keywords = implode( ', ', $tag_names );
        }
    }
    
    // Output meta tags
    echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
    echo '<meta name="keywords" content="' . esc_attr( $keywords ) . '" />' . "\n";
    
    // Open Graph tags
    echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '" />' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
    echo '<meta property="og:url" content="' . esc_url( get_current_url() ) . '" />' . "\n";
    echo '<meta property="og:image" content="' . esc_url( $og_image ) . '" />' . "\n";
    echo '<meta property="og:type" content="' . ( is_singular() ? 'article' : 'website' ) . '" />' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '" />' . "\n";
    
    // Twitter Card tags
    echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( wp_get_document_title() ) . '" />' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url( $og_image ) . '" />' . "\n";
}
add_action( 'wp_head', 'coastal_kitchen_meta_tags' );

/**
 * Helper function to get current URL
 */
function get_current_url() {
    global $wp;
    return home_url( add_query_arg( array(), $wp->request ) );
}

/**
 * Custom template tags
 */

/**
 * Display a custom logo or site name
 */
function coastal_kitchen_logo() {
    if ( has_custom_logo() ) {
        the_custom_logo();
    } else {
        echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="site-name">' . get_bloginfo( 'name' ) . '</a>';
    }
}

/**
 * Display a responsive image with srcset
 */
function coastal_kitchen_responsive_image( $image_id, $size = 'full', $class = '' ) {
    if ( ! $image_id ) {
        return;
    }

    $image_src = wp_get_attachment_image_src( $image_id, $size );
    $image_srcset = wp_get_attachment_image_srcset( $image_id, $size );
    $image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );

    echo '<img src="' . esc_url( $image_src[0] ) . '" 
              srcset="' . esc_attr( $image_srcset ) . '" 
              sizes="(max-width: 768px) 100vw, ' . esc_attr( $image_src[1] ) . 'px" 
              alt="' . esc_attr( $image_alt ) . '" 
              class="' . esc_attr( $class ) . '" 
              width="' . esc_attr( $image_src[1] ) . '" 
              height="' . esc_attr( $image_src[2] ) . '" 
              loading="lazy">';
}

/**
 * Format restaurant opening hours with schema.org format
 */
function coastal_kitchen_format_hours( $hours_array ) {
    if ( empty( $hours_array ) || ! is_array( $hours_array ) ) {
        return '';
    }

    $days_map = array(
        'monday'    => 'Mo',
        'tuesday'   => 'Tu',
        'wednesday' => 'We',
        'thursday'  => 'Th',
        'friday'    => 'Fr',
        'saturday'  => 'Sa',
        'sunday'    => 'Su',
    );

    $formatted_hours = array();
    
    foreach ( $hours_array as $day => $hours ) {
        if ( empty( $hours['open'] ) || empty( $hours['close'] ) ) {
            continue;
        }
        
        $day_code = isset( $days_map[ strtolower( $day ) ] ) ? $days_map[ strtolower( $day ) ] : '';
        if ( ! $day_code ) {
            continue;
        }
        
        $open_time = date( 'H:i', strtotime( $hours['open'] ) );
        $close_time = date( 'H:i', strtotime( $hours['close'] ) );
        
        $formatted_hours[] = $day_code . ' ' . $open_time . '-' . $close_time;
    }
    
    return $formatted_hours;
}

/**
 * Add custom body classes
 */
function coastal_kitchen_body_classes( $classes ) {
    // Add class for single menu items
    if ( is_singular( 'menu_item' ) ) {
        $classes[] = 'single-menu-item';
    }

    // Add class for events page
    if ( is_post_type_archive( 'event' ) || is_singular( 'event' ) ) {
        $classes[] = 'events-page';
    }

    // Add class for pages with sidebar
    if ( is_active_sidebar( 'sidebar-1' ) && ! is_front_page() ) {
        $classes[] = 'has-sidebar';
    }

    return $classes;
}
add_filter( 'body_class', 'coastal_kitchen_body_classes' );

/**
 * Customize login page
 */
function coastal_kitchen_login_logo() {
    ?>
    <style type="text/css">
        #login h1 a, .login h1 a {
            background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/images/coastal-kitchen-logo.png);
            background-size: 220px 80px;
            width: 220px;
            height: 80px;
            padding-bottom: 30px;
        }
    </style>
    <?php
}
add_action( 'login_enqueue_scripts', 'coastal_kitchen_login_logo' );

/**
 * Change login logo URL
 */
function coastal_kitchen_login_logo_url() {
    return home_url();
}
add_filter( 'login_headerurl', 'coastal_kitchen_login_logo_url' );

/**
 * Change login logo title
 */
function coastal_kitchen_login_logo_url_title() {
    return 'Coastal Kitchen Bistro';
}
add_filter( 'login_headertext', 'coastal_kitchen_login_logo_url_title' );

/**
 * Implement Setmore booking integration
 */
function coastal_kitchen_setmore_booking_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'id' => 'your-setmore-id', // Replace with actual Setmore ID
    ), $atts, 'setmore_booking' );

    ob_start();
    ?>
    <div class="setmore-booking-container">
        <div id="setmore-booking-widget" data-setmore-id="<?php echo esc_attr( $atts['id'] ); ?>"></div>
        <script id="setmore_script" type="text/javascript" src="https://my.setmore.com/webapp/js/src/others/setmore_iframe.js"></script>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'setmore_booking', 'coastal_kitchen_setmore_booking_shortcode' );

/**
 * Include custom template files
 */
require_once COASTAL_THEME_DIR . 'inc/template-functions.php';
require_once COASTAL_THEME_DIR . 'inc/customizer.php';
require_once COASTAL_THEME_DIR . 'inc/performance.php';
require_once COASTAL_THEME_DIR . 'inc/schema.php';