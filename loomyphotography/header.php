<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package loomyphotography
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
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'loomyphotography' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="container">

		</div>
	</header><!-- #masthead -->


	<?php if ( is_front_page() ) : // static homepage ?>
 
<?php elseif ( is_home() ) : // blog page ?>
 
<?php elseif ( is_page() ) : // internal pages ?>
 
<?php elseif ( is_404() ) : // 404 page ?>
 
<?php elseif ( is_search() ) : // search page ?>
 
<?php else : // everything else ?>
 
<?php endif; ?>
