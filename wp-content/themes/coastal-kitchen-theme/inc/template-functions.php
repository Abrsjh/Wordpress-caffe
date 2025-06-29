<?php
/**
 * Template functions for Coastal Kitchen Bistro theme
 *
 * @package Coastal_Kitchen_Bistro
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function coastal_kitchen_body_classes_extended( $classes ) {
    // Add class if we're viewing the Customizer
    if ( is_customize_preview() ) {
        $classes[] = 'customizer-preview';
    }

    // Add a class if there is a featured image
    if ( is_singular() && has_post_thumbnail() ) {
        $classes[] = 'has-featured-image';
    }

    // Add class if sidebar is active
    if ( is_active_sidebar( 'sidebar-1' ) && ! is_page_template( 'templates/template-full-width.php' ) ) {
        $classes[] = 'has-sidebar';
    } else {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter( 'body_class', 'coastal_kitchen_body_classes_extended' );

/**
 * Render menu items for a specific category
 *
 * @param string $category The menu category slug
 * @param int $limit The maximum number of items to show (default: -1, show all)
 * @return string HTML output of menu items
 */
function coastal_kitchen_render_menu_items( $category = '', $limit = -1 ) {
    $args = array(
        'post_type'      => 'menu_item',
        'posts_per_page' => $limit,
        'order'          => 'ASC',
        'orderby'        => 'menu_order',
    );

    // Add category filter if provided
    if ( ! empty( $category ) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'menu_category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    $menu_items_query = new WP_Query( $args );
    $output = '';

    if ( $menu_items_query->have_posts() ) {
        $output .= '<div class="menu-items">';

        while ( $menu_items_query->have_posts() ) {
            $menu_items_query->the_post();
            
            // Get ACF fields
            $price = get_field( 'price' ) ? get_field( 'price' ) : '$0.00';
            $ingredients = get_field( 'ingredients' ) ? get_field( 'ingredients' ) : '';
            
            // Get dietary restrictions
            $dietary_terms = get_the_terms( get_the_ID(), 'dietary_restriction' );
            $dietary_icons = '';
            
            if ( $dietary_terms && ! is_wp_error( $dietary_terms ) ) {
                foreach ( $dietary_terms as $term ) {
                    $icon_class = 'fa-circle'; // Default icon
                    
                    // Map dietary restriction to appropriate icon
                    switch ( strtolower( $term->slug ) ) {
                        case 'vegetarian':
                            $icon_class = 'fa-leaf';
                            break;
                        case 'vegan':
                            $icon_class = 'fa-seedling';
                            break;
                        case 'gluten-free':
                            $icon_class = 'fa-wheat-awn-circle-exclamation';
                            break;
                        case 'dairy-free':
                            $icon_class = 'fa-cheese';
                            break;
                        case 'nut-free':
                            $icon_class = 'fa-ban';
                            break;
                        case 'spicy':
                            $icon_class = 'fa-pepper-hot';
                            break;
                    }
                    
                    $dietary_icons .= '<span class="dietary-icon" title="' . esc_attr( $term->name ) . '"><i class="fas ' . esc_attr( $icon_class ) . '" aria-hidden="true"></i><span class="screen-reader-text">' . esc_html( $term->name ) . '</span></span>';
                }
            }
            
            $output .= '<div class="menu-item">';
            
            // If has featured image
            if ( has_post_thumbnail() ) {
                $output .= '<div class="menu-item-image" style="background-image: url(' . esc_url( get_the_post_thumbnail_url( get_the_ID(), 'menu-item-thumbnail' ) ) . ')">';
                $output .= '<a href="' . esc_url( get_permalink() ) . '" class="menu-item-link"><span class="screen-reader-text">' . esc_html( get_the_title() ) . '</span></a>';
                $output .= '</div>';
            }
            
            $output .= '<div class="menu-item-content">';
            $output .= '<h3 class="menu-item-title">' . get_the_title() . '<span class="menu-item-price">' . esc_html( $price ) . '</span></h3>';
            
            if ( $dietary_icons ) {
                $output .= '<div class="menu-item-dietary">' . $dietary_icons . '</div>';
            }
            
            $output .= '<div class="menu-item-description">' . get_the_excerpt() . '</div>';
            
            if ( $ingredients ) {
                $output .= '<div class="menu-item-ingredients"><span class="ingredients-label">Ingredients:</span> ' . esc_html( $ingredients ) . '</div>';
            }
            
            $output .= '<a href="' . esc_url( get_permalink() ) . '" class="menu-item-button btn btn-primary btn-sm">View Details</a>';
            $output .= '</div>'; // End .menu-item-content
            $output .= '</div>'; // End .menu-item
        }
        
        $output .= '</div>'; // End .menu-items
        wp_reset_postdata();
    } else {
        $output .= '<p class="no-menu-items">No menu items found in this category.</p>';
    }
    
    return $output;
}

/**
 * Render menu categories as tabs
 *
 * @param boolean $with_content Whether to include the content sections
 * @return string HTML output of menu tabs
 */
function coastal_kitchen_render_menu_tabs( $with_content = true ) {
    $terms = get_terms( array(
        'taxonomy'   => 'menu_category',
        'hide_empty' => true,
        'orderby'    => 'menu_order',
        'order'      => 'ASC',
    ) );
    
    if ( is_wp_error( $terms ) || empty( $terms ) ) {
        return '<p>No menu categories found.</p>';
    }
    
    $output = '<div class="menu-tabs-wrapper">';
    $output .= '<div class="menu-tabs">';
    
    foreach ( $terms as $index => $term ) {
        $active_class = ( $index === 0 ) ? 'active' : '';
        $output .= '<div class="menu-tab ' . $active_class . '" data-tab="tab-' . esc_attr( $term->slug ) . '">' . esc_html( $term->name ) . '</div>';
    }
    
    $output .= '</div>'; // End .menu-tabs
    
    if ( $with_content ) {
        $output .= '<div class="menu-contents">';
        
        foreach ( $terms as $index => $term ) {
            $active_class = ( $index === 0 ) ? 'active' : '';
            $output .= '<div id="tab-' . esc_attr( $term->slug ) . '" class="menu-content ' . $active_class . '">';
            $output .= '<h2 class="menu-category-title">' . esc_html( $term->name ) . '</h2>';
            
            if ( ! empty( $term->description ) ) {
                $output .= '<div class="menu-category-description">' . wp_kses_post( $term->description ) . '</div>';
            }
            
            $output .= coastal_kitchen_render_menu_items( $term->slug );
            $output .= '</div>'; // End .menu-content
        }
        
        $output .= '</div>'; // End .menu-contents
    }
    
    $output .= '</div>'; // End .menu-tabs-wrapper
    
    return $output;
}

/**
 * Render featured menu items carousel
 *
 * @param int $count Number of items to show
 * @return string HTML output of featured menu items
 */
function coastal_kitchen_render_featured_menu_items( $count = 6 ) {
    $args = array(
        'post_type'      => 'menu_item',
        'posts_per_page' => $count,
        'meta_key'       => 'featured_item',
        'meta_value'     => '1',
    );
    
    $featured_items = new WP_Query( $args );
    
    if ( ! $featured_items->have_posts() ) {
        return '<p>No featured items found.</p>';
    }
    
    $output = '<div class="featured-menu-items">';
    
    while ( $featured_items->have_posts() ) {
        $featured_items->the_post();
        
        // Get ACF fields
        $price = get_field( 'price' ) ? get_field( 'price' ) : '$0.00';
        
        $output .= '<div class="featured-menu-item">';
        
        if ( has_post_thumbnail() ) {
            $output .= '<div class="featured-menu-image">';
            $output .= '<img src="' . esc_url( get_the_post_thumbnail_url( get_the_ID(), 'menu-item-thumbnail' ) ) . '" alt="' . esc_attr( get_the_title() ) . '" loading="lazy">';
            $output .= '</div>';
        }
        
        $output .= '<div class="featured-menu-content">';
        $output .= '<h3 class="featured-menu-title">' . get_the_title() . '</h3>';
        $output .= '<div class="featured-menu-price">' . esc_html( $price ) . '</div>';
        $output .= '<div class="featured-menu-description">' . wp_trim_words( get_the_excerpt(), 15 ) . '</div>';
        $output .= '<a href="' . esc_url( get_permalink() ) . '" class="btn btn-secondary">View Item</a>';
        $output .= '</div>'; // End .featured-menu-content
        
        $output .= '</div>'; // End .featured-menu-item
    }
    
    $output .= '</div>'; // End .featured-menu-items
    
    wp_reset_postdata();
    
    return $output;
}

/**
 * Render staff members grid
 *
 * @param string $department Department slug to filter by (optional)
 * @param int $count Number of staff members to show
 * @return string HTML output of staff members
 */
function coastal_kitchen_render_staff( $department = '', $count = -1 ) {
    $args = array(
        'post_type'      => 'staff',
        'posts_per_page' => $count,
        'order'          => 'ASC',
        'orderby'        => 'menu_order',
    );
    
    // Add department filter if provided
    if ( ! empty( $department ) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'department',
                'field'    => 'slug',
                'terms'    => $department,
            ),
        );
    }
    
    $staff_query = new WP_Query( $args );
    
    if ( ! $staff_query->have_posts() ) {
        return '<p>No staff members found.</p>';
    }
    
    $output = '<div class="staff-grid">';
    
    while ( $staff_query->have_posts() ) {
        $staff_query->the_post();
        
        // Get ACF fields
        $position = get_field( 'position' ) ? get_field( 'position' ) : '';
        $bio = get_field( 'bio' ) ? get_field( 'bio' ) : get_the_excerpt();
        $specialties = get_field( 'specialties' ) ? get_field( 'specialties' ) : '';
        
        $output .= '<div class="staff-member" data-aos="fade-up">';
        
        if ( has_post_thumbnail() ) {
            $output .= '<div class="staff-image">';
            $output .= '<img src="' . esc_url( get_the_post_thumbnail_url( get_the_ID(), 'staff-thumbnail' ) ) . '" alt="' . esc_attr( get_the_title() ) . '" loading="lazy">';
            $output .= '</div>';
        }
        
        $output .= '<div class="staff-content">';
        $output .= '<h3 class="staff-name">' . get_the_title() . '</h3>';
        
        if ( $position ) {
            $output .= '<div class="staff-position">' . esc_html( $position ) . '</div>';
        }
        
        if ( $bio ) {
            $output .= '<div class="staff-bio">' . wp_kses_post( $bio ) . '</div>';
        }
        
        if ( $specialties ) {
            $output .= '<div class="staff-specialties"><strong>Specialties:</strong> ' . esc_html( $specialties ) . '</div>';
        }
        
        $output .= '</div>'; // End .staff-content
        $output .= '</div>'; // End .staff-member
    }
    
    $output .= '</div>'; // End .staff-grid
    
    wp_reset_postdata();
    
    return $output;
}

