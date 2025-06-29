<?php
/**
 * Template Name: Contact Page
 *
 * The template for displaying the contact page with map, form, and business information.
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();
?>

<div id="primary" class="content-area full-width">
	<main id="main" class="site-main">
		
		<?php
		// Get ACF fields if available
		$restaurant_address = '';
		$restaurant_city = '';
		$restaurant_state = '';
		$restaurant_zip = '';
		$restaurant_phone = '';
		$restaurant_email = '';
		$google_maps_embed = '';
		$hours_monday = '';
		$hours_tuesday = '';
		$hours_wednesday = '';
		$hours_thursday = '';
		$hours_friday = '';
		$hours_saturday = '';
		$hours_sunday = '';
		$special_notes = '';
		$parking_info = '';
		$public_transport = '';
		
		if ( function_exists( 'get_field' ) ) {
			// Contact information
			$restaurant_address = get_field( 'restaurant_address', 'option' );
			$restaurant_city = get_field( 'restaurant_city', 'option' );
			$restaurant_state = get_field( 'restaurant_state', 'option' );
			$restaurant_zip = get_field( 'restaurant_zip', 'option' );
			$restaurant_phone = get_field( 'restaurant_phone', 'option' );
			$restaurant_email = get_field( 'restaurant_email', 'option' );
			$google_maps_embed = get_field( 'google_maps_embed', 'option' );
			
			// Hours
			$hours_monday = get_field( 'hours_monday', 'option' );
			$hours_tuesday = get_field( 'hours_tuesday', 'option' );
			$hours_wednesday = get_field( 'hours_wednesday', 'option' );
			$hours_thursday = get_field( 'hours_thursday', 'option' );
			$hours_friday = get_field( 'hours_friday', 'option' );
			$hours_saturday = get_field( 'hours_saturday', 'option' );
			$hours_sunday = get_field( 'hours_sunday', 'option' );
			
			// Additional information
			$special_notes = get_field( 'special_notes', 'option' );
			$parking_info = get_field( 'parking_info', 'option' );
			$public_transport = get_field( 'public_transport', 'option' );
		}
		
		// Fallback values if ACF is not used or fields are empty
		if ( empty( $restaurant_address ) ) {
			$restaurant_address = '123 Oceanfront Ave';
		}
		if ( empty( $restaurant_city ) ) {
			$restaurant_city = 'Seattle';
		}
		if ( empty( $restaurant_state ) ) {
			$restaurant_state = 'WA';
		}
		if ( empty( $restaurant_zip ) ) {
			$restaurant_zip = '98101';
		}
		if ( empty( $restaurant_phone ) ) {
			$restaurant_phone = '(206) 555-1234';
		}
		if ( empty( $restaurant_email ) ) {
			$restaurant_email = 'info@coastalkitchenbistro.com';
		}
		
		// Default hours if not set
		if ( empty( $hours_monday ) ) {
			$hours_monday = '11:30 AM - 9:00 PM';
		}
		if ( empty( $hours_tuesday ) ) {
			$hours_tuesday = '11:30 AM - 9:00 PM';
		}
		if ( empty( $hours_wednesday ) ) {
			$hours_wednesday = '11:30 AM - 9:00 PM';
		}
		if ( empty( $hours_thursday ) ) {
			$hours_thursday = '11:30 AM - 10:00 PM';
		}
		if ( empty( $hours_friday ) ) {
			$hours_friday = '11:30 AM - 11:00 PM';
		}
		if ( empty( $hours_saturday ) ) {
			$hours_saturday = '10:00 AM - 11:00 PM';
		}
		if ( empty( $hours_sunday ) ) {
			$hours_sunday = '10:00 AM - 9:00 PM';
		}
		
		// Get today's day to highlight in hours
		$today = strtolower( date( 'l' ) );
		?>
		
		<div class="contact-hero">
			<div class="container">
				<div class="contact-hero-content">
					<h1 class="page-title"><?php esc_html_e( 'Contact & Directions', 'coastal-kitchen' ); ?></h1>
					<div class="page-description">
						<?php esc_html_e( 'We look forward to welcoming you to Coastal Kitchen Bistro. Make a reservation, get directions, or send us a message.', 'coastal-kitchen' ); ?>
					</div>
					<div class="contact-hero-cta">
						<a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn-primary">
							<i class="fas fa-calendar-alt" aria-hidden="true"></i>
							<?php esc_html_e( 'Make a Reservation', 'coastal-kitchen' ); ?>
						</a>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $restaurant_phone ) ); ?>" class="btn btn-secondary">
							<i class="fas fa-phone" aria-hidden="true"></i>
							<?php echo esc_html( $restaurant_phone ); ?>
						</a>
					</div>
				</div>
			</div>
		</div><!-- .contact-hero -->
		
		<div class="contact-map-section">
			<div class="container">
				<div class="contact-map-container">
					<?php if ( $google_maps_embed ) : ?>
						<div class="contact-map">
							<?php echo $google_maps_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php else : ?>
						<div class="contact-map">
							<iframe 
								src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2689.2891632041297!2d-122.3506839!3d47.6155351!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54901508d57046f7%3A0x3e8438fcef2d7d0!2sSeattle%2C%20WA%2098101!5e0!3m2!1sen!2sus!4v1625145832787!5m2!1sen!2sus" 
								width="100%" 
								height="450" 
								style="border:0;" 
								allowfullscreen="" 
								loading="lazy"
								title="<?php esc_attr_e( 'Google Map showing the location of Coastal Kitchen Bistro', 'coastal-kitchen' ); ?>">
							</iframe>
						</div>
					<?php endif; ?>
					
					<div class="contact-info-overlay">
						<div class="contact-card">
							<h2 class="contact-card-title"><?php esc_html_e( 'Visit Us', 'coastal-kitchen' ); ?></h2>
							
							<div class="contact-card-content">
								<div class="contact-address">
									<i class="fas fa-map-marker-alt" aria-hidden="true"></i>
									<div>
										<p>
											<?php echo esc_html( $restaurant_address ); ?><br>
											<?php echo esc_html( $restaurant_city . ', ' . $restaurant_state . ' ' . $restaurant_zip ); ?>
										</p>
									</div>
								</div>
								
								<div class="contact-phone">
									<i class="fas fa-phone" aria-hidden="true"></i>
									<div>
										<p>
											<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $restaurant_phone ) ); ?>">
												<?php echo esc_html( $restaurant_phone ); ?>
											</a>
										</p>
									</div>
								</div>
								
								<div class="contact-email">
									<i class="fas fa-envelope" aria-hidden="true"></i>
									<div>
										<p>
											<a href="mailto:<?php echo esc_attr( $restaurant_email ); ?>">
												<?php echo esc_html( $restaurant_email ); ?>
											</a>
										</p>
									</div>
								</div>
								
								<div class="contact-hours-preview">
									<i class="fas fa-clock" aria-hidden="true"></i>
									<div>
										<?php
										$hours_today = '';
										switch ( $today ) {
											case 'monday':
												$hours_today = $hours_monday;
												break;
											case 'tuesday':
												$hours_today = $hours_tuesday;
												break;
											case 'wednesday':
												$hours_today = $hours_wednesday;
												break;
											case 'thursday':
												$hours_today = $hours_thursday;
												break;
											case 'friday':
												$hours_today = $hours_friday;
												break;
											case 'saturday':
												$hours_today = $hours_saturday;
												break;
											case 'sunday':
												$hours_today = $hours_sunday;
												break;
										}
										
										if ( ! empty( $hours_today ) ) :
											/* translators: %s: opening hours for today */
											printf( esc_html__( 'Today: %s', 'coastal-kitchen' ), esc_html( $hours_today ) );
										endif;
										?>
									</div>
								</div>
								
								<div class="contact-card-cta">
									<a href="#hours" class="btn btn-link">
										<?php esc_html_e( 'See All Hours', 'coastal-kitchen' ); ?>
										<i class="fas fa-arrow-right" aria-hidden="true"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .contact-map-section -->
		
		<div class="contact-details-section">
			<div class="container">
				<div class="contact-details-grid">
					<div class="contact-hours" id="hours">
						<div class="section-header">
							<h2><?php esc_html_e( 'Hours of Operation', 'coastal-kitchen' ); ?></h2>
						</div>
						
						<div class="hours-table">
							<div class="hours-row<?php echo 'monday' === $today ? ' today' : ''; ?>">
								<div class="hours-day"><?php esc_html_e( 'Monday', 'coastal-kitchen' ); ?></div>
								<div class="hours-time"><?php echo esc_html( $hours_monday ); ?></div>
							</div>
							
							<div class="hours-row<?php echo 'tuesday' === $today ? ' today' : ''; ?>">
								<div class="hours-day"><?php esc_html_e( 'Tuesday', 'coastal-kitchen' ); ?></div>
								<div class="hours-time"><?php echo esc_html( $hours_tuesday ); ?></div>
							</div>
							
							<div class="hours-row<?php echo 'wednesday' === $today ? ' today' : ''; ?>">
								<div class="hours-day"><?php esc_html_e( 'Wednesday', 'coastal-kitchen' ); ?></div>
								<div class="hours-time"><?php echo esc_html( $hours_wednesday ); ?></div>
							</div>
							
							<div class="hours-row<?php echo 'thursday' === $today ? ' today' : ''; ?>">
								<div class="hours-day"><?php esc_html_e( 'Thursday', 'coastal-kitchen' ); ?></div>
								<div class="hours-time"><?php echo esc_html( $hours_thursday ); ?></div>
							</div>
							
							<div class="hours-row<?php echo 'friday' === $today ? ' today' : ''; ?>">
								<div class="hours-day"><?php esc_html_e( 'Friday', 'coastal-kitchen' ); ?></div>
								<div class="hours-time"><?php echo esc_html( $hours_friday ); ?></div>
							</div>
							
							<div class="hours-row<?php echo 'saturday' === $today ? ' today' : ''; ?>">
								<div class="hours-day"><?php esc_html_e( 'Saturday', 'coastal-kitchen' ); ?></div>
								<div class="hours-time"><?php echo esc_html( $hours_saturday ); ?></div>
							</div>
							
							<div class="hours-row<?php echo 'sunday' === $today ? ' today' : ''; ?>">
								<div class="hours-day"><?php esc_html_e( 'Sunday', 'coastal-kitchen' ); ?></div>
								<div class="hours-time"><?php echo esc_html( $hours_sunday ); ?></div>
							</div>
						</div>
						
						<?php if ( $special_notes ) : ?>
							<div class="hours-notes">
								<?php echo wp_kses_post( $special_notes ); ?>
							</div>
						<?php endif; ?>
					</div>
					
					<div class="contact-directions">
						<div class="section-header">
							<h2><?php esc_html_e( 'Getting Here', 'coastal-kitchen' ); ?></h2>
						</div>
						
						<div class="directions-content">
							<?php if ( $parking_info ) : ?>
								<div class="directions-item">
									<h3>
										<i class="fas fa-car" aria-hidden="true"></i>
										<?php esc_html_e( 'Parking', 'coastal-kitchen' ); ?>
									</h3>
									<div class="directions-text">
										<?php echo wp_kses_post( $parking_info ); ?>
									</div>
								</div>
							<?php else : ?>
								<div class="directions-item">
									<h3>
										<i class="fas fa-car" aria-hidden="true"></i>
										<?php esc_html_e( 'Parking', 'coastal-kitchen' ); ?>
									</h3>
									<div class="directions-text">
										<p><?php esc_html_e( 'Validated parking available in the building garage. Street parking also available (metered until 8pm).', 'coastal-kitchen' ); ?></p>
									</div>
								</div>
							<?php endif; ?>
							
							<?php if ( $public_transport ) : ?>
								<div class="directions-item">
									<h3>
										<i class="fas fa-bus" aria-hidden="true"></i>
										<?php esc_html_e( 'Public Transportation', 'coastal-kitchen' ); ?>
									</h3>
									<div class="directions-text">
										<?php echo wp_kses_post( $public_transport ); ?>
									</div>
								</div>
							<?php else : ?>
								<div class="directions-item">
									<h3>
										<i class="fas fa-bus" aria-hidden="true"></i>
										<?php esc_html_e( 'Public Transportation', 'coastal-kitchen' ); ?>
									</h3>
									<div class="directions-text">
										<p><?php esc_html_e( 'Bus routes 10, 11, and 49 stop within a block. Light rail station is a 5-minute walk.', 'coastal-kitchen' ); ?></p>
									</div>
								</div>
							<?php endif; ?>
							
							<div class="directions-item">
								<h3>
									<i class="fas fa-directions" aria-hidden="true"></i>
									<?php esc_html_e( 'Directions', 'coastal-kitchen' ); ?>
								</h3>
								<div class="directions-text">
									<p><?php esc_html_e( 'Located in downtown Seattle, on the corner of Oceanfront Avenue and Harbor Street.', 'coastal-kitchen' ); ?></p>
									<div class="directions-links">
										<a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo esc_attr( urlencode( $restaurant_address . ', ' . $restaurant_city . ', ' . $restaurant_state . ' ' . $restaurant_zip ) ); ?>" class="btn btn-sm btn-secondary" target="_blank" rel="noopener noreferrer">
											<i class="fas fa-map-marked-alt" aria-hidden="true"></i>
											<?php esc_html_e( 'Get Directions', 'coastal-kitchen' ); ?>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .contact-details-section -->
		
		<div class="contact-form-section">
			<div class="container">
				<div class="contact-form-container">
					<div class="contact-form-content">
						<div class="section-header text-center">
							<h2><?php esc_html_e( 'Contact Us', 'coastal-kitchen' ); ?></h2>
							<p class="section-description">
								<?php esc_html_e( 'Have a question or feedback? We\'d love to hear from you. Fill out the form below and we\'ll get back to you as soon as possible.', 'coastal-kitchen' ); ?>
							</p>
						</div>
						
						<div class="contact-form">
							<?php
							// Check if Contact Form 7 is active
							if ( function_exists( 'wpcf7_contact_form' ) ) {
								// Get contact form by ID or shortcode
								$contact_form_id = 123; // Replace with actual form ID
								echo do_shortcode( '[contact-form-7 id="' . esc_attr( $contact_form_id ) . '"]' );
							} else {
								// Fallback contact form
							?>
								<form id="contact-form" class="contact-form-default" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
									<input type="hidden" name="action" value="submit_contact_form">
									<?php wp_nonce_field( 'contact_form_submission', 'contact_form_nonce' ); ?>
									
									<div class="form-row">
										<div class="form-group half">
											<label for="contact-name"><?php esc_html_e( 'Name', 'coastal-kitchen' ); ?> <span class="required">*</span></label>
											<input type="text" id="contact-name" name="contact-name" required>
										</div>
										
										<div class="form-group half">
											<label for="contact-email"><?php esc_html_e( 'Email', 'coastal-kitchen' ); ?> <span class="required">*</span></label>
											<input type="email" id="contact-email" name="contact-email" required>
										</div>
									</div>
									
									<div class="form-row">
										<div class="form-group half">
											<label for="contact-phone"><?php esc_html_e( 'Phone', 'coastal-kitchen' ); ?></label>
											<input type="tel" id="contact-phone" name="contact-phone">
										</div>
										
										<div class="form-group half">
											<label for="contact-subject"><?php esc_html_e( 'Subject', 'coastal-kitchen' ); ?></label>
											<select id="contact-subject" name="contact-subject">
												<option value="general"><?php esc_html_e( 'General Inquiry', 'coastal-kitchen' ); ?></option>
												<option value="reservation"><?php esc_html_e( 'Reservation Question', 'coastal-kitchen' ); ?></option>
												<option value="private"><?php esc_html_e( 'Private Event', 'coastal-kitchen' ); ?></option>
												<option value="feedback"><?php esc_html_e( 'Feedback', 'coastal-kitchen' ); ?></option>
												<option value="other"><?php esc_html_e( 'Other', 'coastal-kitchen' ); ?></option>
											</select>
										</div>
									</div>
									
									<div class="form-group">
										<label for="contact-message"><?php esc_html_e( 'Message', 'coastal-kitchen' ); ?> <span class="required">*</span></label>
										<textarea id="contact-message" name="contact-message" rows="5" required></textarea>
									</div>
									
									<div class="form-group">
										<div class="consent-checkbox">
											<input type="checkbox" id="contact-consent" name="contact-consent" required>
											<label for="contact-consent">
												<?php esc_html_e( 'I agree to the storage and handling of my data by this website for the purposes of contacting me.', 'coastal-kitchen' ); ?>
											</label>
										</div>
									</div>
									
									<div class="form-submit">
										<button type="submit" class="btn btn-primary">
											<?php esc_html_e( 'Send Message', 'coastal-kitchen' ); ?>
										</button>
									</div>
								</form>
								
								<div id="form-response" class="form-response" style="display: none;"></div>
								
								<script>
								(function($) {
									$(document).ready(function() {
										$('#contact-form').on('submit', function(e) {
											e.preventDefault();
											
											const $form = $(this);
											const $response = $('#form-response');
											
											// Simple validation
											const name = $('#contact-name').val();
											const email = $('#contact-email').val();
											const message = $('#contact-message').val();
											
											if (!name || !email || !message) {
												$response.html('<div class="alert alert-error">Please fill in all required fields.</div>').show();
												return;
											}
											
											// Simulate form submission (would be replaced with AJAX in production)
											$form.find('button[type="submit"]').prop('disabled', true).html('Sending...');
											
											setTimeout(function() {
												$form.hide();
												$response.html('<div class="alert alert-success"><p>Thank you for your message! We will get back to you soon.</p></div>').show();
											}, 1000);
										});
									});
								})(jQuery);
								</script>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .contact-form-section -->
		
		<div class="faq-section">
			<div class="container">
				<div class="section-header text-center">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'coastal-kitchen' ); ?></h2>
				</div>
				
				<div class="faq-grid">
					<div class="faq-item">
						<h3 class="faq-question"><?php esc_html_e( 'Do you take reservations?', 'coastal-kitchen' ); ?></h3>
						<div class="faq-answer">
							<p><?php esc_html_e( 'Yes, we strongly recommend making reservations, especially for dinner and weekends. You can make a reservation online through our website or by calling us directly.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="faq-item">
						<h3 class="faq-question"><?php esc_html_e( 'Is there a dress code?', 'coastal-kitchen' ); ?></h3>
						<div class="faq-answer">
							<p><?php esc_html_e( 'We suggest smart casual attire. While we don\'t enforce a strict dress code, we appreciate when guests dress to enjoy the dining experience.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="faq-item">
						<h3 class="faq-question"><?php esc_html_e( 'Do you accommodate dietary restrictions?', 'coastal-kitchen' ); ?></h3>
						<div class="faq-answer">
							<p><?php esc_html_e( 'Absolutely! Our menu includes vegetarian, vegan, and gluten-free options. Please inform your server about any allergies or dietary restrictions, and our chefs will be happy to accommodate your needs.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="faq-item">
						<h3 class="faq-question"><?php esc_html_e( 'Do you have private dining options?', 'coastal-kitchen' ); ?></h3>
						<div class="faq-answer">
							<p><?php esc_html_e( 'Yes, we offer private dining for special events and gatherings. Our private dining room can accommodate up to 20 guests. For larger groups or full restaurant buyouts, please contact us directly.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="faq-item">
						<h3 class="faq-question"><?php esc_html_e( 'Is there a corkage fee?', 'coastal-kitchen' ); ?></h3>
						<div class="faq-answer">
							<p><?php esc_html_e( 'Yes, we allow guests to bring their own wine with a $25 corkage fee per bottle. Please note that we cannot allow outside wine if we carry the same label in our wine list.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="faq-item">
						<h3 class="faq-question"><?php esc_html_e( 'Do you offer gift cards?', 'coastal-kitchen' ); ?></h3>
						<div class="faq-answer">
							<p><?php esc_html_e( 'Yes, gift cards are available for purchase in-person or by phone. They make a perfect gift for any food lover!', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .faq-section -->
		
		<div class="connect-section">
			<div class="container">
				<div class="connect-content">
					<div class="section-header text-center">
						<h2><?php esc_html_e( 'Connect With Us', 'coastal-kitchen' ); ?></h2>
						<p class="section-description">
							<?php esc_html_e( 'Follow us on social media for the latest news, special events, and behind-the-scenes glimpses of Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?>
						</p>
					</div>
					
					<div class="social-links">
						<?php
						$facebook_url = '';
						$instagram_url = '';
						$twitter_url = '';
						$yelp_url = '';
						
						if ( function_exists( 'get_field' ) ) {
							$facebook_url = get_field( 'facebook_url', 'option' );
							$instagram_url = get_field( 'instagram_url', 'option' );
							$twitter_url = get_field( 'twitter_url', 'option' );
							$yelp_url = get_field( 'yelp_url', 'option' );
						}
						
						// Fallback values
						if ( empty( $facebook_url ) ) {
							$facebook_url = 'https://facebook.com/';
						}
						if ( empty( $instagram_url ) ) {
							$instagram_url = 'https://instagram.com/';
						}
						if ( empty( $twitter_url ) ) {
							$twitter_url = 'https://twitter.com/';
						}
						if ( empty( $yelp_url ) ) {
							$yelp_url = 'https://yelp.com/';
						}
						?>
						
						<a href="<?php echo esc_url( $facebook_url ); ?>" class="social-link facebook" target="_blank" rel="noopener noreferrer">
							<i class="fab fa-facebook-f" aria-hidden="true"></i>
							<span class="screen-reader-text"><?php esc_html_e( 'Facebook', 'coastal-kitchen' ); ?></span>
						</a>
						
						<a href="<?php echo esc_url( $instagram_url ); ?>" class="social-link instagram" target="_blank" rel="noopener noreferrer">
							<i class="fab fa-instagram" aria-hidden="true"></i>
							<span class="screen-reader-text"><?php esc_html_e( 'Instagram', 'coastal-kitchen' ); ?></span>
						</a>
						
						<a href="<?php echo esc_url( $twitter_url ); ?>" class="social-link twitter" target="_blank" rel="noopener noreferrer">
							<i class="fab fa-twitter" aria-hidden="true"></i>
							<span class="screen-reader-text"><?php esc_html_e( 'Twitter', 'coastal-kitchen' ); ?></span>
						</a>
						
						<a href="<?php echo esc_url( $yelp_url ); ?>" class="social-link yelp" target="_blank" rel="noopener noreferrer">
							<i class="fab fa-yelp" aria-hidden="true"></i>
							<span class="screen-reader-text"><?php esc_html_e( 'Yelp', 'coastal-kitchen' ); ?></span>
						</a>
					</div>
					
					<div class="newsletter-signup">
						<h3><?php esc_html_e( 'Join Our Newsletter', 'coastal-kitchen' ); ?></h3>
						<p><?php esc_html_e( 'Subscribe to our newsletter for seasonal menus, special events, and exclusive offers.', 'coastal-kitchen' ); ?></p>
						
						<?php
						// Check if Mailchimp for WP or similar plugin is active
						if ( function_exists( 'mc4wp_show_form' ) ) {
							mc4wp_show_form();
						} else {
							// Fallback newsletter form
						?>
							<form class="newsletter-form" id="newsletter-form">
								<div class="form-group">
									<input type="email" id="newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Your email address', 'coastal-kitchen' ); ?>" required>
									<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Subscribe', 'coastal-kitchen' ); ?></button>
								</div>
								<div class="form-consent">
									<input type="checkbox" id="newsletter-consent" name="consent" required>
									<label for="newsletter-consent">
										<?php esc_html_e( 'I agree to receive email communications from Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?>
									</label>
								</div>
							</form>
							
							<div id="newsletter-response" class="newsletter-response" style="display: none;"></div>
							
							<script>
							(function($) {
								$(document).ready(function() {
									$('#newsletter-form').on('submit', function(e) {
										e.preventDefault();
										
										const $form = $(this);
										const $response = $('#newsletter-response');
										const email = $('#newsletter-email').val();
										
										if (!email) {
											return;
										}
										
										// Simulate form submission (would be replaced with AJAX in production)
										$form.find('button[type="submit"]').prop('disabled', true).html('Subscribing...');
										
										setTimeout(function() {
											$form.hide();
											$response.html('<div class="alert alert-success"><p>Thank you for subscribing to our newsletter!</p></div>').show();
										}, 1000);
									});
								});
							})(jQuery);
							</script>
						<?php } ?>
					</div>
				</div>
			</div>
		</div><!-- .connect-section -->
	</main><!-- #main -->
</div><!-- #primary -->

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Restaurant",
	"name": "Coastal Kitchen Bistro",
	"image": "<?php echo esc_url( get_theme_file_uri( 'images/logo.png' ) ); ?>",
	"@id": "<?php echo esc_url( home_url( '/' ) ); ?>",
	"url": "<?php echo esc_url( home_url( '/' ) ); ?>",
	"telephone": "<?php echo esc_js( $restaurant_phone ); ?>",
	"priceRange": "$$$",
	"address": {
		"@type": "PostalAddress",
		"streetAddress": "<?php echo esc_js( $restaurant_address ); ?>",
		"addressLocality": "<?php echo esc_js( $restaurant_city ); ?>",
		"addressRegion": "<?php echo esc_js( $restaurant_state ); ?>",
		"postalCode": "<?php echo esc_js( $restaurant_zip ); ?>",
		"addressCountry": "US"
	},
	"geo": {
		"@type": "GeoCoordinates",
		"latitude": 47.6155351,
		"longitude": -122.3506839
	},
	"openingHoursSpecification": [
		{
			"@type": "OpeningHoursSpecification",
			"dayOfWeek": "Monday",
			"opens": "<?php echo esc_js( substr( $hours_monday, 0, strpos( $hours_monday, '-' ) - 1 ) ); ?>",
			"closes": "<?php echo esc_js( substr( $hours_monday, strpos( $hours_monday, '-' ) + 2 ) ); ?>"
		},
		{
			"@type": "OpeningHoursSpecification",
			"dayOfWeek": "Tuesday",
			"opens": "<?php echo esc_js( substr( $hours_tuesday, 0, strpos( $hours_tuesday, '-' ) - 1 ) ); ?>",
			"closes": "<?php echo esc_js( substr( $hours_tuesday, strpos( $hours_tuesday, '-' ) + 2 ) ); ?>"
		},
		{
			"@type": "OpeningHoursSpecification",
			"dayOfWeek": "Wednesday",
			"opens": "<?php echo esc_js( substr( $hours_wednesday, 0, strpos( $hours_wednesday, '-' ) - 1 ) ); ?>",
			"closes": "<?php echo esc_js( substr( $hours_wednesday, strpos( $hours_wednesday, '-' ) + 2 ) ); ?>"
		},
		{
			"@type": "OpeningHoursSpecification",
			"dayOfWeek": "Thursday",
			"opens": "<?php echo esc_js( substr( $hours_thursday, 0, strpos( $hours_thursday, '-' ) - 1 ) ); ?>",
			"closes": "<?php echo esc_js( substr( $hours_thursday, strpos( $hours_thursday, '-' ) + 2 ) ); ?>"
		},
		{
			"@type": "OpeningHoursSpecification",
			"dayOfWeek": "Friday",
			"opens": "<?php echo esc_js( substr( $hours_friday, 0, strpos( $hours_friday, '-' ) - 1 ) ); ?>",
			"closes": "<?php echo esc_js( substr( $hours_friday, strpos( $hours_friday, '-' ) + 2 ) ); ?>"
		},
		{
			"@type": "OpeningHoursSpecification",
			"dayOfWeek": "Saturday",
			"opens": "<?php echo esc_js( substr( $hours_saturday, 0, strpos( $hours_saturday, '-' ) - 1 ) ); ?>",
			"closes": "<?php echo esc_js( substr( $hours_saturday, strpos( $hours_saturday, '-' ) + 2 ) ); ?>"
		},
		{
			"@type": "OpeningHoursSpecification",
			"dayOfWeek": "Sunday",
			"opens": "<?php echo esc_js( substr( $hours_sunday, 0, strpos( $hours_sunday, '-' ) - 1 ) ); ?>",
			"closes": "<?php echo esc_js( substr( $hours_sunday, strpos( $hours_sunday, '-' ) + 2 ) ); ?>"
		}
	],
	"menu": "<?php echo esc_url( home_url( '/menu/' ) ); ?>",
	"servesCuisine": ["American", "Seafood", "Farm-to-Table"],
	"acceptsReservations": "True",
	"potentialAction": {
		"@type": "ReserveAction",
		"target": {
			"@type": "EntryPoint",
			"urlTemplate": "<?php echo esc_url( home_url( '/reservations/' ) ); ?>",
			"inLanguage": "en-US",
			"actionPlatform": [
				"http://schema.org/DesktopWebPlatform",
				"http://schema.org/IOSPlatform",
				"http://schema.org/AndroidPlatform"
			]
		},
		"result": {
			"@type": "Reservation",
			"name": "Reservation"
		}
	}
}
</script>

<script>
(function($) {
	$(document).ready(function() {
		// FAQ accordion functionality
		$('.faq-question').on('click', function() {
			$(this).toggleClass('active');
			$(this).next('.faq-answer').slideToggle(300);
		});
	});
})(jQuery);
</script>

<?php
get_footer();
</kodu_content>