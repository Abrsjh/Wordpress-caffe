<?php
/**
 * Performance optimizations for Coastal Kitchen Bistro theme
 *
 * @package Coastal_Kitchen_Bistro
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Remove unnecessary meta tags
 */
function coastal_kitchen_clean_head() {
    // Remove WP version
    remove_action( 'wp_head', 'wp_generator' );
    
    // Remove Windows Live Writer manifest link
    remove_action( 'wp_head', 'wlwmanifest_link' );
    
    // Remove RSD link
    remove_action( 'wp_head', 'rsd_link' );
    
    // Remove shortlink
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
    
    // Remove WP emoji scripts and styles
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    
    // Remove REST API link
    remove_action( 'wp_head', 'rest_output_link_wp_head' );
    
    // Remove oEmbed links
    remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
    remove_action( 'wp_head', 'wp_oembed_add_host_js' );
}
add_action( 'init', 'coastal_kitchen_clean_head' );

/**
 * Enable defer loading for non-critical JavaScript
 *
 * @param string $tag The script tag.
 * @param string $handle The script handle.
 * @param string $src The script source.
 * @return string Modified script tag.
 */
function coastal_kitchen_defer_js( $tag, $handle, $src ) {
    // List of scripts to defer
    $defer_scripts = array(
        'coastal-kitchen-scripts',
        'comment-reply',
        'wp-embed',
    );
    
    // Don't defer jQuery to avoid compatibility issues
    if ( in_array( $handle, $defer_scripts, true ) && ! is_admin() ) {
        return str_replace( ' src', ' defer src', $tag );
    }
    
    return $tag;
}
add_filter( 'script_loader_tag', 'coastal_kitchen_defer_js', 10, 3 );

/**
 * Enable preload for critical resources
 */
function coastal_kitchen_preload_resources() {
    // Preload main font files
    echo '<link rel="preload" href="https://fonts.gstatic.com/s/montserrat/v15/JTURjIg1_i6t8kCHKm45_cJD3gnD_g.woff2" as="font" type="font/woff2" crossorigin>' . "\n";
    echo '<link rel="preload" href="https://fonts.gstatic.com/s/playfairdisplay/v22/nuFvD-vYSZviVYUb_rj3ij__anPXJzDwcbmjWBN2PKdFvXDXbtM.woff2" as="font" type="font/woff2" crossorigin>' . "\n";
    
    // Preload logo
    echo '<link rel="preload" href="' . esc_url( get_stylesheet_directory_uri() ) . '/images/coastal-kitchen-logo.png" as="image">' . "\n";
    
    // Preload critical CSS
    echo '<link rel="preload" href="' . esc_url( get_stylesheet_directory_uri() ) . '/css/critical.css" as="style">' . "\n";
}
add_action( 'wp_head', 'coastal_kitchen_preload_resources', 1 );

/**
 * Add resource hints for faster loading
 *
 * @param array  $urls URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array URLs to print for resource hints.
 */
function coastal_kitchen_resource_hints( $urls, $relation_type ) {
    if ( 'dns-prefetch' === $relation_type ) {
        // Add Google Fonts domain
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = 'https://fonts.gstatic.com';
        
        // Add Font Awesome CDN
        $urls[] = 'https://cdnjs.cloudflare.com';
        
        // Add Google Analytics
        $urls[] = 'https://www.google-analytics.com';
    }
    
    if ( 'preconnect' === $relation_type ) {
        // Add Google Fonts domain with crossorigin attribute
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        );
    }
    
    return $urls;
}
add_filter( 'wp_resource_hints', 'coastal_kitchen_resource_hints', 10, 2 );

/**
 * Optimize image sizes and add responsive image support
 */
function coastal_kitchen_responsive_image_sizes( $sizes, $size, $image_src, $image_meta, $attachment_id ) {
    // Default sizes for different screen widths
    return '(max-width: 576px) 100vw, (max-width: 768px) 95vw, (max-width: 992px) 70vw, 60vw';
}
add_filter( 'wp_calculate_image_sizes', 'coastal_kitchen_responsive_image_sizes', 10, 5 );