/**
 * Render upcoming events
 *
 * @param int $count Number of events to show
 * @return string HTML output of upcoming events
 */
function coastal_kitchen_render_upcoming_events( $count = 3 ) {
    $today = date( 'Y-m-d H:i:s' );
    
    $args = array(
        'post_type'      => 'event',
        'posts_per_page' => $count,
        'meta_key'       => 'event_date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => array(
            array(
                'key'     => 'event_date',
                'value'   => $today,
                'compare' => '>=',
                'type'    => 'DATETIME',
            ),
        ),
    );
    
    $events_query = new WP_Query( $args );
    
    if ( ! $events_query->have_posts() ) {
        return '<p>No upcoming events found.</p>';
    }
    
    $output = '<div class="upcoming-events">';
    
    while ( $events_query->have_posts() ) {
        $events_query->the_post();
        
        // Get ACF fields
        $event_date = get_field( 'event_date' );
        $event_time = get_field( 'event_time' );
        $event_location = get_field( 'event_location' );
        $event_capacity = get_field( 'event_capacity' );
        
        // Format date and time
        $formatted_date = '';
        if ( $event_date ) {
            $date_obj = new DateTime( $event_date );
            $formatted_date = $date_obj->format( 'F j, Y' );
        }
        
        $output .= '<div class="event-card" data-aos="fade-up">';
        
        if ( has_post_thumbnail() ) {
            $output .= '<div class="event-image">';
            $output .= '<img src="' . esc_url( get_the_post_thumbnail_url( get_the_ID(), 'medium' ) ) . '" alt="' . esc_attr( get_the_title() ) . '" loading="lazy">';
            $output .= '</div>';
        }
        
        $output .= '<div class="event-content">';
        
        if ( $event_date ) {
            $output .= '<div class="event-date">';
            $output .= '<span class="event-day">' . $date_obj->format( 'j' ) . '</span>';
            $output .= '<span class="event-month">' . $date_obj->format( 'M' ) . '</span>';
            $output .= '</div>';
        }
        
        $output .= '<div class="event-details">';
        $output .= '<h3 class="event-title"><a href="' . esc_url( get_permalink() ) . '">' . get_the_title() . '</a></h3>';
        
        if ( $event_time ) {
            $output .= '<div class="event-time"><i class="far fa-clock" aria-hidden="true"></i> ' . esc_html( $event_time ) . '</div>';
        }
        
        if ( $event_location ) {
            $output .= '<div class="event-location"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> ' . esc_html( $event_location ) . '</div>';
        }
        
        $output .= '<div class="event-excerpt">' . wp_trim_words( get_the_excerpt(), 20 ) . '</div>';
        
        $output .= '<a href="' . esc_url( get_permalink() ) . '" class="btn btn-primary btn-sm">Learn More</a>';
        $output .= '</div>'; // End .event-details
        
        $output .= '</div>'; // End .event-content
        $output .= '</div>'; // End .event-card
    }
    
    $output .= '</div>'; // End .upcoming-events
    
    wp_reset_postdata();
    
    return $output;
}

