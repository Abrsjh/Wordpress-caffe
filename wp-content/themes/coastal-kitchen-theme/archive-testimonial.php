<?php
/**
 * The template for displaying testimonials archive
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
				<h1 class="page-title"><?php esc_html_e( 'Customer Testimonials', 'coastal-kitchen' ); ?></h1>
				<div class="page-description">
					<?php esc_html_e( 'See what our guests have to say about their dining experiences at Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?>
				</div>
			</header><!-- .page-header -->

			<?php
			// Get overall rating
			$args = array(
				'post_type'      => 'testimonial',
				'posts_per_page' => -1,
				'fields'         => 'ids',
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
			
			$average_rating = $rating_count > 0 ? round( $total_rating / $rating_count, 1 ) : 0;
			?>
			
			<div class="testimonials-overview">
				<div class="overall-rating">
					<div class="rating-number">
						<?php echo esc_html( $average_rating ); ?>
						<span class="rating-max">/5</span>
					</div>
					
					<div class="rating-stars">
						<?php
						// Display stars based on rating
						$full_stars = floor( $average_rating );
						$half_star = $average_rating - $full_stars >= 0.5;
						$empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);
						
						// Full stars
						for ( $i = 0; $i < $full_stars; $i++ ) {
							echo '<i class="fas fa-star" aria-hidden="true"></i>';
						}
						
						// Half star
						if ( $half_star ) {
							echo '<i class="fas fa-star-half-alt" aria-hidden="true"></i>';
						}
						
						// Empty stars
						for ( $i = 0; $i < $empty_stars; $i++ ) {
							echo '<i class="far fa-star" aria-hidden="true"></i>';
						}
						?>
					</div>
					
					<div class="rating-count">
						<?php
						/* translators: %d: number of reviews */
						printf( esc_html( _n( 'Based on %d review', 'Based on %d reviews', $rating_count, 'coastal-kitchen' ) ), esc_html( $rating_count ) );
						?>
					</div>
				</div>
				
				<div class="review-cta">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary">
						<?php esc_html_e( 'Share Your Experience', 'coastal-kitchen' ); ?>
					</a>
				</div>
			</div><!-- .testimonials-overview -->
			
			<div class="testimonials-filters">
				<div class="filters-row">
					<?php
					// Get all service type terms
					$service_types = get_terms( array(
						'taxonomy'   => 'service_type',
						'hide_empty' => true,
					) );
					
					if ( $service_types && ! is_wp_error( $service_types ) ) :
						?>
						<div class="filter-group">
							<div class="filter-label"><?php esc_html_e( 'Filter by Service:', 'coastal-kitchen' ); ?></div>
							<div class="filter-options">
								<button class="filter-option active" data-service="all"><?php esc_html_e( 'All Services', 'coastal-kitchen' ); ?></button>
								
								<?php foreach ( $service_types as $service_type ) : ?>
									<button class="filter-option" data-service="<?php echo esc_attr( $service_type->slug ); ?>">
										<?php echo esc_html( $service_type->name ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
					
					<div class="filter-group">
						<div class="filter-label"><?php esc_html_e( 'Filter by Rating:', 'coastal-kitchen' ); ?></div>
						<div class="filter-options">
							<button class="filter-option active" data-rating="all"><?php esc_html_e( 'All Ratings', 'coastal-kitchen' ); ?></button>
							<button class="filter-option" data-rating="5"><?php esc_html_e( '5 Stars', 'coastal-kitchen' ); ?></button>
							<button class="filter-option" data-rating="4"><?php esc_html_e( '4 Stars & Up', 'coastal-kitchen' ); ?></button>
						</div>
					</div>
				</div>
				
				<div class="sort-options">
					<label for="testimonial-sort" class="sort-label"><?php esc_html_e( 'Sort by:', 'coastal-kitchen' ); ?></label>
					<select id="testimonial-sort" class="testimonial-sort">
						<option value="newest"><?php esc_html_e( 'Newest', 'coastal-kitchen' ); ?></option>
						<option value="highest"><?php esc_html_e( 'Highest Rated', 'coastal-kitchen' ); ?></option>
						<option value="lowest"><?php esc_html_e( 'Lowest Rated', 'coastal-kitchen' ); ?></option>
					</select>
				</div>
			</div><!-- .testimonials-filters -->
			
			<?php
			// Get featured testimonial
			$featured_args = array(
				'post_type'      => 'testimonial',
				'posts_per_page' => 1,
				'meta_query'     => array(
					array(
						'key'   => 'featured_testimonial',
						'value' => '1',
					),
				),
			);
			
			$featured_testimonial = new WP_Query( $featured_args );
			
			if ( $featured_testimonial->have_posts() ) :
				while ( $featured_testimonial->have_posts() ) :
					$featured_testimonial->the_post();
					
					// Get testimonial details
					$rating = 0;
					$service_type = '';
					$date = '';
					$customer_name = '';
					
					if ( function_exists( 'get_field' ) ) {
						$rating = get_field( 'rating' );
						$date = get_field( 'date' );
						$customer_name = get_field( 'customer_name' );
					}
					
					// Get service type
					$service_terms = get_the_terms( get_the_ID(), 'service_type' );
					if ( $service_terms && ! is_wp_error( $service_terms ) ) {
						$service_type = $service_terms[0]->name;
					}
					?>
					
					<div class="featured-testimonial">
						<div class="featured-testimonial-badge">
							<i class="fas fa-award" aria-hidden="true"></i>
							<?php esc_html_e( 'Featured Review', 'coastal-kitchen' ); ?>
						</div>
						
						<div class="featured-testimonial-content">
							<div class="featured-testimonial-quote">
								<i class="fas fa-quote-left" aria-hidden="true"></i>
								<blockquote>
									<?php the_content(); ?>
								</blockquote>
							</div>
							
							<div class="featured-testimonial-meta">
								<?php if ( has_post_thumbnail() ) : ?>
									<div class="testimonial-image">
										<?php the_post_thumbnail( 'thumbnail' ); ?>
									</div>
								<?php endif; ?>
								
								<div class="testimonial-details">
									<div class="testimonial-name">
										<?php
										if ( $customer_name ) {
											echo esc_html( $customer_name );
										} else {
											the_title();
										}
										?>
									</div>
									
									<?php if ( $rating ) : ?>
										<div class="testimonial-rating">
											<?php
											// Display stars based on rating
											for ( $i = 1; $i <= 5; $i++ ) {
												if ( $i <= $rating ) {
													echo '<i class="fas fa-star" aria-hidden="true"></i>';
												} else {
													echo '<i class="far fa-star" aria-hidden="true"></i>';
												}
											}
											?>
										</div>
									<?php endif; ?>
									
									<?php if ( $service_type ) : ?>
										<div class="testimonial-service">
											<?php echo esc_html( $service_type ); ?>
										</div>
									<?php endif; ?>
									
									<?php if ( $date ) : ?>
										<div class="testimonial-date">
											<?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
					
				<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
			
			<div class="testimonials-list">
				<?php
				// Get all testimonials
				$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
				$args = array(
					'post_type'      => 'testimonial',
					'posts_per_page' => 12,
					'paged'          => $paged,
				);
				
				// Exclude featured testimonial if it exists
				if ( $featured_testimonial->have_posts() ) {
					$args['post__not_in'] = array( $featured_testimonial->post->ID );
				}
				
				$testimonials_query = new WP_Query( $args );
				
				if ( $testimonials_query->have_posts() ) :
					?>
					<div class="testimonials-grid">
						<?php
						while ( $testimonials_query->have_posts() ) :
							$testimonials_query->the_post();
							
							// Get testimonial details
							$rating = 0;
							$service_type = '';
							$date = '';
							$customer_name = '';
							
							if ( function_exists( 'get_field' ) ) {
								$rating = get_field( 'rating' );
								$date = get_field( 'date' );
								$customer_name = get_field( 'customer_name' );
							}
							
							// Get service type for filtering
							$service_terms = get_the_terms( get_the_ID(), 'service_type' );
							$service_type_class = '';
							$service_type_data = '';
							$service_type_name = '';
							
							if ( $service_terms && ! is_wp_error( $service_terms ) ) {
								$service_types = array();
								foreach ( $service_terms as $term ) {
									$service_types[] = $term->slug;
								}
								$service_type_class = ' service-type-' . implode( ' service-type-', $service_types );
								$service_type_data = implode( ',', $service_types );
								$service_type_name = $service_terms[0]->name;
							}
							?>
							
							<div class="testimonial-card<?php echo esc_attr( $service_type_class ); ?>" data-service="<?php echo esc_attr( $service_type_data ); ?>" data-rating="<?php echo esc_attr( $rating ); ?>">
								<div class="testimonial-card-inner">
									<div class="testimonial-content">
										<?php if ( $rating ) : ?>
											<div class="testimonial-rating">
												<?php
												// Display stars based on rating
												for ( $i = 1; $i <= 5; $i++ ) {
													if ( $i <= $rating ) {
														echo '<i class="fas fa-star" aria-hidden="true"></i>';
													} else {
														echo '<i class="far fa-star" aria-hidden="true"></i>';
													}
												}
												?>
											</div>
										<?php endif; ?>
										
										<div class="testimonial-text">
											<i class="fas fa-quote-left quote-icon" aria-hidden="true"></i>
											<?php the_excerpt(); ?>
											<a href="<?php the_permalink(); ?>" class="read-more"><?php esc_html_e( 'Read full review', 'coastal-kitchen' ); ?></a>
										</div>
									</div>
									
									<div class="testimonial-meta">
										<?php if ( has_post_thumbnail() ) : ?>
											<div class="testimonial-image">
												<?php the_post_thumbnail( 'thumbnail' ); ?>
											</div>
										<?php endif; ?>
										
										<div class="testimonial-info">
											<div class="testimonial-name">
												<?php
												if ( $customer_name ) {
													echo esc_html( $customer_name );
												} else {
													the_title();
												}
												?>
											</div>
											
											<?php if ( $service_type_name ) : ?>
												<div class="testimonial-service">
													<?php echo esc_html( $service_type_name ); ?>
												</div>
											<?php endif; ?>
											
											<?php if ( $date ) : ?>
												<div class="testimonial-date">
													<?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ); ?>
												</div>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
							
						<?php endwhile; ?>
					</div><!-- .testimonials-grid -->
					
					<?php
					// Pagination
					$big = 999999999;
					$pagination = paginate_links( array(
						'base'    => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
						'format'  => '?paged=%#%',
						'current' => max( 1, get_query_var( 'paged' ) ),
						'total'   => $testimonials_query->max_num_pages,
						'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i> ' . esc_html__( 'Previous', 'coastal-kitchen' ),
						'next_text' => esc_html__( 'Next', 'coastal-kitchen' ) . ' <i class="fas fa-chevron-right" aria-hidden="true"></i>',
					) );
					
					if ( $pagination ) :
						?>
						<div class="testimonials-pagination">
							<?php echo $pagination; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php endif; ?>
					
				<?php else : ?>
					
					<div class="no-testimonials-message">
						<p><?php esc_html_e( 'No testimonials found.', 'coastal-kitchen' ); ?></p>
					</div>
					
				<?php
				endif;
				wp_reset_postdata();
				?>
			</div><!-- .testimonials-list -->
			
			<div class="no-testimonials-found" style="display: none;">
				<p><?php esc_html_e( 'No testimonials match your filter criteria. Please try different filters.', 'coastal-kitchen' ); ?></p>
			</div>
			
			<div class="testimonial-cta">
				<div class="testimonial-cta-content">
					<h3><?php esc_html_e( 'Share Your Dining Experience', 'coastal-kitchen' ); ?></h3>
					<p><?php esc_html_e( 'We value your feedback! Let us know about your recent visit to Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Submit a Review', 'coastal-kitchen' ); ?></a>
				</div>
			</div><!-- .testimonial-cta -->
			
		</div><!-- .container -->
	</main><!-- #main -->
