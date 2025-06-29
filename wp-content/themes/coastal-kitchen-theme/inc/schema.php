<?php
/**
 * Schema.org structured data implementation for Coastal Kitchen Bistro theme
 *
 * @package Coastal_Kitchen_Bistro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Initialize the schema functionality.
 */
function coastal_kitchen_schema_init() {
	add_action( 'wp_head', 'coastal_kitchen_output_schema' );
}
add_action( 'after_setup_theme', 'coastal_kitchen_schema_init' );

/**
 * Output schema markup in the head.
 */
function coastal_kitchen_output_schema() {
	// Skip schema output on admin, search, 404, or if requested.
	if ( is_admin() || is_search() || is_404() || apply_filters( 'coastal_kitchen_disable_schema', false ) ) {
		return;
	}

	// Get schema data based on page type.
	$schema = coastal_kitchen_get_schema_data();

	// Output the schema if we have data.
	if ( ! empty( $schema ) ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}

/**
 * Get schema data based on the current page.
 *
 * @return array Schema data array.
 */
function coastal_kitchen_get_schema_data() {
	$schema = array();

	// Homepage schema.
	if ( is_front_page() ) {
		$schema = coastal_kitchen_get_restaurant_schema();
	}
	// Single post schema.
	elseif ( is_singular( 'post' ) ) {
		$schema = coastal_kitchen_get_article_schema();
	}
	// Menu item schema.
	elseif ( is_singular( 'menu_item' ) ) {
		$schema = coastal_kitchen_get_menu_item_schema();
	}
	// Menu archive schema.
	elseif ( is_post_type_archive( 'menu_item' ) || is_page_template( 'templates/template-menu.php' ) ) {
		$schema = coastal_kitchen_get_menu_schema();
	}
	// Event schema.
	elseif ( is_singular( 'event' ) ) {
		$schema = coastal_kitchen_get_event_schema();
	}
	// Event archive schema.
	elseif ( is_post_type_archive( 'event' ) ) {
		$schema = coastal_kitchen_get_event_series_schema();
	}
	// Staff schema.
	elseif ( is_singular( 'staff' ) ) {
		$schema = coastal_kitchen_get_person_schema();
	}
	// Testimonial schema.
	elseif ( is_singular( 'testimonial' ) ) {
		$schema = coastal_kitchen_get_review_schema();
	}
	// Testimonial archive schema.
	elseif ( is_post_type_archive( 'testimonial' ) ) {
		$schema = coastal_kitchen_get_review_aggregate_schema();
	}
	// About page schema.
	elseif ( is_page_template( 'templates/template-about.php' ) ) {
		$schema = coastal_kitchen_get_about_schema();
	}
	// Contact page schema.
	elseif ( is_page_template( 'templates/template-contact.php' ) ) {
		$schema = coastal_kitchen_get_contact_schema();
	}
	// Reservation page schema.
	elseif ( is_page_template( 'templates/template-reservation.php' ) ) {
		$schema = coastal_kitchen_get_reservation_schema();
	}
	// Blog page schema.
	elseif ( is_page_template( 'templates/template-blog.php' ) ) {
		$schema = coastal_kitchen_get_blog_schema();
	}
	// Default page schema.
	elseif ( is_page() ) {
		$schema = coastal_kitchen_get_webpage_schema();
	}

	return apply_filters( 'coastal_kitchen_schema_data', $schema );
}

/**
 * Get restaurant schema for the homepage.
 *
 * @return array Restaurant schema data.
 */
function coastal_kitchen_get_restaurant_schema() {
	// Get site and restaurant details.
	$name = get_bloginfo( 'name' );
	$description = get_bloginfo( 'description' );
	$url = home_url( '/' );
	$logo_url = coastal_kitchen_get_site_logo_url();
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Restaurant',
		'name' => $name,
		'description' => $description ?: 'Modern American restaurant with seafood specialties, featuring fresh local ingredients, waterfront views, and craft cocktails.',
		'url' => $url,
		'telephone' => '+12065551234',
		'priceRange' => '$$$',
		'servesCuisine' => array( 'American', 'Seafood', 'Farm-to-Table' ),
		'address' => array(
			'@type' => 'PostalAddress',
			'streetAddress' => '123 Oceanfront Ave',
			'addressLocality' => 'Seattle',
			'addressRegion' => 'WA',
			'postalCode' => '98101',
			'addressCountry' => 'US',
		),
		'menu' => home_url( '/menu/' ),
		'acceptsReservations' => 'True',
	);
	
	// Add logo if available.
	if ( $logo_url ) {
		$schema['logo'] = array(
			'@type' => 'ImageObject',
			'url' => $logo_url,
		);
		
		$schema['image'] = $logo_url;
	}
	
	// Add geo coordinates.
	$schema['geo'] = array(
		'@type' => 'GeoCoordinates',
		'latitude' => '47.6155351',
		'longitude' => '-122.3506839',
	);
	
	// Add opening hours.
	$schema['openingHoursSpecification'] = array(
		array(
			'@type' => 'OpeningHoursSpecification',
			'dayOfWeek' => 'Monday',
			'opens' => '11:30',
			'closes' => '21:00',
		),
		array(
			'@type' => 'OpeningHoursSpecification',
			'dayOfWeek' => 'Tuesday',
			'opens' => '11:30',
			'closes' => '21:00',
		),
		array(
			'@type' => 'OpeningHoursSpecification',
			'dayOfWeek' => 'Wednesday',
			'opens' => '11:30',
			'closes' => '21:00',
		),
		array(
			'@type' => 'OpeningHoursSpecification',
			'dayOfWeek' => 'Thursday',
			'opens' => '11:30',
			'closes' => '22:00',
		),
		array(
			'@type' => 'OpeningHoursSpecification',
			'dayOfWeek' => 'Friday',
			'opens' => '11:30',
			'closes' => '23:00',
		),
		array(
			'@type' => 'OpeningHoursSpecification',
			'dayOfWeek' => 'Saturday',
			'opens' => '10:00',
			'closes' => '23:00',
		),
		array(
			'@type' => 'OpeningHoursSpecification',
			'dayOfWeek' => 'Sunday',
			'opens' => '10:00',
			'closes' => '21:00',
		),
	);
	
	// Add reservation action.
	$schema['potentialAction'] = array(
		'@type' => 'ReserveAction',
		'target' => array(
			'@type' => 'EntryPoint',
			'urlTemplate' => home_url( '/reservations/' ),
			'inLanguage' => 'en-US',
			'actionPlatform' => array(
				'http://schema.org/DesktopWebPlatform',
				'http://schema.org/IOSPlatform',
				'http://schema.org/AndroidPlatform',
			),
		),
		'result' => array(
			'@type' => 'Reservation',
			'name' => 'Reservation',
		),
	);
	
	return $schema;
}

