<?php
/**
 * Template part for displaying events
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Coastal_Kitchen_Bistro
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'event-single' ); ?>>
	<?php
	// Get event details from ACF
	$event_date = '';
	$event_time = '';
	$event_end_time = '';
	$event_location = '';
	$event_capacity = '';
	$event_price = '';
	$event_registration_url = '';
	$event_registration_deadline = '';
	
	if ( function_exists( 'get_field' ) ) {
		$event_date = get_field( 'event_date' );
		$event_time = get_field( 'event_time' );
		$event_end_time = get_field( 'event_end_time' );
		$event_location = get_field( 'event_location' );
		$event_capacity = get_field( 'event_capacity' );
		$event_price = get_field( 'event_price' );
		$event_registration_url = get_field( 'event_registration_url' );
		$event_registration_deadline = get_field( 'event_registration_deadline' );
	}
	
	// Format date
	$formatted_date = '';
	if ( $event_date ) {
		$date_obj = new DateTime( $event_date );
		$formatted_date = $date_obj->format( 'F j, Y' );
		$month = $date_obj->format( 'M' );
		$day = $date_obj->format( 'j' );
	}
	?>

	<div class="event-container">
		<div class="event-header">
			<div class="event-header-content">
				<h1 class="event-title"><?php the_title(); ?></h1>
				
				<div class="event-meta">
					<?php if ( $event_date ) : ?>
						<div class="event-meta-item event-date">
							<i class="far fa-calendar-alt" aria-hidden="true"></i>
							<span><?php echo esc_html( $formatted_date ); ?></span>
						</div>
					<?php endif; ?>
					
					<?php if ( $event_time ) : ?>
						<div class="event-meta-item event-time">
							<i class="far fa-clock" aria-hidden="true"></i>
							<span>
								<?php 
								echo esc_html( $event_time ); 
								if ( $event_end_time ) {
									echo ' - ' . esc_html( $event_end_time );
								}
								?>
							</span>
						</div>
					<?php endif; ?>
					
					<?php if ( $event_location ) : ?>
						<div class="event-meta-item event-location">
							<i class="fas fa-map-marker-alt" aria-hidden="true"></i>
							<span><?php echo esc_html( $event_location ); ?></span>
						</div>
					<?php endif; ?>
					
					<?php if ( $event_price ) : ?>
						<div class="event-meta-item event-price">
							<i class="fas fa-ticket-alt" aria-hidden="true"></i>
							<span><?php echo esc_html( $event_price ); ?></span>
						</div>
					<?php endif; ?>
					
					<?php if ( $event_capacity ) : ?>
						<div class="event-meta-item event-capacity">
							<i class="fas fa-users" aria-hidden="true"></i>
							<span><?php echo esc_html( $event_capacity ) . ' ' . esc_html__( 'Guests', 'coastal-kitchen' ); ?></span>
						</div>
					<?php endif; ?>
				</div><!-- .event-meta -->
			</div><!-- .event-header-content -->
			
			<?php if ( $event_date ) : ?>
				<div class="event-date-display">
					<span class="event-day"><?php echo esc_html( $day ); ?></span>
					<span class="event-month"><?php echo esc_html( $month ); ?></span>
				</div>
			<?php endif; ?>
		</div><!-- .event-header -->

		<div class="event-content-wrapper">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="event-image-large">
					<?php the_post_thumbnail( 'full', array( 'class' => 'featured-image' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="event-content">
				<div class="event-description">
					<?php the_content(); ?>
				</div><!-- .event-description -->
				
				<?php
				// Get event type terms
				$event_types = get_the_terms( get_the_ID(), 'event_type' );
				if ( $event_types && ! is_wp_error( $event_types ) ) :
					?>
					<div class="event-types">
						<h3><?php esc_html_e( 'Event Type', 'coastal-kitchen' ); ?></h3>
						<div class="event-type-tags">
							<?php
							foreach ( $event_types as $type ) {
								echo '<span class="event-type-tag">' . esc_html( $type->name ) . '</span>';
							}
							?>
						</div>
					</div>
				<?php endif; ?>
				
				<?php
				// Additional event details
				$event_details = '';
				if ( function_exists( 'get_field' ) ) {
					$event_details = get_field( 'event_details' );
				}
				
				if ( $event_details ) :
					?>
					<div class="event-additional-details">
						<h3><?php esc_html_e( 'Event Details', 'coastal-kitchen' ); ?></h3>
						<?php echo wp_kses_post( $event_details ); ?>
					</div>
				<?php endif; ?>
				
				<div class="event-registration">
					<h3><?php esc_html_e( 'Registration', 'coastal-kitchen' ); ?></h3>
					
					<?php if ( $event_registration_deadline ) : ?>
						<p class="registration-deadline">
							<strong><?php esc_html_e( 'Registration Deadline:', 'coastal-kitchen' ); ?></strong>
							<?php 
							$deadline_obj = new DateTime( $event_registration_deadline );
							echo esc_html( $deadline_obj->format( 'F j, Y' ) );
							?>
						</p>
					<?php endif; ?>
					
					<div class="event-buttons">
						<?php if ( $event_registration_url ) : ?>
							<a href="<?php echo esc_url( $event_registration_url ); ?>" class="btn btn-primary" target="_blank">
								<?php esc_html_e( 'Register Now', 'coastal-kitchen' ); ?>
							</a>
						<?php else : ?>
							<?php
							// Get contact page URL
							$contact_url = home_url( '/contact/' );
							?>
							<a href="<?php echo esc_url( $contact_url ); ?>" class="btn btn-primary">
								<?php esc_html_e( 'Contact Us to Register', 'coastal-kitchen' ); ?>
							</a>
						<?php endif; ?>
						
						<a href="tel:<?php echo preg_replace( '/[^0-9]/', '', get_field( 'restaurant_phone', 'option' ) ); ?>" class="btn btn-secondary">
							<?php esc_html_e( 'Call to Reserve', 'coastal-kitchen' ); ?>
						</a>
					</div>
				</div><!-- .event-registration -->
			</div><!-- .event-content -->
		</div><!-- .event-content-wrapper -->

		<?php
		// Get upcoming events
		$today = date( 'Y-m-d H:i:s' );
		$args = array(
			'post_type'      => 'event',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ),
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
		
		$upcoming_events = new WP_Query( $args );
		
		if ( $upcoming_events->have_posts() ) :
			?>
			<div class="upcoming-events-section">
				<h3><?php esc_html_e( 'More Upcoming Events', 'coastal-kitchen' ); ?></h3>
				<div class="upcoming-events-grid">
					<?php
					while ( $upcoming_events->have_posts() ) :
						$upcoming_events->the_post();
						
						$upcoming_date = '';
						$upcoming_time = '';
						if ( function_exists( 'get_field' ) ) {
							$upcoming_date = get_field( 'event_date' );
							$upcoming_time = get_field( 'event_time' );
						}
						
						// Format date
						$formatted_upcoming_date = '';
						if ( $upcoming_date ) {
							$upcoming_date_obj = new DateTime( $upcoming_date );
							$formatted_upcoming_date = $upcoming_date_obj->format( 'F j, Y' );
						}
						?>
						<div class="upcoming-event">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="upcoming-event-image">
									<?php the_post_thumbnail( 'medium' ); ?>
								</a>
							<?php endif; ?>
							
							<div class="upcoming-event-content">
								<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
								
								<?php if ( $formatted_upcoming_date ) : ?>
									<div class="upcoming-event-date">
										<i class="far fa-calendar-alt" aria-hidden="true"></i>
										<?php echo esc_html( $formatted_upcoming_date ); ?>
									</div>
								<?php endif; ?>
								
								<?php if ( $upcoming_time ) : ?>
									<div class="upcoming-event-time">
										<i class="far fa-clock" aria-hidden="true"></i>
										<?php echo esc_html( $upcoming_time ); ?>
									</div>
								<?php endif; ?>
								
								<a href="<?php the_permalink(); ?>" class="btn btn-sm btn-primary">
									<?php esc_html_e( 'Learn More', 'coastal-kitchen' ); ?>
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

		<div class="event-navigation">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'event' ) ); ?>" class="btn btn-primary">
				<?php esc_html_e( 'View All Events', 'coastal-kitchen' ); ?>
			</a>
			
			<?php
			// Get homepage URL
			$home_url = home_url( '/' );
			?>
			<a href="<?php echo esc_url( $home_url ); ?>" class="btn btn-secondary">
				<?php esc_html_e( 'Back to Home', 'coastal-kitchen' ); ?>
			</a>
		</div><!-- .event-navigation -->
	</div><!-- .event-container -->
</article><!-- #post-<?php the_ID(); ?> -->