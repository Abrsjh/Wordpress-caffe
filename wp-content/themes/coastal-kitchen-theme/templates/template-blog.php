<?php
/**
 * Template Name: Blog Page
 *
 * The template for displaying the blog with enhanced SEO features.
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();

// Get current page for pagination
$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

// Get selected category if any
$category = isset( $_GET['category'] ) ? sanitize_text_field( $_GET['category'] ) : '';

// Build query arguments
$args = array(
	'post_type'      => 'post',
	'posts_per_page' => 9,
	'paged'          => $paged,
);

// Add category filter if selected
if ( ! empty( $category ) ) {
	$args['category_name'] = $category;
}

// Get search query if any
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
if ( ! empty( $search_query ) ) {
	$args['s'] = $search_query;
}

// Run the query
$blog_query = new WP_Query( $args );
?>

<div id="primary" class="content-area">
	<main id="main" class="site-main">
		
		<div class="blog-hero">
			<div class="container">
				<div class="blog-hero-content">
					<h1 class="page-title">
						<?php
						if ( ! empty( $search_query ) ) {
							/* translators: %s: search query */
							printf( esc_html__( 'Search Results for: %s', 'coastal-kitchen' ), '<span>' . esc_html( $search_query ) . '</span>' );
						} elseif ( ! empty( $category ) ) {
							/* translators: %s: category name */
							printf( esc_html__( 'Category: %s', 'coastal-kitchen' ), '<span>' . esc_html( str_replace( '-', ' ', $category ) ) . '</span>' );
						} else {
							echo esc_html( get_the_title() ?: __( 'From Our Kitchen', 'coastal-kitchen' ) );
						}
						?>
					</h1>
					
					<div class="page-description">
						<?php
						if ( empty( $search_query ) && empty( $category ) ) {
							echo wp_kses_post( get_the_content() ?: __( 'Explore our latest culinary insights, recipes, local ingredient spotlights, and restaurant news.', 'coastal-kitchen' ) );
						}
						?>
					</div>
				</div>
			</div>
		</div><!-- .blog-hero -->
		
		<div class="blog-filters">
			<div class="container">
				<div class="filters-row">
					<div class="filter-categories">
						<form action="<?php echo esc_url( get_permalink() ); ?>" method="get" id="category-filter-form">
							<label for="category-filter"><?php esc_html_e( 'Filter by Topic:', 'coastal-kitchen' ); ?></label>
							<select id="category-filter" name="category" class="category-filter">
								<option value=""><?php esc_html_e( 'All Topics', 'coastal-kitchen' ); ?></option>
								
								<?php
								$categories = get_categories();
								foreach ( $categories as $cat ) :
									?>
									<option value="<?php echo esc_attr( $cat->slug ); ?>" <?php selected( $category, $cat->slug ); ?>>
										<?php echo esc_html( $cat->name ); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<noscript>
								<button type="submit" class="btn btn-sm"><?php esc_html_e( 'Filter', 'coastal-kitchen' ); ?></button>
							</noscript>
						</form>
					</div>
					
					<div class="blog-search">
						<form role="search" method="get" class="search-form" action="<?php echo esc_url( get_permalink() ); ?>">
							<label for="blog-search-input" class="screen-reader-text"><?php esc_html_e( 'Search blog:', 'coastal-kitchen' ); ?></label>
							<input type="search" id="blog-search-input" class="search-field" placeholder="<?php esc_attr_e( 'Search blog...', 'coastal-kitchen' ); ?>" value="<?php echo esc_attr( $search_query ); ?>" name="s" />
							<button type="submit" class="search-submit">
								<i class="fas fa-search" aria-hidden="true"></i>
								<span class="screen-reader-text"><?php esc_html_e( 'Search', 'coastal-kitchen' ); ?></span>
							</button>
							
							<?php
							// Keep category when searching
							if ( ! empty( $category ) ) :
								?>
								<input type="hidden" name="category" value="<?php echo esc_attr( $category ); ?>">
							<?php endif; ?>
						</form>
					</div>
				</div>
			</div>
		</div><!-- .blog-filters -->
		
		<div class="blog-content">
			<div class="container">
				
				<?php if ( $blog_query->have_posts() ) : ?>
					
					<div class="blog-grid">
						<?php
						while ( $blog_query->have_posts() ) :
							$blog_query->the_post();
							
							// Get post data
							$categories = get_the_category();
							$post_date = get_the_date();
							$author_id = get_the_author_meta( 'ID' );
							$author_name = get_the_author_meta( 'display_name' );
							$post_excerpt = get_the_excerpt();
							$has_thumbnail = has_post_thumbnail();
							$thumbnail_url = $has_thumbnail ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) : '';
							$permalink = get_permalink();
							
							// Get reading time
							$content = get_the_content();
							$word_count = str_word_count( strip_tags( $content ) );
							$reading_time = ceil( $word_count / 200 ); // Assuming 200 words per minute reading speed
							?>
							
							<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
								<div class="blog-card-inner">
									<?php if ( $has_thumbnail ) : ?>
										<div class="blog-card-image">
											<a href="<?php echo esc_url( $permalink ); ?>" class="post-thumbnail">
												<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>" />
											</a>
											
											<?php if ( ! empty( $categories ) ) : ?>
												<div class="blog-card-category">
													<a href="<?php echo esc_url( get_term_link( $categories[0] ) ); ?>">
														<?php echo esc_html( $categories[0]->name ); ?>
													</a>
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>
									
									<div class="blog-card-content">
										<div class="blog-card-meta">
											<span class="post-date">
												<i class="far fa-calendar-alt" aria-hidden="true"></i>
												<?php echo esc_html( $post_date ); ?>
											</span>
											
											<span class="post-reading-time">
												<i class="far fa-clock" aria-hidden="true"></i>
												<?php
												/* translators: %d: reading time in minutes */
												printf( esc_html( _n( '%d min read', '%d min read', $reading_time, 'coastal-kitchen' ) ), esc_html( $reading_time ) );
												?>
											</span>
										</div>
										
										<h2 class="blog-card-title">
											<a href="<?php echo esc_url( $permalink ); ?>">
												<?php the_title(); ?>
											</a>
										</h2>
										
										<div class="blog-card-excerpt">
											<?php echo wp_kses_post( $post_excerpt ); ?>
										</div>
										
										<div class="blog-card-footer">
											<a href="<?php echo esc_url( $permalink ); ?>" class="read-more">
												<?php esc_html_e( 'Read More', 'coastal-kitchen' ); ?>
												<i class="fas fa-arrow-right" aria-hidden="true"></i>
											</a>
											
											<div class="post-author">
												<?php echo get_avatar( $author_id, 24 ); ?>
												<span><?php echo esc_html( $author_name ); ?></span>
											</div>
										</div>
									</div>
								</div>
							</article><!-- #post-<?php the_ID(); ?> -->
							
						<?php endwhile; ?>
					</div><!-- .blog-grid -->
					
					<?php
					// Pagination
					$big = 999999999;
					$pagination = paginate_links( array(
						'base'    => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
						'format'  => '?paged=%#%',
						'current' => max( 1, $paged ),
						'total'   => $blog_query->max_num_pages,
						'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i> ' . esc_html__( 'Previous', 'coastal-kitchen' ),
						'next_text' => esc_html__( 'Next', 'coastal-kitchen' ) . ' <i class="fas fa-chevron-right" aria-hidden="true"></i>',
					) );
					
					if ( $pagination ) :
						?>
						<div class="blog-pagination">
							<?php echo $pagination; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php endif; ?>
					
				<?php else : ?>
					
					<div class="no-posts-found">
						<h2><?php esc_html_e( 'No posts found', 'coastal-kitchen' ); ?></h2>
						
						<?php if ( ! empty( $search_query ) || ! empty( $category ) ) : ?>
							<p>
								<?php esc_html_e( 'Sorry, no posts matched your criteria. Please try a different search or category.', 'coastal-kitchen' ); ?>
							</p>
							
							<div class="reset-filters">
								<a href="<?php echo esc_url( get_permalink() ); ?>" class="btn btn-secondary">
									<?php esc_html_e( 'Reset Filters', 'coastal-kitchen' ); ?>
								</a>
							</div>
						<?php else : ?>
							<p>
								<?php esc_html_e( 'No blog posts have been published yet. Check back soon for new content!', 'coastal-kitchen' ); ?>
							</p>
						<?php endif; ?>
					</div>
					
				<?php endif; ?>
				
				<?php wp_reset_postdata(); ?>
				
			</div><!-- .container -->
		</div><!-- .blog-content -->
		
		<div class="blog-sidebar-section">
			<div class="container">
				<div class="blog-sidebar-grid">
					<div class="blog-content-main">
						<div class="featured-posts">
							<h2 class="section-title"><?php esc_html_e( 'Featured Articles', 'coastal-kitchen' ); ?></h2>
							
							<?php
							// Get featured posts
							$featured_args = array(
								'post_type'      => 'post',
								'posts_per_page' => 3,
								'meta_query'     => array(
									array(
										'key'   => 'featured_post',
										'value' => '1',
									),
								),
							);
							
							$featured_query = new WP_Query( $featured_args );
							
							if ( $featured_query->have_posts() ) :
								?>
								<div class="featured-posts-grid">
									<?php
									while ( $featured_query->have_posts() ) :
										$featured_query->the_post();
										
										// Get post data
										$categories = get_the_category();
										$post_date = get_the_date();
										$author_id = get_the_author_meta( 'ID' );
										$author_name = get_the_author_meta( 'display_name' );
										$post_excerpt = wp_trim_words( get_the_excerpt(), 20 );
										$has_thumbnail = has_post_thumbnail();
										$thumbnail_url = $has_thumbnail ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) : '';
										$permalink = get_permalink();
										?>
										
										<article id="post-<?php the_ID(); ?>" <?php post_class( 'featured-post' ); ?>>
											<div class="featured-post-inner">
												<?php if ( $has_thumbnail ) : ?>
													<div class="featured-post-image">
														<a href="<?php echo esc_url( $permalink ); ?>">
															<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>" />
														</a>
													</div>
												<?php endif; ?>
												
												<div class="featured-post-content">
													<?php if ( ! empty( $categories ) ) : ?>
														<div class="featured-post-category">
															<a href="<?php echo esc_url( get_term_link( $categories[0] ) ); ?>">
																<?php echo esc_html( $categories[0]->name ); ?>
															</a>
														</div>
													<?php endif; ?>
													
													<h3 class="featured-post-title">
														<a href="<?php echo esc_url( $permalink ); ?>">
															<?php the_title(); ?>
														</a>
													</h3>
													
													<div class="featured-post-meta">
														<span class="post-date">
															<i class="far fa-calendar-alt" aria-hidden="true"></i>
															<?php echo esc_html( $post_date ); ?>
														</span>
														
														<span class="post-author">
															<i class="far fa-user" aria-hidden="true"></i>
															<?php echo esc_html( $author_name ); ?>
														</span>
													</div>
													
													<div class="featured-post-excerpt">
														<?php echo wp_kses_post( $post_excerpt ); ?>
													</div>
													
													<a href="<?php echo esc_url( $permalink ); ?>" class="read-more">
														<?php esc_html_e( 'Read Article', 'coastal-kitchen' ); ?>
														<i class="fas fa-arrow-right" aria-hidden="true"></i>
													</a>
												</div>
											</div>
										</article>
										
									<?php endwhile; ?>
								</div><!-- .featured-posts-grid -->
								
							<?php
							else :
								?>
								<div class="no-featured-posts">
									<p><?php esc_html_e( 'No featured articles to display.', 'coastal-kitchen' ); ?></p>
								</div>
							<?php
							endif;
							wp_reset_postdata();
							?>
						</div><!-- .featured-posts -->
						
						<div class="popular-categories">
							<h2 class="section-title"><?php esc_html_e( 'Popular Topics', 'coastal-kitchen' ); ?></h2>
							
							<div class="categories-list">
								<?php
								$categories = get_categories( array(
									'orderby'    => 'count',
									'order'      => 'DESC',
									'number'     => 6,
									'hide_empty' => true,
								) );
								
								if ( ! empty( $categories ) ) :
									foreach ( $categories as $cat ) :
										$cat_link = get_term_link( $cat );
										$cat_count = $cat->count;
										?>
										
										<a href="<?php echo esc_url( add_query_arg( 'category', $cat->slug, get_permalink() ) ); ?>" class="category-item">
											<span class="category-name"><?php echo esc_html( $cat->name ); ?></span>
											<span class="category-count"><?php echo esc_html( $cat_count ); ?></span>
										</a>
										
									<?php
									endforeach;
								else :
									?>
									<div class="no-categories">
										<p><?php esc_html_e( 'No categories to display.', 'coastal-kitchen' ); ?></p>
									</div>
								<?php endif; ?>
							</div>
						</div><!-- .popular-categories -->
					</div><!-- .blog-content-main -->
					
					<div class="blog-sidebar">
						<div class="sidebar-widget about-widget">
							<h3 class="widget-title"><?php esc_html_e( 'About Our Blog', 'coastal-kitchen' ); ?></h3>
							<div class="widget-content">
								<p><?php esc_html_e( 'Our blog shares culinary insights, seasonal recipes, local ingredient spotlights, and the latest news from Coastal Kitchen Bistro.', 'coastal-kitchen' ); ?></p>
							</div>
						</div>
						
						<div class="sidebar-widget newsletter-widget">
							<h3 class="widget-title"><?php esc_html_e( 'Subscribe', 'coastal-kitchen' ); ?></h3>
							<div class="widget-content">
								<p><?php esc_html_e( 'Get our latest recipes and articles delivered to your inbox.', 'coastal-kitchen' ); ?></p>
								
								<form class="newsletter-form-sidebar" id="sidebar-newsletter-form">
									<div class="form-group">
										<input type="email" id="sidebar-newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Your email address', 'coastal-kitchen' ); ?>" required>
										<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Subscribe', 'coastal-kitchen' ); ?></button>
									</div>
								</form>
								
								<div id="sidebar-newsletter-response" class="newsletter-response" style="display: none;"></div>
							</div>
						</div>
						
						<div class="sidebar-widget recent-posts-widget">
							<h3 class="widget-title"><?php esc_html_e( 'Recent Posts', 'coastal-kitchen' ); ?></h3>
							<div class="widget-content">
								<?php
								$recent_posts_args = array(
									'post_type'      => 'post',
									'posts_per_page' => 5,
									'orderby'        => 'date',
									'order'          => 'DESC',
								);
								
								$recent_posts = new WP_Query( $recent_posts_args );
								
								if ( $recent_posts->have_posts() ) :
									?>
									<ul class="recent-posts-list">
										<?php
										while ( $recent_posts->have_posts() ) :
											$recent_posts->the_post();
											
											$post_date = get_the_date();
											?>
											
											<li class="recent-post">
												<?php if ( has_post_thumbnail() ) : ?>
													<div class="recent-post-image">
														<a href="<?php the_permalink(); ?>">
															<?php the_post_thumbnail( 'thumbnail' ); ?>
														</a>
													</div>
												<?php endif; ?>
												
												<div class="recent-post-content">
													<h4 class="recent-post-title">
														<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
													</h4>
													<div class="recent-post-date">
														<i class="far fa-calendar-alt" aria-hidden="true"></i>
														<?php echo esc_html( $post_date ); ?>
													</div>
												</div>
											</li>
											
										<?php endwhile; ?>
									</ul>
								
								<?php else : ?>
									
									<div class="no-recent-posts">
										<p><?php esc_html_e( 'No recent posts to display.', 'coastal-kitchen' ); ?></p>
									</div>
									
								<?php
								endif;
								wp_reset_postdata();
								?>
							</div>
						</div>
						
						<div class="sidebar-widget tags-widget">
							<h3 class="widget-title"><?php esc_html_e( 'Popular Tags', 'coastal-kitchen' ); ?></h3>
							<div class="widget-content">
								<?php
								$tags = get_tags( array(
									'orderby'    => 'count',
									'order'      => 'DESC',
									'number'     => 15,
									'hide_empty' => true,
								) );
								
								if ( $tags ) :
									?>
									<div class="tags-cloud">
										<?php
										foreach ( $tags as $tag ) :
											?>
											<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag-link">
												<?php echo esc_html( $tag->name ); ?>
											</a>
										<?php endforeach; ?>
									</div>
								
								<?php else : ?>
									
									<div class="no-tags">
										<p><?php esc_html_e( 'No tags to display.', 'coastal-kitchen' ); ?></p>
									</div>
									
								<?php endif; ?>
							</div>
						</div>
						
						<div class="sidebar-widget cta-widget">
							<div class="widget-content">
								<div class="sidebar-cta">
									<h3><?php esc_html_e( 'Visit Us Today', 'coastal-kitchen' ); ?></h3>
									<p><?php esc_html_e( 'Experience our seasonal menu featuring fresh local ingredients.', 'coastal-kitchen' ); ?></p>
									<a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Make a Reservation', 'coastal-kitchen' ); ?></a>
								</div>
							</div>
						</div>
					</div><!-- .blog-sidebar -->
				</div><!-- .blog-sidebar-grid -->
			</div><!-- .container -->
		</div><!-- .blog-sidebar-section -->
		
		<div class="blog-cta-section">
			<div class="container">
				<div class="blog-cta-content">
					<h2><?php esc_html_e( 'Want to Try Our Cuisine?', 'coastal-kitchen' ); ?></h2>
					<p><?php esc_html_e( 'Visit Coastal Kitchen Bistro to experience our modern American cuisine with fresh seafood specialties.', 'coastal-kitchen' ); ?></p>
					<div class="blog-cta-buttons">
						<a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'View Menu', 'coastal-kitchen' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Make a Reservation', 'coastal-kitchen' ); ?></a>
					</div>
				</div>
			</div>
		</div><!-- .blog-cta-section -->
		
	</main><!-- #main -->