/**
 * Get article schema for blog posts.
 *
 * @return array Article schema data.
 */
function coastal_kitchen_get_article_schema() {
	$post_id = get_the_ID();
	$post = get_post( $post_id );
	
	if ( ! $post ) {
		return array();
	}
	
	$title = get_the_title( $post_id );
	$excerpt = get_the_excerpt( $post_id );
	$permalink = get_permalink( $post_id );
	$published_date = get_the_date( 'c', $post_id );
	$modified_date = get_the_modified_date( 'c', $post_id );
	
	// Get author information.
	$author_id = $post->post_author;
	$author_name = get_the_author_meta( 'display_name', $author_id );
	
	// Get featured image.
	$image_url = '';
	if ( has_post_thumbnail( $post_id ) ) {
		$image_url = get_the_post_thumbnail_url( $post_id, 'full' );
	}
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'BlogPosting',
		'headline' => $title,
		'description' => $excerpt,
		'url' => $permalink,
		'datePublished' => $published_date,
		'dateModified' => $modified_date,
		'author' => array(
			'@type' => 'Person',
			'name' => $author_name,
		),
		'publisher' => array(
			'@type' => 'Organization',
			'name' => get_bloginfo( 'name' ),
			'logo' => array(
				'@type' => 'ImageObject',
				'url' => coastal_kitchen_get_site_logo_url(),
			),
		),
		'mainEntityOfPage' => array(
			'@type' => 'WebPage',
			'@id' => $permalink,
		),
	);
	
	// Add image if available.
	if ( $image_url ) {
		$schema['image'] = array(
			'@type' => 'ImageObject',
			'url' => $image_url,
		);
	}
	
	return $schema;
}

/**
 * Get menu item schema for single menu items.
 *
 * @return array Menu item schema data.
 */