/**
 * Add lazy loading for images and iframes
 *
 * @param string $content The content to be filtered.
 * @return string Filtered content with lazy loading attributes.
 */
function coastal_kitchen_lazy_loading( $content ) {
    if ( is_admin() || is_feed() || is_preview() ) {
        return $content;
    }
    
    // Skip if content is empty
    if ( empty( $content ) ) {
        return $content;
    }
    
    // Don't lazy load AMP pages
    if ( function_exists( 'is_amp_endpoint' ) && is_amp_endpoint() ) {
        return $content;
    }
    
    // Add loading="lazy" attribute to img tags
    $content = preg_replace( '/<img(.*?)>/i', '<img$1 loading="lazy">', $content );
    
    // Add loading="lazy" attribute to iframe tags
    $content = preg_replace( '/<iframe(.*?)>/i', '<iframe$1 loading="lazy">', $content );
    
    return $content;
}
add_filter( 'the_content', 'coastal_kitchen_lazy_loading', 99 );
add_filter( 'post_thumbnail_html', 'coastal_kitchen_lazy_loading', 99 );
add_filter( 'get_avatar', 'coastal_kitchen_lazy_loading', 99 );

/**
 * Inline critical CSS in the head for faster rendering
 */
function coastal_kitchen_inline_critical_css() {
    $critical_css_path = COASTAL_THEME_DIR . 'css/critical.css';
    
    if ( file_exists( $critical_css_path ) ) {
        $critical_css = file_get_contents( $critical_css_path );
        echo '<style id="critical-css">' . $critical_css . '</style>' . "\n";
    }
}
add_action( 'wp_head', 'coastal_kitchen_inline_critical_css', 1 );

/**
 * Add browser caching headers
 */
function coastal_kitchen_browser_caching() {
    // Check if .htaccess is writable
    if ( is_writable( ABSPATH . '.htaccess' ) ) {
        $htaccess_file = ABSPATH . '.htaccess';
        $htaccess_content = file_get_contents( $htaccess_file );
        
        // Add browser caching rules if they don't exist
        if ( ! preg_match( '/# BEGIN Browser Caching/i', $htaccess_content ) ) {
            $caching_rules = "\n# BEGIN Browser Caching\n";
            $caching_rules .= "<IfModule mod_expires.c>\n";
            $caching_rules .= "ExpiresActive On\n";
            $caching_rules .= "ExpiresByType image/jpg \"access plus 1 year\"\n";
            $caching_rules .= "ExpiresByType image/jpeg \"access plus 1 year\"\n";
            $caching_rules .= "ExpiresByType image/png \"access plus 1 year\"\n";
            $caching_rules .= "ExpiresByType image/gif \"access plus 1 year\"\n";
            $caching_rules .= "ExpiresByType image/webp \"access plus 1 year\"\n";
            $caching_rules .= "ExpiresByType image/svg+xml \"access plus 1 year\"\n";
            $caching_rules .= "ExpiresByType image/x-icon \"access plus 1 year\"\n";
            $caching_rules .= "ExpiresByType image/svg+xml \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType font/woff \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType font/woff2 \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType application/font-woff \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType application/font-woff2 \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType application/pdf \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType text/css \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType text/javascript \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType application/javascript \"access plus 1 month\"\n";
            $caching_rules .= "ExpiresByType application/x-javascript \"access plus 1 month\"\n";
            $caching_rules .= "</IfModule>\n";
            $caching_rules .= "# END Browser Caching\n";
            
            // Append caching rules to htaccess
            file_put_contents( $htaccess_file, $htaccess_content . $caching_rules );
        }
    }
}
register_activation_hook( __FILE__, 'coastal_kitchen_browser_caching' );

/**
 * Minify HTML output
 *
 * @param string $buffer HTML output buffer.
 * @return string Minified HTML.
 */
