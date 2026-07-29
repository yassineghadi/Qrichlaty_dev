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
$contact_email     = qrichlaty_get_setting( 'footer_contact_email' );
$service_hours     = qrichlaty_get_setting( 'footer_service_hours', 'Lun–Sam, 9h–19h' );

$policy_links = array(
	__( 'Livraison', 'qrichlaty' )                 => qrichlaty_get_setting( 'footer_delivery_url' ),
	__( 'Politique de remplacement', 'qrichlaty' ) => qrichlaty_get_setting( 'footer_replacement_url' ),
	__( 'Confidentialité', 'qrichlaty' )           => qrichlaty_get_setting( 'footer_privacy_url' ),
	__( 'Conditions générales', 'qrichlaty' )      => qrichlaty_get_setting( 'footer_terms_url' ),
	__( 'Mentions légales', 'qrichlaty' )          => qrichlaty_get_setting( 'footer_legal_url' ),
);
$policy_links = array_filter( $policy_links );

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
	<div class="q-container site-footer__main<?php echo $footer_badge_id ? '' : ' site-footer__main--no-badge'; ?>">
		<div class="site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( $footer_logo_id ) : ?>
					<?php echo wp_get_attachment_image( $footer_logo_id, 'medium', false, array( 'class' => 'site-footer__logo', 'alt' => get_bloginfo( 'name' ), 'loading' => 'lazy' ) ); ?>
				<?php else : ?>
					<span class="site-footer__wordmark"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Qrichlaty' ); ?></span>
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
				<?php if ( $contact_email ) : ?>
					<li><a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>"><?php echo esc_html( antispambot( $contact_email ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( $service_hours ) : ?>
					<li><span><?php echo esc_html( sprintf( /* translators: %s: service hours. */ __( 'Service client : %s', 'qrichlaty' ), $service_hours ) ); ?></span></li>
				<?php endif; ?>
				<?php foreach ( $policy_links as $label => $url ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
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

		<?php if ( $footer_badge_id ) : ?>
			<div class="site-footer__badge" aria-hidden="true">
				<?php echo wp_get_attachment_image( $footer_badge_id, 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
			</div>
		<?php endif; ?>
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
