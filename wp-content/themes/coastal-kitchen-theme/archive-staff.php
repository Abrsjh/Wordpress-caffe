<?php
/**
 * The template for displaying staff archive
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
				<h1 class="page-title"><?php esc_html_e( 'Our Team', 'coastal-kitchen' ); ?></h1>
				<div class="page-description">
					<?php esc_html_e( 'Meet the talented individuals who make Coastal Kitchen Bistro an exceptional dining experience.', 'coastal-kitchen' ); ?>
				</div>
			</header><!-- .page-header -->

			<div class="staff-filters">
				<?php
				// Get all department terms
				$departments = get_terms( array(
					'taxonomy'   => 'department',
					'hide_empty' => true,
				) );

				if ( $departments && ! is_wp_error( $departments ) ) :
					?>
					<div class="filter-label"><?php esc_html_e( 'Filter by Department:', 'coastal-kitchen' ); ?></div>
					<div class="filter-options">
						<button class="filter-option active" data-department="all"><?php esc_html_e( 'All', 'coastal-kitchen' ); ?></button>
						
						<?php foreach ( $departments as $department ) : ?>
							<button class="filter-option" data-department="<?php echo esc_attr( $department->slug ); ?>">
								<?php echo esc_html( $department->name ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div><!-- .staff-filters -->

			<?php
			// Feature the head chef or restaurant owner
			$featured_args = array(
				'post_type'      => 'staff',
				'posts_per_page' => 1,
				'meta_key'       => 'featured_staff',
				'meta_value'     => '1',
			);
			
			$featured_staff = new WP_Query( $featured_args );
			
			if ( $featured_staff->have_posts() ) :
				while ( $featured_staff->have_posts() ) :
					$featured_staff->the_post();
					
					// Get ACF fields
					$position = '';
					$bio = '';
					
					if ( function_exists( 'get_field' ) ) {
						$position = get_field( 'position' );
						$bio = get_field( 'bio' ) ? get_field( 'bio' ) : get_the_excerpt();
					} else {
						$bio = get_the_excerpt();
					}
					?>
					
					<div class="featured-staff-member">
						<div class="featured-staff-content">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="featured-staff-image">
									<?php the_post_thumbnail( 'large', array( 'class' => 'featured-image' ) ); ?>
								</div>
							<?php endif; ?>
							
							<div class="featured-staff-details">
								<h2 class="featured-staff-name"><?php the_title(); ?></h2>
								
								<?php if ( $position ) : ?>
									<div class="featured-staff-position"><?php echo esc_html( $position ); ?></div>
								<?php endif; ?>
								
								<div class="featured-staff-bio">
									<?php echo wp_kses_post( $bio ); ?>
								</div>
								
								<a href="<?php the_permalink(); ?>" class="btn btn-primary">
									<?php esc_html_e( 'Read Full Bio', 'coastal-kitchen' ); ?>
								</a>
							</div>
						</div>
					</div>
					
				<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>

			<div class="staff-departments">
				<?php
				if ( $departments && ! is_wp_error( $departments ) ) :
					foreach ( $departments as $department ) :
						// Get staff members for this department
						$args = array(
							'post_type'      => 'staff',
							'posts_per_page' => -1,
							'tax_query'      => array(
								array(
									'taxonomy' => 'department',
									'field'    => 'term_id',
									'terms'    => $department->term_id,
								),
							),
							'orderby'        => 'menu_order',
							'order'          => 'ASC',
							// Exclude featured staff from regular grid
							'meta_query'     => array(
								array(
									'key'     => 'featured_staff',
									'compare' => 'NOT EXISTS',
								),
							),
						);
						
						$staff_query = new WP_Query( $args );
						
						if ( $staff_query->have_posts() ) :
							?>
							<div class="staff-department" data-department="<?php echo esc_attr( $department->slug ); ?>">
								<h2 class="department-title"><?php echo esc_html( $department->name ); ?></h2>
								
								<?php if ( ! empty( $department->description ) ) : ?>
									<div class="department-description">
										<?php echo wp_kses_post( $department->description ); ?>
									</div>
								<?php endif; ?>
								
								<div class="staff-grid">
									<?php
									while ( $staff_query->have_posts() ) :
										$staff_query->the_post();
										
										// Get staff member details
										$position = '';
										$specialties = '';
										
										if ( function_exists( 'get_field' ) ) {
											$position = get_field( 'position' );
											$specialties = get_field( 'specialties' );
										}
										?>
										
										<div class="staff-member">
											<div class="staff-member-inner">
												<?php if ( has_post_thumbnail() ) : ?>
													<div class="staff-member-image">
														<a href="<?php the_permalink(); ?>">
															<?php the_post_thumbnail( 'staff-thumbnail' ); ?>
														</a>
													</div>
												<?php endif; ?>
												
												<div class="staff-member-content">
													<h3 class="staff-member-name">
														<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
													</h3>
													
													<?php if ( $position ) : ?>
														<div class="staff-member-position"><?php echo esc_html( $position ); ?></div>
													<?php endif; ?>
													
													<?php if ( $specialties ) : ?>
														<div class="staff-member-specialties">
															<?php echo esc_html( $specialties ); ?>
														</div>
													<?php endif; ?>
													
													<div class="staff-member-excerpt">
														<?php the_excerpt(); ?>
													</div>
													
													<a href="<?php the_permalink(); ?>" class="staff-member-link">
														<?php esc_html_e( 'Read Bio', 'coastal-kitchen' ); ?>
														<i class="fas fa-arrow-right" aria-hidden="true"></i>
													</a>
												</div>
											</div>
										</div>
										
									<?php endwhile; ?>
								</div><!-- .staff-grid -->
							</div><!-- .staff-department -->
						<?php
						endif;
						wp_reset_postdata();
					endforeach;
				endif;
				?>
			</div><!-- .staff-departments -->
			
			<div class="no-staff-found" style="display: none;">
				<p><?php esc_html_e( 'No team members found in this department.', 'coastal-kitchen' ); ?></p>
			</div>
			
			<div class="staff-cta">
				<div class="staff-cta-content">
					<h3><?php esc_html_e( 'Join Our Team', 'coastal-kitchen' ); ?></h3>
					<p><?php esc_html_e( 'Interested in becoming part of the Coastal Kitchen Bistro family? We\'re always looking for talented individuals who are passionate about food and hospitality.', 'coastal-kitchen' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Contact Us', 'coastal-kitchen' ); ?></a>
				</div>
			</div><!-- .staff-cta -->

		</div><!-- .container -->
	</main><!-- #main -->
</div><!-- #primary -->

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Restaurant",
	"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
	"employee": [
		<?php
		// Get all staff members for schema
		$schema_args = array(
			'post_type'      => 'staff',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		);
		
		$all_staff = new WP_Query( $schema_args );
		$staff_schema = array();
		
		if ( $all_staff->have_posts() ) {
			while ( $all_staff->have_posts() ) {
				$all_staff->the_post();
				
				$position = '';
				if ( function_exists( 'get_field' ) ) {
					$position = get_field( 'position' );
				}
				
				$person = array(
					'@type' => 'Person',
					'name' => get_the_title(),
					'url' => get_permalink()
				);
				
				if ( $position ) {
					$person['jobTitle'] = $position;
				}
				
				if ( has_post_thumbnail() ) {
					$person['image'] = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
				}
				
				$staff_schema[] = $person;
			}
			wp_reset_postdata();
		}
		
		echo implode( ',', array_map( 'json_encode', $staff_schema ) );
		?>
	]
}
</script>

<script>
(function($) {
	// Department filtering functionality
	$(document).ready(function() {
		// Department filtering
		$('.filter-option').on('click', function() {
			const department = $(this).data('department');
			
			// Update active class
			$('.filter-option').removeClass('active');
			$(this).addClass('active');
			
			// Show/hide staff departments
			if (department === 'all') {
				$('.staff-department').show();
				$('.no-staff-found').hide();
			} else {
				const $targetDepartment = $('.staff-department[data-department="' + department + '"]');
				$('.staff-department').hide();
				
				if ($targetDepartment.length) {
					$targetDepartment.show();
					$('.no-staff-found').hide();
				} else {
					$('.no-staff-found').show();
				}
			}
		});
	});
})(jQuery);
</script>

<?php
get_footer();
</kodu_content>