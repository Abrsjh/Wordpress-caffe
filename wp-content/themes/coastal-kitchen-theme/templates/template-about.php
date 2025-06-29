<?php
/**
 * Template Name: About Page
 *
 * The template for displaying the about page with restaurant story, team, and values.
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();
?>

<div id="primary" class="content-area full-width">
	<main id="main" class="site-main">
		
		<div class="about-hero">
			<div class="container">
				<div class="about-hero-content">
					<h1 class="page-title"><?php echo esc_html( get_the_title() ); ?></h1>
					<div class="page-description">
						<?php
						if ( function_exists( 'get_field' ) && get_field( 'hero_subtitle' ) ) {
							echo wp_kses_post( get_field( 'hero_subtitle' ) );
						} else {
							esc_html_e( 'Discover our story, our passion for local ingredients, and the team behind Coastal Kitchen Bistro.', 'coastal-kitchen' );
						}
						?>
					</div>
				</div>
			</div>
		</div><!-- .about-hero -->
		
		<div class="about-story-section">
			<div class="container">
				<div class="about-story-grid">
					<div class="about-story-content">
						<div class="section-header">
							<h2>
								<?php
								if ( function_exists( 'get_field' ) && get_field( 'story_title' ) ) {
									echo wp_kses_post( get_field( 'story_title' ) );
								} else {
									esc_html_e( 'Our Story', 'coastal-kitchen' );
								}
								?>
							</h2>
						</div>
						
						<div class="story-content">
							<?php
							if ( function_exists( 'get_field' ) && get_field( 'story_content' ) ) {
								echo wp_kses_post( get_field( 'story_content' ) );
							} else {
								// Default content
								?>
								<p><?php esc_html_e( 'Coastal Kitchen Bistro was born from a passion for fresh seafood and a desire to create a dining experience that celebrates the bounty of the Pacific Northwest. Founded in 2015 by Chef Michael Reynolds and restaurateur Emily Chen, our restaurant began as a small waterfront café serving locally-sourced seafood dishes to the Seattle community.', 'coastal-kitchen' ); ?></p>
								
								<p><?php esc_html_e( 'What started as a humble 30-seat bistro quickly gained recognition for its innovative approach to traditional seafood cuisine, commitment to sustainability, and warm, inviting atmosphere. As word spread about our fresh ingredients and creative menu, we expanded to our current location, a renovated boathouse with panoramic views of the waterfront.', 'coastal-kitchen' ); ?></p>
								
								<p><?php esc_html_e( 'Today, Coastal Kitchen Bistro continues to honor its founding principles: supporting local fishermen and farmers, serving sustainable seafood, and creating memorable dining experiences that connect guests to the rich culinary heritage of the Pacific Northwest.', 'coastal-kitchen' ); ?></p>
							<?php } ?>
						</div>
					</div>
					
					<div class="about-story-image">
						<?php
						if ( function_exists( 'get_field' ) && get_field( 'story_image' ) ) {
							echo wp_get_attachment_image( get_field( 'story_image' ), 'large', false, array( 'class' => 'story-img' ) );
						} else {
							// Default image
							?>
							<img src="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-story.jpg' ) ); ?>" alt="<?php esc_attr_e( 'The story of Coastal Kitchen Bistro', 'coastal-kitchen' ); ?>" class="story-img">
						<?php } ?>
					</div>
				</div>
			</div>
		</div><!-- .about-story-section -->
		
		<div class="about-mission-section">
			<div class="container">
				<div class="about-mission-content">
					<div class="section-header text-center">
						<h2>
							<?php
							if ( function_exists( 'get_field' ) && get_field( 'mission_title' ) ) {
								echo wp_kses_post( get_field( 'mission_title' ) );
							} else {
								esc_html_e( 'Our Mission & Values', 'coastal-kitchen' );
							}
							?>
						</h2>
					</div>
					
					<div class="mission-statement">
						<?php
						if ( function_exists( 'get_field' ) && get_field( 'mission_statement' ) ) {
							echo wp_kses_post( get_field( 'mission_statement' ) );
						} else {
							?>
							<p class="lead-text"><?php esc_html_e( 'At Coastal Kitchen Bistro, our mission is to create exceptional dining experiences that celebrate the flavors of the Pacific Northwest while supporting sustainable practices and our local community.', 'coastal-kitchen' ); ?></p>
						<?php } ?>
					</div>
					
					<div class="values-grid">
						<div class="value-item">
							<div class="value-icon">
								<i class="fas fa-leaf" aria-hidden="true"></i>
							</div>
							<h3><?php esc_html_e( 'Sustainability', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'We are committed to sustainable sourcing and environmentally responsible practices throughout our operations.', 'coastal-kitchen' ); ?></p>
						</div>
						
						<div class="value-item">
							<div class="value-icon">
								<i class="fas fa-utensils" aria-hidden="true"></i>
							</div>
							<h3><?php esc_html_e( 'Culinary Excellence', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'We pursue excellence in every dish, combining traditional techniques with innovative approaches to create memorable flavors.', 'coastal-kitchen' ); ?></p>
						</div>
						
						<div class="value-item">
							<div class="value-icon">
								<i class="fas fa-handshake" aria-hidden="true"></i>
							</div>
							<h3><?php esc_html_e( 'Community', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'We foster relationships with local producers, fishermen, and farmers, supporting our community and regional economy.', 'coastal-kitchen' ); ?></p>
						</div>
						
						<div class="value-item">
							<div class="value-icon">
								<i class="fas fa-heart" aria-hidden="true"></i>
							</div>
							<h3><?php esc_html_e( 'Hospitality', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'We create warm, inclusive experiences where every guest feels welcome and valued during their time with us.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .about-mission-section -->
		
		<div class="about-team-section">
			<div class="container">
				<div class="section-header text-center">
					<h2>
						<?php
						if ( function_exists( 'get_field' ) && get_field( 'team_title' ) ) {
							echo wp_kses_post( get_field( 'team_title' ) );
						} else {
							esc_html_e( 'Meet Our Team', 'coastal-kitchen' );
						}
						?>
					</h2>
					<p class="section-description">
						<?php esc_html_e( 'The passionate culinary experts and hospitality professionals behind Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?>
					</p>
				</div>
				
				<?php
				// Check if we have featured staff members to display
				$args = array(
					'post_type'      => 'staff',
					'posts_per_page' => 4,
					'meta_query'     => array(
						array(
							'key'   => 'featured_staff',
							'value' => '1',
						),
					),
				);
				
				$team_query = new WP_Query( $args );
				
				if ( $team_query->have_posts() ) :
					?>
					<div class="team-grid">
						<?php
						while ( $team_query->have_posts() ) :
							$team_query->the_post();
							
							// Get staff details
							$position = '';
							$bio = '';
							
							if ( function_exists( 'get_field' ) ) {
								$position = get_field( 'position' );
								$bio = get_field( 'short_bio' );
							}
							?>
							
							<div class="team-member">
								<div class="team-member-inner">
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="team-member-image">
											<a href="<?php the_permalink(); ?>">
												<?php the_post_thumbnail( 'medium' ); ?>
											</a>
										</div>
									<?php endif; ?>
									
									<div class="team-member-content">
										<h3 class="team-member-name">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h3>
										
										<?php if ( $position ) : ?>
											<div class="team-member-position"><?php echo esc_html( $position ); ?></div>
										<?php endif; ?>
										
										<?php if ( $bio ) : ?>
											<div class="team-member-bio"><?php echo wp_kses_post( $bio ); ?></div>
										<?php else : ?>
											<div class="team-member-bio"><?php echo wp_kses_post( wp_trim_words( get_the_content(), 30 ) ); ?></div>
										<?php endif; ?>
										
										<a href="<?php the_permalink(); ?>" class="read-more">
											<?php esc_html_e( 'Read More', 'coastal-kitchen' ); ?>
											<i class="fas fa-arrow-right" aria-hidden="true"></i>
										</a>
									</div>
								</div>
							</div>
							
						<?php endwhile; ?>
					</div><!-- .team-grid -->
					
				<?php else : ?>
					
					<!-- Default team members if no staff custom post types are found -->
					<div class="team-grid">
						<div class="team-member">
							<div class="team-member-inner">
								<div class="team-member-image">
									<img src="<?php echo esc_url( get_theme_file_uri( 'images/chef-michael.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Chef Michael Reynolds', 'coastal-kitchen' ); ?>">
								</div>
								<div class="team-member-content">
									<h3 class="team-member-name">Michael Reynolds</h3>
									<div class="team-member-position"><?php esc_html_e( 'Executive Chef & Co-Owner', 'coastal-kitchen' ); ?></div>
									<div class="team-member-bio">
										<p><?php esc_html_e( 'With over 20 years of culinary experience, Chef Michael brings his passion for seafood and locally-sourced ingredients to every dish at Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?></p>
									</div>
								</div>
							</div>
						</div>
						
						<div class="team-member">
							<div class="team-member-inner">
								<div class="team-member-image">
									<img src="<?php echo esc_url( get_theme_file_uri( 'images/emily-chen.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Emily Chen', 'coastal-kitchen' ); ?>">
								</div>
								<div class="team-member-content">
									<h3 class="team-member-name">Emily Chen</h3>
									<div class="team-member-position"><?php esc_html_e( 'Co-Owner & General Manager', 'coastal-kitchen' ); ?></div>
									<div class="team-member-bio">
										<p><?php esc_html_e( 'Emily\'s background in hospitality and business management ensures that every guest receives an exceptional dining experience from the moment they walk through our doors.', 'coastal-kitchen' ); ?></p>
									</div>
								</div>
							</div>
						</div>
						
						<div class="team-member">
							<div class="team-member-inner">
								<div class="team-member-image">
									<img src="<?php echo esc_url( get_theme_file_uri( 'images/chef-sophia.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Sophia Martinez', 'coastal-kitchen' ); ?>">
								</div>
								<div class="team-member-content">
									<h3 class="team-member-name">Sophia Martinez</h3>
									<div class="team-member-position"><?php esc_html_e( 'Pastry Chef', 'coastal-kitchen' ); ?></div>
									<div class="team-member-bio">
										<p><?php esc_html_e( 'Trained in Paris, Sophia creates desserts that blend classic techniques with Pacific Northwest ingredients, resulting in sweet finales that complement our savory menu.', 'coastal-kitchen' ); ?></p>
									</div>
								</div>
							</div>
						</div>
						
						<div class="team-member">
							<div class="team-member-inner">
								<div class="team-member-image">
									<img src="<?php echo esc_url( get_theme_file_uri( 'images/james-wilson.jpg' ) ); ?>" alt="<?php esc_attr_e( 'James Wilson', 'coastal-kitchen' ); ?>">
								</div>
								<div class="team-member-content">
									<h3 class="team-member-name">James Wilson</h3>
									<div class="team-member-position"><?php esc_html_e( 'Bar Manager & Mixologist', 'coastal-kitchen' ); ?></div>
									<div class="team-member-bio">
										<p><?php esc_html_e( 'James crafts our award-winning cocktail program, focusing on seasonal ingredients, house-made infusions, and creative twists on classic drinks.', 'coastal-kitchen' ); ?></p>
									</div>
								</div>
							</div>
						</div>
					</div><!-- .team-grid -->
					
				<?php
				endif;
				wp_reset_postdata();
				?>
				
				<div class="team-cta">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'staff' ) ); ?>" class="btn btn-secondary">
						<?php esc_html_e( 'Meet Our Full Team', 'coastal-kitchen' ); ?>
					</a>
				</div>
			</div>
		</div><!-- .about-team-section -->
		
		<div class="about-sourcing-section">
			<div class="container">
				<div class="about-sourcing-grid">
					<div class="sourcing-image">
						<?php
						if ( function_exists( 'get_field' ) && get_field( 'sourcing_image' ) ) {
							echo wp_get_attachment_image( get_field( 'sourcing_image' ), 'large', false, array( 'class' => 'sourcing-img' ) );
						} else {
							?>
							<img src="<?php echo esc_url( get_theme_file_uri( 'images/local-sourcing.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Local sourcing at Coastal Kitchen Bistro', 'coastal-kitchen' ); ?>" class="sourcing-img">
						<?php } ?>
					</div>
					
					<div class="sourcing-content">
						<div class="section-header">
							<h2>
								<?php
								if ( function_exists( 'get_field' ) && get_field( 'sourcing_title' ) ) {
									echo wp_kses_post( get_field( 'sourcing_title' ) );
								} else {
									esc_html_e( 'Local Sourcing Philosophy', 'coastal-kitchen' );
								}
								?>
							</h2>
						</div>
						
						<div class="sourcing-text">
							<?php
							if ( function_exists( 'get_field' ) && get_field( 'sourcing_content' ) ) {
								echo wp_kses_post( get_field( 'sourcing_content' ) );
							} else {
								?>
								<p><?php esc_html_e( 'At Coastal Kitchen Bistro, we believe that the best ingredients are found close to home. Our commitment to local sourcing means we work directly with regional fishermen, farmers, and producers to bring the freshest seasonal ingredients to your table.', 'coastal-kitchen' ); ?></p>
								
								<p><?php esc_html_e( 'By partnering with local producers, we not only ensure peak freshness and flavor but also reduce our environmental footprint while supporting our regional economy.', 'coastal-kitchen' ); ?></p>
								
								<h3><?php esc_html_e( 'Our Local Partners', 'coastal-kitchen' ); ?></h3>
								<ul class="partner-list">
									<li><strong><?php esc_html_e( 'Puget Sound Seafood Collective', 'coastal-kitchen' ); ?></strong> — <?php esc_html_e( 'Sustainable seafood caught daily', 'coastal-kitchen' ); ?></li>
									<li><strong><?php esc_html_e( 'Skagit Valley Farms', 'coastal-kitchen' ); ?></strong> — <?php esc_html_e( 'Seasonal organic produce', 'coastal-kitchen' ); ?></li>
									<li><strong><?php esc_html_e( 'Whidbey Island Creamery', 'coastal-kitchen' ); ?></strong> — <?php esc_html_e( 'Artisanal cheeses', 'coastal-kitchen' ); ?></li>
									<li><strong><?php esc_html_e( 'Olympic Peninsula Foragers', 'coastal-kitchen' ); ?></strong> — <?php esc_html_e( 'Wild mushrooms and edible plants', 'coastal-kitchen' ); ?></li>
									<li><strong><?php esc_html_e( 'Seattle Urban Farms', 'coastal-kitchen' ); ?></strong> — <?php esc_html_e( 'Microgreens and herbs', 'coastal-kitchen' ); ?></li>
								</ul>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .about-sourcing-section -->
		
		<div class="about-awards-section">
			<div class="container">
				<div class="section-header text-center">
					<h2>
						<?php
						if ( function_exists( 'get_field' ) && get_field( 'awards_title' ) ) {
							echo wp_kses_post( get_field( 'awards_title' ) );
						} else {
							esc_html_e( 'Awards & Recognition', 'coastal-kitchen' );
						}
						?>
					</h2>
				</div>
				
				<div class="awards-grid">
					<div class="award-item">
						<div class="award-year">2023</div>
						<div class="award-content">
							<h3 class="award-title"><?php esc_html_e( 'Best Seafood Restaurant', 'coastal-kitchen' ); ?></h3>
							<div class="award-org"><?php esc_html_e( 'Seattle Dining Awards', 'coastal-kitchen' ); ?></div>
						</div>
					</div>
					
					<div class="award-item">
						<div class="award-year">2022</div>
						<div class="award-content">
							<h3 class="award-title"><?php esc_html_e( 'Sustainable Business Award', 'coastal-kitchen' ); ?></h3>
							<div class="award-org"><?php esc_html_e( 'Washington Green Business Association', 'coastal-kitchen' ); ?></div>
						</div>
					</div>
					
					<div class="award-item">
						<div class="award-year">2021</div>
						<div class="award-content">
							<h3 class="award-title"><?php esc_html_e( 'Chef of the Year', 'coastal-kitchen' ); ?></h3>
							<div class="award-org"><?php esc_html_e( 'Pacific Northwest Culinary Alliance', 'coastal-kitchen' ); ?></div>
						</div>
					</div>
					
					<div class="award-item">
						<div class="award-year">2020</div>
						<div class="award-content">
							<h3 class="award-title"><?php esc_html_e( 'Best Waterfront Dining', 'coastal-kitchen' ); ?></h3>
							<div class="award-org"><?php esc_html_e( 'City Magazine Reader\'s Choice', 'coastal-kitchen' ); ?></div>
						</div>
					</div>
					
					<div class="award-item">
						<div class="award-year">2019</div>
						<div class="award-content">
							<h3 class="award-title"><?php esc_html_e( 'Best New Restaurant', 'coastal-kitchen' ); ?></h3>
							<div class="award-org"><?php esc_html_e( 'Seattle Eater Awards', 'coastal-kitchen' ); ?></div>
						</div>
					</div>
					
					<div class="award-item">
						<div class="award-year">2018</div>
						<div class="award-content">
							<h3 class="award-title"><?php esc_html_e( 'Top 10 Farm-to-Table Restaurants', 'coastal-kitchen' ); ?></h3>
							<div class="award-org"><?php esc_html_e( 'Northwest Food & Wine', 'coastal-kitchen' ); ?></div>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .about-awards-section -->
		
		<div class="about-timeline-section">
			<div class="container">
				<div class="section-header text-center">
					<h2>
						<?php
						if ( function_exists( 'get_field' ) && get_field( 'timeline_title' ) ) {
							echo wp_kses_post( get_field( 'timeline_title' ) );
						} else {
							esc_html_e( 'Our Journey', 'coastal-kitchen' );
						}
						?>
					</h2>
				</div>
				
				<div class="timeline">
					<div class="timeline-item">
						<div class="timeline-dot"></div>
						<div class="timeline-date">2015</div>
						<div class="timeline-content">
							<h3><?php esc_html_e( 'The Beginning', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'Chef Michael and Emily open the original 30-seat Coastal Kitchen Café in Seattle\'s waterfront district.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="timeline-item">
						<div class="timeline-dot"></div>
						<div class="timeline-date">2017</div>
						<div class="timeline-content">
							<h3><?php esc_html_e( 'Growth & Recognition', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'After gaining recognition for our innovative seafood dishes, we expand to our current location in the renovated historic boathouse.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="timeline-item">
						<div class="timeline-dot"></div>
						<div class="timeline-date">2018</div>
						<div class="timeline-content">
							<h3><?php esc_html_e( 'Farm-to-Table Commitment', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'We launch our local sourcing initiative, partnering with regional farmers, fishermen, and producers to bring the freshest ingredients to our menu.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="timeline-item">
						<div class="timeline-dot"></div>
						<div class="timeline-date">2020</div>
						<div class="timeline-content">
							<h3><?php esc_html_e( 'Adapting & Evolving', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'During challenging times, we pivot to create innovative takeout options while maintaining our commitment to quality and sustainability.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="timeline-item">
						<div class="timeline-dot"></div>
						<div class="timeline-date">2022</div>
						<div class="timeline-content">
							<h3><?php esc_html_e( 'Expansion & Innovation', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'We open our private dining room and launch our catering services, bringing the Coastal Kitchen experience to events and special occasions.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
					
					<div class="timeline-item">
						<div class="timeline-dot"></div>
						<div class="timeline-date">2023</div>
						<div class="timeline-content">
							<h3><?php esc_html_e( 'Looking Forward', 'coastal-kitchen' ); ?></h3>
							<p><?php esc_html_e( 'As we continue to grow and evolve, we remain committed to our founding principles: fresh local ingredients, sustainable practices, and creating memorable dining experiences.', 'coastal-kitchen' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .about-timeline-section -->
		
		<div class="about-gallery-section">
			<div class="container">
				<div class="section-header text-center">
					<h2>
						<?php
						if ( function_exists( 'get_field' ) && get_field( 'gallery_title' ) ) {
							echo wp_kses_post( get_field( 'gallery_title' ) );
						} else {
							esc_html_e( 'Our Space', 'coastal-kitchen' );
						}
						?>
					</h2>
					<p class="section-description">
						<?php esc_html_e( 'Experience the welcoming ambiance and waterfront views of Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?>
					</p>
				</div>
				
				<?php
				if ( function_exists( 'get_field' ) && get_field( 'gallery_images' ) ) {
					$gallery_images = get_field( 'gallery_images' );
					if ( $gallery_images ) :
						?>
						<div class="gallery-grid">
							<?php foreach ( $gallery_images as $image ) : ?>
								<div class="gallery-item">
									<a href="<?php echo esc_url( $image['url'] ); ?>" class="gallery-link" data-fancybox="gallery">
										<img src="<?php echo esc_url( $image['sizes']['medium_large'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" class="gallery-image">
									</a>
								</div>
							<?php endforeach; ?>
						</div>
					<?php
					endif;
				} else {
					// Default gallery
					?>
					<div class="gallery-grid">
						<div class="gallery-item">
							<a href="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-interior-1.jpg' ) ); ?>" class="gallery-link" data-fancybox="gallery">
								<img src="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-interior-1.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Coastal Kitchen Bistro interior dining area', 'coastal-kitchen' ); ?>" class="gallery-image">
							</a>
						</div>
						
						<div class="gallery-item">
							<a href="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-patio.jpg' ) ); ?>" class="gallery-link" data-fancybox="gallery">
								<img src="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-patio.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Waterfront patio dining', 'coastal-kitchen' ); ?>" class="gallery-image">
							</a>
						</div>
						
						<div class="gallery-item">
							<a href="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-bar.jpg' ) ); ?>" class="gallery-link" data-fancybox="gallery">
								<img src="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-bar.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Craft cocktail bar', 'coastal-kitchen' ); ?>" class="gallery-image">
							</a>
						</div>
						
						<div class="gallery-item">
							<a href="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-private-room.jpg' ) ); ?>" class="gallery-link" data-fancybox="gallery">
								<img src="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-private-room.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Private dining room', 'coastal-kitchen' ); ?>" class="gallery-image">
							</a>
						</div>
						
						<div class="gallery-item">
							<a href="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-view.jpg' ) ); ?>" class="gallery-link" data-fancybox="gallery">
								<img src="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-view.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Waterfront view from the restaurant', 'coastal-kitchen' ); ?>" class="gallery-image">
							</a>
						</div>
						
						<div class="gallery-item">
							<a href="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-kitchen.jpg' ) ); ?>" class="gallery-link" data-fancybox="gallery">
								<img src="<?php echo esc_url( get_theme_file_uri( 'images/restaurant-kitchen.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Open kitchen', 'coastal-kitchen' ); ?>" class="gallery-image">
							</a>
						</div>
					</div>
				<?php } ?>
			</div>
		</div><!-- .about-gallery-section -->
		
		<div class="about-cta-section">
			<div class="container">
				<div class="about-cta-content">
					<h2><?php esc_html_e( 'Experience Coastal Kitchen Bistro', 'coastal-kitchen' ); ?></h2>
					<p><?php esc_html_e( 'Join us for a memorable dining experience featuring the freshest local ingredients and breathtaking waterfront views.', 'coastal-kitchen' ); ?></p>
					<div class="about-cta-buttons">
						<a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'View Our Menu', 'coastal-kitchen' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Make a Reservation', 'coastal-kitchen' ); ?></a>
					</div>
				</div>
			</div>
		</div><!-- .about-cta-section -->
		
	</main><!-- #main -->
</div><!-- #primary -->

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Restaurant",
	"name": "Coastal Kitchen Bistro",
	"description": "Modern American restaurant with seafood specialties, featuring fresh local ingredients, waterfront views, and craft cocktails in Seattle.",
	"url": "<?php echo esc_url( home_url( '/' ) ); ?>",
	"image": "<?php echo esc_url( get_theme_file_uri( 'images/logo.png' ) ); ?>",
	"telephone": "+12065551234",
	"priceRange": "$$$",
	"address": {
		"@type": "PostalAddress",
		"streetAddress": "123 Oceanfront Ave",
		"addressLocality": "Seattle",
		"addressRegion": "WA",
		"postalCode": "98101",
		"addressCountry": "US"
	},
	"servesCuisine": ["American", "Seafood", "Farm-to-Table"],
	"hasMenu": "<?php echo esc_url( home_url( '/menu/' ) ); ?>",
	"founder": [
		{
			"@type": "Person",
			"name": "Michael Reynolds",
			"jobTitle": "Executive Chef & Co-Owner"
		},
		{
			"@type": "Person",
			"name": "Emily Chen",
			"jobTitle": "Co-Owner & General Manager"
		}
	],
	"foundingDate": "2015",
	"foundingLocation": {
		"@type": "Place",
		"address": {
			"@type": "PostalAddress",
			"addressLocality": "Seattle",
			"addressRegion": "WA",
			"addressCountry": "US"
		}
	},
	"award": [
		"Best Seafood Restaurant - Seattle Dining Awards 2023",
		"Sustainable Business Award - Washington Green Business Association 2022",
		"Chef of the Year - Pacific Northwest Culinary Alliance 2021",
		"Best Waterfront Dining - City Magazine Reader's Choice 2020",
		"Best New Restaurant - Seattle Eater Awards 2019",
		"Top 10 Farm-to-Table Restaurants - Northwest Food & Wine 2018"
	]
}
</script>

<script>
(function($) {
	$(document).ready(function() {
		// Initialize FancyBox for gallery if it exists
		if (typeof $.fancybox === 'function') {
			$('[data-fancybox]').fancybox({
				loop: true,
				buttons: [
					'zoom',
					'slideShow',
					'fullScreen',
					'close'
				],
				animationEffect: 'fade',
				transitionEffect: 'fade'
			});
		}
	});
})(jQuery);
</script>

<?php
get_footer();
</kodu_content>