function coastal_kitchen_minify_html( $buffer ) {
    if ( is_admin() || is_feed() || is_preview() ) {
        return $buffer;
    }
    
    // Skip if buffer is empty
    if ( empty( $buffer ) ) {
        return $buffer;
    }
    
    // Don't minify AMP pages
    if ( function_exists( 'is_amp_endpoint' ) && is_amp_endpoint() ) {
        return $buffer;
    }
    
    // Remove comments (except IE conditional comments)
    $buffer = preg_replace( '/<!--(?!\s*(?:\[if [^\]]+]|<!|>))(?:(?!-->).)*-->/s', '', $buffer );
    
    // Remove whitespace
    $buffer = preg_replace( '/\s+/', ' ', $buffer );
    $buffer = preg_replace( '/>\s+</', '><', $buffer );
    $buffer = preg_replace( '/\s+>/', '>', $buffer );
    $buffer = preg_replace( '/<\s+/', '<', $buffer );
    
    return $buffer;
}

/**
 * Enable HTML minification if not in development mode
 */
function coastal_kitchen_buffer_start() {
    // Skip minification in development
    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        return;
    }
    
    ob_start( 'coastal_kitchen_minify_html' );
}
add_action( 'template_redirect', 'coastal_kitchen_buffer_start' );

/**
 * End output buffer
 */
function coastal_kitchen_buffer_end() {
    // Skip minification in development
    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        return;
    }
    
    if ( ob_get_length() ) {
        ob_end_flush();
    }
}
add_action( 'shutdown', 'coastal_kitchen_buffer_end' );

/**
 * Optimize WordPress database tables
 */
function coastal_kitchen_optimize_database() {
    global $wpdb;
    
    // Get all table names
    $tables = $wpdb->get_results( "SHOW TABLES LIKE '{$wpdb->prefix}%'" );
    
    foreach ( $tables as $table ) {
        $table_name = current( (array) $table );
        $wpdb->query( "OPTIMIZE TABLE {$table_name}" );
    }
}

/**
 * Schedule weekly database optimization
 */
function coastal_kitchen_schedule_optimization() {
    if ( ! wp_next_scheduled( 'coastal_kitchen_weekly_optimization' ) ) {
        wp_schedule_event( time(), 'weekly', 'coastal_kitchen_weekly_optimization' );
    }
}
add_action( 'after_switch_theme', 'coastal_kitchen_schedule_optimization' );

/**
 * Weekly optimization action
 */
function coastal_kitchen_weekly_optimization_action() {
    coastal_kitchen_optimize_database();
}
add_action( 'coastal_kitchen_weekly_optimization', 'coastal_kitchen_weekly_optimization_action' );

/**
 * Remove optimization schedule when theme is deactivated
 */
function coastal_kitchen_remove_optimization_schedule() {
    wp_clear_scheduled_hook( 'coastal_kitchen_weekly_optimization' );
}
add_action( 'switch_theme', 'coastal_kitchen_remove_optimization_schedule' );

/**
 * Add Font Display Swap for Google Fonts
 * 
 * @param string $html The link tag for the enqueued style.
 * @param string $handle The style's registered handle.
 * @return string The HTML link tag with display=swap added.
 */
function coastal_kitchen_font_display_swap( $html, $handle ) {
    if ( 'coastal-kitchen-fonts' === $handle ) {
        return str_replace( 'rel=', 'media="print" onload="this.media=\'all\'" rel=', $html );
    }
    return $html;
}
add_filter( 'style_loader_tag', 'coastal_kitchen_font_display_swap', 10, 2 );

/**
 * Generate Critical CSS
 * This function should be called during theme development to generate the critical CSS file
 */