</div><!-- #primary -->

<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Blog",
	"headline": "<?php echo esc_js( get_the_title() ?: __( 'From Our Kitchen', 'coastal-kitchen' ) ); ?>",
	"description": "<?php echo esc_js( __( 'Explore our latest culinary insights, recipes, local ingredient spotlights, and restaurant news.', 'coastal-kitchen' ) ); ?>",
	"url": "<?php echo esc_url( get_permalink() ); ?>",
	"publisher": {
		"@type": "Organization",
		"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
		"logo": {
			"@type": "ImageObject",
			"url": "<?php echo esc_url( get_theme_file_uri( 'images/logo.png' ) ); ?>"
		}
	},
	"mainEntityOfPage": {
		"@type": "WebPage",
		"@id": "<?php echo esc_url( get_permalink() ); ?>"
	},
	"blogPost": [
		<?php
		// Reset and rerun the query for schema
		wp_reset_postdata();
		$schema_args = array(
			'post_type'      => 'post',
			'posts_per_page' => 10,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);
		
		$schema_query = new WP_Query( $schema_args );
		$schema_posts = array();
		
		if ( $schema_query->have_posts() ) {
			while ( $schema_query->have_posts() ) {
				$schema_query->the_post();
				
				$post_date = get_the_date( 'c' );
				$author_name = get_the_author_meta( 'display_name' );
				$excerpt = get_the_excerpt();
				$permalink = get_permalink();
				$thumbnail_url = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';
				
				$post_schema = array(
					'@type' => 'BlogPosting',
					'headline' => get_the_title(),
					'description' => $excerpt,
					'url' => $permalink,
					'datePublished' => $post_date,
					'dateModified' => get_the_modified_date( 'c' ),
					'author' => array(
						'@type' => 'Person',
						'name' => $author_name
					),
					'publisher' => array(
						'@type' => 'Organization',
						'name' => get_bloginfo( 'name' ),
						'logo' => array(
							'@type' => 'ImageObject',
							'url' => get_theme_file_uri( 'images/logo.png' )
						)
					),
					'mainEntityOfPage' => array(
						'@type' => 'WebPage',
						'@id' => $permalink
					)
				);
				
				if ( ! empty( $thumbnail_url ) ) {
					$post_schema['image'] = array(
						'@type' => 'ImageObject',
						'url' => $thumbnail_url
					);
				}
				
				$schema_posts[] = $post_schema;
			}
			wp_reset_postdata();
		}
		
		echo implode( ',', array_map( 'json_encode', $schema_posts ) );
		?>
	]
}
</script>

<script>
(function($) {
	$(document).ready(function() {
		// Auto-submit category filter on change
		$('#category-filter').on('change', function() {
			$('#category-filter-form').submit();
		});
		
		// Newsletter form submission
		$('#sidebar-newsletter-form').on('submit', function(e) {
			e.preventDefault();
			
			const $form = $(this);
			const $response = $('#sidebar-newsletter-response');
			const email = $('#sidebar-newsletter-email').val();
			
			if (!email) {
				return;
			}
			
			// Simulate form submission (would be replaced with AJAX in production)
			$form.find('button[type="submit"]').prop('disabled', true).html('Subscribing...');
			
			setTimeout(function() {
				$form.hide();
				$response.html('<div class="alert alert-success"><p>Thank you for subscribing to our newsletter!</p></div>').show();
			}, 1000);
		});
	});
})(jQuery);
</script>

<?php
get_footer();
</kodu_content>