</div><!-- #primary -->

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Restaurant",
	"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
	"address": {
		"@type": "PostalAddress",
		"streetAddress": "123 Oceanfront Ave",
		"addressLocality": "Seattle",
		"addressRegion": "WA",
		"postalCode": "98101",
		"addressCountry": "US"
	},
	"telephone": "+1-206-555-1234",
	"aggregateRating": {
		"@type": "AggregateRating",
		"ratingValue": "<?php echo esc_js( $average_rating ); ?>",
		"reviewCount": "<?php echo esc_js( $rating_count ); ?>"
	},
	"review": [
		<?php
		// Get reviews for schema
		$schema_args = array(
			'post_type'      => 'testimonial',
			'posts_per_page' => 10,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);
		
		$testimonials_schema = new WP_Query( $schema_args );
		$schema_testimonials = array();
		
		if ( $testimonials_schema->have_posts() ) {
			while ( $testimonials_schema->have_posts() ) {
				$testimonials_schema->the_post();
				
				$rating = 0;
				$customer_name = '';
				$date = '';
				
				if ( function_exists( 'get_field' ) ) {
					$rating = get_field( 'rating' );
					$customer_name = get_field( 'customer_name' );
					$date = get_field( 'date' );
				}
				
				if ( ! $customer_name ) {
					$customer_name = get_the_title();
				}
				
				if ( ! $date ) {
					$date = get_the_date( 'Y-m-d' );
				}
				
				$review = array(
					'@type' => 'Review',
					'author' => array(
						'@type' => 'Person',
						'name' => $customer_name
					),
					'datePublished' => date( 'c', strtotime( $date ) ),
					'reviewBody' => get_the_excerpt(),
					'name' => wp_strip_all_tags( get_the_title() )
				);
				
				if ( $rating ) {
					$review['reviewRating'] = array(
						'@type' => 'Rating',
						'ratingValue' => $rating,
						'bestRating' => '5'
					);
				}
				
				$schema_testimonials[] = $review;
			}
			wp_reset_postdata();
		}
		
		echo implode( ',', array_map( 'json_encode', $schema_testimonials ) );
		?>
	]
}
</script>

