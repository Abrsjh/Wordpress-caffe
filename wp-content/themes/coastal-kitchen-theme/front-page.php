<?php
/**
 * The template for displaying the homepage
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#front-page-display
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();

// Get section order from customizer
$section_order = get_theme_mod( 'coastal_kitchen_section_order', 'about,menu,testimonials,events' );
$sections = explode( ',', $section_order );

// Hero section - Always first
?>

<div id="primary" class="content-area full-width">
	<main id="main" class="site-main">

		<?php
		// Hero Section
		$hero_image = get_theme_mod( 'coastal_kitchen_hero_image', get_stylesheet_directory_uri() . '/images/hero-default.jpg' );
		$hero_title = get_theme_mod( 'coastal_kitchen_hero_title', __( 'Coastal Kitchen Bistro', 'coastal-kitchen' ) );
		$hero_subtitle = get_theme_mod( 'coastal_kitchen_hero_subtitle', __( 'Modern American Cuisine with Fresh Seafood Specialties', 'coastal-kitchen' ) );
		$hero_cta_text = get_theme_mod( 'coastal_kitchen_hero_cta_text', __( 'View Our Menu', 'coastal-kitchen' ) );
		$hero_cta_url = get_theme_mod( 'coastal_kitchen_hero_cta_url', home_url( '/menu/' ) );
		$hero_secondary_cta_text = get_theme_mod( 'coastal_kitchen_hero_secondary_cta_text', __( 'Book a Table', 'coastal-kitchen' ) );
		$hero_secondary_cta_url = get_theme_mod( 'coastal_kitchen_hero_secondary_cta_url', home_url( '/reservations/' ) );
		?>

		<section class="hero-section" style="background-image: url('<?php echo esc_url( $hero_image ); ?>');">
			<div class="hero-content">
				<h1 class="hero-title"><?php echo esc_html( $hero_title ); ?></h1>
				<p class="hero-subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
				<div class="hero-buttons">
					<a href="<?php echo esc_url( $hero_cta_url ); ?>" class="btn btn-primary hero-primary-cta"><?php echo esc_html( $hero_cta_text ); ?></a>
					<a href="<?php echo esc_url( $hero_secondary_cta_url ); ?>" class="btn btn-secondary hero-secondary-cta"><?php echo esc_html( $hero_secondary_cta_text ); ?></a>
				</div>
			</div>
		</section>

		<?php
		// Loop through the ordered sections
		foreach ( $sections as $section ) {
			$section = trim( $section );
			
			// About Section
			if ( 'about' === $section && get_theme_mod( 'coastal_kitchen_show_about_section', true ) ) {
				// Get about page content if it exists
				$about_page = get_page_by_path( 'about' );
				$about_content = '';
				$about_image = '';
				
				if ( $about_page ) {
					$about_content = apply_filters( 'the_content', $about_page->post_content );
					$about_image = get_the_post_thumbnail_url( $about_page->ID, 'large' );
				}
				
				// Use ACF fields if available
				if ( function_exists( 'get_field' ) ) {
					$about_title = get_field( 'about_title', 'option' ) ? get_field( 'about_title', 'option' ) : __( 'About Coastal Kitchen Bistro', 'coastal-kitchen' );
					$about_content = get_field( 'about_content', 'option' ) ? get_field( 'about_content', 'option' ) : $about_content;
					$about_image = get_field( 'about_image', 'option' ) ? get_field( 'about_image', 'option' ) : $about_image;
				} else {
					$about_title = __( 'About Coastal Kitchen Bistro', 'coastal-kitchen' );
				}
				
				// Fallback content if no page or ACF
				if ( empty( $about_content ) ) {
					$about_content = '<p>' . __( 'Welcome to Coastal Kitchen Bistro, where we serve modern American cuisine with a focus on fresh, locally-sourced seafood. Our waterfront location provides the perfect backdrop for an exceptional dining experience, whether you\'re joining us for a casual lunch or a special dinner celebration.', 'coastal-kitchen' ) . '</p>';
					$about_content .= '<p>' . __( 'Our culinary team is passionate about creating dishes that highlight the flavors of the season, partnering with local farmers, fishermen, and artisans to bring you the very best our region has to offer. From our craft cocktails to our house-made desserts, every detail is thoughtfully curated to ensure a memorable dining experience.', 'coastal-kitchen' ) . '</p>';
				}
				
				// Fallback image if none provided
				if ( empty( $about_image ) ) {
					$about_image = get_stylesheet_directory_uri() . '/images/about-default.jpg';
				}
				?>
				
				<section id="about" class="about-section" data-aos="fade-up">
					<div class="container">
						<div class="about-container">
							<div class="about-image">
								<img src="<?php echo esc_url( $about_image ); ?>" alt="<?php echo esc_attr( $about_title ); ?>" loading="lazy">
							</div>
							<div class="about-content">
								<h2><?php echo esc_html( $about_title ); ?></h2>
								<?php echo wp_kses_post( $about_content ); ?>
								<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Learn More', 'coastal-kitchen' ); ?></a>
							</div>
						</div>
					</div>
				</section>
				
			<?php
			}
			
			// Menu Section
			elseif ( 'menu' === $section && get_theme_mod( 'coastal_kitchen_show_menu_section', true ) ) {
				$featured_count = get_theme_mod( 'coastal_kitchen_featured_menu_count', 6 );
				?>
				
				<section id="menu" class="menu-section" data-aos="fade-up">
					<div class="container">
						<div class="section-header">
							<h2 class="section-title"><?php esc_html_e( 'Our Menu', 'coastal-kitchen' ); ?></h2>
							<p class="section-subtitle"><?php esc_html_e( 'Discover our seasonal specialties', 'coastal-kitchen' ); ?></p>
						</div>
						
						<?php echo coastal_kitchen_render_menu_tabs(); ?>
						
						<div class="menu-footer">
							<a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'View Full Menu', 'coastal-kitchen' ); ?></a>
						</div>
					</div>
				</section>
				
			<?php
			}
			
			// Testimonials Section
			elseif ( 'testimonials' === $section && get_theme_mod( 'coastal_kitchen_show_testimonials_section', true ) ) {
				?>
				
				<section id="testimonials" class="testimonials-section" data-aos="fade-up">
					<div class="container">
						<div class="section-header">
							<h2 class="section-title"><?php esc_html_e( 'What Our Guests Say', 'coastal-kitchen' ); ?></h2>
						</div>
						
						<div class="testimonials-container">
							<?php echo coastal_kitchen_render_testimonials(); ?>
						</div>
					</div>
				</section>
				
			<?php
			}
			
			// Events Section
			elseif ( 'events' === $section && get_theme_mod( 'coastal_kitchen_show_events_section', true ) ) {
				?>
				
				<section id="events" class="events-section" data-aos="fade-up">
					<div class="container">
						<div class="section-header">
							<h2 class="section-title"><?php esc_html_e( 'Upcoming Events', 'coastal-kitchen' ); ?></h2>
							<p class="section-subtitle"><?php esc_html_e( 'Join us for special occasions and culinary experiences', 'coastal-kitchen' ); ?></p>
						</div>
						
						<?php echo coastal_kitchen_render_upcoming_events( 3 ); ?>
						
						<div class="events-footer">
							<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'View All Events', 'coastal-kitchen' ); ?></a>
						</div>
					</div>
				</section>
				
			<?php
			}
		}
		?>
		
		<!-- Contact & Reservation Section -->
		<section id="contact" class="contact-section" data-aos="fade-up">
			<div class="container">
				<div class="contact-container">
					<div class="contact-info">
						<h2><?php esc_html_e( 'Contact Information', 'coastal-kitchen' ); ?></h2>
						<?php coastal_kitchen_contact_info(); ?>
						
						<div class="opening-hours-container">
							<h3><?php esc_html_e( 'Opening Hours', 'coastal-kitchen' ); ?></h3>
							<?php coastal_kitchen_opening_hours(); ?>
						</div>
						
						<div class="contact-social">
							<?php coastal_kitchen_social_links(); ?>
						</div>
					</div>
					
					<div class="reservation-form-container">
						<h2><?php esc_html_e( 'Make a Reservation', 'coastal-kitchen' ); ?></h2>
						<p><?php esc_html_e( 'Book your table online or call us directly', 'coastal-kitchen' ); ?></p>
						
						<?php if ( shortcode_exists( 'setmore_booking' ) ) : ?>
							<?php echo do_shortcode( '[setmore_booking]' ); ?>
						<?php else : ?>
							<div class="setmore-booking-container">
								<div id="setmore-booking-widget" data-setmore-id="your-setmore-id"></div>
								<script id="setmore_script" type="text/javascript" src="https://my.setmore.com/webapp/js/src/others/setmore_iframe.js"></script>
							</div>
						<?php endif; ?>
						
						<div class="reservation-or-divider">
							<span><?php esc_html_e( 'OR', 'coastal-kitchen' ); ?></span>
						</div>
						
						<a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn-secondary btn-block"><?php esc_html_e( 'Book Through Our Website', 'coastal-kitchen' ); ?></a>
					</div>
				</div>
			</div>
		</section>
		
		<!-- Map Section -->
		<section id="location" class="map-section">
			<?php
			$address = '';
			if ( function_exists( 'get_field' ) ) {
				$address = get_field( 'restaurant_address', 'option' );
			}
			
			if ( ! empty( $address ) ) {
				$address_url = urlencode( $address );
				$map_url = "https://maps.google.com/maps?q={$address_url}&output=embed";
				?>
				<div class="map-container">
					<iframe src="<?php echo esc_url( $map_url ); ?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
				<?php
			}
			?>
		</section>

	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
</kodu_content>