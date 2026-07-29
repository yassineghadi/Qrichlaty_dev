<?php
/**
 * Protected quick-order confirmation page.
 *
 * @package Qrichlaty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$order_id = isset( $_GET['order_id'] ) ? absint( $_GET['order_id'] ) : 0;
$key      = isset( $_GET['key'] ) ? wc_clean( wp_unslash( $_GET['key'] ) ) : '';
$order    = $order_id ? wc_get_order( $order_id ) : false;
$valid    = $order && $key && hash_equals( $order->get_order_key(), $key );

get_header();
?>
<main id="main-content" class="order-thanks">
	<div class="q-container order-thanks__card">
		<?php if ( $valid ) : ?>
			<p class="order-thanks__eyebrow"><?php esc_html_e( 'Commande enregistrée', 'qrichlaty' ); ?></p>
			<h1><?php esc_html_e( 'Merci pour votre confiance.', 'qrichlaty' ); ?></h1>
			<p class="q-arabic order-thanks__arabic" lang="ar" dir="rtl">شكراً على ثقتكم. نعمل الآن على طلبكم وسنتواصل معكم قريباً لتأكيده.</p>
			<p class="order-thanks__lead"><?php esc_html_e( 'Nous préparons votre demande et nous vous contacterons bientôt sur WhatsApp pour confirmer la commande et la livraison.', 'qrichlaty' ); ?></p>

			<div class="order-thanks__reference">
				<span><?php esc_html_e( 'Référence de commande', 'qrichlaty' ); ?></span>
				<strong><?php echo esc_html( $order->get_meta( '_qrichlaty_reference' ) ?: $order->get_order_number() ); ?></strong>
			</div>

			<div class="order-thanks__grid">
				<section aria-labelledby="thanks-customer-title">
					<h2 id="thanks-customer-title"><?php esc_html_e( 'Vos informations', 'qrichlaty' ); ?></h2>
					<dl>
						<div><dt><?php esc_html_e( 'Nom', 'qrichlaty' ); ?></dt><dd><?php echo esc_html( $order->get_billing_first_name() ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Téléphone', 'qrichlaty' ); ?></dt><dd><?php echo esc_html( $order->get_billing_phone() ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Ville', 'qrichlaty' ); ?></dt><dd><?php echo esc_html( $order->get_billing_city() ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Adresse', 'qrichlaty' ); ?></dt><dd><?php echo esc_html( $order->get_billing_address_1() ); ?></dd></div>
						<?php if ( $order->get_billing_email() ) : ?>
							<div><dt><?php esc_html_e( 'Email', 'qrichlaty' ); ?></dt><dd><?php echo esc_html( $order->get_billing_email() ); ?></dd></div>
						<?php endif; ?>
					</dl>
				</section>

				<section aria-labelledby="thanks-order-title">
					<h2 id="thanks-order-title"><?php esc_html_e( 'Votre commande', 'qrichlaty' ); ?></h2>
					<ul class="order-thanks__items">
						<?php foreach ( $order->get_items() as $item ) : ?>
							<li><span><?php echo esc_html( $item->get_name() . ' × ' . $item->get_quantity() ); ?></span><strong><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></strong></li>
						<?php endforeach; ?>
					</ul>
					<?php $delivery_fee = (float) $order->get_meta( '_qrichlaty_delivery_fee' ); ?>
					<p class="order-thanks__delivery"><span><?php esc_html_e( 'Livraison', 'qrichlaty' ); ?></span><strong><?php echo wp_kses_post( wc_price( $delivery_fee, array( 'currency' => $order->get_currency() ) ) ); ?></strong></p>
					<?php if ( $order->get_meta( '_qrichlaty_delivery_eta' ) ) : ?>
						<p class="order-thanks__eta"><?php echo esc_html( sprintf( /* translators: %s: estimated delivery time. */ __( 'Livraison estimée : %s', 'qrichlaty' ), $order->get_meta( '_qrichlaty_delivery_eta' ) ) ); ?></p>
					<?php endif; ?>
					<p class="order-thanks__total"><span><?php esc_html_e( 'Total', 'qrichlaty' ); ?></span><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></p>
					<p class="order-thanks__payment"><?php esc_html_e( 'Paiement à la livraison', 'qrichlaty' ); ?></p>
				</section>
			</div>

			<a class="q-button order-thanks__home" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l’accueil', 'qrichlaty' ); ?></a>
		<?php else : ?>
			<h1><?php esc_html_e( 'Merci pour votre confiance.', 'qrichlaty' ); ?></h1>
			<p class="order-thanks__lead"><?php esc_html_e( 'Cette confirmation est invalide ou a expiré. Contactez-nous sur WhatsApp si vous avez besoin d’aide.', 'qrichlaty' ); ?></p>
			<a class="q-button order-thanks__home" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l’accueil', 'qrichlaty' ); ?></a>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
