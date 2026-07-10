<?php
/**
 * Site header.
 *
 * @package Qrichlaty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$whatsapp_number = qrichlaty_get_whatsapp_number();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main-content"><?php esc_html_e( 'Aller au contenu', 'qrichlaty' ); ?></a>

<header class="site-header" id="accueil" data-site-header>
	<div class="q-container site-header__inner">
		<button class="site-header__menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'qrichlaty' ); ?>" aria-controls="primary-navigation" aria-expanded="false" data-menu-toggle data-label-open="<?php esc_attr_e( 'Ouvrir le menu', 'qrichlaty' ); ?>" data-label-close="<?php esc_attr_e( 'Fermer le menu', 'qrichlaty' ); ?>">
			<span class="site-header__menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
		</button>

		<a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php qrichlaty_header_brand(); ?>
		</a>

		<nav class="site-header__nav" id="primary-navigation" aria-label="<?php esc_attr_e( 'Navigation principale', 'qrichlaty' ); ?>" data-primary-nav data-open="false">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'qrichlaty_primary_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<div class="site-header__actions">
			<a class="q-button site-header__cta" href="<?php echo esc_url( qrichlaty_get_whatsapp_url() ); ?>" aria-label="<?php esc_attr_e( 'Commander via WhatsApp', 'qrichlaty' ); ?>" <?php echo $whatsapp_number ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed safe attributes. ?>>
				<?php qrichlaty_whatsapp_icon( 'q-button__icon' ); ?>
				<span class="q-button__label-full"><?php esc_html_e( 'Commander via WhatsApp', 'qrichlaty' ); ?></span>
				<span class="q-button__label-short" aria-hidden="true"><?php esc_html_e( 'WhatsApp', 'qrichlaty' ); ?></span>
			</a>
		</div>
	</div>
</header>