function coastal_kitchen_get_menu_item_schema() {
	$post_id = get_the_ID();
	$title = get_the_title( $post_id );
	$description = get_the_excerpt( $post_id );
	$permalink = get_permalink( $post_id );
	
	// Get menu item details from ACF if available.
	$price = '';
	$image_url = '';
	$ingredients = array();
	$dietary_info = array();
	
	if ( function_exists( 'get_field' ) ) {
		$price = get_field( 'price', $post_id );
		$ingredients_text = get_field( 'ingredients', $post_id );
		
		if ( $ingredients_text ) {
			$ingredients = explode( ',', $ingredients_text );
			$ingredients = array_map( 'trim', $ingredients );
		}
		
		// Get dietary information.
		$is_vegetarian = get_field( 'vegetarian', $post_id );
		$is_vegan = get_field( 'vegan', $post_id );
		$is_gluten_free = get_field( 'gluten_free', $post_id );
		
		if ( $is_vegetarian ) {
			$dietary_info[] = 'Vegetarian';
		}
		
		if ( $is_vegan ) {
			$dietary_info[] = 'Vegan';
		}
		
		if ( $is_gluten_free ) {
			$dietary_info[] = 'Gluten-Free';
		}
	}
	
	// Get featured image.
	if ( has_post_thumbnail( $post_id ) ) {
		$image_url = get_the_post_thumbnail_url( $post_id, 'full' );
	}
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'MenuItem',
		'name' => $title,
		'description' => $description,
		'url' => $permalink,
		'menuAddOn' => $ingredients,
	);
	
	// Add price if available.
	if ( $price ) {
		$schema['offers'] = array(
			'@type' => 'Offer',
			'price' => preg_replace( '/[^0-9.]/', '', $price ),
			'priceCurrency' => 'USD',
		);
	}
	
	// Add image if available.
	if ( $image_url ) {
		$schema['image'] = $image_url;
	}
	
	// Add dietary information if available.
	if ( ! empty( $dietary_info ) ) {
		$schema['suitableForDiet'] = array_map( function( $diet ) {
			return array(
				'@type' => 'RestrictedDiet',
				'name' => $diet,
			);
		}, $dietary_info );
	}
	
	return $schema;
}

/**
 * Get menu schema for the menu archive page.
 *
 * @return array Menu schema data.
 */
function coastal_kitchen_get_menu_schema() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Menu',
		'name' => 'Coastal Kitchen Bistro Menu',
		'description' => 'Our menu features modern American cuisine with seafood specialties using fresh, locally-sourced ingredients.',
		'url' => home_url( '/menu/' ),
		'provider' => array(
			'@type' => 'Restaurant',
			'name' => get_bloginfo( 'name' ),
			'url' => home_url( '/' ),
		),
		'hasMenuSection' => array(),
	);
	
	// Get menu sections and items if menu_category taxonomy exists.
	if ( taxonomy_exists( 'menu_category' ) ) {
		$menu_sections = get_terms( array(
			'taxonomy' => 'menu_category',
			'hide_empty' => true,
		) );
		
		if ( ! empty( $menu_sections ) && ! is_wp_error( $menu_sections ) ) {
			foreach ( $menu_sections as $section ) {
				$section_schema = array(
					'@type' => 'MenuSection',
					'name' => $section->name,
					'description' => $section->description,
					'url' => get_term_link( $section ),
					'hasMenuItem' => array(),
				);
				
				// Get menu items in this section.
				$menu_items = get_posts( array(
					'post_type' => 'menu_item',
					'posts_per_page' => 10,
					'tax_query' => array(
						array(
							'taxonomy' => 'menu_category',
							'field' => 'term_id',
							'terms' => $section->term_id,
						),
					),
				) );
				
				if ( ! empty( $menu_items ) ) {
					foreach ( $menu_items as $item ) {
						$price = '';
						
						if ( function_exists( 'get_field' ) ) {
							$price = get_field( 'price', $item->ID );
						}
						
						$item_schema = array(
							'@type' => 'MenuItem',
							'name' => $item->post_title,
							'description' => get_the_excerpt( $item->ID ),
							'url' => get_permalink( $item->ID ),
						);
						
						// Add price if available.
						if ( $price ) {
							$item_schema['offers'] = array(
								'@type' => 'Offer',
								'price' => preg_replace( '/[^0-9.]/', '', $price ),
								'priceCurrency' => 'USD',
							);
						}
						
						$section_schema['hasMenuItem'][] = $item_schema;
					}
				}
				
				$schema['hasMenuSection'][] = $section_schema;
			}
		}
	}
	
	return $schema;
}

