<?php
/**
 * Idempotent local WooCommerce fixture data for the Packs section.
 * Run only through WP-CLI in the disposable wp-env instance.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Variable' ) ) {
	WP_CLI::error( 'WooCommerce must be active before seeding products.' );
}

$attribute_id = wc_attribute_taxonomy_id_by_name( 'poids' );
if ( ! $attribute_id ) {
	$attribute_id = wc_create_attribute(
		array(
			'name'         => 'Poids',
			'slug'         => 'poids',
			'type'         => 'select',
			'order_by'     => 'menu_order',
			'has_archives' => false,
		)
	);
	if ( is_wp_error( $attribute_id ) ) {
		WP_CLI::error( $attribute_id->get_error_message() );
	}
	delete_transient( 'wc_attribute_taxonomies' );
}

if ( ! taxonomy_exists( 'pa_poids' ) ) {
	register_taxonomy(
		'pa_poids',
		array( 'product' ),
		array(
			'hierarchical' => false,
			'label'        => 'Poids',
			'query_var'    => true,
			'rewrite'      => false,
			'show_ui'      => false,
		)
	);
}

$weight_fixtures = array(
	array( 'label' => '0.5 kg', 'slug' => '0-5-kg' ),
	array( 'label' => '1 Kg', 'slug' => '1-kg' ),
	array( 'label' => '2.5 kg', 'slug' => '2-5-kg' ),
);
$term_ids = array();
foreach ( $weight_fixtures as $index => $weight ) {
	$term = get_term_by( 'slug', $weight['slug'], 'pa_poids' );
	if ( ! $term ) {
		$result = wp_insert_term( $weight['label'], 'pa_poids', array( 'slug' => $weight['slug'] ) );
		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}
		$term_id = $result['term_id'];
	} else {
		$term_id = $term->term_id;
	}
	$term_ids[] = (int) $term_id;
	update_term_meta( $term_id, 'order_pa_poids', $index );
}

$fixtures = array(
	'sweet' => array(
		'name'        => 'Sweet Pack',
		'sku'         => 'qrichlaty-sweet-pack',
		'description' => 'Une sélection douce et gourmande pour accompagner le thé ou le café.',
		'prices'      => array( '90', '170', '400' ),
	),
	'salty' => array(
		'name'        => 'Salty Pack',
		'sku'         => 'qrichlaty-salty-pack',
		'description' => 'Des saveurs salées et croustillantes pour les moments de partage.',
		'prices'      => array( '85', '165', '390' ),
	),
	'mixed' => array(
		'name'        => 'Mixed Pack',
		'sku'         => 'qrichlaty-mixed-pack',
		'description' => 'Le meilleur équilibre entre sucré et salé dans une seule box.',
		'prices'      => array( '95', '180', '420' ),
	),
);

$product_ids = array();
foreach ( $fixtures as $slot => $fixture ) {
	$product_id = wc_get_product_id_by_sku( $fixture['sku'] );
	$product    = $product_id ? new WC_Product_Variable( $product_id ) : new WC_Product_Variable();
	$product->set_name( $fixture['name'] );
	$product->set_sku( $fixture['sku'] );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_short_description( $fixture['description'] );
	$product->set_stock_status( 'instock' );
	$product_id = $product->save();

	$attribute = new WC_Product_Attribute();
	$attribute->set_id( $attribute_id );
	$attribute->set_name( 'pa_poids' );
	$attribute->set_options( $term_ids );
	$attribute->set_position( 0 );
	$attribute->set_visible( true );
	$attribute->set_variation( true );
	$product->set_attributes( array( $attribute ) );
	$product->save();

	// Fixture products are disposable: recreate exactly three variations on every run.
	foreach ( $product->get_children() as $variation_id ) {
		wp_delete_post( $variation_id, true );
	}

	foreach ( $weight_fixtures as $index => $weight ) {
		$variation = new WC_Product_Variation();
		$variation->set_parent_id( $product_id );
		$variation->set_attributes( array( 'pa_poids' => $weight['slug'] ) );
		$variation->set_regular_price( $fixture['prices'][ $index ] );
		$variation->set_status( 'publish' );
		$variation->set_stock_status( 'instock' );
		$variation->set_menu_order( $index );
		$variation->save();
	}

	WC_Product_Variable::sync( $product_id );
	$product_ids[ $slot ] = $product_id;
}

update_option( 'woocommerce_currency', 'MAD' );
update_option( 'woocommerce_currency_pos', 'right_space' );
update_option( 'woocommerce_price_num_decimals', 0 );

$options = get_option( 'qrichlaty_options', array() );
foreach ( $product_ids as $slot => $product_id ) {
	$options[ 'pack_' . $slot . '_product_id' ] = $product_id;
}
update_option( 'qrichlaty_options', $options );

WP_CLI::success( 'Qrichlaty variable-product fixtures created and assigned.' );
