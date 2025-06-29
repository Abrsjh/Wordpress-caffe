<?php
/**
 * Template Name: Reservation Page
 *
 * The template for displaying the reservations page.
 *
 * @link https://developer.wordpress.org/themes/template-files-section/page-template-files/
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();
?>

<div id="primary" class="content-area full-width">
	<main id="main" class="site-main">
		<div class="container">
			<?php
			while ( have_posts() ) :
				the_post();
				?>

				<article id="post-<?php the_ID(); ?>" <?php post_class( 'reservation-page' ); ?>>
					<header class="entry-header">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						
						<?php if ( has_excerpt() ) : ?>
							<div class="entry-subtitle">
								<?php the_excerpt(); ?>
							</div>
						<?php endif; ?>
					</header><!-- .entry-header -->

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="reservation-featured-image">
							<?php the_post_thumbnail( 'full' ); ?>
						</div>
					<?php endif; ?>

					<div class="entry-content">
						<?php
						the_content();
						
						wp_link_pages(
							array(
								'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'coastal-kitchen' ),
								'after'  => '</div>',
							)
						);
						?>
					</div><!-- .entry-content -->

					<div class="reservation-container">
						<div class="reservation-columns">
							<div class="reservation-form-column">
								<div class="reservation-form-wrapper">
									<h2><?php esc_html_e( 'Make a Reservation', 'coastal-kitchen' ); ?></h2>
									
									<?php if ( shortcode_exists( 'setmore_booking' ) ) : ?>
										<div class="setmore-container">
											<?php echo do_shortcode( '[setmore_booking]' ); ?>
										</div>
									<?php else : ?>
										<div class="setmore-booking-container">
											<div id="setmore-booking-widget" data-setmore-id="your-setmore-id"></div>
											<script id="setmore_script" type="text/javascript" src="https://my.setmore.com/webapp/js/src/others/setmore_iframe.js"></script>
										</div>
									<?php endif; ?>
									
									<div class="reservation-or-divider">
										<span><?php esc_html_e( 'OR', 'coastal-kitchen' ); ?></span>
									</div>
									
									<div class="reservation-form">
										<form id="reservation-form" action="#" method="post">
											<div class="form-row">
												<div class="form-group">
													<label for="reservation-date"><?php esc_html_e( 'Date', 'coastal-kitchen' ); ?></label>
													<input type="text" id="reservation-date" name="reservation-date" required>
												</div>
												
												<div class="form-group">
													<label for="reservation-time"><?php esc_html_e( 'Time', 'coastal-kitchen' ); ?></label>
													<input type="text" id="reservation-time" name="reservation-time" required>
												</div>
											</div>
											
											<div class="form-row">
												<div class="form-group">
													<label for="party-size"><?php esc_html_e( 'Party Size', 'coastal-kitchen' ); ?></label>
													<select id="party-size" name="party-size" required>
														<option value=""><?php esc_html_e( 'Select...', 'coastal-kitchen' ); ?></option>
														<?php for ( $i = 1; $i <= 12; $i++ ) : ?>
															<option value="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $i ); ?> <?php echo $i === 1 ? esc_html__( 'Person', 'coastal-kitchen' ) : esc_html__( 'People', 'coastal-kitchen' ); ?></option>
														<?php endfor; ?>
														<option value="13+"><?php esc_html_e( '13+ People (Please Call)', 'coastal-kitchen' ); ?></option>
													</select>
												</div>
											</div>
											
											<div class="form-row">
												<div class="form-group">
													<label for="customer-name"><?php esc_html_e( 'Your Name', 'coastal-kitchen' ); ?></label>
													<input type="text" id="customer-name" name="customer-name" required>
												</div>
											</div>
											
											<div class="form-row">
												<div class="form-group">
													<label for="customer-email"><?php esc_html_e( 'Email', 'coastal-kitchen' ); ?></label>
													<input type="email" id="customer-email" name="customer-email" required>
												</div>
												
												<div class="form-group">
													<label for="customer-phone"><?php esc_html_e( 'Phone', 'coastal-kitchen' ); ?></label>
													<input type="tel" id="customer-phone" name="customer-phone" required>
												</div>
											</div>
											
											<div class="form-row">
												<div class="form-group">
													<label for="special-requests"><?php esc_html_e( 'Special Requests', 'coastal-kitchen' ); ?></label>
													<textarea id="special-requests" name="special-requests" rows="4"></textarea>
													<p class="form-note"><?php esc_html_e( 'Please note that special requests cannot be guaranteed.', 'coastal-kitchen' ); ?></p>
												</div>
											</div>
											
											<div class="form-row">
												<div class="form-group">
													<div class="form-error-message" style="display: none;"></div>
													<button type="submit" class="btn btn-primary btn-block"><?php esc_html_e( 'Request Reservation', 'coastal-kitchen' ); ?></button>
												</div>
											</div>
										</form>
									</div>
								</div><!-- .reservation-form-wrapper -->
							</div><!-- .reservation-form-column -->
							
							<div class="reservation-info-column">
								<div class="reservation-info-wrapper">
									<h2><?php esc_html_e( 'Reservation Information', 'coastal-kitchen' ); ?></h2>
									
									<div class="reservation-info">
										<div class="info-item">
											<div class="info-item-icon">
												<i class="fas fa-clock" aria-hidden="true"></i>
											</div>
											<div class="info-item-text">
												<h3><?php esc_html_e( 'Hours of Operation', 'coastal-kitchen' ); ?></h3>
												<?php coastal_kitchen_opening_hours(); ?>
											</div>
										</div>
										
										<div class="info-item">
											<div class="info-item-icon">
												<i class="fas fa-phone-alt" aria-hidden="true"></i>
											</div>
											<div class="info-item-text">
												<h3><?php esc_html_e( 'Phone Reservations', 'coastal-kitchen' ); ?></h3>
												<?php
												$phone = '';
												if ( function_exists( 'get_field' ) ) {
													$phone = get_field( 'restaurant_phone', 'option' );
												}
												
												if ( $phone ) :
													?>
													<p>
														<a href="tel:<?php echo preg_replace( '/[^0-9]/', '', $phone ); ?>" class="reservation-phone">
															<?php echo esc_html( $phone ); ?>
														</a>
													</p>
												<?php else : ?>
													<p><?php esc_html_e( 'Please call us directly for reservations.', 'coastal-kitchen' ); ?></p>
												<?php endif; ?>
											</div>
										</div>
										
										<div class="info-item">
											<div class="info-item-icon">
												<i class="fas fa-map-marker-alt" aria-hidden="true"></i>
											</div>
											<div class="info-item-text">
												<h3><?php esc_html_e( 'Location', 'coastal-kitchen' ); ?></h3>
												<?php
												$address = '';
												if ( function_exists( 'get_field' ) ) {
													$address = get_field( 'restaurant_address', 'option' );
												}
												
												if ( $address ) :
													echo wp_kses_post( nl2br( $address ) );
												else :
													?>
													<p>123 Oceanfront Ave<br>Seattle, WA 98101</p>
												<?php endif; ?>
											</div>
										</div>
										
										<div class="info-item">
											<div class="info-item-icon">
												<i class="fas fa-utensils" aria-hidden="true"></i>
											</div>
											<div class="info-item-text">
												<h3><?php esc_html_e( 'Large Parties', 'coastal-kitchen' ); ?></h3>
												<p><?php esc_html_e( 'For parties of 13 or more, please call us directly to make a reservation.', 'coastal-kitchen' ); ?></p>
											</div>
										</div>
										
										<div class="info-item">
											<div class="info-item-icon">
												<i class="fas fa-calendar-alt" aria-hidden="true"></i>
											</div>
											<div class="info-item-text">
												<h3><?php esc_html_e( 'Reservation Policy', 'coastal-kitchen' ); ?></h3>
												<p><?php esc_html_e( 'Reservations are held for 15 minutes past the scheduled time, after which they may be released to other guests. Please call if you are running late.', 'coastal-kitchen' ); ?></p>
											</div>
										</div>
									</div><!-- .reservation-info -->
								</div><!-- .reservation-info-wrapper -->
							</div><!-- .reservation-info-column -->
						</div><!-- .reservation-columns -->
					</div><!-- .reservation-container -->

					<div class="reservation-confirmation" style="display: none;">
						<h2><?php esc_html_e( 'Reservation Confirmation', 'coastal-kitchen' ); ?></h2>
						
						<div class="confirmation-details">
							<p class="confirmation-message"><?php esc_html_e( 'Thank you for your reservation request! We have received your information and will send you a confirmation email shortly.', 'coastal-kitchen' ); ?></p>
							
							<div class="confirmation-info">
								<div class="confirmation-row">
									<span class="confirmation-label"><?php esc_html_e( 'Name:', 'coastal-kitchen' ); ?></span>
									<span class="confirmation-value" id="confirmation-name"></span>
								</div>
								
								<div class="confirmation-row">
									<span class="confirmation-label"><?php esc_html_e( 'Date:', 'coastal-kitchen' ); ?></span>
									<span class="confirmation-value" id="confirmation-date"></span>
								</div>
								
								<div class="confirmation-row">
									<span class="confirmation-label"><?php esc_html_e( 'Time:', 'coastal-kitchen' ); ?></span>
									<span class="confirmation-value" id="confirmation-time"></span>
								</div>
								
								<div class="confirmation-row">
									<span class="confirmation-label"><?php esc_html_e( 'Party Size:', 'coastal-kitchen' ); ?></span>
									<span class="confirmation-value" id="confirmation-party"></span>
								</div>
								
								<div class="confirmation-row">
									<span class="confirmation-label"><?php esc_html_e( 'Reference Number:', 'coastal-kitchen' ); ?></span>
									<span class="confirmation-value" id="confirmation-reference"></span>
								</div>
							</div>
							
							<p class="confirmation-note"><?php esc_html_e( 'A copy of this information has been sent to your email. If you need to make changes to your reservation, please contact us directly.', 'coastal-kitchen' ); ?></p>
							
							<div class="confirmation-actions">
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Return to Homepage', 'coastal-kitchen' ); ?></a>
								<a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'View Our Menu', 'coastal-kitchen' ); ?></a>
							</div>
						</div>
					</div><!-- .reservation-confirmation -->
				</article><!-- #post-<?php the_ID(); ?> -->

			<?php endwhile; ?>
		</div><!-- .container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
</kodu_content>