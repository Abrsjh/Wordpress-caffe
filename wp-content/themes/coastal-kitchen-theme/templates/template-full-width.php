<?php
/**
 * Template Name: Full Width Page
 *
 * The template for displaying full width pages without sidebar.
 *
 * @link https://developer.wordpress.org/themes/template-files-section/page-template-files/
 *
 * @package Coastal_Kitchen_Bistro
 */

get_header();
?>

<div id="primary" class="content-area full-width">
	<main id="main" class="site-main">
		<div class="container">
			<?php
			while ( have_posts() ) :
				the_post();
				?>

				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						
						<?php if ( has_excerpt() ) : ?>
							<div class="entry-subtitle">
								<?php the_excerpt(); ?>
							</div>
						<?php endif; ?>
					</header><!-- .entry-header -->

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="page-featured-image">
							<?php the_post_thumbnail( 'full', array( 'class' => 'featured-image' ) ); ?>
						</div>
					<?php endif; ?>

					<div class="entry-content">
						<?php
						the_content();
						
						wp_link_pages(
							array(
								'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'coastal-kitchen' ),
								'after'  => '</div>',
							)
						);
						?>
					</div><!-- .entry-content -->

					<?php if ( get_edit_post_link() ) : ?>
						<footer class="entry-footer">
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
					<?php endif; ?>
				</article><!-- #post-<?php the_ID(); ?> -->

				<?php
				// If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;

			endwhile; // End of the loop.
			?>
		</div><!-- .container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
</kodu_content>