/**
 * Get event schema for single events.
 *
 * @return array Event schema data.
 */
function coastal_kitchen_get_event_schema() {
	$post_id = get_the_ID();
	$title = get_the_title( $post_id );
	$description = get_the_excerpt( $post_id );
	$permalink = get_permalink( $post_id );
	
	// Get event details from ACF if available.
	$event_date = '';
	$event_time = '';
	$event_location = '';
	$event_price = '';
	
	if ( function_exists( 'get_field' ) ) {
		$event_date = get_field( 'event_date', $post_id );
		$event_time = get_field( 'event_time', $post_id );
		$event_location = get_field( 'event_location', $post_id );
		$event_price = get_field( 'event_price', $post_id );
	}
	
	// Format start date and time.
	$start_date = '';
	if ( $event_date ) {
		$start_date = date( 'c', strtotime( $event_date . ' ' . $event_time ) );
	}
	
	// Get featured image.
	$image_url = '';
	if ( has_post_thumbnail( $post_id ) ) {
		$image_url = get_the_post_thumbnail_url( $post_id, 'full' );
	}
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Event',
		'name' => $title,
		'description' => $description,
		'url' => $permalink,
		'organizer' => array(
			'@type' => 'Organization',
			'name' => get_bloginfo( 'name' ),
			'url' => home_url( '/' ),
		),
		'location' => array(
			'@type' => 'Place',
			'name' => $event_location ?: get_bloginfo( 'name' ),
			'address' => array(
				'@type' => 'PostalAddress',
				'streetAddress' => '123 Oceanfront Ave',
				'addressLocality' => 'Seattle',
				'addressRegion' => 'WA',
				'postalCode' => '98101',
				'addressCountry' => 'US',
			),
		),
	);
	
	// Add start date if available.
	if ( $start_date ) {
		$schema['startDate'] = $start_date;
	}
	
	// Add image if available.
	if ( $image_url ) {
		$schema['image'] = $image_url;
	}
	
	// Add price if available.
	if ( $event_price ) {
		$price_value = preg_replace( '/[^0-9.]/', '', $event_price );
		
		if ( $price_value ) {
			$schema['offers'] = array(
				'@type' => 'Offer',
				'price' => $price_value,
				'priceCurrency' => 'USD',
			);
		}
	}
	
	return $schema;
}

/**
 * Get review schema for testimonials.
 *
 * @return array Review schema data.
 */
function coastal_kitchen_get_review_schema() {
	$post_id = get_the_ID();
	$title = get_the_title( $post_id );
	$content = get_the_content( null, false, $post_id );
	$permalink = get_permalink( $post_id );
	
	// Get testimonial details from ACF if available.
	$rating = 5; // Default rating.
	$customer_name = '';
	$date = '';
	
	if ( function_exists( 'get_field' ) ) {
		$rating_field = get_field( 'rating', $post_id );
		if ( $rating_field ) {
			$rating = intval( $rating_field );
		}
		
		$customer_name = get_field( 'customer_name', $post_id );
		$date = get_field( 'date', $post_id );
	}
	
	if ( ! $customer_name ) {
		$customer_name = $title;
	}
	
	if ( ! $date ) {
		$date = get_the_date( 'Y-m-d', $post_id );
	}
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Review',
		'reviewBody' => strip_tags( $content ),
		'url' => $permalink,
		'datePublished' => date( 'c', strtotime( $date ) ),
		'author' => array(
			'@type' => 'Person',
			'name' => $customer_name,
		),
		'itemReviewed' => array(
			'@type' => 'Restaurant',
			'name' => get_bloginfo( 'name' ),
			'url' => home_url( '/' ),
		),
		'reviewRating' => array(
			'@type' => 'Rating',
			'ratingValue' => $rating,
			'bestRating' => '5',
		),
	);
	
	return $schema;
}

/**
 * Get review aggregate schema for testimonials archive.
 *
 * @return array Review aggregate schema data.
 */