/**
 * Render testimonials
 *
 * @param int $count Number of testimonials to show
 * @return string HTML output of testimonials
 */
function coastal_kitchen_render_testimonials( $count = 5 ) {
    $args = array(
        'post_type'      => 'testimonial',
        'posts_per_page' => $count,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );
    
    $testimonials_query = new WP_Query( $args );
    
    if ( ! $testimonials_query->have_posts() ) {
        return '<p>No testimonials found.</p>';
    }
    
    $output = '<div class="testimonial-slider">';
    
    while ( $testimonials_query->have_posts() ) {
        $testimonials_query->the_post();
        
        // Get ACF fields
        $customer_name = get_field( 'customer_name' ) ? get_field( 'customer_name' ) : get_the_title();
        $rating = get_field( 'rating' ) ? intval( get_field( 'rating' ) ) : 5;
        $service_type = get_field( 'service_type' ) ? get_field( 'service_type' ) : '';
        
        $output .= '<div class="testimonial-item">';
        
        // Star rating
        if ( $rating > 0 ) {
            $output .= '<div class="testimonial-rating">';
            for ( $i = 1; $i <= 5; $i++ ) {
                if ( $i <= $rating ) {
                    $output .= '<i class="fas fa-star" aria-hidden="true"></i>';
                } else {
                    $output .= '<i class="far fa-star" aria-hidden="true"></i>';
                }
            }
            $output .= '<span class="screen-reader-text">' . esc_html( $rating . ' out of 5 stars' ) . '</span>';
            $output .= '</div>';
        }
        
        $output .= '<div class="testimonial-text">' . get_the_content() . '</div>';
        
        $output .= '<div class="testimonial-author">';
        $output .= '<strong>' . esc_html( $customer_name ) . '</strong>';
        
        if ( $service_type ) {
            $output .= ' <span class="testimonial-service">— ' . esc_html( $service_type ) . '</span>';
        }
        
        $output .= '</div>'; // End .testimonial-author
        
        // If has customer image
        if ( has_post_thumbnail() ) {
            $output .= '<div class="testimonial-image">';
            $output .= get_the_post_thumbnail( get_the_ID(), 'thumbnail', array( 'alt' => esc_attr( $customer_name ) ) );
            $output .= '</div>';
        }
        
        $output .= '</div>'; // End .testimonial-item
    }
    
    $output .= '</div>'; // End .testimonial-slider
    
    wp_reset_postdata();
    
    return $output;
}

