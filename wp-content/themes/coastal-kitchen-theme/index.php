<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();
?>

	<main id="primary" class="site-main">
		<div class="container">
			<div class="content-area">

				<?php if ( have_posts() ) : ?>

					<div class="blog-posts">
						<?php
						/* Start the Loop */
						while ( have_posts() ) :
							the_post();
							?>

							<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-post' ); ?>>
								<div class="post-inner">
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="post-thumbnail">
											<a href="<?php the_permalink(); ?>">
												<?php the_post_thumbnail( 'large', array( 'class' => 'featured-image', 'alt' => get_the_title() ) ); ?>
											</a>
										</div>
									<?php endif; ?>

									<div class="post-content">
										<header class="post-header">
											<?php
											if ( is_singular() ) :
												the_title( '<h1 class="post-title">', '</h1>' );
											else :
												the_title( '<h2 class="post-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
											endif;

											if ( 'post' === get_post_type() ) :
												?>
												<div class="post-meta">
													<span class="post-date">
														<i class="far fa-calendar-alt" aria-hidden="true"></i>
														<?php the_time( get_option( 'date_format' ) ); ?>
													</span>

													<span class="post-author">
														<i class="far fa-user" aria-hidden="true"></i>
														<?php the_author_posts_link(); ?>
													</span>

													<?php if ( has_category() ) : ?>
														<span class="post-categories">
															<i class="far fa-folder-open" aria-hidden="true"></i>
															<?php the_category( ', ' ); ?>
														</span>
													<?php endif; ?>
												</div><!-- .post-meta -->
											<?php endif; ?>
										</header><!-- .post-header -->

										<div class="post-excerpt">
											<?php the_excerpt(); ?>
										</div><!-- .post-excerpt -->

										<footer class="post-footer">
											<a href="<?php the_permalink(); ?>" class="btn btn-primary read-more">
												<?php esc_html_e( 'Read More', 'coastal-kitchen' ); ?>
											</a>
											
											<?php if ( has_tag() ) : ?>
												<div class="post-tags">
													<i class="fas fa-tags" aria-hidden="true"></i>
													<?php the_tags( '', ', ', '' ); ?>
												</div>
											<?php endif; ?>
										</footer><!-- .post-footer -->
									</div><!-- .post-content -->
								</div><!-- .post-inner -->
							</article><!-- #post-<?php the_ID(); ?> -->

						<?php endwhile; ?>
					</div><!-- .blog-posts -->

					<?php
					// Display pagination
					coastal_kitchen_pagination();

				else :
					?>

					<div class="no-results">
						<h2><?php esc_html_e( 'No Posts Found', 'coastal-kitchen' ); ?></h2>
						<p><?php esc_html_e( 'Sorry, but no posts match your criteria. Please try again with different keywords or browse our site using the navigation menu.', 'coastal-kitchen' ); ?></p>
						
						<?php get_search_form(); ?>
					</div><!-- .no-results -->

				<?php endif; ?>

			</div><!-- .content-area -->

			<?php get_sidebar(); ?>
		</div><!-- .container -->
	</main><!-- #primary -->

<?php
get_footer();
</kodu_content>