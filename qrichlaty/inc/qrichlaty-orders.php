<?php
/**
 * Secure quick-order creation and thank-you routing.
 *
 * @package Qrichlaty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return an AJAX validation error.
 *
 * @param string $message User-facing message.
 * @param int    $status  HTTP status.
 */
function qrichlaty_order_error( $message, $status = 400 ) {
	wp_send_json_error( array( 'message' => $message ), $status );
}

/**
 * Create a WooCommerce COD order from the quick-order form.
 */
function qrichlaty_create_quick_order() {
	check_ajax_referer( 'qrichlaty_quick_order', 'nonce' );

	if ( ! function_exists( 'wc_create_order' ) || ! function_exists( 'wc_get_product' ) ) {
		qrichlaty_order_error( __( 'La commande est temporairement indisponible.', 'qrichlaty' ), 503 );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$city    = isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '';
	$address = isset( $_POST['address'] ) ? sanitize_text_field( wp_unslash( $_POST['address'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$notes   = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';
	$digits  = preg_replace( '/\D+/', '', $phone );

	if ( ! $name || ! $phone || ! $city || ! $address ) {
		qrichlaty_order_error( __( 'Veuillez compléter les champs obligatoires.', 'qrichlaty' ) );
	}
	if ( strlen( $digits ) < 9 || strlen( $digits ) > 12 ) {
		qrichlaty_order_error( __( 'Veuillez vérifier le numéro de téléphone.', 'qrichlaty' ) );
	}
	if ( isset( $_POST['email'] ) && trim( (string) wp_unslash( $_POST['email'] ) ) && ! is_email( $email ) ) {
		qrichlaty_order_error( __( 'Veuillez vérifier l’adresse email.', 'qrichlaty' ) );
	}

	$items_json = isset( $_POST['items'] ) ? wp_unslash( $_POST['items'] ) : '[]';
	$items      = json_decode( $items_json, true );
	if ( ! is_array( $items ) || ! $items || count( $items ) > 10 ) {
		qrichlaty_order_error( __( 'Ajoutez au moins un pack valide à la commande.', 'qrichlaty' ) );
	}

	$validated_items = array();
	foreach ( $items as $item ) {
		$product_id   = isset( $item['product_id'] ) ? absint( $item['product_id'] ) : 0;
		$variation_id = isset( $item['variation_id'] ) ? absint( $item['variation_id'] ) : 0;
		$quantity     = isset( $item['quantity'] ) ? absint( $item['quantity'] ) : 0;
		$variation    = $variation_id ? wc_get_product( $variation_id ) : false;

		if ( ! $product_id || ! $variation || ! $variation->is_type( 'variation' ) || $variation->get_parent_id() !== $product_id ) {
			qrichlaty_order_error( __( 'Un pack sélectionné n’est plus disponible.', 'qrichlaty' ) );
		}
		if ( $quantity < 1 || $quantity > 99 || ! $variation->is_purchasable() || ! $variation->is_in_stock() || ! $variation->has_enough_stock( $quantity ) ) {
			qrichlaty_order_error( __( 'La quantité demandée n’est pas disponible.', 'qrichlaty' ) );
		}

		$validated_items[] = array(
			'product'  => $variation,
			'quantity' => $quantity,
		);
	}

	$order = wc_create_order( array( 'created_via' => 'qrichlaty_quick_order' ) );
	if ( is_wp_error( $order ) ) {
		qrichlaty_order_error( __( 'La commande n’a pas pu être créée. Réessayez dans un instant.', 'qrichlaty' ), 500 );
	}

	try {
		foreach ( $validated_items as $item ) {
			$order->add_product( $item['product'], $item['quantity'] );
		}

		$order->set_billing_first_name( $name );
		$order->set_billing_phone( $phone );
		$order->set_billing_city( $city );
		$order->set_billing_address_1( $address );
		$order->set_billing_country( 'MA' );
		$order->set_billing_email( $email );
		$order->set_shipping_first_name( $name );
		$order->set_shipping_city( $city );
		$order->set_shipping_address_1( $address );
		$order->set_shipping_country( 'MA' );
		$order->set_customer_note( $notes );
		$order->set_payment_method( 'cod' );
		$order->set_payment_method_title( __( 'Paiement à la livraison', 'qrichlaty' ) );
		$order->calculate_totals();

		$reference = 'QR-' . wp_date( 'ymd' ) . '-' . str_pad( (string) $order->get_id(), 5, '0', STR_PAD_LEFT );
		$order->update_meta_data( '_qrichlaty_reference', $reference );
		$order->set_status( 'on-hold', __( 'Commande rapide Qrichlaty — confirmation WhatsApp requise.', 'qrichlaty' ) );
		$order->save();
	} catch ( Throwable $error ) {
		$order->delete( true );
		qrichlaty_order_error( __( 'La commande n’a pas pu être créée. Réessayez dans un instant.', 'qrichlaty' ), 500 );
	}

	$thank_you_url = add_query_arg(
		array(
			'qrichlaty_thank_you' => 1,
			'order_id'             => $order->get_id(),
			'key'                  => $order->get_order_key(),
		),
		home_url( '/' )
	);

	wp_send_json_success(
		array(
			'order_id'      => $order->get_id(),
			'reference'     => $reference,
			'total'         => (float) $order->get_total(),
			'total_display' => wp_strip_all_tags( $order->get_formatted_order_total() ),
			'thank_you_url' => $thank_you_url,
		)
	);
}
add_action( 'wp_ajax_qrichlaty_create_order', 'qrichlaty_create_quick_order' );
add_action( 'wp_ajax_nopriv_qrichlaty_create_order', 'qrichlaty_create_quick_order' );

/**
 * Register the protected thank-you query flag.
 *
 * @param array $query_vars Public query variables.
 * @return array
 */
function qrichlaty_order_query_vars( $query_vars ) {
	$query_vars[] = 'qrichlaty_thank_you';
	return $query_vars;
}
add_filter( 'query_vars', 'qrichlaty_order_query_vars' );

/**
 * Disable caching on order confirmation pages.
 */
function qrichlaty_order_confirmation_headers() {
	if ( get_query_var( 'qrichlaty_thank_you' ) ) {
		nocache_headers();
	}
}
add_action( 'template_redirect', 'qrichlaty_order_confirmation_headers' );

/**
 * Use the theme confirmation template.
 *
 * @param string $template Resolved WordPress template.
 * @return string
 */
function qrichlaty_order_confirmation_template( $template ) {
	if ( get_query_var( 'qrichlaty_thank_you' ) ) {
		return QRICHLATY_DIR . '/thank-you.php';
	}
	return $template;
}
add_filter( 'template_include', 'qrichlaty_order_confirmation_template', 99 );