function coastal_kitchen_generate_critical_css() {
    // This is a placeholder function that would be used during development
    // In a real implementation, this would extract critical CSS from the theme
    // For demonstration purposes, we'll create a basic critical CSS file
    
    $critical_css = <<<CSS
/* Critical CSS */
:root {
    --ck-primary: #0c5e86;
    --ck-secondary: #e08d3c;
    --ck-accent: #2a9d8f;
    --ck-dark: #264653;
    --ck-light: #f8f9fa;
    --ck-text: #333333;
    --ck-background: #ffffff;
    --ck-border: #e0e0e0;
}

body {
    font-family: 'Montserrat', sans-serif;
    color: var(--ck-text);
    background-color: var(--ck-background);
    font-size: 16px;
    line-height: 1.6;
    margin: 0;
    padding: 0;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Playfair Display', serif;
    color: var(--ck-dark);
    margin-bottom: 1rem;
}

a {
    color: var(--ck-primary);
    text-decoration: none;
    transition: color 0.3s ease;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.site-header {
    padding: 1rem 0;
    background-color: var(--ck-background);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    position: relative;
    z-index: 100;
}

.site-header .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.site-logo {
    max-width: 180px;
}

.main-navigation ul {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
}

.main-navigation li {
    margin-left: 1.5rem;
    position: relative;
}

.main-navigation a {
    font-weight: 500;
    padding: 0.5rem 0;
    position: relative;
}

@media (max-width: 768px) {
    .mobile-menu-toggle {
        display: block;
    }
    
    .main-navigation {
        display: none;
    }
    
    .main-navigation.active {
        display: block;
    }
}
CSS;

    // Save critical CSS to file
    $critical_css_dir = COASTAL_THEME_DIR . 'css/';
    if ( ! file_exists( $critical_css_dir ) ) {
        mkdir( $critical_css_dir, 0755, true );
    }
    
    file_put_contents( $critical_css_dir . 'critical.css', $critical_css );
}

/**
 * Add security headers
 */
function coastal_kitchen_security_headers() {
    // X-Content-Type-Options
    header( 'X-Content-Type-Options: nosniff' );
    
    // X-Frame-Options
    header( 'X-Frame-Options: SAMEORIGIN' );
    
    // X-XSS-Protection
    header( 'X-XSS-Protection: 1; mode=block' );
    
    // Referrer-Policy
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    
    // Content-Security-Policy
    $csp = "default-src 'self'; ";
    $csp .= "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.google-analytics.com https://cdnjs.cloudflare.com https://my.setmore.com; ";
    $csp .= "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; ";
    $csp .= "img-src 'self' data: https:; ";
    $csp .= "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; ";
    $csp .= "connect-src 'self' https://www.google-analytics.com; ";
    $csp .= "frame-src 'self' https://my.setmore.com; ";
    
    // Only add CSP header in production
    if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
        // header( "Content-Security-Policy: $csp" );
        // Commented out for development, uncomment for production
    }
}
add_action( 'send_headers', 'coastal_kitchen_security_headers' );

/**
 * Generate and add a Web App Manifest
 */
function coastal_kitchen_web_app_manifest() {
    $manifest = array(
        'name'             => 'Coastal Kitchen Bistro',
        'short_name'       => 'Coastal Kitchen',
        'description'      => 'Modern American restaurant with seafood specialties',
        'start_url'        => home_url( '/' ),
        'background_color' => '#ffffff',
        'theme_color'      => '#0c5e86',
        'display'          => 'standalone',
        'icons'            => array(
            array(
                'src'     => get_stylesheet_directory_uri() . '/images/icon-192x192.png',
                'sizes'   => '192x192',
                'type'    => 'image/png',
                'purpose' => 'any maskable',
            ),
            array(
                'src'     => get_stylesheet_directory_uri() . '/images/icon-512x512.png',
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'any maskable',
            ),
        ),
    );
    
    echo '<link rel="manifest" href="data:application/json;base64,' . base64_encode( wp_json_encode( $manifest ) ) . '">' . "\n";
    echo '<meta name="theme-color" content="#0c5e86">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url( get_stylesheet_directory_uri() ) . '/images/icon-192x192.png">' . "\n";
}
add_action( 'wp_head', 'coastal_kitchen_web_app_manifest' );

/**
 * Disable jQuery Migrate in frontend for performance
 */
function coastal_kitchen_disable_jquery_migrate( $scripts ) {
    if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
        $script = $scripts->registered['jquery'];
        
        if ( $script->deps ) {
            $script->deps = array_diff( $script->deps, array( 'jquery-migrate' ) );
        }
    }
}
add_action( 'wp_default_scripts', 'coastal_kitchen_disable_jquery_migrate' );

/**
 * Disable WordPress heartbeat API on non-admin pages
 */
function coastal_kitchen_disable_heartbeat() {
    if ( ! is_admin() ) {
        wp_deregister_script( 'heartbeat' );
    }
}
add_action( 'init', 'coastal_kitchen_disable_heartbeat', 1 );