<script>
(function($) {
	$(document).ready(function() {
		// Service type filtering
		$('.filter-option[data-service]').on('click', function() {
			const serviceType = $(this).data('service');
			
			// Update active class
			$('.filter-option[data-service]').removeClass('active');
			$(this).addClass('active');
			
			// Store active filters
			const activeRating = $('.filter-option[data-rating].active').data('rating');
			
			// Apply combined filters
			applyFilters(serviceType, activeRating);
		});
		
		// Rating filtering
		$('.filter-option[data-rating]').on('click', function() {
			const ratingFilter = $(this).data('rating');
			
			// Update active class
			$('.filter-option[data-rating]').removeClass('active');
			$(this).addClass('active');
			
			// Store active filters
			const activeService = $('.filter-option[data-service].active').data('service');
			
			// Apply combined filters
			applyFilters(activeService, ratingFilter);
		});
		
		// Sort functionality
		$('#testimonial-sort').on('change', function() {
			const sortValue = $(this).val();
			const $grid = $('.testimonials-grid');
			const $items = $grid.children('.testimonial-card').get();
			
			$items.sort(function(a, b) {
				if (sortValue === 'newest') {
					// Sort by date (newest first)
					const dateA = new Date($(a).find('.testimonial-date').text());
					const dateB = new Date($(b).find('.testimonial-date').text());
					return dateB - dateA;
				} else if (sortValue === 'highest') {
					// Sort by rating (highest first)
					const ratingA = parseInt($(a).data('rating'), 10);
					const ratingB = parseInt($(b).data('rating'), 10);
					return ratingB - ratingA;
				} else if (sortValue === 'lowest') {
					// Sort by rating (lowest first)
					const ratingA = parseInt($(a).data('rating'), 10);
					const ratingB = parseInt($(b).data('rating'), 10);
					return ratingA - ratingB;
				}
				return 0;
			});
			
			$.each($items, function(i, item) {
				$grid.append(item);
			});
		});
		
		// Function to apply combined filters
		function applyFilters(serviceType, ratingFilter) {
			// Reset visibility
			$('.testimonial-card').hide();
			let $visibleItems = $('.testimonial-card');
			
			// Apply service type filter
			if (serviceType !== 'all') {
				$visibleItems = $visibleItems.filter(function() {
					return $(this).data('service').split(',').includes(serviceType);
				});
			}
			
			// Apply rating filter
			if (ratingFilter !== 'all') {
				$visibleItems = $visibleItems.filter(function() {
					const rating = parseInt($(this).data('rating'), 10);
					return ratingFilter === '5' ? rating === 5 : rating >= 4;
				});
			}
			
			// Show filtered items
			$visibleItems.show();
			
			// Show/hide no results message
			if ($visibleItems.length === 0) {
				$('.no-testimonials-found').show();
			} else {
				$('.no-testimonials-found').hide();
			}
		}
	});
})(jQuery);
</script>

<?php
get_footer();
</kodu_content>