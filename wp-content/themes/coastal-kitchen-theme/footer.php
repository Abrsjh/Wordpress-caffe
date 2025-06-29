<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #page div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Coastal_Kitchen_Bistro
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="container">
			<div class="footer-container">
				<div class="footer-widget-area">
					<div class="footer-widget footer-contact">
						<h3><?php esc_html_e( 'Contact Us', 'coastal-kitchen' ); ?></h3>
						<?php coastal_kitchen_contact_info(); ?>
					</div>

					<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
						<div class="footer-widget">
							<?php dynamic_sidebar( 'footer-1' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
						<div class="footer-widget">
							<?php dynamic_sidebar( 'footer-2' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
						<div class="footer-widget">
							<?php dynamic_sidebar( 'footer-3' ); ?>
						</div>
					<?php endif; ?>
				</div><!-- .footer-widget-area -->

				<div class="footer-info">
					<div class="footer-hours">
						<h3><?php esc_html_e( 'Opening Hours', 'coastal-kitchen' ); ?></h3>
						<?php coastal_kitchen_opening_hours(); ?>
					</div>

					<div class="footer-social">
						<h3><?php esc_html_e( 'Follow Us', 'coastal-kitchen' ); ?></h3>
						<?php coastal_kitchen_social_links(); ?>
					</div>
				</div><!-- .footer-info -->

				<div class="footer-bottom">
					<div class="footer-navigation">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'menu_id'        => 'footer-menu',
								'container'      => false,
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					</div><!-- .footer-navigation -->

					<div class="footer-copyright">
						<?php
						$copyright_text = get_theme_mod( 'coastal_kitchen_copyright_text', '© ' . date( 'Y' ) . ' Coastal Kitchen Bistro. All rights reserved.' );
						echo wp_kses_post( $copyright_text );
						?>
					</div><!-- .footer-copyright -->
				</div><!-- .footer-bottom -->
			</div><!-- .footer-container -->
		</div><!-- .container -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php if ( get_theme_mod( 'coastal_kitchen_back_to_top', true ) ) : ?>
	<a href="#" class="back-to-top">
		<i class="fas fa-arrow-up" aria-hidden="true"></i>
		<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'coastal-kitchen' ); ?></span>
	</a>
<?php endif; ?>

<?php
// If Google Analytics ID is set, add the tracking code
$google_analytics_id = get_theme_mod( 'coastal_kitchen_google_analytics', '' );
if ( ! empty( $google_analytics_id ) ) :
	// Check if it's a GA4 measurement ID (starts with G-) or a Universal Analytics ID (starts with UA-)
	if ( strpos( $google_analytics_id, 'G-' ) === 0 ) :
		// GA4 tracking code
		?>
		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $google_analytics_id ); ?>"></script>
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo esc_attr( $google_analytics_id ); ?>');
		</script>
		<?php
	else :
		// Universal Analytics tracking code
		?>
		<!-- Google Analytics -->
		<script>
		(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
		(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
		m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
		})(window,document,'script','https://www.google-analytics.com/analytics.js','ga');
		ga('create', '<?php echo esc_attr( $google_analytics_id ); ?>', 'auto');
		ga('send', 'pageview');
		</script>
		<!-- End Google Analytics -->
		<?php
	endif;
endif;

wp_footer();
?>

</body>
</html>