/**
 * Render social media links
 */
function coastal_kitchen_social_links() {
    // Check if we have ACF fields available
    if ( ! function_exists( 'get_field' ) ) {
        return;
    }
    
    $facebook = get_field( 'facebook_url', 'option' );
    $twitter = get_field( 'twitter_url', 'option' );
    $instagram = get_field( 'instagram_url', 'option' );
    $yelp = get_field( 'yelp_url', 'option' );
    $tripadvisor = get_field( 'tripadvisor_url', 'option' );
    
    if ( ! $facebook && ! $twitter && ! $instagram && ! $yelp && ! $tripadvisor ) {
        return;
    }
    
    $output = '<div class="social-icons">';
    
    if ( $facebook ) {
        $output .= '<a href="' . esc_url( $facebook ) . '" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f" aria-hidden="true"></i><span class="screen-reader-text">Facebook</span></a>';
    }
    
    if ( $twitter ) {
        $output .= '<a href="' . esc_url( $twitter ) . '" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter" aria-hidden="true"></i><span class="screen-reader-text">Twitter</span></a>';
    }
    
    if ( $instagram ) {
        $output .= '<a href="' . esc_url( $instagram ) . '" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram" aria-hidden="true"></i><span class="screen-reader-text">Instagram</span></a>';
    }
    
    if ( $yelp ) {
        $output .= '<a href="' . esc_url( $yelp ) . '" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fab fa-yelp" aria-hidden="true"></i><span class="screen-reader-text">Yelp</span></a>';
    }
    
    if ( $tripadvisor ) {
        $output .= '<a href="' . esc_url( $tripadvisor ) . '" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fab fa-tripadvisor" aria-hidden="true"></i><span class="screen-reader-text">TripAdvisor</span></a>';
    }
    
    $output .= '</div>'; // End .social-icons
    
    echo $output;
}

