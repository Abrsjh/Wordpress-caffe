<?php
/**
 * The header for our theme
 *
 * This is the template that displays the <head> section, opens the <body> tag, and includes the site header.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Coastal_Kitchen_Bistro
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'coastal-kitchen' ); ?></a>

	<?php 
	// Determine if transparent header should be used on homepage
	$transparent_header = false;
	if ( is_front_page() && get_theme_mod( 'coastal_kitchen_transparent_header', true ) ) {
		$transparent_header = true;
	}
	
	// Determine if sticky header is enabled
	$sticky_header = get_theme_mod( 'coastal_kitchen_sticky_header', true ) ? 'sticky-enabled' : '';
	?>

	<header id="masthead" class="site-header <?php echo $transparent_header ? 'transparent-header' : ''; ?> <?php echo $sticky_header; ?>">
		<div class="container">
			<div class="site-branding">
				<?php coastal_kitchen_logo(); ?>
				
				<?php if ( is_front_page() && is_home() ) : ?>
					<p class="site-description"><?php echo get_bloginfo( 'description', 'display' ); ?></p>
				<?php endif; ?>
			</div><!-- .site-branding -->

			<button class="mobile-menu-toggle" aria-controls="primary-menu" aria-expanded="false">
				<i class="fas fa-bars" aria-hidden="true"></i>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'coastal-kitchen' ); ?></span>
			</button>

			<nav id="site-navigation" class="main-navigation">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav><!-- #site-navigation -->

			<?php if ( get_theme_mod( 'coastal_kitchen_header_reservation_button', true ) ) : ?>
				<a href="<?php echo esc_url( get_theme_mod( 'coastal_kitchen_reservation_button_url', home_url( '/reservations/' ) ) ); ?>" class="btn btn-primary header-reservation-button">
					<?php echo esc_html( get_theme_mod( 'coastal_kitchen_reservation_button_text', __( 'Reserve a Table', 'coastal-kitchen' ) ) ); ?>
				</a>
			<?php endif; ?>
		</div><!-- .container -->
	</header><!-- #masthead -->

	<?php if ( ! is_front_page() ) : ?>
		<div class="page-header">
			<div class="container">
				<?php coastal_kitchen_breadcrumbs(); ?>
				
				<?php if ( is_singular() ) : ?>
					<h1 class="page-title"><?php the_title(); ?></h1>
				<?php elseif ( is_archive() ) : ?>
					<h1 class="page-title">
						<?php 
						if ( is_post_type_archive( 'menu_item' ) ) {
							esc_html_e( 'Our Menu', 'coastal-kitchen' );
						} elseif ( is_post_type_archive( 'staff' ) ) {
							esc_html_e( 'Our Team', 'coastal-kitchen' );
						} elseif ( is_post_type_archive( 'event' ) ) {
							esc_html_e( 'Upcoming Events', 'coastal-kitchen' );
						} elseif ( is_post_type_archive( 'testimonial' ) ) {
							esc_html_e( 'Customer Testimonials', 'coastal-kitchen' );
						} else {
							the_archive_title();
						}
						?>
					</h1>
					
					<?php if ( ! is_post_type_archive() && get_the_archive_description() ) : ?>
						<div class="archive-description"><?php the_archive_description(); ?></div>
					<?php endif; ?>
				<?php elseif ( is_search() ) : ?>
					<h1 class="page-title">
						<?php
						/* translators: %s: search query. */
						printf( esc_html__( 'Search Results for: %s', 'coastal-kitchen' ), '<span>' . get_search_query() . '</span>' );
						?>
					</h1>
				<?php elseif ( is_404() ) : ?>
					<h1 class="page-title"><?php esc_html_e( 'Page Not Found', 'coastal-kitchen' ); ?></h1>
				<?php endif; ?>
			</div>
		</div><!-- .page-header -->
	<?php endif; ?>