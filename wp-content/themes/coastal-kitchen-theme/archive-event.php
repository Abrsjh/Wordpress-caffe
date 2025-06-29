<?php
/**
 * The template for displaying events archive
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();
?>

<div id="primary" class="content-area full-width">
	<main id="main" class="site-main">
		<div class="container">
			
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Upcoming Events', 'coastal-kitchen' ); ?></h1>
				<div class="page-description">
					<?php esc_html_e( 'Join us for special culinary experiences, tastings, and celebrations at Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?>
				</div>
			</header><!-- .page-header -->

			<div class="events-filters">
				<?php
				// Get all event type terms
				$event_types = get_terms( array(
					'taxonomy'   => 'event_type',
					'hide_empty' => true,
				) );

				if ( $event_types && ! is_wp_error( $event_types ) ) :
					?>
					<div class="filter-label"><?php esc_html_e( 'Filter by Event Type:', 'coastal-kitchen' ); ?></div>
					<div class="filter-options">
						<button class="filter-option active" data-event-type="all"><?php esc_html_e( 'All Events', 'coastal-kitchen' ); ?></button>
						
						<?php foreach ( $event_types as $event_type ) : ?>
							<button class="filter-option" data-event-type="<?php echo esc_attr( $event_type->slug ); ?>">
								<?php echo esc_html( $event_type->name ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div><!-- .events-filters -->

			<?php
			// Get featured/upcoming event to highlight
			$today = date( 'Y-m-d H:i:s' );
			$featured_args = array(
				'post_type'      => 'event',
				'posts_per_page' => 1,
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
					array(
						'key'     => 'featured_event',
						'value'   => '1',
						'compare' => '=',
					),
				),
			);
			
			$featured_event = new WP_Query( $featured_args );
			
			// If no featured event, get the next upcoming event
			if ( ! $featured_event->have_posts() ) {
				$next_args = array(
					'post_type'      => 'event',
					'posts_per_page' => 1,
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
				
				$featured_event = new WP_Query( $next_args );
			}
			
			if ( $featured_event->have_posts() ) :
				while ( $featured_event->have_posts() ) :
					$featured_event->the_post();
					
					// Get event details
					$event_date = '';
					$event_time = '';
					$event_location = '';
					$event_price = '';
					
					if ( function_exists( 'get_field' ) ) {
						$event_date = get_field( 'event_date' );
						$event_time = get_field( 'event_time' );
						$event_location = get_field( 'event_location' );
						$event_price = get_field( 'event_price' );
					}
					
					// Format date
					$formatted_date = '';
					if ( $event_date ) {
						$date_obj = new DateTime( $event_date );
						$formatted_date = $date_obj->format( 'F j, Y' );
						$month = $date_obj->format( 'M' );
						$day = $date_obj->format( 'j' );
					}
					
					// Get event type
					$event_type_terms = get_the_terms( get_the_ID(), 'event_type' );
					$event_type = '';
					if ( $event_type_terms && ! is_wp_error( $event_type_terms ) ) {
						$event_type = $event_type_terms[0]->name;
					}
					?>
					
					<div class="featured-event">
						<div class="featured-event-content">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="featured-event-image">
									<?php the_post_thumbnail( 'large', array( 'class' => 'featured-image' ) ); ?>
								</div>
							<?php endif; ?>
							
							<div class="featured-event-details">
								<?php if ( $event_date ) : ?>
									<div class="featured-event-date-badge">
										<span class="event-month"><?php echo esc_html( $month ); ?></span>
										<span class="event-day"><?php echo esc_html( $day ); ?></span>
									</div>
								<?php endif; ?>
								
								<div class="featured-event-info">
									<?php if ( $event_type ) : ?>
										<div class="featured-event-type"><?php echo esc_html( $event_type ); ?></div>
									<?php endif; ?>
									
									<h2 class="featured-event-title"><?php the_title(); ?></h2>
									
									<div class="featured-event-meta">
										<?php if ( $event_date ) : ?>
											<div class="event-meta-item">
												<i class="far fa-calendar-alt" aria-hidden="true"></i>
												<span><?php echo esc_html( $formatted_date ); ?></span>
											</div>
										<?php endif; ?>
										
										<?php if ( $event_time ) : ?>
											<div class="event-meta-item">
												<i class="far fa-clock" aria-hidden="true"></i>
												<span><?php echo esc_html( $event_time ); ?></span>
											</div>
										<?php endif; ?>
										
										<?php if ( $event_location ) : ?>
											<div class="event-meta-item">
												<i class="fas fa-map-marker-alt" aria-hidden="true"></i>
												<span><?php echo esc_html( $event_location ); ?></span>
											</div>
										<?php endif; ?>
										
										<?php if ( $event_price ) : ?>
											<div class="event-meta-item">
												<i class="fas fa-ticket-alt" aria-hidden="true"></i>
												<span><?php echo esc_html( $event_price ); ?></span>
											</div>
										<?php endif; ?>
									</div>
									
									<div class="featured-event-excerpt">
										<?php the_excerpt(); ?>
									</div>
									
									<div class="featured-event-actions">
										<a href="<?php the_permalink(); ?>" class="btn btn-primary">
											<?php esc_html_e( 'Event Details', 'coastal-kitchen' ); ?>
										</a>
										
										<?php
										// Get registration URL if available
										$registration_url = '';
										if ( function_exists( 'get_field' ) ) {
											$registration_url = get_field( 'event_registration_url' );
										}
										
										if ( $registration_url ) :
											?>
											<a href="<?php echo esc_url( $registration_url ); ?>" class="btn btn-secondary" target="_blank">
												<?php esc_html_e( 'Register Now', 'coastal-kitchen' ); ?>
											</a>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					
				<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>

			<div class="events-list">
				<h2 class="events-list-title"><?php esc_html_e( 'All Upcoming Events', 'coastal-kitchen' ); ?></h2>
				
				<?php
				// Get all upcoming events
				$args = array(
					'post_type'      => 'event',
					'posts_per_page' => -1,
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
				
				if ( $events_query->have_posts() ) :
					?>
					<div class="events-grid">
						<?php
						while ( $events_query->have_posts() ) :
							$events_query->the_post();
							
							// Skip if this is the featured event
							if ( $featured_event->have_posts() && $featured_event->post->ID === get_the_ID() ) {
								continue;
							}
							
							// Get event details
							$event_date = '';
							$event_time = '';
							$event_location = '';
							$event_price = '';
							
							if ( function_exists( 'get_field' ) ) {
								$event_date = get_field( 'event_date' );
								$event_time = get_field( 'event_time' );
								$event_location = get_field( 'event_location' );
								$event_price = get_field( 'event_price' );
							}
							
							// Format date
							$formatted_date = '';
							if ( $event_date ) {
								$date_obj = new DateTime( $event_date );
								$formatted_date = $date_obj->format( 'F j, Y' );
								$month = $date_obj->format( 'M' );
								$day = $date_obj->format( 'j' );
							}
							
							// Get event types for filtering
							$event_type_terms = get_the_terms( get_the_ID(), 'event_type' );
							$event_type_classes = '';
							$event_type_data = '';
							$event_type_name = '';
							
							if ( $event_type_terms && ! is_wp_error( $event_type_terms ) ) {
								$event_types = array();
								foreach ( $event_type_terms as $term ) {
									$event_types[] = $term->slug;
								}
								$event_type_classes = ' event-type-' . implode( ' event-type-', $event_types );
								$event_type_data = implode( ',', $event_types );
								$event_type_name = $event_type_terms[0]->name;
							}
							?>
							
							<div class="event-card<?php echo esc_attr( $event_type_classes ); ?>" data-event-type="<?php echo esc_attr( $event_type_data ); ?>">
								<div class="event-card-inner">
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="event-image">
											<a href="<?php the_permalink(); ?>">
												<?php the_post_thumbnail( 'medium' ); ?>
											</a>
										</div>
									<?php endif; ?>
									
									<div class="event-content">
										<?php if ( $event_date ) : ?>
											<div class="event-date-badge">
												<span class="event-month"><?php echo esc_html( $month ); ?></span>
												<span class="event-day"><?php echo esc_html( $day ); ?></span>
											</div>
										<?php endif; ?>
										
										<div class="event-details">
											<?php if ( $event_type_name ) : ?>
												<div class="event-type"><?php echo esc_html( $event_type_name ); ?></div>
											<?php endif; ?>
											
											<h3 class="event-title">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h3>
											
											<div class="event-meta">
												<?php if ( $event_time ) : ?>
													<div class="event-meta-item">
														<i class="far fa-clock" aria-hidden="true"></i>
														<span><?php echo esc_html( $event_time ); ?></span>
													</div>
												<?php endif; ?>
												
												<?php if ( $event_location ) : ?>
													<div class="event-meta-item">
														<i class="fas fa-map-marker-alt" aria-hidden="true"></i>
														<span><?php echo esc_html( $event_location ); ?></span>
													</div>
												<?php endif; ?>
											</div>
											
											<div class="event-excerpt">
												<?php echo wp_trim_words( get_the_excerpt(), 15 ); ?>
											</div>
											
											<a href="<?php the_permalink(); ?>" class="event-link">
												<?php esc_html_e( 'Learn More', 'coastal-kitchen' ); ?>
												<i class="fas fa-arrow-right" aria-hidden="true"></i>
											</a>
										</div>
									</div>
								</div>
							</div>
							
						<?php endwhile; ?>
					</div><!-- .events-grid -->
					
				<?php else : ?>
					
					<div class="no-events-message">
						<p><?php esc_html_e( 'There are no upcoming events at this time. Please check back soon!', 'coastal-kitchen' ); ?></p>
					</div>
					
				<?php
				endif;
				wp_reset_postdata();
				?>
			</div><!-- .events-list -->
			
			<div class="no-events-found" style="display: none;">
				<p><?php esc_html_e( 'No events found for the selected category. Please try a different filter.', 'coastal-kitchen' ); ?></p>
			</div>
			
			<div class="past-events-section">
				<h2 class="past-events-title"><?php esc_html_e( 'Past Events', 'coastal-kitchen' ); ?></h2>
				<p class="past-events-description"><?php esc_html_e( 'Take a look at some of our previous events and celebrations.', 'coastal-kitchen' ); ?></p>
				
				<?php
				// Get past events
				$past_args = array(
					'post_type'      => 'event',
					'posts_per_page' => 3,
					'meta_key'       => 'event_date',
					'orderby'        => 'meta_value',
					'order'          => 'DESC',
					'meta_query'     => array(
						array(
							'key'     => 'event_date',
							'value'   => $today,
							'compare' => '<',
							'type'    => 'DATETIME',
						),
					),
				);
				
				$past_events = new WP_Query( $past_args );
				
				if ( $past_events->have_posts() ) :
					?>
					<div class="past-events-grid">
						<?php
						while ( $past_events->have_posts() ) :
							$past_events->the_post();
							
							// Get event details
							$event_date = '';
							if ( function_exists( 'get_field' ) ) {
								$event_date = get_field( 'event_date' );
							}
							
							// Format date
							$formatted_date = '';
							if ( $event_date ) {
								$date_obj = new DateTime( $event_date );
								$formatted_date = $date_obj->format( 'F j, Y' );
							}
							?>
							
							<div class="past-event">
								<?php if ( has_post_thumbnail() ) : ?>
									<div class="past-event-image">
										<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail( 'medium' ); ?>
										</a>
										<div class="past-event-overlay">
											<span><?php esc_html_e( 'Past Event', 'coastal-kitchen' ); ?></span>
										</div>
									</div>
								<?php endif; ?>
								
								<div class="past-event-content">
									<h3 class="past-event-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									
									<?php if ( $formatted_date ) : ?>
										<div class="past-event-date">
											<i class="far fa-calendar-alt" aria-hidden="true"></i>
											<?php echo esc_html( $formatted_date ); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
							
						<?php endwhile; ?>
					</div><!-- .past-events-grid -->
					
					<div class="past-events-link">
						<a href="<?php echo esc_url( add_query_arg( 'past', '1', get_post_type_archive_link( 'event' ) ) ); ?>" class="btn btn-secondary">
							<?php esc_html_e( 'View All Past Events', 'coastal-kitchen' ); ?>
						</a>
					</div>
					
				<?php
				else :
					?>
					<div class="no-past-events">
						<p><?php esc_html_e( 'No past events to display.', 'coastal-kitchen' ); ?></p>
					</div>
				<?php
				endif;
				wp_reset_postdata();
				?>
			</div><!-- .past-events-section -->
			
			<div class="events-cta">
				<div class="events-cta-content">
					<h3><?php esc_html_e( 'Host Your Event at Coastal Kitchen Bistro', 'coastal-kitchen' ); ?></h3>
					<p><?php esc_html_e( 'Looking for a venue for your special occasion? We offer private dining and event hosting services.', 'coastal-kitchen' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Inquire About Private Events', 'coastal-kitchen' ); ?></a>
				</div>
			</div><!-- .events-cta -->

		</div><!-- .container -->
	</main><!-- #main -->
</div><!-- #primary -->

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "EventSeries",
	"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?> Events",
	"description": "<?php esc_html_e( 'Special culinary experiences, tastings, and celebrations at Coastal Kitchen Bistro', 'coastal-kitchen' ); ?>",
	"url": "<?php echo esc_url( get_post_type_archive_link( 'event' ) ); ?>",
	"location": {
		"@type": "Restaurant",
		"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
		"address": {
			"@type": "PostalAddress",
			"streetAddress": "123 Oceanfront Ave",
			"addressLocality": "Seattle",
			"addressRegion": "WA",
			"postalCode": "98101",
			"addressCountry": "US"
		}
	},
	"subEvent": [
		<?php
		// Get upcoming events for schema
		$schema_args = array(
			'post_type'      => 'event',
			'posts_per_page' => 10,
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
		
		$events_schema = new WP_Query( $schema_args );
		$schema_events = array();
		
		if ( $events_schema->have_posts() ) {
			while ( $events_schema->have_posts() ) {
				$events_schema->the_post();
				
				$event_date = '';
				$event_time = '';
				$event_location = '';
				$event_price = '';
				
				if ( function_exists( 'get_field' ) ) {
					$event_date = get_field( 'event_date' );
					$event_time = get_field( 'event_time' );
					$event_location = get_field( 'event_location' );
					$event_price = get_field( 'event_price' );
				}
				
				$event = array(
					'@type' => 'Event',
					'name' => get_the_title(),
					'description' => get_the_excerpt(),
					'url' => get_permalink()
				);
				
				if ( $event_date ) {
					$event['startDate'] = date( 'c', strtotime( $event_date . ' ' . $event_time ) );
				}
				
				if ( has_post_thumbnail() ) {
					$event['image'] = get_the_post_thumbnail_url( get_the_ID(), 'full' );
				}
				
				$event['location'] = array(
					'@type' => 'Place',
					'name' => $event_location ? $event_location : get_bloginfo( 'name' ),
					'address' => array(
						'@type' => 'PostalAddress',
						'streetAddress' => '123 Oceanfront Ave',
						'addressLocality' => 'Seattle',
						'addressRegion' => 'WA',
						'postalCode' => '98101',
						'addressCountry' => 'US'
					)
				);
				
				if ( $event_price ) {
					$price_value = preg_replace( '/[^0-9.]/', '', $event_price );
					if ( $price_value ) {
						$event['offers'] = array(
							'@type' => 'Offer',
							'price' => $price_value,
							'priceCurrency' => 'USD'
						);
					}
				}
				
				$schema_events[] = $event;
			}
			wp_reset_postdata();
		}
		
		echo implode( ',', array_map( 'json_encode', $schema_events ) );
		?>
	]
}
</script>

<script>
(function($) {
	// Event type filtering functionality
	$(document).ready(function() {
		// Event type filtering
		$('.filter-option').on('click', function() {
			const eventType = $(this).data('event-type');
			
			// Update active class
			$('.filter-option').removeClass('active');
			$(this).addClass('active');
			
			// Show/hide events
			if (eventType === 'all') {
				$('.event-card').show();
				$('.no-events-found').hide();
			} else {
				const $matchingEvents = $('.event-card[data-event-type*="' + eventType + '"]');
				$('.event-card').hide();
				
				if ($matchingEvents.length) {
					$matchingEvents.show();
					$('.no-events-found').hide();
				} else {
					$('.no-events-found').show();
				}
			}
		});
	});
})(jQuery);
</script>

<?php
get_footer();
</kodu_content>