/**
 * Render restaurant opening hours
 */
function coastal_kitchen_opening_hours() {
    // Check if we have ACF fields available
    if ( ! function_exists( 'get_field' ) ) {
        return;
    }
    
    $hours = get_field( 'opening_hours', 'option' );
    
    if ( empty( $hours ) || ! is_array( $hours ) ) {
        return;
    }
    
    $days = array(
        'monday'    => 'Monday',
        'tuesday'   => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday'  => 'Thursday',
        'friday'    => 'Friday',
        'saturday'  => 'Saturday',
        'sunday'    => 'Sunday',
    );
    
    $output = '<div class="opening-hours">';
    
    foreach ( $days as $day_key => $day_name ) {
        $output .= '<div class="hours-row">';
        $output .= '<span class="day">' . esc_html( $day_name ) . '</span>';
        
        if ( isset( $hours[ $day_key ] ) && ! empty( $hours[ $day_key ]['open'] ) && ! empty( $hours[ $day_key ]['close'] ) ) {
            $open_time = date( 'g:i A', strtotime( $hours[ $day_key ]['open'] ) );
            $close_time = date( 'g:i A', strtotime( $hours[ $day_key ]['close'] ) );
            $output .= '<span class="hours">' . esc_html( $open_time . ' - ' . $close_time ) . '</span>';
        } else {
            $output .= '<span class="hours closed">Closed</span>';
        }
        
        $output .= '</div>'; // End .hours-row
    }
    
    $output .= '</div>'; // End .opening-hours
    
    echo $output;
}

/**
 * Render restaurant contact info
 */