function coastal_kitchen_get_review_aggregate_schema() {
	// Get overall rating from testimonials.
	$args = array(
		'post_type' => 'testimonial',
		'posts_per_page' => -1,
		'fields' => 'ids',
	);
	
	$testimonials = get_posts( $args );
	$total_rating = 0;
	$rating_count = 0;
	
	if ( $testimonials && function_exists( 'get_field' ) ) {
		foreach ( $testimonials as $testimonial_id ) {
			$rating = get_field( 'rating', $testimonial_id );
			if ( $rating ) {
				$total_rating += $rating;
				$rating_count++;
			}
		}
	}
	
	$average_rating = $rating_count > 0 ? round( $total_rating / $rating_count, 1 ) : 5;
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Restaurant',
		'name' => get_bloginfo( 'name' ),
		'url' => home_url( '/' ),
		'address' => array(
			'@type' => 'PostalAddress',
			'streetAddress' => '123 Oceanfront Ave',
			'addressLocality' => 'Seattle',
			'addressRegion' => 'WA',
			'postalCode' => '98101',
			'addressCountry' => 'US',
		),
		'telephone' => '+12065551234',
		'aggregateRating' => array(
			'@type' => 'AggregateRating',
			'ratingValue' => (string) $average_rating,
			'reviewCount' => (string) $rating_count,
		),
	);
	
	return $schema;
}

/**
 * Get about page schema.
 *
 * @return array About page schema data.
 */
function coastal_kitchen_get_about_schema() {
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Restaurant',
		'name' => get_bloginfo( 'name' ),
		'description' => 'Modern American restaurant with seafood specialties, featuring fresh local ingredients, waterfront views, and craft cocktails in Seattle.',
		'url' => home_url( '/' ),
		'image' => coastal_kitchen_get_site_logo_url(),
		'telephone' => '+12065551234',
		'priceRange' => '$$$',
		'address' => array(
			'@type' => 'PostalAddress',
			'streetAddress' => '123 Oceanfront Ave',
			'addressLocality' => 'Seattle',
			'addressRegion' => 'WA',
			'postalCode' => '98101',
			'addressCountry' => 'US',
		),
		'servesCuisine' => array( 'American', 'Seafood', 'Farm-to-Table' ),
		'hasMenu' => home_url( '/menu/' ),
		'founder' => array(
			array(
				'@type' => 'Person',
				'name' => 'Michael Reynolds',
				'jobTitle' => 'Executive Chef & Co-Owner',
			),
			array(
				'@type' => 'Person',
				'name' => 'Emily Chen',
				'jobTitle' => 'Co-Owner & General Manager',
			),
		),
		'foundingDate' => '2015',
		'award' => array(
			'Best Seafood Restaurant - Seattle Dining Awards 2023',
			'Sustainable Business Award - Washington Green Business Association 2022',
			'Chef of the Year - Pacific Northwest Culinary Alliance 2021',
			'Best Waterfront Dining - City Magazine Reader\'s Choice 2020',
			'Best New Restaurant - Seattle Eater Awards 2019',
			'Top 10 Farm-to-Table Restaurants - Northwest Food & Wine 2018',
		),
	);
	
	return $schema;
}

/**
 * Get person schema for staff profiles.
 *
 * @return array Person schema data.
 */
function coastal_kitchen_get_person_schema() {
	$post_id = get_the_ID();
	$name = get_the_title( $post_id );
	$bio = get_the_content( null, false, $post_id );
	$permalink = get_permalink( $post_id );
	
	// Get staff details from ACF if available.
	$position = '';
	
	if ( function_exists( 'get_field' ) ) {
		$position = get_field( 'position', $post_id );
	}
	
	// Get featured image.
	$image_url = '';
	if ( has_post_thumbnail( $post_id ) ) {
		$image_url = get_the_post_thumbnail_url( $post_id, 'full' );
	}
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Person',
		'name' => $name,
		'description' => strip_tags( $bio ),
		'url' => $permalink,
		'worksFor' => array(
			'@type' => 'Restaurant',
			'name' => get_bloginfo( 'name' ),
			'url' => home_url( '/' ),
		),
	);
	
	// Add position if available.
	if ( $position ) {
		$schema['jobTitle'] = $position;
	}
	
	// Add image if available.
	if ( $image_url ) {
		$schema['image'] = $image_url;
	}
	
	return $schema;
}

/**
 * Get site logo URL.
 *
 * @return string Site logo URL or empty string if not found.
 */
