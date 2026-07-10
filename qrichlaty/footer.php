<?php
/**
 * Site footer.
 *
 * @package Qrichlaty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_logo_id    = absint( qrichlaty_get_setting( 'footer_logo_id' ) );
$footer_badge_id   = absint( qrichlaty_get_setting( 'footer_badge_id' ) );
$footer_description = qrichlaty_get_setting( 'footer_description', 'Qrichlaty, créations artisanales marocaines, préparées avec soin pour les moments de partage.' );
$footer_copyright  = qrichlaty_get_setting( 'footer_copyright', sprintf( '© %s Qrichlaty. Tous droits réservés.', wp_date( 'Y' ) ) );
$page_ornament_id  = absint( qrichlaty_get_setting( 'page_ornament_id' ) );
$instagram_url     = qrichlaty_get_setting( 'footer_instagram_url' );
$facebook_url      = qrichlaty_get_setting( 'footer_facebook_url' );
$whatsapp_number   = qrichlaty_get_whatsapp_number();

$socials = array(
	array(
		'label'   => 'Instagram',
		'url'     => $instagram_url,
		'icon_id' => absint( qrichlaty_get_setting( 'footer_instagram_icon_id' ) ),
	),
	array(
		'label'   => 'Facebook',
		'url'     => $facebook_url,
		'icon_id' => absint( qrichlaty_get_setting( 'footer_facebook_icon_id' ) ),
	),
	array(
		'label'   => 'WhatsApp',
		'url'     => $whatsapp_number ? qrichlaty_get_whatsapp_url() : '',
		'icon_id' => absint( qrichlaty_get_setting( 'footer_whatsapp_icon_id' ) ),
	),
);
?>
<footer class="site-footer" id="contact">
	<div class="q-container site-footer__main">
		<div class="site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( $footer_logo_id ) : ?>
					<?php echo wp_get_attachment_image( $footer_logo_id, 'medium', false, array( 'class' => 'site-footer__logo', 'alt' => get_bloginfo( 'name' ), 'loading' => 'lazy' ) ); ?>
				<?php else : ?>
					<span class="q-graphic-placeholder site-footer__logo-placeholder" aria-hidden="true">
						<strong><?php esc_html_e( 'LOGO FOOTER', 'qrichlaty' ); ?></strong>
						<small><?php esc_html_e( '600 × 200 px', 'qrichlaty' ); ?></small>
					</span>
				<?php endif; ?>
			</a>
			<p><?php echo esc_html( $footer_description ); ?></p>
		</div>

		<nav class="site-footer__column" aria-label="<?php esc_attr_e( 'Navigation du pied de page', 'qrichlaty' ); ?>">
			<h2><?php esc_html_e( 'Navigation', 'qrichlaty' ); ?></h2>
			<ul>
				<li><a href="#accueil"><?php esc_html_e( 'Accueil', 'qrichlaty' ); ?></a></li>
				<li><a href="#packs"><?php esc_html_e( 'Packs', 'qrichlaty' ); ?></a></li>
				<li><a href="#histoire"><?php esc_html_e( 'Histoire', 'qrichlaty' ); ?></a></li>
				<li><a href="#livraison"><?php esc_html_e( 'Livraison', 'qrichlaty' ); ?></a></li>
				<li><a href="#contact"><?php esc_html_e( 'Contact', 'qrichlaty' ); ?></a></li>
			</ul>
		</nav>

		<div class="site-footer__column">
			<h2><?php esc_html_e( 'Commander', 'qrichlaty' ); ?></h2>
			<ul>
				<li>
					<?php if ( $whatsapp_number ) : ?>
						<a href="<?php echo esc_url( qrichlaty_get_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Commander via WhatsApp', 'qrichlaty' ); ?></a>
					<?php else : ?>
						<span><?php esc_html_e( 'Commander via WhatsApp', 'qrichlaty' ); ?></span>
					<?php endif; ?>
				</li>
				<li><a href="#livraison"><?php esc_html_e( 'Paiement à la livraison', 'qrichlaty' ); ?></a></li>
				<li><a href="#packs"><?php esc_html_e( 'Packs disponibles', 'qrichlaty' ); ?></a></li>
				<li><a href="#commander"><?php esc_html_e( 'Comment commander', 'qrichlaty' ); ?></a></li>
			</ul>
		</div>

		<div class="site-footer__column site-footer__socials">
			<h2><?php esc_html_e( 'Suivez-nous', 'qrichlaty' ); ?></h2>
			<ul>
				<?php foreach ( $socials as $social ) : ?>
					<li>
						<?php if ( $social['url'] ) : ?>
							<a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<?php else : ?>
							<span>
						<?php endif; ?>
							<span class="site-footer__social-icon" aria-hidden="true">
								<?php if ( $social['icon_id'] ) : ?>
									<?php echo wp_get_attachment_image( $social['icon_id'], 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<?php qrichlaty_social_icon( strtolower( $social['label'] ) ); ?>
								<?php endif; ?>
							</span>
							<?php echo esc_html( $social['label'] ); ?>
						<?php if ( $social['url'] ) : ?>
							</a>
						<?php else : ?>
							</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="site-footer__badge" aria-hidden="true">
			<?php if ( $footer_badge_id ) : ?>
				<?php echo wp_get_attachment_image( $footer_badge_id, 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<span class="q-graphic-placeholder site-footer__badge-placeholder">
					<strong><?php esc_html_e( 'BADGE', 'qrichlaty' ); ?></strong>
					<small><?php esc_html_e( '600 × 600 px', 'qrichlaty' ); ?></small>
				</span>
			<?php endif; ?>
		</div>
	</div>

	<div class="q-container site-footer__bottom">
		<span aria-hidden="true"></span>
		<p><?php echo esc_html( $footer_copyright ); ?></p>
	</div>

	<?php if ( $page_ornament_id ) : ?>
		<div class="site-footer__end-ornament" aria-hidden="true">
			<?php qrichlaty_ornament_image( $page_ornament_id ); ?>
		</div>
	<?php endif; ?>
</footer>

<?php
wp_footer();
?>
</body>
</html>
