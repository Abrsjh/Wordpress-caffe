<?php
/**
 * Template part for displaying menu items
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Coastal_Kitchen_Bistro
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'menu-item-single' ); ?>>
	<div class="menu-item-container">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="menu-item-image-large">
				<?php the_post_thumbnail( 'full', array( 'class' => 'featured-image' ) ); ?>
			</div>
		<?php endif; ?>

		<div class="menu-item-content-single">
			<header class="menu-item-header">
				<h1 class="menu-item-title"><?php the_title(); ?></h1>
				
				<?php
				// Get price from ACF
				$price = '';
				if ( function_exists( 'get_field' ) ) {
					$price = get_field( 'price' );
				}
				
				if ( $price ) :
					?>
					<div class="menu-item-price">
						<?php echo esc_html( $price ); ?>
					</div>
				<?php endif; ?>
				
				<?php
				// Get dietary restrictions
				$dietary_terms = get_the_terms( get_the_ID(), 'dietary_restriction' );
				if ( $dietary_terms && ! is_wp_error( $dietary_terms ) ) :
					?>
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
							
							echo '<span class="dietary-icon" title="' . esc_attr( $term->name ) . '"><i class="fas ' . esc_attr( $icon_class ) . '" aria-hidden="true"></i> ' . esc_html( $term->name ) . '</span>';
						}
						?>
					</div>
				<?php endif; ?>
			</header><!-- .menu-item-header -->

			<div class="menu-item-description">
				<?php the_content(); ?>
			</div><!-- .menu-item-description -->

			<?php
			// Get additional details from ACF
			$ingredients = '';
			$seasonal = '';
			$pairing = '';
			
			if ( function_exists( 'get_field' ) ) {
				$ingredients = get_field( 'ingredients' );
				$seasonal = get_field( 'seasonal_availability' );
				$pairing = get_field( 'pairing_suggestions' );
			}
			?>

			<div class="menu-item-details">
				<?php if ( $ingredients ) : ?>
					<div class="menu-item-ingredients">
						<h3><?php esc_html_e( 'Ingredients', 'coastal-kitchen' ); ?></h3>
						<p><?php echo esc_html( $ingredients ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( $seasonal ) : ?>
					<div class="menu-item-seasonal">
						<h3><?php esc_html_e( 'Seasonal Availability', 'coastal-kitchen' ); ?></h3>
						<p><?php echo esc_html( $seasonal ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( $pairing ) : ?>
					<div class="menu-item-pairing">
						<h3><?php esc_html_e( 'Pairing Suggestions', 'coastal-kitchen' ); ?></h3>
						<p><?php echo esc_html( $pairing ); ?></p>
					</div>
				<?php endif; ?>
			</div><!-- .menu-item-details -->

			<?php
			// Get menu category
			$menu_categories = get_the_terms( get_the_ID(), 'menu_category' );
			if ( $menu_categories && ! is_wp_error( $menu_categories ) ) :
				$category = $menu_categories[0];
				$args = array(
					'post_type'      => 'menu_item',
					'posts_per_page' => 4,
					'post__not_in'   => array( get_the_ID() ),
					'tax_query'      => array(
						array(
							'taxonomy' => 'menu_category',
							'field'    => 'term_id',
							'terms'    => $category->term_id,
						),
					),
				);
				
				$related_items = new WP_Query( $args );
				
				if ( $related_items->have_posts() ) :
					?>
					<div class="related-menu-items">
						<h3><?php esc_html_e( 'More From This Category', 'coastal-kitchen' ); ?></h3>
						<div class="related-items-grid">
							<?php
							while ( $related_items->have_posts() ) :
								$related_items->the_post();
								
								$related_price = '';
								if ( function_exists( 'get_field' ) ) {
									$related_price = get_field( 'price' );
								}
								?>
								<div class="related-menu-item">
									<?php if ( has_post_thumbnail() ) : ?>
										<a href="<?php the_permalink(); ?>" class="related-item-image">
											<?php the_post_thumbnail( 'medium' ); ?>
										</a>
									<?php endif; ?>
									
									<div class="related-item-content">
										<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
										<?php if ( $related_price ) : ?>
											<div class="related-item-price"><?php echo esc_html( $related_price ); ?></div>
										<?php endif; ?>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
					</div>
					<?php
					wp_reset_postdata();
				endif;
			endif;
			?>

			<div class="menu-item-navigation">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'menu_item' ) ); ?>" class="btn btn-primary">
					<?php esc_html_e( 'Back to Menu', 'coastal-kitchen' ); ?>
				</a>
				
				<?php
				// Get reservation page URL
				$reservation_url = home_url( '/reservations/' );
				?>
				<a href="<?php echo esc_url( $reservation_url ); ?>" class="btn btn-secondary">
					<?php esc_html_e( 'Reserve a Table', 'coastal-kitchen' ); ?>
				</a>
			</div>
		</div><!-- .menu-item-content-single -->
	</div><!-- .menu-item-container -->
</article><!-- #post-<?php the_ID(); ?> -->