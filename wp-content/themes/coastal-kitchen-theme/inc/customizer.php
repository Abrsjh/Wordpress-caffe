<?php
/**
 * Coastal Kitchen Bistro Theme Customizer
 *
 * @package Coastal_Kitchen_Bistro
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register theme customizer settings
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function coastal_kitchen_customize_register( $wp_customize ) {
    // Add Theme Info Panel
    $wp_customize->add_panel( 'coastal_kitchen_theme_info', array(
        'title'       => __( 'Theme Information', 'coastal-kitchen' ),
        'description' => __( 'Information about Coastal Kitchen Bistro theme and its customization options.', 'coastal-kitchen' ),
        'priority'    => 0,
    ) );
    
    // Add Theme Documentation Section
    $wp_customize->add_section( 'coastal_kitchen_documentation', array(
        'title'       => __( 'Documentation', 'coastal-kitchen' ),
        'description' => __( 'Documentation and help resources for the Coastal Kitchen Bistro theme.', 'coastal-kitchen' ),
        'panel'       => 'coastal_kitchen_theme_info',
        'priority'    => 10,
    ) );
    
    $wp_customize->add_setting( 'coastal_kitchen_theme_documentation', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, 'coastal_kitchen_theme_documentation', array(
        'label'       => __( 'Theme Documentation', 'coastal-kitchen' ),
        'description' => __( 'Visit the documentation page for detailed instructions on how to set up and customize this theme.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_documentation',
        'settings'    => 'coastal_kitchen_theme_documentation',
        'type'        => 'hidden',
    ) ) );
    
    // Rename Site Identity to "Restaurant Identity"
    $wp_customize->get_section( 'title_tagline' )->title = __( 'Restaurant Identity', 'coastal-kitchen' );
    $wp_customize->get_section( 'title_tagline' )->description = __( 'Customize your restaurant name, tagline, and logo.', 'coastal-kitchen' );
    
    // Add Color Scheme Settings
    $wp_customize->add_section( 'coastal_kitchen_colors', array(
        'title'       => __( 'Theme Colors', 'coastal-kitchen' ),
        'description' => __( 'Customize the colors of your restaurant website.', 'coastal-kitchen' ),
        'priority'    => 30,
    ) );
    
    // Primary Color
    $wp_customize->add_setting( 'coastal_kitchen_primary_color', array(
        'default'           => '#0c5e86',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coastal_kitchen_primary_color', array(
        'label'       => __( 'Primary Color', 'coastal-kitchen' ),
        'description' => __( 'Used for primary buttons, links, and accents.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_colors',
    ) ) );
    
    // Secondary Color
    $wp_customize->add_setting( 'coastal_kitchen_secondary_color', array(
        'default'           => '#e08d3c',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coastal_kitchen_secondary_color', array(
        'label'       => __( 'Secondary Color', 'coastal-kitchen' ),
        'description' => __( 'Used for secondary buttons, prices, and highlights.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_colors',
    ) ) );
    
    // Accent Color
    $wp_customize->add_setting( 'coastal_kitchen_accent_color', array(
        'default'           => '#2a9d8f',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coastal_kitchen_accent_color', array(
        'label'       => __( 'Accent Color', 'coastal-kitchen' ),
        'description' => __( 'Used for special accents and highlights.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_colors',
    ) ) );
    
    // Dark Color
    $wp_customize->add_setting( 'coastal_kitchen_dark_color', array(
        'default'           => '#264653',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coastal_kitchen_dark_color', array(
        'label'       => __( 'Dark Color', 'coastal-kitchen' ),
        'description' => __( 'Used for headings and dark backgrounds.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_colors',
    ) ) );
    
    // Background Color
    $wp_customize->add_setting( 'coastal_kitchen_background_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coastal_kitchen_background_color', array(
        'label'       => __( 'Background Color', 'coastal-kitchen' ),
        'description' => __( 'Main background color of the site.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_colors',
    ) ) );
    
    // Text Color
    $wp_customize->add_setting( 'coastal_kitchen_text_color', array(
        'default'           => '#333333',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coastal_kitchen_text_color', array(
        'label'       => __( 'Text Color', 'coastal-kitchen' ),
        'description' => __( 'Main text color of the site.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_colors',
    ) ) );
    
    // Typography Settings
    $wp_customize->add_section( 'coastal_kitchen_typography', array(
        'title'       => __( 'Typography', 'coastal-kitchen' ),
        'description' => __( 'Customize the typography of your restaurant website.', 'coastal-kitchen' ),
        'priority'    => 35,
    ) );
    
    // Heading Font
    $wp_customize->add_setting( 'coastal_kitchen_heading_font', array(
        'default'           => 'Playfair Display',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_heading_font', array(
        'label'       => __( 'Heading Font', 'coastal-kitchen' ),
        'description' => __( 'Select the font for headings.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_typography',
        'type'        => 'select',
        'choices'     => array(
            'Playfair Display' => 'Playfair Display',
            'Lora'             => 'Lora',
            'Cormorant Garamond' => 'Cormorant Garamond',
            'Libre Baskerville' => 'Libre Baskerville',
            'Merriweather'     => 'Merriweather',
        ),
    ) );
    
    // Body Font
    $wp_customize->add_setting( 'coastal_kitchen_body_font', array(
        'default'           => 'Montserrat',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_body_font', array(
        'label'       => __( 'Body Font', 'coastal-kitchen' ),
        'description' => __( 'Select the font for body text.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_typography',
        'type'        => 'select',
        'choices'     => array(
            'Montserrat'   => 'Montserrat',
            'Open Sans'    => 'Open Sans',
            'Roboto'       => 'Roboto',
            'Lato'         => 'Lato',
            'Source Sans Pro' => 'Source Sans Pro',
        ),
    ) );
    
    // Base Font Size
    $wp_customize->add_setting( 'coastal_kitchen_base_font_size', array(
        'default'           => '16',
        'sanitize_callback' => 'absint',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_base_font_size', array(
        'label'       => __( 'Base Font Size (px)', 'coastal-kitchen' ),
        'description' => __( 'Set the base font size in pixels.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_typography',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 14,
            'max'  => 20,
            'step' => 1,
        ),
    ) );
    
    // Header Settings
    $wp_customize->add_section( 'coastal_kitchen_header', array(
        'title'       => __( 'Header Options', 'coastal-kitchen' ),
        'description' => __( 'Customize the header of your restaurant website.', 'coastal-kitchen' ),
        'priority'    => 40,
    ) );
    
    // Sticky Header
    $wp_customize->add_setting( 'coastal_kitchen_sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_sticky_header', array(
        'label'       => __( 'Enable Sticky Header', 'coastal-kitchen' ),
        'description' => __( 'Keep the header visible when scrolling down.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_header',
        'type'        => 'checkbox',
    ) );
    
    // Transparent Header on Homepage
    $wp_customize->add_setting( 'coastal_kitchen_transparent_header', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_transparent_header', array(
        'label'       => __( 'Transparent Header on Homepage', 'coastal-kitchen' ),
        'description' => __( 'Make the header transparent when overlaying the hero image on the homepage.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_header',
        'type'        => 'checkbox',
    ) );
    
    // Show Reservation Button in Header
    $wp_customize->add_setting( 'coastal_kitchen_header_reservation_button', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_header_reservation_button', array(
        'label'       => __( 'Show Reservation Button', 'coastal-kitchen' ),
        'description' => __( 'Display a reservation button in the header.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_header',
        'type'        => 'checkbox',
    ) );
    
    // Reservation Button Text
    $wp_customize->add_setting( 'coastal_kitchen_reservation_button_text', array(
        'default'           => __( 'Reserve a Table', 'coastal-kitchen' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_reservation_button_text', array(
        'label'       => __( 'Reservation Button Text', 'coastal-kitchen' ),
        'description' => __( 'Text to display on the reservation button.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_header',
        'type'        => 'text',
        'active_callback' => function() {
            return get_theme_mod( 'coastal_kitchen_header_reservation_button', true );
        },
    ) );
    
    // Reservation Button URL
    $wp_customize->add_setting( 'coastal_kitchen_reservation_button_url', array(
        'default'           => home_url( '/reservations/' ),
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_reservation_button_url', array(
        'label'       => __( 'Reservation Button URL', 'coastal-kitchen' ),
        'description' => __( 'URL to link the reservation button to.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_header',
        'type'        => 'url',
        'active_callback' => function() {
            return get_theme_mod( 'coastal_kitchen_header_reservation_button', true );
        },
    ) );
    
    // Homepage Settings
    $wp_customize->add_panel( 'coastal_kitchen_homepage', array(
        'title'       => __( 'Homepage Sections', 'coastal-kitchen' ),
        'description' => __( 'Customize the sections on your restaurant homepage.', 'coastal-kitchen' ),
        'priority'    => 50,
    ) );
    
    // Hero Section
    $wp_customize->add_section( 'coastal_kitchen_hero_section', array(
        'title'       => __( 'Hero Section', 'coastal-kitchen' ),
        'description' => __( 'Customize the hero banner on the homepage.', 'coastal-kitchen' ),
        'panel'       => 'coastal_kitchen_homepage',
    ) );
    
    // Hero Background Image
    $wp_customize->add_setting( 'coastal_kitchen_hero_image', array(
        'default'           => get_stylesheet_directory_uri() . '/images/hero-default.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'coastal_kitchen_hero_image', array(
        'label'       => __( 'Hero Background Image', 'coastal-kitchen' ),
        'description' => __( 'Upload or select a background image for the hero section.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_hero_section',
    ) ) );
    
    // Hero Overlay Opacity
    $wp_customize->add_setting( 'coastal_kitchen_hero_overlay_opacity', array(
        'default'           => 50,
        'sanitize_callback' => 'absint',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_hero_overlay_opacity', array(
        'label'       => __( 'Hero Overlay Opacity (%)', 'coastal-kitchen' ),
        'description' => __( 'Adjust the darkness of the overlay on the hero image.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_hero_section',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 90,
            'step' => 5,
        ),
    ) );
    
    // Hero Title
    $wp_customize->add_setting( 'coastal_kitchen_hero_title', array(
        'default'           => __( 'Coastal Kitchen Bistro', 'coastal-kitchen' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_hero_title', array(
        'label'       => __( 'Hero Title', 'coastal-kitchen' ),
        'description' => __( 'Main heading for the hero section.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_hero_section',
        'type'        => 'text',
    ) );
    
    // Hero Subtitle
    $wp_customize->add_setting( 'coastal_kitchen_hero_subtitle', array(
        'default'           => __( 'Modern American Cuisine with Fresh Seafood Specialties', 'coastal-kitchen' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_hero_subtitle', array(
        'label'       => __( 'Hero Subtitle', 'coastal-kitchen' ),
        'description' => __( 'Subheading for the hero section.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_hero_section',
        'type'        => 'text',
    ) );
    
    // Primary CTA Text
    $wp_customize->add_setting( 'coastal_kitchen_hero_cta_text', array(
        'default'           => __( 'View Our Menu', 'coastal-kitchen' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_hero_cta_text', array(
        'label'       => __( 'Primary Button Text', 'coastal-kitchen' ),
        'description' => __( 'Text for the primary call-to-action button.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_hero_section',
        'type'        => 'text',
    ) );
    
    // Primary CTA URL
    $wp_customize->add_setting( 'coastal_kitchen_hero_cta_url', array(
        'default'           => home_url( '/menu/' ),
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_hero_cta_url', array(
        'label'       => __( 'Primary Button URL', 'coastal-kitchen' ),
        'description' => __( 'URL for the primary call-to-action button.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_hero_section',
        'type'        => 'url',
    ) );
    
    // Secondary CTA Text
    $wp_customize->add_setting( 'coastal_kitchen_hero_secondary_cta_text', array(
        'default'           => __( 'Book a Table', 'coastal-kitchen' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_hero_secondary_cta_text', array(
        'label'       => __( 'Secondary Button Text', 'coastal-kitchen' ),
        'description' => __( 'Text for the secondary call-to-action button.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_hero_section',
        'type'        => 'text',
    ) );
    
    // Secondary CTA URL
    $wp_customize->add_setting( 'coastal_kitchen_hero_secondary_cta_url', array(
        'default'           => home_url( '/reservations/' ),
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_hero_secondary_cta_url', array(
        'label'       => __( 'Secondary Button URL', 'coastal-kitchen' ),
        'description' => __( 'URL for the secondary call-to-action button.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_hero_section',
        'type'        => 'url',
    ) );
    
    // Featured Sections
    $wp_customize->add_section( 'coastal_kitchen_featured_sections', array(
        'title'       => __( 'Featured Sections', 'coastal-kitchen' ),
        'description' => __( 'Control which sections appear on the homepage and their order.', 'coastal-kitchen' ),
        'panel'       => 'coastal_kitchen_homepage',
    ) );
    
    // Enable About Section
    $wp_customize->add_setting( 'coastal_kitchen_show_about_section', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_show_about_section', array(
        'label'       => __( 'Show About Section', 'coastal-kitchen' ),
        'description' => __( 'Display the about section on the homepage.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_featured_sections',
        'type'        => 'checkbox',
    ) );
    
    // Enable Menu Section
    $wp_customize->add_setting( 'coastal_kitchen_show_menu_section', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_show_menu_section', array(
        'label'       => __( 'Show Menu Highlights Section', 'coastal-kitchen' ),
        'description' => __( 'Display featured menu items on the homepage.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_featured_sections',
        'type'        => 'checkbox',
    ) );
    
    // Number of Featured Menu Items
    $wp_customize->add_setting( 'coastal_kitchen_featured_menu_count', array(
        'default'           => 6,
        'sanitize_callback' => 'absint',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_featured_menu_count', array(
        'label'       => __( 'Number of Featured Menu Items', 'coastal-kitchen' ),
        'description' => __( 'How many menu items to display in the featured section.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_featured_sections',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 3,
            'max'  => 12,
            'step' => 1,
        ),
        'active_callback' => function() {
            return get_theme_mod( 'coastal_kitchen_show_menu_section', true );
        },
    ) );
    
    // Enable Testimonials Section
    $wp_customize->add_setting( 'coastal_kitchen_show_testimonials_section', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_show_testimonials_section', array(
        'label'       => __( 'Show Testimonials Section', 'coastal-kitchen' ),
        'description' => __( 'Display customer testimonials on the homepage.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_featured_sections',
        'type'        => 'checkbox',
    ) );
    
    // Enable Events Section
    $wp_customize->add_setting( 'coastal_kitchen_show_events_section', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_show_events_section', array(
        'label'       => __( 'Show Events Section', 'coastal-kitchen' ),
        'description' => __( 'Display upcoming events on the homepage.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_featured_sections',
        'type'        => 'checkbox',
    ) );
    
    // Section Order
    $wp_customize->add_setting( 'coastal_kitchen_section_order', array(
        'default'           => 'about,menu,testimonials,events',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_section_order', array(
        'label'       => __( 'Section Order', 'coastal-kitchen' ),
        'description' => __( 'Comma-separated list of sections in the order they should appear: about,menu,testimonials,events', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_featured_sections',
        'type'        => 'text',
    ) );
    
    // Footer Settings
    $wp_customize->add_section( 'coastal_kitchen_footer', array(
        'title'       => __( 'Footer Options', 'coastal-kitchen' ),
        'description' => __( 'Customize the footer of your restaurant website.', 'coastal-kitchen' ),
        'priority'    => 60,
    ) );
    
    // Footer Background Color
    $wp_customize->add_setting( 'coastal_kitchen_footer_bg_color', array(
        'default'           => '#1a1a1a',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coastal_kitchen_footer_bg_color', array(
        'label'       => __( 'Footer Background Color', 'coastal-kitchen' ),
        'description' => __( 'Background color for the footer.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_footer',
    ) ) );
    
    // Footer Text Color
    $wp_customize->add_setting( 'coastal_kitchen_footer_text_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'coastal_kitchen_footer_text_color', array(
        'label'       => __( 'Footer Text Color', 'coastal-kitchen' ),
        'description' => __( 'Text color for the footer.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_footer',
    ) ) );
    
    // Copyright Text
    $wp_customize->add_setting( 'coastal_kitchen_copyright_text', array(
        'default'           => __( '© 2023 Coastal Kitchen Bistro. All rights reserved.', 'coastal-kitchen' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_copyright_text', array(
        'label'       => __( 'Copyright Text', 'coastal-kitchen' ),
        'description' => __( 'Text to display in the copyright area of the footer.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_footer',
        'type'        => 'textarea',
    ) );
    
    // SEO Settings
    $wp_customize->add_section( 'coastal_kitchen_seo', array(
        'title'       => __( 'SEO Options', 'coastal-kitchen' ),
        'description' => __( 'Configure SEO settings for your restaurant website.', 'coastal-kitchen' ),
        'priority'    => 70,
    ) );
    
    // Meta Description
    $wp_customize->add_setting( 'coastal_kitchen_meta_description', array(
        'default'           => __( 'Coastal Kitchen Bistro is a modern American restaurant with fresh seafood specialties, located in [City]. Enjoy waterfront dining with locally sourced ingredients.', 'coastal-kitchen' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_meta_description', array(
        'label'       => __( 'Default Meta Description', 'coastal-kitchen' ),
        'description' => __( 'Default meta description for pages that don\'t have a specific one set.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_seo',
        'type'        => 'textarea',
    ) );
    
    // Meta Keywords
    $wp_customize->add_setting( 'coastal_kitchen_meta_keywords', array(
        'default'           => __( 'restaurant, seafood, modern american, coastal cuisine, waterfront dining, [City] restaurant', 'coastal-kitchen' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_meta_keywords', array(
        'label'       => __( 'Default Meta Keywords', 'coastal-kitchen' ),
        'description' => __( 'Comma-separated list of keywords for your restaurant.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_seo',
        'type'        => 'text',
    ) );
    
    // Google Analytics
    $wp_customize->add_setting( 'coastal_kitchen_google_analytics', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_google_analytics', array(
        'label'       => __( 'Google Analytics Tracking ID', 'coastal-kitchen' ),
        'description' => __( 'Enter your Google Analytics tracking ID (e.g. G-XXXXXXXXXX or UA-XXXXXXXXX-X).', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_seo',
        'type'        => 'text',
    ) );
    
    // Schema Location
    $wp_customize->add_setting( 'coastal_kitchen_schema_city', array(
        'default'           => 'Seattle',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_schema_city', array(
        'label'       => __( 'Restaurant City', 'coastal-kitchen' ),
        'description' => __( 'City for local SEO and Schema.org markup.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_seo',
        'type'        => 'text',
    ) );
    
    // Schema State/Region
    $wp_customize->add_setting( 'coastal_kitchen_schema_state', array(
        'default'           => 'WA',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_schema_state', array(
        'label'       => __( 'Restaurant State/Region', 'coastal-kitchen' ),
        'description' => __( 'State or region code for local SEO and Schema.org markup.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_seo',
        'type'        => 'text',
    ) );
    
    // Schema Geo Coordinates
    $wp_customize->add_setting( 'coastal_kitchen_schema_latitude', array(
        'default'           => '47.6062',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_schema_latitude', array(
        'label'       => __( 'Restaurant Latitude', 'coastal-kitchen' ),
        'description' => __( 'Latitude coordinate for local SEO and Schema.org markup.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_seo',
        'type'        => 'text',
    ) );
    
    $wp_customize->add_setting( 'coastal_kitchen_schema_longitude', array(
        'default'           => '-122.3321',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_schema_longitude', array(
        'label'       => __( 'Restaurant Longitude', 'coastal-kitchen' ),
        'description' => __( 'Longitude coordinate for local SEO and Schema.org markup.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_seo',
        'type'        => 'text',
    ) );
    
    // Mobile Settings
    $wp_customize->add_section( 'coastal_kitchen_mobile', array(
        'title'       => __( 'Mobile Options', 'coastal-kitchen' ),
        'description' => __( 'Settings for mobile devices and responsive design.', 'coastal-kitchen' ),
        'priority'    => 80,
    ) );
    
    // Enable Mobile-First Design
    $wp_customize->add_setting( 'coastal_kitchen_mobile_first', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_mobile_first', array(
        'label'       => __( 'Enable Mobile-First Design', 'coastal-kitchen' ),
        'description' => __( 'Prioritize mobile design and performance.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_mobile',
        'type'        => 'checkbox',
    ) );
    
    // Show Back to Top Button
    $wp_customize->add_setting( 'coastal_kitchen_back_to_top', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_back_to_top', array(
        'label'       => __( 'Show Back to Top Button', 'coastal-kitchen' ),
        'description' => __( 'Display a button to scroll back to the top on mobile devices.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_mobile',
        'type'        => 'checkbox',
    ) );
    
    // Mobile Menu Style
    $wp_customize->add_setting( 'coastal_kitchen_mobile_menu_style', array(
        'default'           => 'slide',
        'sanitize_callback' => 'coastal_kitchen_sanitize_select',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_mobile_menu_style', array(
        'label'       => __( 'Mobile Menu Style', 'coastal-kitchen' ),
        'description' => __( 'Choose the style for the mobile menu.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_mobile',
        'type'        => 'select',
        'choices'     => array(
            'slide'  => __( 'Slide Down', 'coastal-kitchen' ),
            'drawer' => __( 'Off-Canvas Drawer', 'coastal-kitchen' ),
            'full'   => __( 'Full Screen Overlay', 'coastal-kitchen' ),
        ),
    ) );
    
    // Performance Settings
    $wp_customize->add_section( 'coastal_kitchen_performance', array(
        'title'       => __( 'Performance Options', 'coastal-kitchen' ),
        'description' => __( 'Settings to improve the performance of your restaurant website.', 'coastal-kitchen' ),
        'priority'    => 90,
    ) );
    
    // Enable Lazy Loading
    $wp_customize->add_setting( 'coastal_kitchen_lazy_loading', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_lazy_loading', array(
        'label'       => __( 'Enable Lazy Loading', 'coastal-kitchen' ),
        'description' => __( 'Load images only when they enter the viewport.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_performance',
        'type'        => 'checkbox',
    ) );
    
    // Enable Critical CSS
    $wp_customize->add_setting( 'coastal_kitchen_critical_css', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_critical_css', array(
        'label'       => __( 'Enable Critical CSS', 'coastal-kitchen' ),
        'description' => __( 'Inline critical CSS in the head for faster rendering.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_performance',
        'type'        => 'checkbox',
    ) );
    
    // Enable HTML Minification
    $wp_customize->add_setting( 'coastal_kitchen_minify_html', array(
        'default'           => true,
        'sanitize_callback' => 'coastal_kitchen_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'coastal_kitchen_minify_html', array(
        'label'       => __( 'Enable HTML Minification', 'coastal-kitchen' ),
        'description' => __( 'Minify HTML output for faster loading.', 'coastal-kitchen' ),
        'section'     => 'coastal_kitchen_performance',
        'type'        => 'checkbox',
    ) );
}
add_action( 'customize_register', 'coastal_kitchen_customize_register' );

/**
 * Sanitize checkbox
 *
 * @param bool $checked Whether the checkbox is checked.
 * @return bool Whether the checkbox is checked.
 */