function coastal_kitchen_get_site_logo_url() {
	$logo_url = '';
	
	// Check for custom logo.
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$logo_data = wp_get_attachment_image_src( $custom_logo_id, 'full' );
		if ( $logo_data ) {
			$logo_url = $logo_data[0];
		}
	}
	
	// If no custom logo, check for site icon.
	if ( ! $logo_url ) {
		$site_icon_id = get_option( 'site_icon' );
		if ( $site_icon_id ) {
			$icon_data = wp_get_attachment_image_src( $site_icon_id, 'full' );
			if ( $icon_data ) {
				$logo_url = $icon_data[0];
			}
		}
	}
	
	// Default to theme logo if available.
	if ( ! $logo_url ) {
		$logo_url = get_theme_file_uri( 'images/logo.png' );
	}
	
	return $logo_url;
}

/**
 * Get contact page schema.
 *
 * @return array Contact page schema data.
 */
function coastal_kitchen_get_contact_schema() {
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Restaurant',
		'name' => get_bloginfo( 'name' ),
		'image' => coastal_kitchen_get_site_logo_url(),
		'@id' => home_url( '/' ),
		'url' => home_url( '/' ),
		'telephone' => '+12065551234',
		'priceRange' => '$$$',
		'address' => array(
			'@type' => 'PostalAddress',
			'streetAddress' => '123 Oceanfront Ave',
			'addressLocality' => 'Seattle',
			'addressRegion' => 'WA',
			'postalCode' => '98101',
			'addressCountry' => 'US',
		),
		'geo' => array(
			'@type' => 'GeoCoordinates',
			'latitude' => '47.6155351',
			'longitude' => '-122.3506839',
		),
	);
	
	return $schema;
}

/**
 * Get reservation page schema.
 *
 * @return array Reservation page schema data.
 */
function coastal_kitchen_get_reservation_schema() {
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'FoodEstablishmentReservation',
		'url' => get_permalink(),
		'reservationFor' => array(
			'@type' => 'Restaurant',
			'name' => get_bloginfo( 'name' ),
			'address' => array(
				'@type' => 'PostalAddress',
				'streetAddress' => '123 Oceanfront Ave',
				'addressLocality' => 'Seattle',
				'addressRegion' => 'WA',
				'postalCode' => '98101',
				'addressCountry' => 'US',
			),
			'telephone' => '+12065551234',
		),
		'provider' => array(
			'@type' => 'Restaurant',
			'name' => get_bloginfo( 'name' ),
			'url' => home_url( '/' ),
		),
	);
	
	return $schema;
}

/**
 * Get blog schema.
 *
 * @return array Blog schema data.
 */
function coastal_kitchen_get_blog_schema() {
	// Get page details.
	$page_id = get_the_ID();
	$title = get_the_title( $page_id ) ?: 'From Our Kitchen';
	$permalink = get_permalink( $page_id );
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Blog',
		'headline' => $title,
		'description' => 'Explore our latest culinary insights, recipes, local ingredient spotlights, and restaurant news.',
		'url' => $permalink,
		'publisher' => array(
			'@type' => 'Organization',
			'name' => get_bloginfo( 'name' ),
			'logo' => array(
				'@type' => 'ImageObject',
				'url' => coastal_kitchen_get_site_logo_url(),
			),
		),
		'mainEntityOfPage' => array(
			'@type' => 'WebPage',
			'@id' => $permalink,
		),
	);
	
	return $schema;
}

/**
 * Get default webpage schema.
 *
 * @return array WebPage schema data.
 */
function coastal_kitchen_get_webpage_schema() {
	// Get page details.
	$page_id = get_the_ID();
	$title = get_the_title( $page_id );
	$description = get_the_excerpt( $page_id );
	$permalink = get_permalink( $page_id );
	
	// Build the schema.
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'WebPage',
		'name' => $title,
		'description' => $description,
		'url' => $permalink,
		'isPartOf' => array(
			'@type' => 'WebSite',
			'name' => get_bloginfo( 'name' ),
			'url' => home_url( '/' ),
		),
		'inLanguage' => get_bloginfo( 'language' ),
		'publisher' => array(
			'@type' => 'Organization',
			'name' => get_bloginfo( 'name' ),
			'logo' => array(
				'@type' => 'ImageObject',
				'url' => coastal_kitchen_get_site_logo_url(),
			),
		),
	);
	
	// Add image if available.
	if ( has_post_thumbnail( $page_id ) ) {
		$schema['primaryImageOfPage'] = array(
			'@type' => 'ImageObject',
			'url' => get_the_post_thumbnail_url( $page_id, 'full' ),
		);
	}
	
	return $schema;
}