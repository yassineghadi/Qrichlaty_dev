<?php
/**
 * Theme bootstrap.
 *
 * @package Qrichlaty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QRICHLATY_VERSION', '0.19.1' );
define( 'QRICHLATY_DIR', get_template_directory() );
define( 'QRICHLATY_URI', get_template_directory_uri() );

require_once QRICHLATY_DIR . '/inc/class-qrichlaty-settings.php';
require_once QRICHLATY_DIR . '/inc/qrichlaty-packs.php';
require_once QRICHLATY_DIR . '/inc/qrichlaty-orders.php';

/**
 * Configure theme supports and navigation locations.
 */
function qrichlaty_setup() {
	load_theme_textdomain( 'qrichlaty', QRICHLATY_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Navigation principale', 'qrichlaty' ),
		)
	);
}
add_action( 'after_setup_theme', 'qrichlaty_setup' );

/**
 * Enqueue public assets.
 */
function qrichlaty_enqueue_assets() {
	$style_path = QRICHLATY_DIR . '/style.css';
	$script_path = QRICHLATY_DIR . '/assets/js/navigation.js';

	wp_enqueue_style(
		'qrichlaty-style',
		get_stylesheet_uri(),
		array(),
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : QRICHLATY_VERSION
	);

	wp_enqueue_script(
		'qrichlaty-navigation',
		QRICHLATY_URI . '/assets/js/navigation.js',
		array(),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : QRICHLATY_VERSION,
		true
	);

	if ( is_front_page() ) {
		$delivery_zones = qrichlaty_delivery_zones();
		$delivery_config = array();
		foreach ( $delivery_zones as $zone_key => $zone ) {
			$delivery_config[ $zone_key ] = array(
				'label' => $zone['label'],
				'city'  => 'other' === $zone_key ? '' : $zone['label'],
				'fee'   => (float) $zone['fee'],
				'eta'   => $zone['eta'],
			);
		}
		$packs_script_path = QRICHLATY_DIR . '/assets/js/packs.js';
		wp_enqueue_script(
			'qrichlaty-packs',
			QRICHLATY_URI . '/assets/js/packs.js',
			array(),
			file_exists( $packs_script_path ) ? (string) filemtime( $packs_script_path ) : QRICHLATY_VERSION,
			true
		);
		wp_localize_script(
			'qrichlaty-packs',
			'qrichlatyPacks',
			array(
				'whatsappNumber' => qrichlaty_get_whatsapp_number(),
				'messageStart'   => __( 'Salam Qrichlaty, je veux commander le', 'qrichlaty' ),
				'priceLabel'     => __( 'Prix :', 'qrichlaty' ),
				'currencyLabel'  => __( 'DH', 'qrichlaty' ),
				'confirmIntro'   => __( 'Salam Qrichlaty, je veux confirmer une commande:', 'qrichlaty' ),
				'configurationError' => __( 'Le numéro WhatsApp doit être configuré avant de confirmer une commande.', 'qrichlaty' ),
				'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
				'orderNonce'      => wp_create_nonce( 'qrichlaty_quick_order' ),
				'creatingLabel'   => __( 'Création de la commande…', 'qrichlaty' ),
				'deliveryZones'   => $delivery_config,
			)
		);

		$video_script_path = QRICHLATY_DIR . '/assets/js/video-showcase.js';
		wp_enqueue_script(
			'qrichlaty-video-showcase',
			QRICHLATY_URI . '/assets/js/video-showcase.js',
			array(),
			file_exists( $video_script_path ) ? (string) filemtime( $video_script_path ) : QRICHLATY_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'qrichlaty_enqueue_assets' );

/**
 * Retrieve a theme setting.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function qrichlaty_get_setting( $key, $default = '' ) {
	$options = get_option( 'qrichlaty_options', array() );

	return array_key_exists( $key, $options ) ? $options[ $key ] : $default;
}

/**
 * Return a digits-only WhatsApp number.
 *
 * @return string
 */
function qrichlaty_get_whatsapp_number() {
	return preg_replace( '/\D+/', '', (string) qrichlaty_get_setting( 'whatsapp_number' ) );
}

/**
 * Build the generic WhatsApp URL. An empty value deliberately stays inert.
 *
 * @return string
 */
function qrichlaty_get_whatsapp_url() {
	$number = qrichlaty_get_whatsapp_number();

	if ( '' === $number ) {
		return '#';
	}

	$message = __( 'Salam Qrichlaty, je souhaite passer une commande.', 'qrichlaty' );

	return 'https://wa.me/' . $number . '?text=' . rawurlencode( $message );
}

/**
 * Output a bundled social icon.
 *
 * @param string $network Social network slug.
 * @param string $class   Optional additional CSS class.
 */
function qrichlaty_social_icon( $network, $class = '' ) {
	$allowed = array( 'whatsapp', 'instagram', 'facebook' );
	$network = sanitize_key( $network );

	if ( ! in_array( $network, $allowed, true ) ) {
		return;
	}

	$classes = trim( 'q-social-icon q-' . $network . '-icon ' . $class );
	?>
	<img class="<?php echo esc_attr( $classes ); ?>" src="<?php echo esc_url( QRICHLATY_URI . '/assets/images/' . $network . '.svg' ); ?>" alt="" aria-hidden="true">
	<?php
}

/**
 * Output the bundled WhatsApp icon.
 *
 * @param string $class Optional additional CSS class.
 */
function qrichlaty_whatsapp_icon( $class = '' ) {
	qrichlaty_social_icon( 'whatsapp', $class );
}

/**
 * Output a small title ornament selected in the theme settings.
 *
 * @param int    $attachment_id Media Library attachment ID.
 * @param string $class         Context-specific CSS class.
 */
function qrichlaty_title_ornament( $attachment_id, $class ) {
	$attachment_id = absint( $attachment_id );
	$class         = trim( $class );

	if ( $attachment_id ) {
		echo wp_get_attachment_image(
			$attachment_id,
			'thumbnail',
			false,
			array(
				'class'   => $class,
				'alt'     => '',
				'loading' => 'lazy',
			)
		);
		return;
	}
	// An empty slot is intentionally invisible until real artwork is uploaded.
}

/**
 * Output the configured page ornament or the bundled default artwork.
 *
 * @param int    $attachment_id Optional Media Library attachment ID.
 * @param string $class         Optional additional CSS class.
 * @param string $variant       Ornament variant: full or side.
 */
function qrichlaty_ornament_image( $attachment_id = 0, $class = '', $variant = 'full' ) {
	$attachment_id = absint( $attachment_id );
	$class         = trim( 'q-ornament-image q-ornament-image--uploaded ' . $class );

	if ( ! $attachment_id ) {
		return;
	}

	echo wp_get_attachment_image(
		$attachment_id,
		'medium',
		false,
		array(
			'class'   => $class,
			'alt'     => '',
			'loading' => 'lazy',
		)
	);
}

/**
 * Render the configured header logo or its specification placeholder.
 */
function qrichlaty_header_brand() {
	$logo_id = absint( qrichlaty_get_setting( 'header_logo_id' ) );

	if ( $logo_id ) {
		echo wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class'    => 'site-header__logo',
				'alt'      => get_bloginfo( 'name' ),
				'decoding' => 'async',
			)
		);
		return;
	}

	echo '<span class="site-header__brand-wordmark">';
	echo esc_html( get_bloginfo( 'name' ) ?: 'Qrichlaty' );
	echo '</span>';
}

/**
 * Fallback navigation when no WordPress menu has been assigned.
 */
function qrichlaty_primary_menu_fallback() {
	$items = array(
		'accueil'   => __( 'Accueil', 'qrichlaty' ),
		'packs'     => __( 'Packs', 'qrichlaty' ),
		'histoire'  => __( 'Histoire', 'qrichlaty' ),
		'livraison' => __( 'Livraison', 'qrichlaty' ),
		'contact'   => __( 'Contact', 'qrichlaty' ),
	);

	echo '<ul class="menu">';
	foreach ( $items as $anchor => $label ) {
		$current = 'accueil' === $anchor ? ' aria-current="page"' : '';
		printf(
			'<li class="menu-item"><a href="%1$s"%2$s>%3$s</a></li>',
			esc_url( home_url( '/#' . $anchor ) ),
			$current, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed attribute string.
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Add checkpoint context to the body.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function qrichlaty_body_classes( $classes ) {
	$classes[] = 'qrichlaty-theme';
	return $classes;
}
add_filter( 'body_class', 'qrichlaty_body_classes' );

Qrichlaty_Settings::init();
