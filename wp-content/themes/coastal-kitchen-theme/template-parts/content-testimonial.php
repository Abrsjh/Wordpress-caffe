<?php
/**
 * Template part for displaying testimonials
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Coastal_Kitchen_Bistro
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'testimonial-single' ); ?>>
	<div class="testimonial-container">
		<?php
		// Get testimonial details from ACF
		$customer_name = '';
		$rating = 5; // Default to 5 stars
		$service_type = '';
		$testimonial_date = '';
		
		if ( function_exists( 'get_field' ) ) {
			$customer_name = get_field( 'customer_name' ) ? get_field( 'customer_name' ) : get_the_title();
			$rating = get_field( 'rating' ) ? intval( get_field( 'rating' ) ) : 5;
			$service_type = get_field( 'service_type' );
			$testimonial_date = get_field( 'testimonial_date' );
		} else {
			$customer_name = get_the_title();
		}
		
		// Format date if available
		$formatted_date = '';
		if ( $testimonial_date ) {
			$date_obj = new DateTime( $testimonial_date );
			$formatted_date = $date_obj->format( 'F j, Y' );
		} else {
			$formatted_date = get_the_date();
		}
		?>

		<div class="testimonial-header">
			<h1 class="testimonial-title">
				<?php esc_html_e( 'Testimonial from', 'coastal-kitchen' ); ?>
				<?php echo esc_html( $customer_name ); ?>
			</h1>
			
			<?php if ( $formatted_date ) : ?>
				<div class="testimonial-date">
					<i class="far fa-calendar-alt" aria-hidden="true"></i>
					<?php echo esc_html( $formatted_date ); ?>
				</div>
			<?php endif; ?>
		</div><!-- .testimonial-header -->

		<div class="testimonial-content-wrapper">
			<div class="testimonial-meta">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="testimonial-customer-image">
						<?php the_post_thumbnail( 'medium', array( 'class' => 'customer-image' ) ); ?>
					</div>
				<?php endif; ?>
				
				<div class="testimonial-customer-info">
					<h3 class="customer-name"><?php echo esc_html( $customer_name ); ?></h3>
					
					<?php if ( $service_type ) : ?>
						<div class="testimonial-service-type">
							<span class="service-label"><?php esc_html_e( 'Service:', 'coastal-kitchen' ); ?></span>
							<span class="service-value"><?php echo esc_html( $service_type ); ?></span>
						</div>
					<?php endif; ?>
					
					<?php if ( $rating > 0 ) : ?>
						<div class="testimonial-rating">
							<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
								<?php if ( $i <= $rating ) : ?>
									<i class="fas fa-star" aria-hidden="true"></i>
								<?php else : ?>
									<i class="far fa-star" aria-hidden="true"></i>
								<?php endif; ?>
							<?php endfor; ?>
							<span class="screen-reader-text">
								<?php 
								/* translators: %d: rating number */
								printf( esc_html__( '%d out of 5 stars', 'coastal-kitchen' ), $rating );
								?>
							</span>
						</div>
					<?php endif; ?>
				</div><!-- .testimonial-customer-info -->
			</div><!-- .testimonial-meta -->

			<div class="testimonial-content">
				<div class="testimonial-quote">
					<i class="fas fa-quote-left testimonial-quote-icon" aria-hidden="true"></i>
					<?php the_content(); ?>
					<i class="fas fa-quote-right testimonial-quote-icon" aria-hidden="true"></i>
				</div>
			</div><!-- .testimonial-content -->
		</div><!-- .testimonial-content-wrapper -->

		<?php
		// Get more testimonials
		$args = array(
			'post_type'      => 'testimonial',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ),
			'orderby'        => 'rand',
		);
		
		$more_testimonials = new WP_Query( $args );
		
		if ( $more_testimonials->have_posts() ) :
			?>
			<div class="more-testimonials-section">
				<h3><?php esc_html_e( 'More Guest Testimonials', 'coastal-kitchen' ); ?></h3>
				<div class="more-testimonials-grid">
					<?php
					while ( $more_testimonials->have_posts() ) :
						$more_testimonials->the_post();
						
						$more_customer_name = '';
						$more_rating = 5;
						$more_service_type = '';
						
						if ( function_exists( 'get_field' ) ) {
							$more_customer_name = get_field( 'customer_name' ) ? get_field( 'customer_name' ) : get_the_title();
							$more_rating = get_field( 'rating' ) ? intval( get_field( 'rating' ) ) : 5;
							$more_service_type = get_field( 'service_type' );
						} else {
							$more_customer_name = get_the_title();
						}
						?>
						<div class="more-testimonial">
							<div class="more-testimonial-content">
								<div class="more-testimonial-rating">
									<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
										<?php if ( $i <= $more_rating ) : ?>
											<i class="fas fa-star" aria-hidden="true"></i>
										<?php else : ?>
											<i class="far fa-star" aria-hidden="true"></i>
										<?php endif; ?>
									<?php endfor; ?>
								</div>
								
								<div class="more-testimonial-text">
									<?php echo wp_trim_words( get_the_content(), 20, '...' ); ?>
								</div>
								
								<div class="more-testimonial-author">
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="author-image-small">
											<?php the_post_thumbnail( 'thumbnail' ); ?>
										</div>
									<?php endif; ?>
									
									<div class="author-details">
										<span class="author-name"><?php echo esc_html( $more_customer_name ); ?></span>
										
										<?php if ( $more_service_type ) : ?>
											<span class="author-service"><?php echo esc_html( $more_service_type ); ?></span>
										<?php endif; ?>
									</div>
								</div>
								
								<a href="<?php the_permalink(); ?>" class="testimonial-read-more">
									<?php esc_html_e( 'Read More', 'coastal-kitchen' ); ?>
								</a>
							</div>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
			<?php
			wp_reset_postdata();
		endif;
		?>

		<div class="testimonial-navigation">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'testimonial' ) ); ?>" class="btn btn-primary">
				<?php esc_html_e( 'View All Testimonials', 'coastal-kitchen' ); ?>
			</a>
			
			<?php
			// Get reservation URL
			$reservation_url = home_url( '/reservations/' );
			?>
			<a href="<?php echo esc_url( $reservation_url ); ?>" class="btn btn-secondary">
				<?php esc_html_e( 'Make a Reservation', 'coastal-kitchen' ); ?>
			</a>
		</div><!-- .testimonial-navigation -->
	</div><!-- .testimonial-container -->
</article><!-- #post-<?php the_ID(); ?> -->