/**
 * Optimize WordPress revisions
 */
function coastal_kitchen_limit_revisions() {
    if ( ! defined( 'WP_POST_REVISIONS' ) ) {
        define( 'WP_POST_REVISIONS', 5 );
    }
}
add_action( 'init', 'coastal_kitchen_limit_revisions' );

/**
 * Add preconnect for external resources
 */
function coastal_kitchen_add_preconnect() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'coastal_kitchen_add_preconnect', 1 );

/**
 * Generate metadata for Google Structured Data
 */
function coastal_kitchen_generate_structured_data() {
    // Check if we have ACF fields available
    if ( ! function_exists( 'get_field' ) ) {
        return;
    }
    
    $address = get_field( 'restaurant_address', 'option' );
    $phone = get_field( 'restaurant_phone', 'option' );
    $email = get_field( 'restaurant_email', 'option' );
    $hours = get_field( 'opening_hours', 'option' );
    
    // Format opening hours for schema.org
    $opening_hours = array();
    $days_map = array(
        'monday'    => 'Mo',
        'tuesday'   => 'Tu',
        'wednesday' => 'We',
        'thursday'  => 'Th',
        'friday'    => 'Fr',
        'saturday'  => 'Sa',
        'sunday'    => 'Su',
    );
    
    if ( $hours && is_array( $hours ) ) {
        foreach ( $hours as $day => $day_hours ) {
            if ( ! empty( $day_hours['open'] ) && ! empty( $day_hours['close'] ) ) {
                $day_code = isset( $days_map[ strtolower( $day ) ] ) ? $days_map[ strtolower( $day ) ] : '';
                if ( ! $day_code ) {
                    continue;
                }
                
                $open_time = date( 'H:i', strtotime( $day_hours['open'] ) );
                $close_time = date( 'H:i', strtotime( $day_hours['close'] ) );
                $opening_hours[] = $day_code . ' ' . $open_time . '-' . $close_time;
            }
        }
    }
    
    // Build schema.org data
    $schema = array(
        '@context'  => 'http://schema.org',
        '@type'     => 'Restaurant',
        'name'      => 'Coastal Kitchen Bistro',
        'image'     => get_stylesheet_directory_uri() . '/images/coastal-kitchen-logo.png',
        'url'       => home_url(),
        'telephone' => $phone,
        'email'     => $email,
        'priceRange' => '$$',
        'servesCuisine' => 'Modern American, Seafood',
        'acceptsReservations' => 'Yes',
    );
    
    // Add address if available
    if ( $address ) {
        // Extract address components (simplified for example)
        $address_parts = explode( "\n", $address );
        $street = isset( $address_parts[0] ) ? $address_parts[0] : '';
        $city_state_zip = isset( $address_parts[1] ) ? $address_parts[1] : '';
        
        // Extract city, state, zip (simplified for example)
        $city_state_zip_parts = explode( ',', $city_state_zip );
        $city = isset( $city_state_zip_parts[0] ) ? trim( $city_state_zip_parts[0] ) : '';
        $state_zip = isset( $city_state_zip_parts[1] ) ? trim( $city_state_zip_parts[1] ) : '';
        $state_zip_parts = explode( ' ', $state_zip );
        $state = isset( $state_zip_parts[0] ) ? trim( $state_zip_parts[0] ) : '';
        $zip = isset( $state_zip_parts[1] ) ? trim( $state_zip_parts[1] ) : '';
        
        $schema['address'] = array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => $street,
            'addressLocality' => $city,
            'addressRegion'   => $state,
            'postalCode'      => $zip,
            'addressCountry'  => 'US',
        );
    }
    
    // Add opening hours if available
    if ( ! empty( $opening_hours ) ) {
        $schema['openingHours'] = $opening_hours;
    }
    
    // Add menu URL if menu page exists
    $menu_page = get_page_by_path( 'menu' );
    if ( $menu_page ) {
        $schema['menu'] = get_permalink( $menu_page->ID );
    }
    
    // Output schema.org JSON-LD
    echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}
add_action( 'wp_head', 'coastal_kitchen_generate_structured_data' );