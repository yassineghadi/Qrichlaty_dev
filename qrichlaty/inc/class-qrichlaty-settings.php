<?php
/**
 * Native theme settings screen.
 *
 * @package Qrichlaty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Qrichlaty_Settings {
	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
	}

	/**
	 * Add Appearance submenu.
	 */
	public static function add_page() {
		add_theme_page(
			__( 'Réglages Qrichlaty', 'qrichlaty' ),
			__( 'Qrichlaty', 'qrichlaty' ),
			'edit_theme_options',
			'qrichlaty-settings',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Register current checkpoint settings.
	 */
	public static function register() {
		register_setting(
			'qrichlaty_settings_group',
			'qrichlaty_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => array(),
			)
		);

		add_settings_section(
			'qrichlaty_header_section',
			__( 'En-tête', 'qrichlaty' ),
			array( __CLASS__, 'render_section' ),
			'qrichlaty-settings'
		);

		add_settings_field(
			'header_logo_id',
			__( 'Logo principal', 'qrichlaty' ),
			array( __CLASS__, 'render_media_field' ),
			'qrichlaty-settings',
			'qrichlaty_header_section',
			array(
				'key'         => 'header_logo_id',
				'description' => __( 'PNG transparent 600 × 200 px recommandé.', 'qrichlaty' ),
			)
		);

		add_settings_field(
			'whatsapp_number',
			__( 'Numéro WhatsApp', 'qrichlaty' ),
			array( __CLASS__, 'render_phone_field' ),
			'qrichlaty-settings',
			'qrichlaty_header_section'
		);

		add_settings_section(
			'qrichlaty_ornaments_section',
			__( 'Ornements', 'qrichlaty' ),
			array( __CLASS__, 'render_ornaments_section' ),
			'qrichlaty-settings'
		);

		add_settings_field(
			'page_ornament_id',
			__( 'Ornement réutilisable', 'qrichlaty' ),
			array( __CLASS__, 'render_media_field' ),
			'qrichlaty-settings',
			'qrichlaty_ornaments_section',
			array(
				'key'         => 'page_ornament_id',
				'description' => __( 'SVG préféré ou PNG transparent 600 × 600 px. Affiché trois fois de chaque côté et une fois dans le pied de page.', 'qrichlaty' ),
			)
		);

		add_settings_field(
			'hero_title_ornament_id',
			__( 'Petit ornement — titre Hero', 'qrichlaty' ),
			array( __CLASS__, 'render_media_field' ),
			'qrichlaty-settings',
			'qrichlaty_ornaments_section',
			array(
				'key'         => 'hero_title_ornament_id',
				'description' => __( 'SVG ou PNG transparent 128 × 128 px. Affiché autour du sous-titre arabe du Hero.', 'qrichlaty' ),
			)
		);

		add_settings_field(
			'packs_title_ornament_id',
			__( 'Petit ornement — titre Nos Packs', 'qrichlaty' ),
			array( __CLASS__, 'render_media_field' ),
			'qrichlaty-settings',
			'qrichlaty_ornaments_section',
			array(
				'key'         => 'packs_title_ornament_id',
				'description' => __( 'SVG ou PNG transparent 128 × 128 px. Affiché uniquement autour du titre Nos Packs.', 'qrichlaty' ),
			)
		);

		add_settings_section(
			'qrichlaty_hero_section',
			__( 'Hero', 'qrichlaty' ),
			array( __CLASS__, 'render_hero_section' ),
			'qrichlaty-settings'
		);

		$text_fields = array(
			'hero_heading_main' => array( __( 'Titre principal', 'qrichlaty' ), 'Qrichlat marocains' ),
			'hero_heading_accent' => array( __( 'Mot doré', 'qrichlaty' ), 'artisanaux' ),
			'hero_arabic' => array( __( 'Sous-titre arabe', 'qrichlaty' ), 'قريشلات مغربية تقليدية' ),
			'hero_primary_label' => array( __( 'Bouton WhatsApp', 'qrichlaty' ), 'Commander via WhatsApp' ),
			'hero_secondary_label' => array( __( 'Bouton secondaire', 'qrichlaty' ), 'Voir les packs' ),
			'hero_note' => array( __( 'Note de confiance', 'qrichlaty' ), 'Paiement à la livraison disponible' ),
			'hero_image_alt' => array( __( 'Texte alternatif de l’image', 'qrichlaty' ), 'Assortiment de qrichlat marocains artisanaux' ),
		);

		foreach ( $text_fields as $key => $field ) {
			add_settings_field(
				$key,
				$field[0],
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_hero_section',
				array(
					'key'     => $key,
					'default' => $field[1],
				)
			);
		}

		add_settings_field(
			'hero_description',
			__( 'Description', 'qrichlaty' ),
			array( __CLASS__, 'render_textarea_field' ),
			'qrichlaty-settings',
			'qrichlaty_hero_section',
			array(
				'key'     => 'hero_description',
				'default' => 'Des recettes marocaines authentiques, préparées avec soin, emballées avec élégance, et livrées jusqu’à chez vous.',
			)
		);

		add_settings_field(
			'hero_image_id',
			__( 'Image Hero', 'qrichlaty' ),
			array( __CLASS__, 'render_media_field' ),
			'qrichlaty-settings',
			'qrichlaty_hero_section',
			array(
				'key'         => 'hero_image_id',
				'description' => __( 'Image 1600 × 1200 px, ratio 4:3 recommandé.', 'qrichlaty' ),
			)
		);

		add_settings_field(
			'hero_note_icon_id',
			__( 'Icône de la note de livraison', 'qrichlaty' ),
			array( __CLASS__, 'render_media_field' ),
			'qrichlaty-settings',
			'qrichlaty_hero_section',
			array(
				'key'         => 'hero_note_icon_id',
				'description' => __( 'PNG transparent 128 × 128 px recommandé. SVG possible avec une extension de téléversement SVG sécurisé.', 'qrichlaty' ),
			)
		);

		add_settings_section(
			'qrichlaty_benefits_section',
			__( 'Barre des avantages', 'qrichlaty' ),
			array( __CLASS__, 'render_benefits_section' ),
			'qrichlaty-settings'
		);

		$benefit_defaults = array(
			array( 'Fait avec amour', 'Préparé avec soin' ),
			array( 'Paiement à la livraison', 'Payez à réception' ),
			array( 'Livraison au Maroc', 'Commande confirmée via WhatsApp' ),
			array( 'Fraîcheur garantie', 'Emballage soigné' ),
		);

		foreach ( $benefit_defaults as $index => $defaults ) {
			$number = $index + 1;

			add_settings_field(
				'benefit_' . $number . '_title',
				sprintf( /* translators: %d: benefit number. */ __( 'Avantage %d — titre', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_benefits_section',
				array(
					'key'     => 'benefit_' . $number . '_title',
					'default' => $defaults[0],
				)
			);

			add_settings_field(
				'benefit_' . $number . '_text',
				sprintf( /* translators: %d: benefit number. */ __( 'Avantage %d — texte', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_benefits_section',
				array(
					'key'     => 'benefit_' . $number . '_text',
					'default' => $defaults[1],
				)
			);

			add_settings_field(
				'benefit_' . $number . '_icon_id',
				sprintf( /* translators: %d: benefit number. */ __( 'Avantage %d — icône', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_benefits_section',
				array(
					'key'         => 'benefit_' . $number . '_icon_id',
					'description' => __( 'PNG transparent 128 × 128 px recommandé.', 'qrichlaty' ),
				)
			);
		}

		add_settings_section(
			'qrichlaty_packs_section',
			__( 'Nos Packs', 'qrichlaty' ),
			array( __CLASS__, 'render_packs_section' ),
			'qrichlaty-settings'
		);

		add_settings_field(
			'packs_title',
			__( 'Titre de section', 'qrichlaty' ),
			array( __CLASS__, 'render_text_field' ),
			'qrichlaty-settings',
			'qrichlaty_packs_section',
			array( 'key' => 'packs_title', 'default' => 'Nos Packs' )
		);
		add_settings_field(
			'packs_arabic',
			__( 'Sous-titre arabe', 'qrichlaty' ),
			array( __CLASS__, 'render_text_field' ),
			'qrichlaty-settings',
			'qrichlaty_packs_section',
			array( 'key' => 'packs_arabic', 'default' => 'اختار الباك ديالك' )
		);

		foreach ( qrichlaty_pack_slots() as $slot => $defaults ) {
			add_settings_field(
				'pack_' . $slot . '_product_id',
				sprintf( /* translators: %s: pack fallback name. */ __( '%s — produit WooCommerce', 'qrichlaty' ), $defaults['title'] ),
				array( __CLASS__, 'render_product_select_field' ),
				'qrichlaty-settings',
				'qrichlaty_packs_section',
				array( 'key' => 'pack_' . $slot . '_product_id' )
			);
			add_settings_field(
				'pack_' . $slot . '_arabic',
				sprintf( /* translators: %s: pack fallback name. */ __( '%s — libellé arabe', 'qrichlaty' ), $defaults['title'] ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_packs_section',
				array( 'key' => 'pack_' . $slot . '_arabic', 'default' => $defaults['arabic'] )
			);
			add_settings_field(
				'pack_' . $slot . '_badge_icon_id',
				sprintf( /* translators: %s: pack fallback name. */ __( '%s — icône décorative', 'qrichlaty' ), $defaults['title'] ),
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_packs_section',
				array(
					'key'         => 'pack_' . $slot . '_badge_icon_id',
					'description' => __( 'PNG transparent 128 × 128 px recommandé.', 'qrichlaty' ),
				)
			);
		}

		add_settings_section(
			'qrichlaty_video_showcase_section',
			__( 'Vidéos produits', 'qrichlaty' ),
			array( __CLASS__, 'render_video_showcase_section' ),
			'qrichlaty-settings'
		);

		$video_showcase_text_fields = array(
			'video_showcase_title'       => array( __( 'Titre de section', 'qrichlaty' ), 'Qrichlaty en images' ),
			'video_showcase_arabic'      => array( __( 'Sous-titre arabe', 'qrichlaty' ), 'شوف الجودة عن قرب' ),
			'video_showcase_description' => array( __( 'Introduction', 'qrichlaty' ), 'Découvrez de près le produit, sa texture et le soin apporté à chaque pack.' ),
		);
		foreach ( $video_showcase_text_fields as $key => $field ) {
			add_settings_field(
				$key,
				$field[0],
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_video_showcase_section',
				array( 'key' => $key, 'default' => $field[1] )
			);
		}

		$video_caption_defaults = array(
			'Préparé avec soin',
			'Découvrez l’intérieur du pack',
			'Emballé pour vos moments de partage',
		);
		for ( $number = 1; $number <= 3; $number++ ) {
			add_settings_field(
				'video_showcase_' . $number . '_video_id',
				sprintf( /* translators: %d: video number. */ __( 'Vidéo %d', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_video_showcase_section',
				array(
					'key'         => 'video_showcase_' . $number . '_video_id',
					'type'        => 'video',
					'description' => __( 'MP4 H.264 vertical, 1080 × 1920 px, 6–15 secondes et idéalement moins de 5 Mo.', 'qrichlaty' ),
				)
			);
			add_settings_field(
				'video_showcase_' . $number . '_poster_id',
				sprintf( /* translators: %d: video number. */ __( 'Vidéo %d — image de couverture', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_video_showcase_section',
				array(
					'key'         => 'video_showcase_' . $number . '_poster_id',
					'type'        => 'image',
					'description' => __( 'WebP ou JPEG vertical 720 × 1280 px recommandé.', 'qrichlaty' ),
				)
			);
			add_settings_field(
				'video_showcase_' . $number . '_caption',
				sprintf( /* translators: %d: video number. */ __( 'Vidéo %d — légende', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_video_showcase_section',
				array( 'key' => 'video_showcase_' . $number . '_caption', 'default' => $video_caption_defaults[ $number - 1 ] )
			);
		}

		add_settings_section(
			'qrichlaty_story_section',
			__( 'Histoire et tradition', 'qrichlaty' ),
			array( __CLASS__, 'render_story_section' ),
			'qrichlaty-settings'
		);

		$story_text_fields = array(
			'story_title_main'   => array( __( 'Titre principal', 'qrichlaty' ), 'Une tradition marocaine' ),
			'story_title_accent' => array( __( 'Mot doré', 'qrichlaty' ), 'revisitée' ),
			'story_image_alt'    => array( __( 'Texte alternatif de l’image', 'qrichlaty' ), 'Qrichlat marocains servis avec du thé traditionnel' ),
		);
		foreach ( $story_text_fields as $key => $field ) {
			add_settings_field(
				$key,
				$field[0],
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_story_section',
				array( 'key' => $key, 'default' => $field[1] )
			);
		}

		add_settings_field(
			'story_description',
			__( 'Description', 'qrichlaty' ),
			array( __CLASS__, 'render_textarea_field' ),
			'qrichlaty-settings',
			'qrichlaty_story_section',
			array(
				'key'     => 'story_description',
				'default' => 'Qrichlaty célèbre le goût des chhiwat marocaines avec une présentation moderne, élégante et adaptée aux cadeaux, aux familles et aux moments de partage.',
			)
		);

		$story_media_fields = array(
			'story_image_id'     => array( __( 'Image Histoire', 'qrichlaty' ), __( 'Image 1400 × 1000 px, ratio 7:5 recommandé.', 'qrichlaty' ) ),
			'story_top_icon_id'  => array( __( 'Ornement supérieur', 'qrichlaty' ), __( 'PNG transparent 128 × 128 px recommandé.', 'qrichlaty' ) ),
			'story_separator_id' => array( __( 'Séparateur décoratif', 'qrichlaty' ), __( 'PNG transparent 600 × 80 px recommandé.', 'qrichlaty' ) ),
		);
		foreach ( $story_media_fields as $key => $field ) {
			add_settings_field(
				$key,
				$field[0],
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_story_section',
				array( 'key' => $key, 'description' => $field[1] )
			);
		}

		$story_feature_defaults = array(
			'Recettes inspirées du patrimoine marocain',
			'Packs sucrés, salés et mixtes',
			'Emballage élégant',
			'Commande simple via WhatsApp',
		);
		foreach ( $story_feature_defaults as $index => $default ) {
			$number = $index + 1;
			add_settings_field(
				'story_feature_' . $number . '_text',
				sprintf( /* translators: %d: feature number. */ __( 'Point fort %d — texte', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_story_section',
				array( 'key' => 'story_feature_' . $number . '_text', 'default' => $default )
			);
			add_settings_field(
				'story_feature_' . $number . '_icon_id',
				sprintf( /* translators: %d: feature number. */ __( 'Point fort %d — icône', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_story_section',
				array(
					'key'         => 'story_feature_' . $number . '_icon_id',
					'description' => __( 'PNG transparent 128 × 128 px recommandé.', 'qrichlaty' ),
				)
			);
		}

		add_settings_section(
			'qrichlaty_ordering_section',
			__( 'Comment commander', 'qrichlaty' ),
			array( __CLASS__, 'render_ordering_section' ),
			'qrichlaty-settings'
		);

		add_settings_field(
			'order_title',
			__( 'Titre de section', 'qrichlaty' ),
			array( __CLASS__, 'render_text_field' ),
			'qrichlaty-settings',
			'qrichlaty_ordering_section',
			array( 'key' => 'order_title', 'default' => 'Comment commander ?' )
		);

		$order_step_defaults = array(
			'Choisissez votre pack',
			'Envoyez votre commande sur WhatsApp',
			'Confirmez l’adresse et la livraison',
			'Payez à la livraison',
		);
		foreach ( $order_step_defaults as $index => $default ) {
			$number = $index + 1;
			add_settings_field(
				'order_step_' . $number . '_text',
				sprintf( /* translators: %d: order step number. */ __( 'Étape %d — texte', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_ordering_section',
				array( 'key' => 'order_step_' . $number . '_text', 'default' => $default )
			);
			add_settings_field(
				'order_step_' . $number . '_icon_id',
				sprintf( /* translators: %d: order step number. */ __( 'Étape %d — icône', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_ordering_section',
				array(
					'key'         => 'order_step_' . $number . '_icon_id',
					'description' => __( 'SVG préféré ou PNG transparent 128 × 128 px.', 'qrichlaty' ),
				)
			);
		}

		add_settings_section(
			'qrichlaty_delivery_section',
			__( 'Livraison et fraîcheur', 'qrichlaty' ),
			array( __CLASS__, 'render_delivery_section' ),
			'qrichlaty-settings'
		);

		add_settings_field(
			'delivery_title',
			__( 'Titre de section', 'qrichlaty' ),
			array( __CLASS__, 'render_text_field' ),
			'qrichlaty-settings',
			'qrichlaty_delivery_section',
			array( 'key' => 'delivery_title', 'default' => 'Livraison & fraîcheur' )
		);

		$delivery_defaults = array(
			'Livraison au Maroc',
			'Paiement à la livraison',
			'Emballage soigné',
			'Confirmation par WhatsApp',
		);
		foreach ( $delivery_defaults as $index => $default ) {
			$number = $index + 1;
			add_settings_field(
				'delivery_item_' . $number . '_text',
				sprintf( /* translators: %d: delivery benefit number. */ __( 'Engagement %d — texte', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_delivery_section',
				array( 'key' => 'delivery_item_' . $number . '_text', 'default' => $default )
			);
			add_settings_field(
				'delivery_item_' . $number . '_icon_id',
				sprintf( /* translators: %d: delivery benefit number. */ __( 'Engagement %d — icône', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_delivery_section',
				array(
					'key'         => 'delivery_item_' . $number . '_icon_id',
					'description' => __( 'SVG préféré ou PNG transparent 128 × 128 px.', 'qrichlaty' ),
				)
			);
		}

		$delivery_zone_fields = array(
			'delivery_casablanca_fee' => array( __( 'Casablanca — tarif (DH)', 'qrichlaty' ), '25' ),
			'delivery_casablanca_eta' => array( __( 'Casablanca — délai', 'qrichlaty' ), '24–48 h' ),
			'delivery_rabat_fee'       => array( __( 'Rabat — tarif (DH)', 'qrichlaty' ), '30' ),
			'delivery_rabat_eta'       => array( __( 'Rabat — délai', 'qrichlaty' ), '24–48 h' ),
			'delivery_other_fee'       => array( __( 'Autres villes — tarif (DH)', 'qrichlaty' ), '35' ),
			'delivery_other_eta'       => array( __( 'Autres villes — délai', 'qrichlaty' ), '2–4 jours ouvrables' ),
		);
		foreach ( $delivery_zone_fields as $key => $field ) {
			add_settings_field(
				$key,
				$field[0],
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_delivery_section',
				array( 'key' => $key, 'default' => $field[1] )
			);
		}

		add_settings_section(
			'qrichlaty_testimonials_section',
			__( 'Témoignages', 'qrichlaty' ),
			array( __CLASS__, 'render_testimonials_section' ),
			'qrichlaty-settings'
		);

		add_settings_field(
			'testimonials_title',
			__( 'Titre de section', 'qrichlaty' ),
			array( __CLASS__, 'render_text_field' ),
			'qrichlaty-settings',
			'qrichlaty_testimonials_section',
			array( 'key' => 'testimonials_title', 'default' => 'Ce que nos clients disent' )
		);
		add_settings_field(
			'testimonials_enabled',
			__( 'Afficher les témoignages', 'qrichlaty' ),
			array( __CLASS__, 'render_checkbox_field' ),
			'qrichlaty-settings',
			'qrichlaty_testimonials_section',
			array( 'key' => 'testimonials_enabled', 'label' => __( 'J’ai vérifié que ces avis sont réels et publiables.', 'qrichlaty' ) )
		);

		$testimonial_defaults = array(
			array( '', '' ),
			array( '', '' ),
			array( '', '' ),
		);
		foreach ( $testimonial_defaults as $index => $default ) {
			$number = $index + 1;
			add_settings_field(
				'testimonial_' . $number . '_quote',
				sprintf( /* translators: %d: testimonial number. */ __( 'Témoignage %d — citation', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_textarea_field' ),
				'qrichlaty-settings',
				'qrichlaty_testimonials_section',
				array( 'key' => 'testimonial_' . $number . '_quote', 'default' => $default[0] )
			);
			add_settings_field(
				'testimonial_' . $number . '_author',
				sprintf( /* translators: %d: testimonial number. */ __( 'Témoignage %d — client', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_testimonials_section',
				array( 'key' => 'testimonial_' . $number . '_author', 'default' => $default[1] )
			);
		}

		add_settings_section(
			'qrichlaty_faq_section',
			__( 'Questions fréquentes', 'qrichlaty' ),
			array( __CLASS__, 'render_faq_section' ),
			'qrichlaty-settings'
		);

		$faq_defaults = array(
			array( 'Dans quelles villes livrez-vous ?', 'Nous livrons partout au Maroc. Choisissez votre zone dans le formulaire pour voir le tarif et le délai estimé.' ),
			array( 'Comment fonctionne le paiement à la livraison ?', 'Vous réglez votre commande à la réception. Nous vous contactons avant l’envoi pour confirmer les détails.' ),
			array( 'Quand vais-je recevoir ma commande ?', 'Le délai estimé apparaît dans le récapitulatif dès que vous choisissez votre zone de livraison.' ),
			array( 'Quels allergènes sont présents ?', 'Consultez les détails de chaque pack. Pour une allergie particulière, contactez-nous avant de commander.' ),
			array( 'Comment conserver les qrichlat ?', 'Les instructions exactes sont indiquées dans les détails du produit et sur son emballage.' ),
			array( 'Que faire si le colis arrive endommagé ?', 'Contactez-nous rapidement sur WhatsApp avec votre référence de commande et une photo du colis.' ),
		);
		foreach ( $faq_defaults as $index => $default ) {
			$number = $index + 1;
			add_settings_field(
				'faq_' . $number . '_question',
				sprintf( /* translators: %d: FAQ number. */ __( 'Question %d', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_faq_section',
				array( 'key' => 'faq_' . $number . '_question', 'default' => $default[0] )
			);
			add_settings_field(
				'faq_' . $number . '_answer',
				sprintf( /* translators: %d: FAQ number. */ __( 'Réponse %d', 'qrichlaty' ), $number ),
				array( __CLASS__, 'render_textarea_field' ),
				'qrichlaty-settings',
				'qrichlaty_faq_section',
				array( 'key' => 'faq_' . $number . '_answer', 'default' => $default[1] )
			);
		}

		add_settings_section(
			'qrichlaty_cta_section',
			__( 'Appel à l’action final', 'qrichlaty' ),
			array( __CLASS__, 'render_cta_section' ),
			'qrichlaty-settings'
		);

		$cta_text_fields = array(
			'cta_title'        => array( __( 'Titre', 'qrichlaty' ), 'Prêt à goûter Qrichlaty ?' ),
			'cta_button_label' => array( __( 'Bouton WhatsApp', 'qrichlaty' ), 'Commander maintenant via WhatsApp' ),
			'cta_image_alt'    => array( __( 'Texte alternatif de l’image', 'qrichlaty' ), 'Plateau de qrichlat marocains artisanaux' ),
		);
		foreach ( $cta_text_fields as $key => $field ) {
			add_settings_field(
				$key,
				$field[0],
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_cta_section',
				array( 'key' => $key, 'default' => $field[1] )
			);
		}

		add_settings_field(
			'cta_description',
			__( 'Description', 'qrichlaty' ),
			array( __CLASS__, 'render_textarea_field' ),
			'qrichlaty-settings',
			'qrichlaty_cta_section',
			array(
				'key'     => 'cta_description',
				'default' => 'Commandez votre pack maintenant et découvrez une touche marocaine riche avec amour.',
			)
		);

		add_settings_field(
			'cta_image_id',
			__( 'Image CTA', 'qrichlaty' ),
			array( __CLASS__, 'render_media_field' ),
			'qrichlaty-settings',
			'qrichlaty_cta_section',
			array(
				'key'         => 'cta_image_id',
				'description' => __( 'Image 1500 × 500 px, ratio 3:1 recommandé.', 'qrichlaty' ),
			)
		);

		add_settings_section(
			'qrichlaty_footer_section',
			__( 'Pied de page', 'qrichlaty' ),
			array( __CLASS__, 'render_footer_section' ),
			'qrichlaty-settings'
		);

		add_settings_field(
			'footer_description',
			__( 'Description de la marque', 'qrichlaty' ),
			array( __CLASS__, 'render_textarea_field' ),
			'qrichlaty-settings',
			'qrichlaty_footer_section',
			array(
				'key'     => 'footer_description',
				'default' => 'Qrichlaty, créations artisanales marocaines, préparées avec soin pour les moments de partage.',
			)
		);

		add_settings_field(
			'footer_copyright',
			__( 'Copyright', 'qrichlaty' ),
			array( __CLASS__, 'render_text_field' ),
			'qrichlaty-settings',
			'qrichlaty_footer_section',
			array( 'key' => 'footer_copyright', 'default' => sprintf( '© %s Qrichlaty. Tous droits réservés.', wp_date( 'Y' ) ) )
		);

		$footer_media_fields = array(
			'footer_logo_id'           => array( __( 'Logo du pied de page', 'qrichlaty' ), __( 'PNG transparent 600 × 200 px recommandé.', 'qrichlaty' ) ),
			'footer_badge_id'          => array( __( 'Badge circulaire', 'qrichlaty' ), __( 'PNG transparent 600 × 600 px recommandé.', 'qrichlaty' ) ),
			'footer_instagram_icon_id' => array( __( 'Icône Instagram', 'qrichlaty' ), __( 'SVG préféré ou PNG transparent 128 × 128 px.', 'qrichlaty' ) ),
			'footer_facebook_icon_id'  => array( __( 'Icône Facebook', 'qrichlaty' ), __( 'SVG préféré ou PNG transparent 128 × 128 px.', 'qrichlaty' ) ),
			'footer_whatsapp_icon_id'  => array( __( 'Icône WhatsApp', 'qrichlaty' ), __( 'SVG préféré ou PNG transparent 128 × 128 px.', 'qrichlaty' ) ),
		);
		foreach ( $footer_media_fields as $key => $field ) {
			add_settings_field(
				$key,
				$field[0],
				array( __CLASS__, 'render_media_field' ),
				'qrichlaty-settings',
				'qrichlaty_footer_section',
				array( 'key' => $key, 'description' => $field[1] )
			);
		}

		$footer_url_fields = array(
			'footer_instagram_url' => __( 'URL Instagram', 'qrichlaty' ),
			'footer_facebook_url'  => __( 'URL Facebook', 'qrichlaty' ),
			'footer_delivery_url'  => __( 'URL — Livraison', 'qrichlaty' ),
			'footer_replacement_url' => __( 'URL — Politique de remplacement', 'qrichlaty' ),
			'footer_privacy_url'   => __( 'URL — Confidentialité', 'qrichlaty' ),
			'footer_terms_url'     => __( 'URL — Conditions générales', 'qrichlaty' ),
			'footer_legal_url'     => __( 'URL — Mentions légales', 'qrichlaty' ),
		);
		foreach ( $footer_url_fields as $key => $label ) {
			add_settings_field(
				$key,
				$label,
				array( __CLASS__, 'render_url_field' ),
				'qrichlaty-settings',
				'qrichlaty_footer_section',
				array( 'key' => $key )
			);
		}

		foreach ( array(
			'footer_contact_email' => array( __( 'Email de contact', 'qrichlaty' ), '' ),
			'footer_service_hours' => array( __( 'Horaires du service client', 'qrichlaty' ), 'Lun–Sam, 9h–19h' ),
		) as $key => $field ) {
			add_settings_field(
				$key,
				$field[0],
				array( __CLASS__, 'render_text_field' ),
				'qrichlaty-settings',
				'qrichlaty_footer_section',
				array( 'key' => $key, 'default' => $field[1] )
			);
		}
	}

	/**
	 * Sanitize submitted values.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();

		$sanitized = array(
			'header_logo_id'   => isset( $input['header_logo_id'] ) ? absint( $input['header_logo_id'] ) : 0,
			'whatsapp_number'  => isset( $input['whatsapp_number'] ) ? preg_replace( '/\D+/', '', (string) $input['whatsapp_number'] ) : '',
			'hero_image_id'    => isset( $input['hero_image_id'] ) ? absint( $input['hero_image_id'] ) : 0,
			'hero_note_icon_id' => isset( $input['hero_note_icon_id'] ) ? absint( $input['hero_note_icon_id'] ) : 0,
			'page_ornament_id' => isset( $input['page_ornament_id'] ) ? absint( $input['page_ornament_id'] ) : 0,
			'hero_title_ornament_id' => isset( $input['hero_title_ornament_id'] ) ? absint( $input['hero_title_ornament_id'] ) : 0,
			'packs_title_ornament_id' => isset( $input['packs_title_ornament_id'] ) ? absint( $input['packs_title_ornament_id'] ) : 0,
			'testimonials_enabled' => ! empty( $input['testimonials_enabled'] ) ? 1 : 0,
		);

		$text_keys = array(
			'hero_heading_main',
			'hero_heading_accent',
			'hero_arabic',
			'hero_primary_label',
			'hero_secondary_label',
			'hero_note',
			'hero_image_alt',
			'packs_title',
			'packs_arabic',
			'video_showcase_title',
			'video_showcase_arabic',
			'video_showcase_description',
			'story_title_main',
			'story_title_accent',
			'story_image_alt',
			'order_title',
			'delivery_title',
			'delivery_casablanca_eta',
			'delivery_rabat_eta',
			'delivery_other_eta',
			'testimonials_title',
			'cta_title',
			'cta_button_label',
			'cta_image_alt',
			'footer_copyright',
		);

		foreach ( $text_keys as $key ) {
			$sanitized[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : '';
		}

		foreach ( array( 'delivery_casablanca_fee', 'delivery_rabat_fee', 'delivery_other_fee' ) as $key ) {
			$value = isset( $input[ $key ] ) ? (float) str_replace( ',', '.', (string) $input[ $key ] ) : 0;
			$sanitized[ $key ] = max( 0, $value );
		}

		for ( $number = 1; $number <= 4; $number++ ) {
			$title_key               = 'benefit_' . $number . '_title';
			$text_key                = 'benefit_' . $number . '_text';
			$icon_key                = 'benefit_' . $number . '_icon_id';
			$sanitized[ $title_key ] = isset( $input[ $title_key ] ) ? sanitize_text_field( $input[ $title_key ] ) : '';
			$sanitized[ $text_key ]  = isset( $input[ $text_key ] ) ? sanitize_text_field( $input[ $text_key ] ) : '';
			$sanitized[ $icon_key ]  = isset( $input[ $icon_key ] ) ? absint( $input[ $icon_key ] ) : 0;
		}

		foreach ( qrichlaty_pack_slots() as $slot => $defaults ) {
			$product_key                = 'pack_' . $slot . '_product_id';
			$arabic_key                 = 'pack_' . $slot . '_arabic';
			$badge_key                  = 'pack_' . $slot . '_badge_icon_id';
			$sanitized[ $product_key ]  = isset( $input[ $product_key ] ) ? absint( $input[ $product_key ] ) : 0;
			$sanitized[ $arabic_key ]   = isset( $input[ $arabic_key ] ) ? sanitize_text_field( $input[ $arabic_key ] ) : $defaults['arabic'];
			$sanitized[ $badge_key ]    = isset( $input[ $badge_key ] ) ? absint( $input[ $badge_key ] ) : 0;
		}

		for ( $number = 1; $number <= 3; $number++ ) {
			$video_key   = 'video_showcase_' . $number . '_video_id';
			$poster_key  = 'video_showcase_' . $number . '_poster_id';
			$caption_key = 'video_showcase_' . $number . '_caption';
			$sanitized[ $video_key ]   = isset( $input[ $video_key ] ) ? absint( $input[ $video_key ] ) : 0;
			$sanitized[ $poster_key ]  = isset( $input[ $poster_key ] ) ? absint( $input[ $poster_key ] ) : 0;
			$sanitized[ $caption_key ] = isset( $input[ $caption_key ] ) ? sanitize_text_field( $input[ $caption_key ] ) : '';
		}

		$sanitized['story_image_id']     = isset( $input['story_image_id'] ) ? absint( $input['story_image_id'] ) : 0;
		$sanitized['story_top_icon_id']  = isset( $input['story_top_icon_id'] ) ? absint( $input['story_top_icon_id'] ) : 0;
		$sanitized['story_separator_id'] = isset( $input['story_separator_id'] ) ? absint( $input['story_separator_id'] ) : 0;
		$sanitized['story_description']  = isset( $input['story_description'] ) ? sanitize_textarea_field( $input['story_description'] ) : '';
		for ( $number = 1; $number <= 4; $number++ ) {
			$text_key                = 'story_feature_' . $number . '_text';
			$icon_key                = 'story_feature_' . $number . '_icon_id';
			$sanitized[ $text_key ]  = isset( $input[ $text_key ] ) ? sanitize_text_field( $input[ $text_key ] ) : '';
			$sanitized[ $icon_key ]  = isset( $input[ $icon_key ] ) ? absint( $input[ $icon_key ] ) : 0;
		}

		for ( $number = 1; $number <= 4; $number++ ) {
			$text_key                = 'order_step_' . $number . '_text';
			$icon_key                = 'order_step_' . $number . '_icon_id';
			$sanitized[ $text_key ]  = isset( $input[ $text_key ] ) ? sanitize_text_field( $input[ $text_key ] ) : '';
			$sanitized[ $icon_key ]  = isset( $input[ $icon_key ] ) ? absint( $input[ $icon_key ] ) : 0;
		}

		for ( $number = 1; $number <= 4; $number++ ) {
			$text_key                = 'delivery_item_' . $number . '_text';
			$icon_key                = 'delivery_item_' . $number . '_icon_id';
			$sanitized[ $text_key ]  = isset( $input[ $text_key ] ) ? sanitize_text_field( $input[ $text_key ] ) : '';
			$sanitized[ $icon_key ]  = isset( $input[ $icon_key ] ) ? absint( $input[ $icon_key ] ) : 0;
		}

		for ( $number = 1; $number <= 3; $number++ ) {
			$quote_key                  = 'testimonial_' . $number . '_quote';
			$author_key                 = 'testimonial_' . $number . '_author';
			$sanitized[ $quote_key ]    = isset( $input[ $quote_key ] ) ? sanitize_textarea_field( $input[ $quote_key ] ) : '';
			$sanitized[ $author_key ]   = isset( $input[ $author_key ] ) ? sanitize_text_field( $input[ $author_key ] ) : '';
		}

		for ( $number = 1; $number <= 6; $number++ ) {
			$question_key = 'faq_' . $number . '_question';
			$answer_key   = 'faq_' . $number . '_answer';
			$sanitized[ $question_key ] = isset( $input[ $question_key ] ) ? sanitize_text_field( $input[ $question_key ] ) : '';
			$sanitized[ $answer_key ]   = isset( $input[ $answer_key ] ) ? sanitize_textarea_field( $input[ $answer_key ] ) : '';
		}

		$sanitized['cta_description'] = isset( $input['cta_description'] ) ? sanitize_textarea_field( $input['cta_description'] ) : '';
		$sanitized['cta_image_id']    = isset( $input['cta_image_id'] ) ? absint( $input['cta_image_id'] ) : 0;
		$sanitized['footer_description']       = isset( $input['footer_description'] ) ? sanitize_textarea_field( $input['footer_description'] ) : '';
		$sanitized['footer_logo_id']           = isset( $input['footer_logo_id'] ) ? absint( $input['footer_logo_id'] ) : 0;
		$sanitized['footer_badge_id']          = isset( $input['footer_badge_id'] ) ? absint( $input['footer_badge_id'] ) : 0;
		$sanitized['footer_instagram_icon_id'] = isset( $input['footer_instagram_icon_id'] ) ? absint( $input['footer_instagram_icon_id'] ) : 0;
		$sanitized['footer_facebook_icon_id']  = isset( $input['footer_facebook_icon_id'] ) ? absint( $input['footer_facebook_icon_id'] ) : 0;
		$sanitized['footer_whatsapp_icon_id']  = isset( $input['footer_whatsapp_icon_id'] ) ? absint( $input['footer_whatsapp_icon_id'] ) : 0;
		$sanitized['footer_instagram_url']     = isset( $input['footer_instagram_url'] ) ? esc_url_raw( $input['footer_instagram_url'] ) : '';
		$sanitized['footer_facebook_url']      = isset( $input['footer_facebook_url'] ) ? esc_url_raw( $input['footer_facebook_url'] ) : '';
		$sanitized['footer_delivery_url']      = isset( $input['footer_delivery_url'] ) ? esc_url_raw( $input['footer_delivery_url'] ) : '';
		$sanitized['footer_replacement_url']   = isset( $input['footer_replacement_url'] ) ? esc_url_raw( $input['footer_replacement_url'] ) : '';
		$sanitized['footer_privacy_url']       = isset( $input['footer_privacy_url'] ) ? esc_url_raw( $input['footer_privacy_url'] ) : '';
		$sanitized['footer_terms_url']         = isset( $input['footer_terms_url'] ) ? esc_url_raw( $input['footer_terms_url'] ) : '';
		$sanitized['footer_legal_url']         = isset( $input['footer_legal_url'] ) ? esc_url_raw( $input['footer_legal_url'] ) : '';
		$sanitized['footer_contact_email']     = isset( $input['footer_contact_email'] ) ? sanitize_email( $input['footer_contact_email'] ) : '';
		$sanitized['footer_service_hours']     = isset( $input['footer_service_hours'] ) ? sanitize_text_field( $input['footer_service_hours'] ) : '';

		$sanitized['hero_description'] = isset( $input['hero_description'] ) ? sanitize_textarea_field( $input['hero_description'] ) : '';

		return $sanitized;
	}

	/**
	 * Load Media Library support only on this settings screen.
	 *
	 * @param string $hook Current admin hook.
	 */
	public static function enqueue_assets( $hook ) {
		if ( 'appearance_page_qrichlaty-settings' !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script(
			'qrichlaty-admin',
			QRICHLATY_URI . '/assets/js/admin-settings.js',
			array( 'jquery' ),
			QRICHLATY_VERSION,
			true
		);
	}

	/**
	 * Section introduction.
	 */
	public static function render_section() {
		echo '<p>' . esc_html__( 'Les champs des sections suivantes seront ajoutés à mesure que leur mise en page est approuvée.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Side ornaments settings introduction.
	 */
	public static function render_ornaments_section() {
		echo '<p>' . esc_html__( 'Configurez séparément les ornements latéraux, le Hero et le titre Nos Packs.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Hero settings introduction.
	 */
	public static function render_hero_section() {
		echo '<p>' . esc_html__( 'Contenu et image du premier écran de la page.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Benefits settings introduction.
	 */
	public static function render_benefits_section() {
		echo '<p>' . esc_html__( 'Quatre engagements affichés dans la carte qui chevauche le bas du Hero.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Packs settings introduction.
	 */
	public static function render_packs_section() {
		echo '<p>' . esc_html__( 'Sélectionnez trois produits variables WooCommerce utilisant l’attribut Poids.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Product video settings introduction.
	 */
	public static function render_video_showcase_section() {
		echo '<p>' . esc_html__( 'Ajoutez jusqu’à trois vidéos réelles du produit. La section reste masquée tant qu’aucune vidéo n’est sélectionnée.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Story settings introduction.
	 */
	public static function render_story_section() {
		echo '<p>' . esc_html__( 'Image, titre et quatre points forts de la section Histoire.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Ordering steps settings introduction.
	 */
	public static function render_ordering_section() {
		echo '<p>' . esc_html__( 'Titre, texte et icône des quatre étapes de commande.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Delivery settings introduction.
	 */
	public static function render_delivery_section() {
		echo '<p>' . esc_html__( 'Titre et quatre engagements liés à la livraison et à la fraîcheur.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Testimonials settings introduction.
	 */
	public static function render_testimonials_section() {
		echo '<p>' . esc_html__( 'Ajoutez uniquement des avis clients réels et autorisés. Les cartes vides ne sont pas affichées.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * FAQ settings introduction.
	 */
	public static function render_faq_section() {
		echo '<p>' . esc_html__( 'Questions courtes pour lever les hésitations avant la commande.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Final CTA settings introduction.
	 */
	public static function render_cta_section() {
		echo '<p>' . esc_html__( 'Contenu, bouton WhatsApp et image de l’appel à l’action final.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Footer settings introduction.
	 */
	public static function render_footer_section() {
		echo '<p>' . esc_html__( 'Logo, description, badge, réseaux sociaux et copyright du pied de page.', 'qrichlaty' ) . '</p>';
	}

	/**
	 * Render a standard text field.
	 *
	 * @param array $args Field configuration.
	 */
	public static function render_text_field( $args ) {
		$options = get_option( 'qrichlaty_options', array() );
		$value   = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : $args['default'];
		?>
		<input class="regular-text" type="text" name="qrichlaty_options[<?php echo esc_attr( $args['key'] ); ?>]" value="<?php echo esc_attr( $value ); ?>">
		<?php
	}

	/**
	 * Render a checkbox field.
	 *
	 * @param array $args Field configuration.
	 */
	public static function render_checkbox_field( $args ) {
		$options = get_option( 'qrichlaty_options', array() );
		$value   = ! empty( $options[ $args['key'] ] );
		?>
		<label><input type="checkbox" name="qrichlaty_options[<?php echo esc_attr( $args['key'] ); ?>]" value="1" <?php checked( $value ); ?>> <?php echo esc_html( $args['label'] ); ?></label>
		<?php
	}

	/**
	 * Render a textarea field.
	 *
	 * @param array $args Field configuration.
	 */
	public static function render_textarea_field( $args ) {
		$options = get_option( 'qrichlaty_options', array() );
		$value   = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : $args['default'];
		?>
		<textarea class="large-text" rows="4" name="qrichlaty_options[<?php echo esc_attr( $args['key'] ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
		<?php
	}

	/**
	 * Render a URL field.
	 *
	 * @param array $args Field configuration.
	 */
	public static function render_url_field( $args ) {
		$options = get_option( 'qrichlaty_options', array() );
		$value   = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : '';
		?>
		<input class="regular-text" type="url" name="qrichlaty_options[<?php echo esc_attr( $args['key'] ); ?>]" value="<?php echo esc_attr( $value ); ?>" placeholder="https://">
		<?php
	}

	/**
	 * Render a WooCommerce product selector.
	 *
	 * @param array $args Field configuration.
	 */
	public static function render_product_select_field( $args ) {
		$options  = get_option( 'qrichlaty_options', array() );
		$value    = isset( $options[ $args['key'] ] ) ? absint( $options[ $args['key'] ] ) : 0;
		$products = post_type_exists( 'product' )
			? get_posts(
				array(
					'post_type'      => 'product',
					'post_status'    => array( 'publish', 'draft' ),
					'posts_per_page' => 100,
					'orderby'        => 'title',
					'order'          => 'ASC',
				)
			)
			: array();
		?>
		<select name="qrichlaty_options[<?php echo esc_attr( $args['key'] ); ?>]" class="regular-text">
			<option value="0"><?php esc_html_e( 'Utiliser la carte de démonstration', 'qrichlaty' ); ?></option>
			<?php foreach ( $products as $product ) : ?>
				<option value="<?php echo esc_attr( $product->ID ); ?>" <?php selected( $value, $product->ID ); ?>><?php echo esc_html( $product->post_title ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php if ( ! post_type_exists( 'product' ) ) : ?>
			<p class="description"><?php esc_html_e( 'Activez WooCommerce pour sélectionner un produit.', 'qrichlaty' ); ?></p>
		<?php endif; ?>
		<?php
	}

	/**
	 * Render the logo Media Library control.
	 *
	 * @param array $args Field configuration.
	 */
	public static function render_media_field( $args ) {
		$options = get_option( 'qrichlaty_options', array() );
		$key     = $args['key'];
		$type    = isset( $args['type'] ) && 'video' === $args['type'] ? 'video' : 'image';
		$value   = isset( $options[ $key ] ) ? absint( $options[ $key ] ) : 0;
		$preview = $value ? ( 'video' === $type ? wp_get_attachment_url( $value ) : wp_get_attachment_image_url( $value, 'medium' ) ) : '';
		?>
		<div class="qrichlaty-media-control" data-media-control data-media-type="<?php echo esc_attr( $type ); ?>">
			<input type="hidden" name="qrichlaty_options[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" data-media-id>
			<div data-media-preview style="margin-bottom:10px;max-width:240px;">
				<?php if ( $preview && 'video' === $type ) : ?>
					<video src="<?php echo esc_url( $preview ); ?>" controls muted playsinline style="display:block;max-width:100%;max-height:220px;height:auto;"></video>
				<?php elseif ( $preview ) : ?>
					<img src="<?php echo esc_url( $preview ); ?>" alt="" style="display:block;max-width:100%;height:auto;">
				<?php endif; ?>
			</div>
			<button type="button" class="button" data-media-select><?php esc_html_e( 'Choisir dans la médiathèque', 'qrichlaty' ); ?></button>
			<button type="button" class="button-link-delete" data-media-remove <?php echo $value ? '' : 'hidden'; ?>><?php esc_html_e( 'Retirer', 'qrichlaty' ); ?></button>
			<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render WhatsApp number input.
	 */
	public static function render_phone_field() {
		$options = get_option( 'qrichlaty_options', array() );
		$value   = isset( $options['whatsapp_number'] ) ? $options['whatsapp_number'] : '';
		?>
		<input class="regular-text" type="text" inputmode="numeric" autocomplete="tel" name="qrichlaty_options[whatsapp_number]" value="<?php echo esc_attr( $value ); ?>" placeholder="2126XXXXXXXX">
		<p class="description"><?php esc_html_e( 'Indicatif pays inclus, chiffres uniquement. Le bouton reste inactif tant que ce champ est vide.', 'qrichlaty' ); ?></p>
		<?php
	}

	/**
	 * Render page markup.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Réglages Qrichlaty', 'qrichlaty' ); ?></h1>
			<p><?php esc_html_e( 'Version 0.19.1 : landing page, commande WooCommerce et vidéos produits.', 'qrichlaty' ); ?></p>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'qrichlaty_settings_group' );
				do_settings_sections( 'qrichlaty-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
