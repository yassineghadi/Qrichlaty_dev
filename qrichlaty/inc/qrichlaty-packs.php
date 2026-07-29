<?php
/**
 * WooCommerce pack-card helpers.
 *
 * @package Qrichlaty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pack slots and their safe fallback content.
 *
 * @return array
 */
function qrichlaty_pack_slots() {
	return array(
		'sweet' => array(
			'title'       => 'Sweet Pack',
			'arabic'      => 'حلو',
			'description' => 'Une sélection douce et gourmande pour accompagner le thé ou le café.',
		),
		'salty' => array(
			'title'       => 'Salty Pack',
			'arabic'      => 'مالح',
			'description' => 'Des saveurs salées et croustillantes pour les moments de partage.',
		),
		'mixed' => array(
			'title'       => 'Mixed Pack',
			'arabic'      => 'مشكل',
			'description' => 'Le meilleur équilibre entre sucré et salé dans une seule box.',
		),
	);
}

/**
 * Return ordered variation choices for a product.
 *
 * @param WC_Product $product Product instance.
 * @return array
 */
function qrichlaty_product_weight_choices( $product ) {
	$choices = array();
	$seen    = array();

	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return $choices;
	}

	foreach ( $product->get_children() as $variation_id ) {
		$variation = wc_get_product( $variation_id );
		if ( ! $variation ) {
			continue;
		}

		$attributes = $variation->get_attributes();
		$raw_weight = '';
		foreach ( array( 'pa_poids', 'poids', 'pa_weight', 'weight' ) as $attribute_key ) {
			if ( isset( $attributes[ $attribute_key ] ) && '' !== $attributes[ $attribute_key ] ) {
				$raw_weight = $attributes[ $attribute_key ];
				break;
			}
		}
		if ( '' === $raw_weight && $attributes ) {
			$raw_weight = (string) reset( $attributes );
		}

		$label = $raw_weight;
		if ( taxonomy_exists( 'pa_poids' ) ) {
			$term = get_term_by( 'slug', $raw_weight, 'pa_poids' );
			if ( $term && ! is_wp_error( $term ) ) {
				$label = $term->name;
			}
		}
		$label = $label ? $label : __( 'Option', 'qrichlaty' );
		$dedupe_key = sanitize_title( $label );
		if ( isset( $seen[ $dedupe_key ] ) ) {
			continue;
		}
		$seen[ $dedupe_key ] = true;

		$choices[] = array(
			'id'        => $variation->get_id(),
			'label'     => $label,
			'price'     => wp_strip_all_tags( wc_price( wc_get_price_to_display( $variation ) ) ),
			'price_value' => (float) wc_get_price_to_display( $variation ),
			'available' => $variation->is_purchasable() && $variation->is_in_stock(),
		);
	}

	return $choices;
}

/**
 * Choose the preferred available weight, favouring the 1 kg variation.
 *
 * @param array $weights Weight choices.
 * @return array|null
 */
function qrichlaty_preferred_weight_choice( $weights ) {
	$available = array_values(
		array_filter(
			(array) $weights,
			static function ( $weight ) {
				return ! empty( $weight['available'] );
			}
		)
	);

	if ( ! $available ) {
		return null;
	}

	foreach ( $available as $weight ) {
		if ( preg_match( '/(^|\s)1\s*kg/i', (string) $weight['label'] ) ) {
			return $weight;
		}
	}

	return $available[0];
}

/**
 * Build presentation data for one configured pack slot.
 *
 * @param string $slot     Slot key.
 * @param array  $fallback Fallback content.
 * @return array
 */
function qrichlaty_pack_card_data( $slot, $fallback ) {
	$product_id = absint( qrichlaty_get_setting( 'pack_' . $slot . '_product_id' ) );
	$product    = function_exists( 'wc_get_product' ) && $product_id ? wc_get_product( $product_id ) : false;
	$arabic     = qrichlaty_get_setting( 'pack_' . $slot . '_arabic', $fallback['arabic'] );
	$badge_id   = absint( qrichlaty_get_setting( 'pack_' . $slot . '_badge_icon_id' ) );

	$data = array(
		'product_id' => 0,
		'title'      => $fallback['title'],
		'arabic'     => $arabic,
		'description'=> $fallback['description'],
		'image_id'   => 0,
		'gallery_ids'=> array(),
		'badge_id'   => $badge_id,
		'details_html' => '',
		'price'      => __( 'À partir de XX DH', 'qrichlaty' ),
		'weights'    => array(
			array( 'id' => 0, 'label' => '0.5 kg', 'price' => 'XX DH', 'price_value' => 0, 'available' => true ),
			array( 'id' => 0, 'label' => '1 Kg', 'price' => 'XX DH', 'price_value' => 0, 'available' => true ),
			array( 'id' => 0, 'label' => '2.5 kg', 'price' => 'XX DH', 'price_value' => 0, 'available' => true ),
		),
	);

	if ( ! $product ) {
		return $data;
	}

	$description = wp_strip_all_tags( $product->get_short_description() );
	$weights     = qrichlaty_product_weight_choices( $product );
	$minimum     = $product->is_type( 'variable' ) ? $product->get_variation_price( 'min', true ) : $product->get_price();

	$data['product_id'] = $product->get_id();
	$data['title']       = $product->get_name();
	$data['description'] = $description ? $description : $fallback['description'];
	$data['image_id']    = $product->get_image_id();
	$data['gallery_ids'] = array_values(
		array_unique(
			array_filter(
				array_merge(
					array( $product->get_image_id() ),
					$product->get_gallery_image_ids()
				)
			)
		)
	);
	$data['price']       = '' !== (string) $minimum
		? sprintf( /* translators: %s: formatted minimum product price. */ __( 'À partir de %s', 'qrichlaty' ), wp_strip_all_tags( wc_price( $minimum ) ) )
		: __( 'Prix sur demande', 'qrichlaty' );
	$data['weights']     = $weights ? $weights : $data['weights'];

	$details = $product->get_description();
	$attributes_html = '';
	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute->get_visible() ) {
			continue;
		}
		$options = $attribute->is_taxonomy()
			? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) )
			: $attribute->get_options();
		$options = array_filter( array_map( 'wp_strip_all_tags', (array) $options ) );
		if ( ! $options ) {
			continue;
		}
		$attributes_html .= '<li><strong>' . esc_html( wc_attribute_label( $attribute->get_name() ) ) . ':</strong> ' . esc_html( implode( ', ', $options ) ) . '</li>';
	}

	if ( $details || $attributes_html ) {
		$data['details_html'] = ( $details ? wp_kses_post( wpautop( $details ) ) : '' );
		if ( $attributes_html ) {
			$data['details_html'] .= '<ul class="pack-card__attributes">' . $attributes_html . '</ul>';
		}
	}

	return $data;
}

/**
 * Use the familiar local currency label in the storefront.
 *
 * @param string $symbol   Current symbol.
 * @param string $currency Currency code.
 * @return string
 */
function qrichlaty_mad_currency_symbol( $symbol, $currency ) {
	return 'MAD' === $currency ? 'DH' : $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'qrichlaty_mad_currency_symbol', 10, 2 );
