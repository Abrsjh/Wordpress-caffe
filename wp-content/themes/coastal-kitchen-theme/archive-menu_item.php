<?php
/**
 * The template for displaying menu items archive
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
				<h1 class="page-title"><?php esc_html_e( 'Our Menu', 'coastal-kitchen' ); ?></h1>
				<div class="page-description">
					<?php esc_html_e( 'Explore our seasonal offerings crafted with fresh, locally-sourced ingredients.', 'coastal-kitchen' ); ?>
				</div>
			</header><!-- .page-header -->

			<div class="menu-filters">
				<div class="menu-categories-filter">
					<?php
					// Get all menu categories
					$menu_categories = get_terms( array(
						'taxonomy'   => 'menu_category',
						'hide_empty' => true,
					) );

					if ( $menu_categories && ! is_wp_error( $menu_categories ) ) :
						?>
						<div class="filter-label"><?php esc_html_e( 'Filter by Category:', 'coastal-kitchen' ); ?></div>
						<div class="filter-options">
							<button class="filter-option active" data-category="all"><?php esc_html_e( 'All', 'coastal-kitchen' ); ?></button>
							
							<?php foreach ( $menu_categories as $category ) : ?>
								<button class="filter-option" data-category="<?php echo esc_attr( $category->slug ); ?>">
									<?php echo esc_html( $category->name ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="menu-dietary-filter">
					<?php
					// Get all dietary restriction terms
					$dietary_restrictions = get_terms( array(
						'taxonomy'   => 'dietary_restriction',
						'hide_empty' => true,
					) );

					if ( $dietary_restrictions && ! is_wp_error( $dietary_restrictions ) ) :
						?>
						<div class="filter-label"><?php esc_html_e( 'Dietary Options:', 'coastal-kitchen' ); ?></div>
						<div class="filter-options">
							<?php foreach ( $dietary_restrictions as $restriction ) : 
								// Map dietary restriction to appropriate icon
								$icon_class = 'fa-circle'; // Default icon
								switch ( strtolower( $restriction->slug ) ) {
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
								?>
								<label class="dietary-filter-option">
									<input type="checkbox" value="<?php echo esc_attr( $restriction->slug ); ?>" class="dietary-checkbox">
									<span class="dietary-icon"><i class="fas <?php echo esc_attr( $icon_class ); ?>" aria-hidden="true"></i></span>
									<span class="dietary-name"><?php echo esc_html( $restriction->name ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div><!-- .menu-filters -->

			<div class="menu-categories">
				<?php
				if ( $menu_categories && ! is_wp_error( $menu_categories ) ) :
					foreach ( $menu_categories as $category ) :
						// Get menu items for this category
						$args = array(
							'post_type'      => 'menu_item',
							'posts_per_page' => -1,
							'tax_query'      => array(
								array(
									'taxonomy' => 'menu_category',
									'field'    => 'term_id',
									'terms'    => $category->term_id,
								),
							),
							'orderby'        => 'menu_order',
							'order'          => 'ASC',
						);
						
						$menu_query = new WP_Query( $args );
						
						if ( $menu_query->have_posts() ) :
							?>
							<div class="menu-category" data-category="<?php echo esc_attr( $category->slug ); ?>">
								<h2 class="menu-category-title"><?php echo esc_html( $category->name ); ?></h2>
								
								<?php if ( ! empty( $category->description ) ) : ?>
									<div class="menu-category-description">
										<?php echo wp_kses_post( $category->description ); ?>
									</div>
								<?php endif; ?>
								
								<div class="menu-items">
									<?php
									while ( $menu_query->have_posts() ) :
										$menu_query->the_post();
										
										// Get menu item details
										$price = '';
										if ( function_exists( 'get_field' ) ) {
											$price = get_field( 'price' );
										}
										
										// Get dietary restrictions
										$item_dietary = array();
										$dietary_terms = get_the_terms( get_the_ID(), 'dietary_restriction' );
										if ( $dietary_terms && ! is_wp_error( $dietary_terms ) ) {
											foreach ( $dietary_terms as $term ) {
												$item_dietary[] = $term->slug;
											}
										}
										
										// Build dietary classes
										$dietary_classes = ! empty( $item_dietary ) ? ' dietary-' . implode( ' dietary-', $item_dietary ) : '';
										?>
										
										<div class="menu-item<?php echo esc_attr( $dietary_classes ); ?>" data-dietary="<?php echo esc_attr( implode( ',', $item_dietary ) ); ?>">
											<div class="menu-item-inner">
												<?php if ( has_post_thumbnail() ) : ?>
													<div class="menu-item-image">
														<a href="<?php the_permalink(); ?>">
															<?php the_post_thumbnail( 'menu-item-thumbnail' ); ?>
														</a>
													</div>
												<?php endif; ?>
												
												<div class="menu-item-content">
													<h3 class="menu-item-title">
														<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
														
														<?php if ( $price ) : ?>
															<span class="menu-item-price"><?php echo esc_html( $price ); ?></span>
														<?php endif; ?>
													</h3>
													
													<?php if ( $dietary_terms && ! is_wp_error( $dietary_terms ) ) : ?>
														<div class="menu-item-dietary">
															<?php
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
																
																echo '<span class="dietary-icon" title="' . esc_attr( $term->name ) . '"><i class="fas ' . esc_attr( $icon_class ) . '" aria-hidden="true"></i><span class="screen-reader-text">' . esc_html( $term->name ) . '</span></span>';
															}
															?>
														</div>
													<?php endif; ?>
													
													<div class="menu-item-description">
														<?php the_excerpt(); ?>
													</div>
													
													<a href="<?php the_permalink(); ?>" class="menu-item-link">
														<?php esc_html_e( 'View Details', 'coastal-kitchen' ); ?>
														<i class="fas fa-arrow-right" aria-hidden="true"></i>
													</a>
												</div>
											</div>
										</div>
										
									<?php endwhile; ?>
								</div><!-- .menu-items -->
							</div><!-- .menu-category -->
						<?php
						endif;
						wp_reset_postdata();
					endforeach;
				endif;
				?>
			</div><!-- .menu-categories -->
			
			<div class="no-items-found" style="display: none;">
				<p><?php esc_html_e( 'No menu items match your selected filters. Please try different filter options.', 'coastal-kitchen' ); ?></p>
			</div>
			
			<div class="menu-cta">
				<div class="menu-cta-content">
					<h3><?php esc_html_e( 'Ready to Experience Our Cuisine?', 'coastal-kitchen' ); ?></h3>
					<p><?php esc_html_e( 'Join us for a memorable dining experience. Make a reservation today!', 'coastal-kitchen' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Reserve a Table', 'coastal-kitchen' ); ?></a>
				</div>
			</div><!-- .menu-cta -->

		</div><!-- .container -->
	</main><!-- #main -->
</div><!-- #primary -->

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Restaurant",
	"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
	"hasMenu": {
		"@type": "Menu",
		"name": "<?php esc_html_e( 'Our Menu', 'coastal-kitchen' ); ?>",
		"hasMenuSection": [
			<?php
			$schema_sections = array();
			
			if ( $menu_categories && ! is_wp_error( $menu_categories ) ) {
				foreach ( $menu_categories as $index => $category ) {
					$args = array(
						'post_type'      => 'menu_item',
						'posts_per_page' => -1,
						'tax_query'      => array(
							array(
								'taxonomy' => 'menu_category',
								'field'    => 'term_id',
								'terms'    => $category->term_id,
							),
						),
					);
					
					$menu_items_query = new WP_Query( $args );
					
					if ( $menu_items_query->have_posts() ) {
						$schema_section = array(
							'@type' => 'MenuSection',
							'name' => $category->name,
							'hasMenuItem' => array(),
						);
						
						while ( $menu_items_query->have_posts() ) {
							$menu_items_query->the_post();
							
							$price = '';
							if ( function_exists( 'get_field' ) ) {
								$price = get_field( 'price' );
								$price_value = preg_replace( '/[^0-9.]/', '', $price );
							}
							
							$item = array(
								'@type' => 'MenuItem',
								'name' => get_the_title(),
								'description' => get_the_excerpt(),
								'url' => get_permalink(),
							);
							
							if ( $price ) {
								$item['offers'] = array(
									'@type' => 'Offer',
									'price' => $price_value,
									'priceCurrency' => 'USD'
								);
							}
							
							if ( has_post_thumbnail() ) {
								$item['image'] = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
							}
							
							$schema_section['hasMenuItem'][] = $item;
						}
						
						$schema_sections[] = $schema_section;
						wp_reset_postdata();
					}
				}
				
				echo implode( ',', array_map( function($section) {
					return json_encode($section);
				}, $schema_sections ) );
			}
			?>
		]
	}
}
</script>

<script>
(function($) {
	// Menu filtering functionality
	$(document).ready(function() {
		// Category filtering
		$('.filter-option').on('click', function() {
			const category = $(this).data('category');
			
			// Update active class
			$('.filter-option').removeClass('active');
			$(this).addClass('active');
			
			// Show/hide menu categories
			if (category === 'all') {
				$('.menu-category').show();
			} else {
				$('.menu-category').hide();
				$('.menu-category[data-category="' + category + '"]').show();
			}
			
			// Apply dietary filters as well
			applyDietaryFilters();
		});
		
		// Dietary filtering
		$('.dietary-checkbox').on('change', function() {
			applyDietaryFilters();
		});
		
		function applyDietaryFilters() {
			// Get selected dietary restrictions
			const selectedDietary = [];
			$('.dietary-checkbox:checked').each(function() {
				selectedDietary.push($(this).val());
			});
			
			// If no dietary filters selected, show all items
			if (selectedDietary.length === 0) {
				$('.menu-item').show();
				$('.no-items-found').hide();
				return;
			}
			
			// Get visible categories based on category filter
			const visibleCategories = $('.menu-category:visible');
			let visibleItems = 0;
			
			// For each visible category, filter items
			visibleCategories.each(function() {
				const categoryItems = $(this).find('.menu-item');
				let categoryHasVisibleItems = false;
				
				// For each menu item in the category
				categoryItems.each(function() {
					const itemDietary = $(this).data('dietary');
					let shouldShow = true;
					
					// Item must have all selected dietary restrictions
					for (const dietary of selectedDietary) {
						if (!itemDietary || !itemDietary.includes(dietary)) {
							shouldShow = false;
							break;
						}
					}
					
					if (shouldShow) {
						$(this).show();
						visibleItems++;
						categoryHasVisibleItems = true;
					} else {
						$(this).hide();
					}
				});
				
				// If no items in this category match, hide the category title too
				if (!categoryHasVisibleItems) {
					$(this).find('.menu-category-title, .menu-category-description').hide();
				} else {
					$(this).find('.menu-category-title, .menu-category-description').show();
				}
			});
			
			// Show "no items found" message if no visible items
			if (visibleItems === 0) {
				$('.no-items-found').show();
			} else {
				$('.no-items-found').hide();
			}
		}
	});
})(jQuery);
</script>

<?php
get_footer();
</kodu_content>