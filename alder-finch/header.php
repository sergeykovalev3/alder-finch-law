<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo af_img( 'favicon.svg' ); ?>" type="image/svg+xml">
<script>document.documentElement.classList.add("js");</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'alder-finch' ); ?></a>

<div class="topbar">
	<div class="container">
		<span><?php echo esc_html( af_firm( 'street' ) . ', ' . af_firm( 'city' ) ); ?></span>
		<span><?php echo esc_html( af_firm( 'hours' ) ); ?></span>
	</div>
</div>

<header class="site-header">
	<div class="container">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( af_firm( 'name' ) ); ?>">
			<img src="<?php echo af_img( 'logo.svg' ); ?>" alt="<?php echo esc_attr( af_firm( 'name' ) ); ?>" width="220" height="48">
			<img class="site-logo__light" src="<?php echo af_img( 'logo-light.svg' ); ?>" alt="" aria-hidden="true" width="220" height="48">
		</a>
		<nav class="main-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'alder-finch' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'fallback_cb'    => 'af_fallback_menu',
			) );
			?>
			<div class="nav-extra">
				<a class="btn" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Schedule Appointment', 'alder-finch' ); ?></a>
				<a class="nav-extra__phone" href="tel:<?php echo esc_attr( af_firm( 'phone_href' ) ); ?>"><?php echo esc_html( af_firm( 'phone' ) ); ?></a>
				<p><?php echo esc_html( af_firm( 'street' ) . ', ' . af_firm( 'city' ) ); ?><br><?php echo esc_html( af_firm( 'hours' ) ); ?></p>
			</div>
		</nav>
		<div class="header-cta">
			<a class="header-phone" href="tel:<?php echo esc_attr( af_firm( 'phone_href' ) ); ?>"><?php echo esc_html( af_firm( 'phone' ) ); ?></a>
			<a class="btn btn--dark" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Schedule Appointment', 'alder-finch' ); ?></a>
			<button class="nav-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'alder-finch' ); ?>"><span></span><span></span><span></span></button>
		</div>
	</div>
</header>
<main id="main">