function coastal_kitchen_contact_info() {
    // Check if we have ACF fields available
    if ( ! function_exists( 'get_field' ) ) {
        return;
    }
    
    $address = get_field( 'restaurant_address', 'option' );
    $phone = get_field( 'restaurant_phone', 'option' );
    $email = get_field( 'restaurant_email', 'option' );
    
    $output = '<div class="contact-details">';
    
    if ( $address ) {
        $output .= '<div class="contact-details-item">';
        $output .= '<div class="contact-details-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></div>';
        $output .= '<div class="contact-details-text">' . wp_kses_post( nl2br( $address ) ) . '</div>';
        $output .= '</div>';
    }
    
    if ( $phone ) {
        $output .= '<div class="contact-details-item">';
        $output .= '<div class="contact-details-icon"><i class="fas fa-phone-alt" aria-hidden="true"></i></div>';
        $output .= '<div class="contact-details-text"><a href="tel:' . esc_attr( preg_replace( '/[^0-9]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a></div>';
        $output .= '</div>';
    }
    
    if ( $email ) {
        $output .= '<div class="contact-details-item">';
        $output .= '<div class="contact-details-icon"><i class="fas fa-envelope" aria-hidden="true"></i></div>';
        $output .= '<div class="contact-details-text"><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></div>';
        $output .= '</div>';
    }
    
    $output .= '</div>'; // End .contact-details
    
    echo $output;
}

/**
 * Render breadcrumbs
 */
function coastal_kitchen_breadcrumbs() {
    // Skip on the front page
    if ( is_front_page() ) {
        return;
    }
    
    $output = '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    $output .= '<ol itemscope itemtype="http://schema.org/BreadcrumbList">';
    
    // Home link
    $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
    $output .= '<a href="' . esc_url( home_url() ) . '" itemprop="item"><span itemprop="name">Home</span></a>';
    $output .= '<meta itemprop="position" content="1" />';
    $output .= '</li>';
    
    if ( is_category() || is_single() ) {
        if ( is_category() ) {
            $category = get_category( get_query_var( 'cat' ) );
            $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
            $output .= '<span itemprop="name">' . esc_html( $category->name ) . '</span>';
            $output .= '<meta itemprop="position" content="2" />';
            $output .= '</li>';
        } elseif ( is_single() ) {
            if ( get_post_type() !== 'post' ) {
                $post_type = get_post_type_object( get_post_type() );
                $archive_link = get_post_type_archive_link( get_post_type() );
                
                $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
                $output .= '<a href="' . esc_url( $archive_link ) . '" itemprop="item"><span itemprop="name">' . esc_html( $post_type->labels->name ) . '</span></a>';
                $output .= '<meta itemprop="position" content="2" />';
                $output .= '</li>';
                
                $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
                $output .= '<span itemprop="name">' . get_the_title() . '</span>';
                $output .= '<meta itemprop="position" content="3" />';
                $output .= '</li>';
            } else {
                $categories = get_the_category();
                if ( ! empty( $categories ) ) {
                    $category = $categories[0];
                    $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
                    $output .= '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '" itemprop="item"><span itemprop="name">' . esc_html( $category->name ) . '</span></a>';
                    $output .= '<meta itemprop="position" content="2" />';
                    $output .= '</li>';
                }
                
                $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
                $output .= '<span itemprop="name">' . get_the_title() . '</span>';
                $output .= '<meta itemprop="position" content="3" />';
                $output .= '</li>';
            }
        }
    } elseif ( is_page() ) {
        if ( $post->post_parent ) {
            $ancestors = get_post_ancestors( $post->ID );
            $ancestors = array_reverse( $ancestors );
            $position = 2;
            
            foreach ( $ancestors as $ancestor ) {
                $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
                $output .= '<a href="' . esc_url( get_permalink( $ancestor ) ) . '" itemprop="item"><span itemprop="name">' . esc_html( get_the_title( $ancestor ) ) . '</span></a>';
                $output .= '<meta itemprop="position" content="' . $position . '" />';
                $output .= '</li>';
                $position++;
            }
            
            $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
            $output .= '<span itemprop="name">' . get_the_title() . '</span>';
            $output .= '<meta itemprop="position" content="' . $position . '" />';
            $output .= '</li>';
        } else {
            $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
            $output .= '<span itemprop="name">' . get_the_title() . '</span>';
            $output .= '<meta itemprop="position" content="2" />';
            $output .= '</li>';
        }
    } elseif ( is_tag() ) {
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<span itemprop="name">Posts Tagged "' . single_tag_title( '', false ) . '"</span>';
        $output .= '<meta itemprop="position" content="2" />';
        $output .= '</li>';
    } elseif ( is_author() ) {
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<span itemprop="name">Author: ' . get_the_author() . '</span>';
        $output .= '<meta itemprop="position" content="2" />';
        $output .= '</li>';
    } elseif ( is_search() ) {
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<span itemprop="name">Search Results for "' . get_search_query() . '"</span>';
        $output .= '<meta itemprop="position" content="2" />';
        $output .= '</li>';
    } elseif ( is_day() ) {
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<a href="' . esc_url( get_year_link( get_the_time( 'Y' ) ) ) . '" itemprop="item"><span itemprop="name">' . get_the_time( 'Y' ) . '</span></a>';
        $output .= '<meta itemprop="position" content="2" />';
        $output .= '</li>';
        
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<a href="' . esc_url( get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ) ) . '" itemprop="item"><span itemprop="name">' . get_the_time( 'F' ) . '</span></a>';
        $output .= '<meta itemprop="position" content="3" />';
        $output .= '</li>';
        
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<span itemprop="name">' . get_the_time( 'd' ) . '</span>';
        $output .= '<meta itemprop="position" content="4" />';
        $output .= '</li>';
    } elseif ( is_month() ) {
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<a href="' . esc_url( get_year_link( get_the_time( 'Y' ) ) ) . '" itemprop="item"><span itemprop="name">' . get_the_time( 'Y' ) . '</span></a>';
        $output .= '<meta itemprop="position" content="2" />';
        $output .= '</li>';
        
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<span itemprop="name">' . get_the_time( 'F' ) . '</span>';
        $output .= '<meta itemprop="position" content="3" />';
        $output .= '</li>';
    } elseif ( is_year() ) {
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<span itemprop="name">' . get_the_time( 'Y' ) . '</span>';
        $output .= '<meta itemprop="position" content="2" />';
        $output .= '</li>';
    } elseif ( is_post_type_archive() ) {
        $post_type = get_post_type_object( get_post_type() );
        $output .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
        $output .= '<span itemprop="name">' . esc_html( $post_type->labels->name ) . '</span>';
        $output .= '<meta itemprop="position" content="2" />';
        $output .= '</li>';
    }
    
    $output .= '</ol>';
    $output .= '</nav>';
    
    echo $output;
}

/**
 * Render pagination for archives
 */
function coastal_kitchen_pagination() {
    if ( is_singular() ) {
        return;
    }
    
    global $wp_query;
    
    // Don't print empty markup if there's only one page
    if ( $wp_query->max_num_pages < 2 ) {
        return;
    }
    
    $paged = get_query_var( 'paged' ) ? intval( get_query_var( 'paged' ) ) : 1;
    $pagenum_link = html_entity_decode( get_pagenum_link() );
    $query_args = array();
    $url_parts = explode( '?', $pagenum_link );
    
    if ( isset( $url_parts[1] ) ) {
        wp_parse_str( $url_parts[1], $query_args );
    }
    
    $pagenum_link = remove_query_arg( array_keys( $query_args ), $pagenum_link );
    $pagenum_link = trailingslashit( $pagenum_link ) . '%_%';
    
    $format = $GLOBALS['wp_rewrite']->using_index_permalinks() && ! strpos( $pagenum_link, 'index.php' ) ? 'index.php/' : '';
    $format .= $GLOBALS['wp_rewrite']->using_permalinks() ? user_trailingslashit( 'page/%#%', 'paged' ) : '?paged=%#%';
    
    // Set up paginated links
    $links = paginate_links( array(
        'base'      => $pagenum_link,
        'format'    => $format,
        'total'     => $wp_query->max_num_pages,
        'current'   => $paged,
        'mid_size'  => 1,
        'add_args'  => array_map( 'urlencode', $query_args ),
        'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i><span class="screen-reader-text">Previous</span>',
        'next_text' => '<span class="screen-reader-text">Next</span><i class="fas fa-chevron-right" aria-hidden="true"></i>',
        'type'      => 'list',
    ) );
    
    if ( $links ) {
        echo '<nav class="pagination-nav" aria-label="Pagination">' . $links . '</nav>';
    }
}