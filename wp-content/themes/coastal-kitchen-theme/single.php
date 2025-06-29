<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();
?>

<div id="primary" class="content-area">
	<main id="main" class="site-main">
		<div class="container">
			<div class="content-wrapper">

				<?php
				while ( have_posts() ) :
					the_post();

					// Different layouts based on post type
					if ( 'menu_item' === get_post_type() ) :
						get_template_part( 'template-parts/content', 'menu-item' );
					elseif ( 'staff' === get_post_type() ) :
						get_template_part( 'template-parts/content', 'staff' );
					elseif ( 'event' === get_post_type() ) :
						get_template_part( 'template-parts/content', 'event' );
					elseif ( 'testimonial' === get_post_type() ) :
						get_template_part( 'template-parts/content', 'testimonial' );
					else :
						// Standard blog post layout
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-featured-image">
									<?php the_post_thumbnail( 'full', array( 'class' => 'featured-image' ) ); ?>
								</div>
							<?php endif; ?>

							<header class="entry-header">
								<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

								<div class="entry-meta">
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
								</div><!-- .entry-meta -->
							</header><!-- .entry-header -->

							<div class="entry-content">
								<?php
								the_content(
									sprintf(
										wp_kses(
											/* translators: %s: Name of current post. Only visible to screen readers */
											__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'coastal-kitchen' ),
											array(
												'span' => array(
													'class' => array(),
												),
											)
										),
										wp_kses_post( get_the_title() )
									)
								);

								wp_link_pages(
									array(
										'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'coastal-kitchen' ),
										'after'  => '</div>',
									)
								);
								?>
							</div><!-- .entry-content -->

							<footer class="entry-footer">
								<?php if ( has_tag() ) : ?>
									<div class="post-tags">
										<i class="fas fa-tags" aria-hidden="true"></i>
										<?php the_tags( '', ', ', '' ); ?>
									</div>
								<?php endif; ?>

								<?php
								edit_post_link(
									sprintf(
										wp_kses(
											/* translators: %s: Name of current post. Only visible to screen readers */
											__( 'Edit <span class="screen-reader-text">%s</span>', 'coastal-kitchen' ),
											array(
												'span' => array(
													'class' => array(),
												),
											)
										),
										wp_kses_post( get_the_title() )
									),
									'<span class="edit-link">',
									'</span>'
								);
								?>
							</footer><!-- .entry-footer -->
						</article><!-- #post-<?php the_ID(); ?> -->

						<div class="post-navigation-container">
							<?php
							the_post_navigation(
								array(
									'prev_text' => '<span class="nav-subtitle"><i class="fas fa-arrow-left" aria-hidden="true"></i> ' . esc_html__( 'Previous:', 'coastal-kitchen' ) . '</span> <span class="nav-title">%title</span>',
									'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'coastal-kitchen' ) . ' <i class="fas fa-arrow-right" aria-hidden="true"></i></span> <span class="nav-title">%title</span>',
								)
							);
							?>
						</div>

						<?php
						// If comments are open or we have at least one comment, load up the comment template.
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;

					endif;

				endwhile; // End of the loop.
				?>

			</div><!-- .content-wrapper -->

			<?php
			// Only add sidebar for standard posts, not custom post types
			if ( 'post' === get_post_type() ) {
				get_sidebar();
			}
			?>
		</div><!-- .container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
</kodu_content>