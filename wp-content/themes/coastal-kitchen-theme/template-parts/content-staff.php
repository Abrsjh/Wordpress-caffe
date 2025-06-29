<?php
/**
 * Template part for displaying staff profiles
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Coastal_Kitchen_Bistro
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'staff-single' ); ?>>
	<div class="staff-container">
		<div class="staff-header">
			<h1 class="staff-title"><?php the_title(); ?></h1>
			
			<?php
			// Get position from ACF
			$position = '';
			if ( function_exists( 'get_field' ) ) {
				$position = get_field( 'position' );
			}
			
			if ( $position ) :
				?>
				<div class="staff-position">
					<?php echo esc_html( $position ); ?>
				</div>
			<?php endif; ?>
			
			<?php
			// Get department terms
			$department_terms = get_the_terms( get_the_ID(), 'department' );
			if ( $department_terms && ! is_wp_error( $department_terms ) ) :
				?>
				<div class="staff-department">
					<?php
					$departments = array();
					foreach ( $department_terms as $term ) {
						$departments[] = $term->name;
					}
					echo esc_html( implode( ', ', $departments ) );
					?>
				</div>
			<?php endif; ?>
		</div><!-- .staff-header -->

		<div class="staff-content-wrapper">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="staff-image-large">
					<?php the_post_thumbnail( 'large', array( 'class' => 'featured-image' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="staff-content">
				<?php
				// Get bio from ACF or use content
				$bio = '';
				if ( function_exists( 'get_field' ) ) {
					$bio = get_field( 'bio' );
				}
				
				if ( empty( $bio ) ) {
					the_content();
				} else {
					echo wp_kses_post( $bio );
				}
				?>
				
				<?php
				// Get additional details from ACF
				$specialties = '';
				$experience = '';
				$education = '';
				$awards = '';
				
				if ( function_exists( 'get_field' ) ) {
					$specialties = get_field( 'specialties' );
					$experience = get_field( 'experience' );
					$education = get_field( 'education' );
					$awards = get_field( 'awards' );
				}
				?>

				<div class="staff-details">
					<?php if ( $specialties ) : ?>
						<div class="staff-specialties">
							<h3><?php esc_html_e( 'Specialties', 'coastal-kitchen' ); ?></h3>
							<p><?php echo esc_html( $specialties ); ?></p>
						</div>
					<?php endif; ?>

					<?php if ( $experience ) : ?>
						<div class="staff-experience">
							<h3><?php esc_html_e( 'Experience', 'coastal-kitchen' ); ?></h3>
							<?php echo wp_kses_post( $experience ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $education ) : ?>
						<div class="staff-education">
							<h3><?php esc_html_e( 'Education', 'coastal-kitchen' ); ?></h3>
							<?php echo wp_kses_post( $education ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $awards ) : ?>
						<div class="staff-awards">
							<h3><?php esc_html_e( 'Awards & Recognition', 'coastal-kitchen' ); ?></h3>
							<?php echo wp_kses_post( $awards ); ?>
						</div>
					<?php endif; ?>
				</div><!-- .staff-details -->
			</div><!-- .staff-content -->
		</div><!-- .staff-content-wrapper -->

		<?php
		// Get related staff members from same department
		if ( $department_terms && ! is_wp_error( $department_terms ) ) :
			$department = $department_terms[0];
			$args = array(
				'post_type'      => 'staff',
				'posts_per_page' => 3,
				'post__not_in'   => array( get_the_ID() ),
				'tax_query'      => array(
					array(
						'taxonomy' => 'department',
						'field'    => 'term_id',
						'terms'    => $department->term_id,
					),
				),
			);
			
			$related_staff = new WP_Query( $args );
			
			if ( $related_staff->have_posts() ) :
				?>
				<div class="related-staff-members">
					<h3><?php esc_html_e( 'Meet More Team Members', 'coastal-kitchen' ); ?></h3>
					<div class="related-staff-grid">
						<?php
						while ( $related_staff->have_posts() ) :
							$related_staff->the_post();
							
							$related_position = '';
							if ( function_exists( 'get_field' ) ) {
								$related_position = get_field( 'position' );
							}
							?>
							<div class="related-staff-member">
								<?php if ( has_post_thumbnail() ) : ?>
									<a href="<?php the_permalink(); ?>" class="related-staff-image">
										<?php the_post_thumbnail( 'staff-thumbnail' ); ?>
									</a>
								<?php endif; ?>
								
								<div class="related-staff-content">
									<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
									<?php if ( $related_position ) : ?>
										<div class="related-staff-position"><?php echo esc_html( $related_position ); ?></div>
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

		<div class="staff-navigation">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'staff' ) ); ?>" class="btn btn-primary">
				<?php esc_html_e( 'View All Team Members', 'coastal-kitchen' ); ?>
			</a>
			
			<?php
			// Get contact page URL
			$contact_url = home_url( '/contact/' );
			?>
			<a href="<?php echo esc_url( $contact_url ); ?>" class="btn btn-secondary">
				<?php esc_html_e( 'Contact Us', 'coastal-kitchen' ); ?>
			</a>
		</div><!-- .staff-navigation -->
	</div><!-- .staff-container -->
</article><!-- #post-<?php the_ID(); ?> -->