function coastal_kitchen_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true === $checked ) ? true : false );
}

/**
 * Sanitize select
 *
 * @param string $input The select option value.
 * @param WP_Customize_Setting $setting The setting object.
 * @return string The select option value if valid, or the default value.
 */
function coastal_kitchen_sanitize_select( $input, $setting ) {
    $input = sanitize_key( $input );
    $choices = $setting->manager->get_control( $setting->id )->choices;
    
    return ( array_key_exists( $input, $choices ) ? $input : $setting->default );
}

/**
 * Generate custom CSS based on customizer settings
 */
function coastal_kitchen_customizer_css() {
    $primary_color = get_theme_mod( 'coastal_kitchen_primary_color', '#0c5e86' );
    $secondary_color = get_theme_mod( 'coastal_kitchen_secondary_color', '#e08d3c' );
    $accent_color = get_theme_mod( 'coastal_kitchen_accent_color', '#2a9d8f' );
    $dark_color = get_theme_mod( 'coastal_kitchen_dark_color', '#264653' );
    $background_color = get_theme_mod( 'coastal_kitchen_background_color', '#ffffff' );
    $text_color = get_theme_mod( 'coastal_kitchen_text_color', '#333333' );
    
    $heading_font = get_theme_mod( 'coastal_kitchen_heading_font', 'Playfair Display' );
    $body_font = get_theme_mod( 'coastal_kitchen_body_font', 'Montserrat' );
    $base_font_size = get_theme_mod( 'coastal_kitchen_base_font_size', '16' );
    
    $footer_bg_color = get_theme_mod( 'coastal_kitchen_footer_bg_color', '#1a1a1a' );
    $footer_text_color = get_theme_mod( 'coastal_kitchen_footer_text_color', '#ffffff' );
    
    $hero_overlay_opacity = get_theme_mod( 'coastal_kitchen_hero_overlay_opacity', 50 );
    $hero_overlay_opacity_decimal = $hero_overlay_opacity / 100;
    
    $custom_css = "
        :root {
            --ck-primary: {$primary_color};
            --ck-secondary: {$secondary_color};
            --ck-accent: {$accent_color};
            --ck-dark: {$dark_color};
            --ck-background: {$background_color};
            --ck-text: {$text_color};
        }
        
        body {
            font-family: '{$body_font}', sans-serif;
            color: {$text_color};
            background-color: {$background_color};
            font-size: {$base_font_size}px;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: '{$heading_font}', serif;
            color: {$dark_color};
        }
        
        a {
            color: {$primary_color};
        }
        
        a:hover {
            color: {$secondary_color};
        }
        
        .btn-primary {
            background-color: {$primary_color};
            border-color: {$primary_color};
        }
        
        .btn-primary:hover {
            background-color: transparent;
            color: {$primary_color};
        }
        
        .btn-secondary {
            background-color: {$secondary_color};
            border-color: {$secondary_color};
        }
        
        .btn-secondary:hover {
            background-color: transparent;
            color: {$secondary_color};
        }
        
        .main-navigation a::after {
            background-color: {$secondary_color};
        }
        
        .hero-section::before {
            background-color: rgba(0, 0, 0, {$hero_overlay_opacity_decimal});
        }
        
        .menu-tab.active {
            color: {$secondary_color};
            border-color: {$secondary_color};
        }
        
        .menu-category-title::after {
            background-color: {$secondary_color};
        }
        
        .menu-item-price {
            color: {$secondary_color};
        }
        
        .site-footer {
            background-color: {$footer_bg_color};
            color: {$footer_text_color};
        }
        
        .site-footer h3 {
            color: {$footer_text_color};
        }
        
        .site-footer a {
            color: rgba({$footer_text_color}, 0.7);
        }
        
        .site-footer a:hover {
            color: {$secondary_color};
        }
        
        .social-icon:hover {
            background-color: {$secondary_color};
        }
    ";
    
    return $custom_css;
}

/**
 * Output customizer CSS to head
 */
function coastal_kitchen_customizer_head_styles() {
    echo '<style type="text/css" id="coastal-kitchen-customizer-css">' . coastal_kitchen_customizer_css() . '</style>';
}
add_action( 'wp_head', 'coastal_kitchen_customizer_head_styles' );

/**
 * Enqueue customizer preview JavaScript
 */
function coastal_kitchen_customize_preview_js() {
    wp_enqueue_script(
        'coastal-kitchen-customizer',
        get_stylesheet_directory_uri() . '/js/customizer.js',
        array( 'customize-preview', 'jquery' ),
        COASTAL_THEME_VERSION,
        true
    );
}
add_action( 'customize_preview_init', 'coastal_kitchen_customize_preview_js' );