<?php
/**
 * Qrichlaty landing page.
 *
 * @package Qrichlaty
 */

get_header();

$hero_heading_main   = qrichlaty_get_setting( 'hero_heading_main', 'Qrichlat marocains' );
$hero_heading_accent = qrichlaty_get_setting( 'hero_heading_accent', 'artisanaux' );
$hero_arabic         = qrichlaty_get_setting( 'hero_arabic', 'قريشلات مغربية تقليدية' );
$hero_description    = qrichlaty_get_setting( 'hero_description', 'Des recettes marocaines authentiques, préparées avec soin, emballées avec élégance, et livrées jusqu’à chez vous.' );
$hero_primary_label  = qrichlaty_get_setting( 'hero_primary_label', 'Commander via WhatsApp' );
$hero_secondary      = qrichlaty_get_setting( 'hero_secondary_label', 'Voir les packs' );
$hero_note           = qrichlaty_get_setting( 'hero_note', 'Paiement à la livraison disponible' );
$hero_note_icon_id   = absint( qrichlaty_get_setting( 'hero_note_icon_id' ) );
$hero_image_id       = absint( qrichlaty_get_setting( 'hero_image_id' ) );
$hero_image_alt      = qrichlaty_get_setting( 'hero_image_alt', 'Assortiment de qrichlat marocains artisanaux' );
$whatsapp_number     = qrichlaty_get_whatsapp_number();
$page_ornament_id    = absint( qrichlaty_get_setting( 'page_ornament_id' ) );
$legacy_title_ornament_id = absint( qrichlaty_get_setting( 'title_ornament_id' ) );
$hero_title_ornament_id   = absint( qrichlaty_get_setting( 'hero_title_ornament_id', $legacy_title_ornament_id ) );
$packs_title_ornament_id  = absint( qrichlaty_get_setting( 'packs_title_ornament_id', $legacy_title_ornament_id ) );
?>
<main id="main-content" class="site-main-frame">
	<div class="site-main-frame__content">
		<section class="hero" aria-labelledby="hero-title">
			<div class="q-container hero__inner">
				<div class="hero__content">
					<h1 class="hero__title" id="hero-title">
						<span><?php echo esc_html( $hero_heading_main ); ?></span>
						<strong><?php echo esc_html( $hero_heading_accent ); ?></strong>
					</h1>

					<div class="hero__arabic-row">
						<?php qrichlaty_title_ornament( $hero_title_ornament_id, 'hero__mini-graphic' ); ?>
						<p class="q-arabic hero__arabic" lang="ar" dir="rtl"><?php echo esc_html( $hero_arabic ); ?></p>
						<?php qrichlaty_title_ornament( $hero_title_ornament_id, 'hero__mini-graphic' ); ?>
					</div>

					<div class="hero__separator" aria-hidden="true">
						<span></span><i></i><span></span>
					</div>

					<p class="hero__description"><?php echo esc_html( $hero_description ); ?></p>

					<div class="hero__actions">
						<a class="q-button hero__primary" href="<?php echo esc_url( qrichlaty_get_whatsapp_url() ); ?>" aria-label="<?php echo esc_attr( $hero_primary_label ); ?>" <?php echo $whatsapp_number ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed safe attributes. ?>>
							<?php qrichlaty_whatsapp_icon( 'q-button__icon' ); ?>
							<span><?php echo esc_html( $hero_primary_label ); ?></span>
						</a>
						<a class="q-button q-button--outline" href="#packs"><?php echo esc_html( $hero_secondary ); ?></a>
					</div>

					<p class="hero__note">
						<?php if ( $hero_note_icon_id ) : ?>
							<?php echo wp_get_attachment_image( $hero_note_icon_id, 'thumbnail', false, array( 'class' => 'hero__note-icon', 'alt' => '', 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<span class="q-graphic-placeholder hero__note-icon" aria-hidden="true">IC</span>
						<?php endif; ?>
						<?php echo esc_html( $hero_note ); ?>
					</p>
				</div>

				<div class="hero__visual">
					<span class="hero__gold-curve" aria-hidden="true"></span>
					<div class="hero__image-frame">
						<?php if ( $hero_image_id ) : ?>
							<?php
							echo wp_get_attachment_image(
								$hero_image_id,
								'full',
								false,
								array(
									'alt'           => $hero_image_alt,
									'class'         => 'hero__image',
									'fetchpriority' => 'high',
									'decoding'      => 'async',
								)
							);
							?>
						<?php else : ?>
							<span class="q-graphic-placeholder hero__image-placeholder" aria-hidden="true">
								<strong><?php esc_html_e( 'IMAGE HERO', 'qrichlaty' ); ?></strong>
								<small><?php esc_html_e( '1600 × 1200 px · ratio 4:3', 'qrichlaty' ); ?></small>
							</span>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<?php
		$benefits = array();
		$benefit_defaults = array(
			array( 'Fait avec amour', 'Préparé avec soin' ),
			array( 'Paiement à la livraison', 'Payez à réception' ),
			array( 'Livraison au Maroc', 'Commande confirmée via WhatsApp' ),
			array( 'Fraîcheur garantie', 'Emballage soigné' ),
		);

		foreach ( $benefit_defaults as $index => $defaults ) {
			$number     = $index + 1;
			$benefits[] = array(
				'title'   => qrichlaty_get_setting( 'benefit_' . $number . '_title', $defaults[0] ),
				'text'    => qrichlaty_get_setting( 'benefit_' . $number . '_text', $defaults[1] ),
				'icon_id' => absint( qrichlaty_get_setting( 'benefit_' . $number . '_icon_id' ) ),
			);
		}
		?>
		<section class="benefits" aria-label="<?php esc_attr_e( 'Nos engagements', 'qrichlaty' ); ?>">
			<div class="q-container benefits__bar">
				<?php foreach ( $benefits as $benefit ) : ?>
					<article class="benefits__item">
						<div class="benefits__icon" aria-hidden="true">
							<?php if ( $benefit['icon_id'] ) : ?>
								<?php echo wp_get_attachment_image( $benefit['icon_id'], 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<span class="q-graphic-placeholder benefits__icon-placeholder">IC</span>
							<?php endif; ?>
						</div>
						<div class="benefits__copy">
							<h2><?php echo esc_html( $benefit['title'] ); ?></h2>
							<p><?php echo esc_html( $benefit['text'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<?php
		$packs_title  = qrichlaty_get_setting( 'packs_title', 'Nos Packs' );
		$packs_arabic = qrichlaty_get_setting( 'packs_arabic', 'اختار الباك ديالك' );
		$pack_cards   = array();
		foreach ( qrichlaty_pack_slots() as $slot => $fallback ) {
			$pack         = qrichlaty_pack_card_data( $slot, $fallback );
			$pack['slot'] = $slot;
			$pack_cards[] = $pack;
		}
		$default_pack_index = count( $pack_cards ) > 1 ? 1 : 0;
		$default_pack       = $pack_cards[ $default_pack_index ];
		$default_weight     = qrichlaty_preferred_weight_choice( $default_pack['weights'] );
		$delivery_zones     = qrichlaty_delivery_zones();
		?>
		<section class="packs" id="packs" aria-labelledby="packs-title">
			<?php if ( $page_ornament_id ) : ?>
				<div class="section-ornaments section-ornaments--packs" aria-hidden="true">
					<?php foreach ( array( 'left', 'right' ) as $side ) : ?>
						<span class="section-ornament section-ornament--<?php echo esc_attr( $side ); ?>">
							<?php qrichlaty_ornament_image( $page_ornament_id, '', 'side' ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="q-container">
				<header class="section-heading packs__heading">
					<div class="section-heading__title-row">
						<?php qrichlaty_title_ornament( $packs_title_ornament_id, 'section-heading__graphic' ); ?>
						<h2 id="packs-title"><?php echo esc_html( $packs_title ); ?></h2>
						<?php qrichlaty_title_ornament( $packs_title_ornament_id, 'section-heading__graphic' ); ?>
					</div>
					<p class="q-arabic" lang="ar" dir="rtl"><?php echo esc_html( $packs_arabic ); ?></p>
				</header>

				<div class="packs__grid">
					<?php foreach ( $pack_cards as $pack_index => $pack ) : ?>
						<article class="pack-card<?php echo $pack_index === $default_pack_index ? ' is-selected' : ''; ?>" data-pack-card data-pack-index="<?php echo esc_attr( $pack_index ); ?>" data-product-id="<?php echo esc_attr( $pack['product_id'] ); ?>" data-product-name="<?php echo esc_attr( $pack['title'] ); ?>" data-product-arabic="<?php echo esc_attr( $pack['arabic'] ); ?>" data-pack-options="<?php echo esc_attr( wp_json_encode( $pack['weights'] ) ); ?>">
							<div class="pack-card__media">
								<div class="pack-card__carousel" data-pack-carousel>
									<div class="pack-card__carousel-track">
										<?php if ( $pack['gallery_ids'] ) : ?>
											<?php foreach ( $pack['gallery_ids'] as $image_index => $image_id ) : ?>
												<figure class="pack-card__slide<?php echo 0 === $image_index ? ' is-active' : ''; ?>" data-carousel-slide aria-hidden="<?php echo 0 === $image_index ? 'false' : 'true'; ?>">
													<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'pack-card__image', 'alt' => sprintf( '%s — %d', $pack['title'], $image_index + 1 ), 'loading' => 'lazy' ) ); ?>
												</figure>
											<?php endforeach; ?>
										<?php else : ?>
											<figure class="pack-card__slide is-active" data-carousel-slide aria-hidden="false">
												<span class="pack-card__image-placeholder" aria-hidden="true"></span>
											</figure>
										<?php endif; ?>
									</div>

									<?php if ( count( $pack['gallery_ids'] ) > 1 ) : ?>
										<button class="pack-card__carousel-button pack-card__carousel-button--previous" type="button" data-carousel-previous aria-label="<?php esc_attr_e( 'Image précédente', 'qrichlaty' ); ?>">‹</button>
										<button class="pack-card__carousel-button pack-card__carousel-button--next" type="button" data-carousel-next aria-label="<?php esc_attr_e( 'Image suivante', 'qrichlaty' ); ?>">›</button>
										<div class="pack-card__carousel-dots" aria-label="<?php esc_attr_e( 'Choisir une image', 'qrichlaty' ); ?>">
											<?php foreach ( $pack['gallery_ids'] as $image_index => $image_id ) : ?>
												<button type="button" data-carousel-dot="<?php echo esc_attr( $image_index ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Voir l’image %d', 'qrichlaty' ), $image_index + 1 ) ); ?>" aria-pressed="<?php echo 0 === $image_index ? 'true' : 'false'; ?>"></button>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</div>
								<?php if ( $pack['badge_id'] ) : ?>
									<span class="pack-card__badge" aria-hidden="true">
										<?php echo wp_get_attachment_image( $pack['badge_id'], 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
									</span>
								<?php endif; ?>
								<span class="pack-card__selected-mark" aria-hidden="true"></span>
							</div>

							<div class="pack-card__body">
								<h3><?php echo esc_html( $pack['title'] ); ?> <span aria-hidden="true">/</span> <span class="q-arabic" lang="ar" dir="rtl"><?php echo esc_html( $pack['arabic'] ); ?></span></h3>
								<p class="pack-card__description"><?php echo esc_html( $pack['description'] ); ?></p>
								<p class="pack-card__price"><?php echo esc_html( $pack['price'] ); ?></p>

								<?php if ( $pack['details_html'] ) : ?>
									<details class="pack-card__details">
										<summary><?php esc_html_e( 'Détails du pack', 'qrichlaty' ); ?> <span class="q-arabic" lang="ar" dir="rtl">تفاصيل الباك</span></summary>
										<div class="pack-card__details-content"><?php echo wp_kses_post( $pack['details_html'] ); ?></div>
									</details>
								<?php endif; ?>

								<button class="q-button pack-card__choose" type="button" data-choose-pack>
									<span><?php esc_html_e( 'Choisir ce pack', 'qrichlaty' ); ?></span>
								</button>

								<a class="q-button q-button--outline pack-card__order" href="<?php echo esc_url( qrichlaty_get_whatsapp_url() ); ?>" data-pack-order <?php echo $whatsapp_number ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed safe attributes. ?>>
									<?php qrichlaty_whatsapp_icon( 'q-button__icon' ); ?>
									<span><?php esc_html_e( 'Commander par WhatsApp', 'qrichlaty' ); ?></span>
								</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<div class="quick-order" id="commande-rapide" data-quick-order>
					<form class="quick-order__form" id="qrichlaty-quick-order" data-quick-order-form novalidate>
						<header class="quick-order__heading">
							<p class="quick-order__progress" data-order-progress><?php esc_html_e( 'Étape 1 sur 2', 'qrichlaty' ); ?></p>
							<h3><?php esc_html_e( 'Commande rapide', 'qrichlaty' ); ?></h3>
							<p class="q-arabic" lang="ar" dir="rtl">أكد طلبك بسهولة</p>
							<span><?php esc_html_e( 'Paiement à la livraison • Sans création de compte', 'qrichlaty' ); ?></span>
						</header>

						<div class="quick-order__step is-active" data-order-step="1">
						<div class="quick-order__fields">
							<label class="quick-order__field">
								<span><span><?php esc_html_e( 'Pack sélectionné', 'qrichlaty' ); ?></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">الباك المختار</span></span>
								<select name="pack" data-order-pack>
									<?php foreach ( $pack_cards as $pack_index => $pack ) : ?>
										<option value="<?php echo esc_attr( $pack_index ); ?>" <?php selected( $pack_index, $default_pack_index ); ?>><?php echo esc_html( $pack['title'] . ' / ' . $pack['arabic'] ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>

							<div class="quick-order__field">
								<span id="quick-order-weight-label"><span><?php esc_html_e( 'Poids', 'qrichlaty' ); ?></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">الوزن</span></span>
								<div class="quick-order__weights" role="group" aria-labelledby="quick-order-weight-label" data-order-weights>
									<?php foreach ( $default_pack['weights'] as $weight ) : ?>
										<button type="button" data-order-weight data-variation-id="<?php echo esc_attr( $weight['id'] ); ?>" data-weight="<?php echo esc_attr( $weight['label'] ); ?>" data-price="<?php echo esc_attr( $weight['price'] ); ?>" data-price-value="<?php echo esc_attr( $weight['price_value'] ); ?>" aria-pressed="<?php echo $default_weight && $default_weight['label'] === $weight['label'] ? 'true' : 'false'; ?>" <?php disabled( ! $weight['available'] ); ?>><?php echo esc_html( $weight['label'] ); ?></button>
									<?php endforeach; ?>
								</div>
							</div>

							<div class="quick-order__field quick-order__field--quantity">
								<span id="quick-order-quantity-label"><span><?php esc_html_e( 'Quantité', 'qrichlaty' ); ?></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">الكمية</span></span>
								<div class="quick-order__quantity" role="group" aria-labelledby="quick-order-quantity-label">
									<button type="button" aria-label="<?php esc_attr_e( 'Diminuer la quantité', 'qrichlaty' ); ?>" data-quantity-minus>−</button>
									<output data-order-quantity>1</output>
									<button type="button" aria-label="<?php esc_attr_e( 'Augmenter la quantité', 'qrichlaty' ); ?>" data-quantity-plus>+</button>
								</div>
							</div>

							<label class="quick-order__field quick-order__field--wide">
								<span><span><?php esc_html_e( 'Zone de livraison', 'qrichlaty' ); ?> <b aria-hidden="true">*</b></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">منطقة التوصيل</span></span>
								<select name="delivery_zone" data-delivery-zone required aria-describedby="quick-order-error-delivery-zone">
									<option value=""><?php esc_html_e( 'Choisissez votre zone', 'qrichlaty' ); ?></option>
									<?php foreach ( $delivery_zones as $zone_key => $zone ) : ?>
										<option value="<?php echo esc_attr( $zone_key ); ?>"><?php echo esc_html( sprintf( '%1$s — %2$s DH — %3$s', $zone['label'], number_format_i18n( (float) $zone['fee'], 0 ), $zone['eta'] ) ); ?></option>
									<?php endforeach; ?>
								</select>
								<small class="quick-order__error" id="quick-order-error-delivery-zone" data-error-for="delivery_zone"></small>
							</label>

							<label class="quick-order__field quick-order__field--wide quick-order__city" data-other-city hidden>
								<span><span><?php esc_html_e( 'Votre ville', 'qrichlaty' ); ?> <b aria-hidden="true">*</b></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">مدينتك</span></span>
								<input type="text" name="city" autocomplete="address-level2" placeholder="Ex: Tanger" aria-describedby="quick-order-error-city">
								<small class="quick-order__error" id="quick-order-error-city" data-error-for="city"></small>
							</label>
						</div>

						<button class="q-button quick-order__add" type="button" data-add-order-line>
							<span><?php esc_html_e( 'Ajouter ce pack', 'qrichlaty' ); ?></span>
							<span class="q-arabic" lang="ar" dir="rtl">أضف هذا الباك</span>
						</button>
						<button class="q-button q-button--outline quick-order__next" type="button" data-order-next><?php esc_html_e( 'Continuer avec mes informations', 'qrichlaty' ); ?></button>
						</div>

						<div class="quick-order__step" data-order-step="2" hidden>
						<div class="quick-order__fields">

							<label class="quick-order__field">
								<span><span><?php esc_html_e( 'Nom complet', 'qrichlaty' ); ?> <b aria-hidden="true">*</b></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">الاسم الكامل</span></span>
								<input type="text" name="name" autocomplete="name" required aria-describedby="quick-order-error-name">
								<small class="quick-order__error" id="quick-order-error-name" data-error-for="name"></small>
							</label>

							<label class="quick-order__field">
								<span><span><?php esc_html_e( 'Téléphone', 'qrichlaty' ); ?> <b aria-hidden="true">*</b></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">رقم الهاتف</span></span>
								<input type="tel" name="phone" inputmode="tel" autocomplete="tel" placeholder="06 12 34 56 78" required aria-describedby="quick-order-error-phone">
								<small class="quick-order__error" id="quick-order-error-phone" data-error-for="phone"></small>
							</label>

							<label class="quick-order__field quick-order__field--wide">
								<span><span><?php esc_html_e( 'Adresse complète', 'qrichlaty' ); ?> <b aria-hidden="true">*</b></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">العنوان الكامل</span></span>
								<input type="text" name="address" autocomplete="street-address" placeholder="Quartier, rue, numéro…" required aria-describedby="quick-order-error-address">
								<small class="quick-order__error" id="quick-order-error-address" data-error-for="address"></small>
							</label>

							<details class="quick-order__optional quick-order__field--wide">
								<summary><?php esc_html_e( '+ Ajouter un email ou une instruction de livraison', 'qrichlaty' ); ?></summary>
								<div class="quick-order__optional-fields">
							<label class="quick-order__field">
								<span><span><?php esc_html_e( 'Email', 'qrichlaty' ); ?> <em><?php esc_html_e( '(optionnel)', 'qrichlaty' ); ?></em></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">البريد الإلكتروني</span></span>
								<input type="email" name="email" autocomplete="email" placeholder="Email optionnel" aria-describedby="quick-order-error-email">
								<small class="quick-order__error" id="quick-order-error-email" data-error-for="email"></small>
							</label>

							<label class="quick-order__field">
								<span><span><?php esc_html_e( 'Notes', 'qrichlaty' ); ?> <em><?php esc_html_e( '(optionnel)', 'qrichlaty' ); ?></em></span><span class="q-arabic quick-order__label-ar" lang="ar" dir="rtl">ملاحظات</span></span>
								<textarea name="notes" rows="2" placeholder="Ex: livraison après 18h"></textarea>
							</label>
								</div>
							</details>
						</div>
						<button class="quick-order__back" type="button" data-order-back>← <?php esc_html_e( 'Modifier ma commande', 'qrichlaty' ); ?></button>
						</div>
						<p class="quick-order__form-error" data-order-form-error role="status" aria-live="polite"></p>
					</form>

					<aside class="order-summary" aria-labelledby="order-summary-title" aria-live="polite">
						<h3 id="order-summary-title"><?php esc_html_e( 'Récapitulatif de commande', 'qrichlaty' ); ?></h3>
						<div class="order-summary__lines" data-order-lines>
							<p class="order-summary__empty" data-order-empty><?php esc_html_e( 'Ajoutez un ou plusieurs packs à votre commande.', 'qrichlaty' ); ?></p>
						</div>
						<p class="order-summary__delivery"><span><?php esc_html_e( 'Livraison', 'qrichlaty' ); ?></span><strong data-summary-delivery><?php esc_html_e( 'Choisissez votre zone', 'qrichlaty' ); ?></strong></p>
						<p class="order-summary__eta" data-summary-eta hidden></p>
						<div class="order-summary__total"><span><?php esc_html_e( 'Total', 'qrichlaty' ); ?></span><strong data-summary-total>0 DH</strong></div>
						<p class="order-summary__payment"><span><?php esc_html_e( 'Mode de paiement', 'qrichlaty' ); ?></span><strong><?php esc_html_e( 'Paiement à la livraison', 'qrichlaty' ); ?></strong></p>
						<button class="q-button order-summary__confirm" type="submit" form="qrichlaty-quick-order" data-order-confirm data-next-label="<?php esc_attr_e( 'Continuer', 'qrichlaty' ); ?>" data-confirm-label="<?php esc_attr_e( 'Confirmer ma commande', 'qrichlaty' ); ?>"><?php esc_html_e( 'Continuer', 'qrichlaty' ); ?></button>
						<p class="order-summary__privacy"><?php esc_html_e( 'Vos informations servent uniquement à confirmer votre commande.', 'qrichlaty' ); ?></p>
						<a class="q-button q-button--outline order-summary__whatsapp" href="<?php echo esc_url( qrichlaty_get_whatsapp_url() ); ?>" data-order-whatsapp <?php echo $whatsapp_number ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed safe attributes. ?>>
							<?php qrichlaty_whatsapp_icon( 'q-button__icon' ); ?>
							<span><?php esc_html_e( 'Commander par WhatsApp', 'qrichlaty' ); ?></span>
						</a>
						<p class="order-summary__reassurance">
							<span><?php esc_html_e( 'Nous vous contactons sur WhatsApp pour confirmer avant l’envoi.', 'qrichlaty' ); ?></span>
							<span class="q-arabic" lang="ar" dir="rtl">نتواصل معك عبر واتساب لتأكيد الطلب قبل الإرسال.</span>
						</p>
					</aside>
				</div>

				<div class="packs-proof" aria-label="<?php esc_attr_e( 'Pourquoi choisir Qrichlaty', 'qrichlaty' ); ?>">
					<strong><?php esc_html_e( 'Pourquoi choisir Qrichlaty', 'qrichlaty' ); ?></strong>
					<span><?php esc_html_e( 'Commande enregistrée dans WooCommerce', 'qrichlaty' ); ?></span>
					<span><?php esc_html_e( 'Paiement seulement à la réception', 'qrichlaty' ); ?></span>
					<span><?php esc_html_e( 'Confirmation avant chaque envoi', 'qrichlaty' ); ?></span>
				</div>
			</div>
		</section>

		<?php
		$video_showcase_title       = qrichlaty_get_setting( 'video_showcase_title', 'Qrichlaty en images' );
		$video_showcase_arabic      = qrichlaty_get_setting( 'video_showcase_arabic', 'شوف الجودة عن قرب' );
		$video_showcase_description = qrichlaty_get_setting( 'video_showcase_description', 'Découvrez de près le produit, sa texture et le soin apporté à chaque pack.' );
		$video_caption_defaults     = array(
			'Préparé avec soin',
			'Découvrez l’intérieur du pack',
			'Emballé pour vos moments de partage',
		);
		$video_showcase_items = array();
		for ( $number = 1; $number <= 3; $number++ ) {
			$video_id = absint( qrichlaty_get_setting( 'video_showcase_' . $number . '_video_id' ) );
			$video_url = $video_id ? wp_get_attachment_url( $video_id ) : '';
			$mime_type = $video_id ? get_post_mime_type( $video_id ) : '';
			if ( ! $video_url || 0 !== strpos( (string) $mime_type, 'video/' ) ) {
				continue;
			}
			$poster_id = absint( qrichlaty_get_setting( 'video_showcase_' . $number . '_poster_id' ) );
			$video_showcase_items[] = array(
				'url'     => $video_url,
				'mime'    => $mime_type,
				'poster'  => $poster_id ? wp_get_attachment_image_url( $poster_id, 'large' ) : '',
				'caption' => qrichlaty_get_setting( 'video_showcase_' . $number . '_caption', $video_caption_defaults[ $number - 1 ] ),
			);
		}
		if ( ! $video_showcase_items ) {
			foreach ( $video_caption_defaults as $placeholder_caption ) {
				$video_showcase_items[] = array(
					'placeholder' => true,
					'caption'     => $placeholder_caption,
				);
			}
		}
		?>
		<section class="video-showcase" id="videos" aria-labelledby="video-showcase-title">
			<div class="q-container video-showcase__inner">
				<header class="video-showcase__heading">
					<p class="video-showcase__eyebrow"><?php esc_html_e( 'Le produit, sans filtre', 'qrichlaty' ); ?></p>
					<h2 id="video-showcase-title"><?php echo esc_html( $video_showcase_title ); ?></h2>
					<p class="q-arabic video-showcase__arabic" lang="ar" dir="rtl"><?php echo esc_html( $video_showcase_arabic ); ?></p>
					<p class="video-showcase__description"><?php echo esc_html( $video_showcase_description ); ?></p>
				</header>

				<div class="video-showcase__grid" aria-label="<?php esc_attr_e( 'Vidéos des produits Qrichlaty', 'qrichlaty' ); ?>">
					<?php foreach ( $video_showcase_items as $index => $video_item ) : ?>
						<?php $is_video_placeholder = ! empty( $video_item['placeholder'] ); ?>
						<figure class="video-card<?php echo $is_video_placeholder ? ' video-card--placeholder' : ''; ?>"<?php echo $is_video_placeholder ? '' : ' data-video-card data-video-caption="' . esc_attr( $video_item['caption'] ) . '"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic attributes are escaped. ?>>
							<div class="video-card__frame">
								<?php if ( $is_video_placeholder ) : ?>
									<div class="video-card__placeholder" aria-hidden="true">
										<span><?php esc_html_e( 'VIDEO PRODUIT', 'qrichlaty' ); ?></span>
										<small><?php esc_html_e( '1080 x 1920 px MP4', 'qrichlaty' ); ?></small>
									</div>
								<?php else : ?>
									<video controls playsinline preload="none"<?php echo $video_item['poster'] ? ' poster="' . esc_url( $video_item['poster'] ) . '"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped poster URL. ?> disablepictureinpicture controlslist="nodownload noremoteplayback" aria-label="<?php echo esc_attr( $video_item['caption'] ); ?>">
										<source src="<?php echo esc_url( $video_item['url'] ); ?>" type="<?php echo esc_attr( $video_item['mime'] ); ?>">
										<?php esc_html_e( 'Votre navigateur ne peut pas lire cette vidéo.', 'qrichlaty' ); ?>
									</video>
									<button class="video-card__play" type="button" data-video-play data-label-play="<?php esc_attr_e( 'Lire la vidéo', 'qrichlaty' ); ?>" data-label-pause="<?php esc_attr_e( 'Mettre la vidéo en pause', 'qrichlaty' ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video caption. */ __( 'Lire la vidéo : %s', 'qrichlaty' ), $video_item['caption'] ) ); ?>">
										<span aria-hidden="true"></span>
									</button>
								<?php endif; ?>
							</div>
							<?php if ( $video_item['caption'] ) : ?>
								<figcaption><span><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><?php echo esc_html( $video_item['caption'] ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php
		$story_title_main   = qrichlaty_get_setting( 'story_title_main', 'Une tradition marocaine' );
		$story_title_accent = qrichlaty_get_setting( 'story_title_accent', 'revisitée' );
		$story_description  = qrichlaty_get_setting( 'story_description', 'Qrichlaty célèbre le goût des chhiwat marocaines avec une présentation moderne, élégante et adaptée aux cadeaux, aux familles et aux moments de partage.' );
		$story_image_id     = absint( qrichlaty_get_setting( 'story_image_id' ) );
		$story_image_alt    = qrichlaty_get_setting( 'story_image_alt', 'Qrichlat marocains servis avec du thé traditionnel' );
		$story_top_icon_id  = absint( qrichlaty_get_setting( 'story_top_icon_id' ) );
		$story_separator_id = absint( qrichlaty_get_setting( 'story_separator_id' ) );
		$story_features     = array();
		$story_feature_defaults = array(
			'Recettes inspirées du patrimoine marocain',
			'Packs sucrés, salés et mixtes',
			'Emballage élégant',
			'Commande simple via WhatsApp',
		);
		foreach ( $story_feature_defaults as $index => $default ) {
			$number           = $index + 1;
			$story_features[] = array(
				'text'    => qrichlaty_get_setting( 'story_feature_' . $number . '_text', $default ),
				'icon_id' => absint( qrichlaty_get_setting( 'story_feature_' . $number . '_icon_id' ) ),
			);
		}
		?>
		<section class="story" id="histoire" aria-labelledby="story-title">
			<div class="q-container story__inner">
				<div class="story__visual">
					<?php if ( $story_image_id ) : ?>
						<?php echo wp_get_attachment_image( $story_image_id, 'large', false, array( 'class' => 'story__image', 'alt' => $story_image_alt, 'loading' => 'lazy' ) ); ?>
					<?php else : ?>
						<span class="q-graphic-placeholder story__image-placeholder" aria-hidden="true">
							<strong><?php esc_html_e( 'IMAGE HISTOIRE', 'qrichlaty' ); ?></strong>
							<small><?php esc_html_e( '1400 × 1000 px · ratio 7:5', 'qrichlaty' ); ?></small>
						</span>
					<?php endif; ?>
				</div>

				<div class="story__content">
					<div class="story__top-graphic" aria-hidden="true">
						<?php if ( $story_top_icon_id ) : ?>
							<?php echo wp_get_attachment_image( $story_top_icon_id, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<span class="q-graphic-placeholder">SVG</span>
						<?php endif; ?>
					</div>

					<h2 id="story-title"><span><?php echo esc_html( $story_title_main ); ?></span><strong><?php echo esc_html( $story_title_accent ); ?></strong></h2>

					<div class="story__separator" aria-hidden="true">
						<?php if ( $story_separator_id ) : ?>
							<?php echo wp_get_attachment_image( $story_separator_id, 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<span></span><i></i><span></span>
						<?php endif; ?>
					</div>

					<p class="story__description"><?php echo esc_html( $story_description ); ?></p>

					<div class="story__features">
						<?php foreach ( $story_features as $feature ) : ?>
							<div class="story__feature">
								<div class="story__feature-icon" aria-hidden="true">
									<?php if ( $feature['icon_id'] ) : ?>
										<?php echo wp_get_attachment_image( $feature['icon_id'], 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
									<?php else : ?>
										<span class="q-graphic-placeholder">IC</span>
									<?php endif; ?>
								</div>
								<p><?php echo esc_html( $feature['text'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

		<?php
		$order_title = qrichlaty_get_setting( 'order_title', 'Comment commander ?' );
		$order_steps = array();
		$order_step_defaults = array(
			'Choisissez votre pack',
			'Envoyez votre commande sur WhatsApp',
			'Confirmez l’adresse et la livraison',
			'Payez à la livraison',
		);
		foreach ( $order_step_defaults as $index => $default ) {
			$number        = $index + 1;
			$order_steps[] = array(
				'number'  => $number,
				'text'    => qrichlaty_get_setting( 'order_step_' . $number . '_text', $default ),
				'icon_id' => absint( qrichlaty_get_setting( 'order_step_' . $number . '_icon_id' ) ),
			);
		}
		?>
		<section class="ordering" id="commander" aria-labelledby="ordering-title">
			<?php if ( $page_ornament_id ) : ?>
				<div class="section-ornaments section-ornaments--story-gap" aria-hidden="true">
					<?php foreach ( array( 'left', 'right' ) as $side ) : ?>
						<span class="section-ornament section-ornament--<?php echo esc_attr( $side ); ?>">
							<?php qrichlaty_ornament_image( $page_ornament_id, '', 'side' ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="q-container ordering__inner">
				<div class="ordering__heading">
					<span aria-hidden="true"></span>
					<i aria-hidden="true"></i>
					<h2 id="ordering-title"><?php echo esc_html( $order_title ); ?></h2>
					<i aria-hidden="true"></i>
					<span aria-hidden="true"></span>
				</div>

				<ol class="ordering__steps">
					<?php foreach ( $order_steps as $index => $step ) : ?>
						<li class="ordering__step">
							<span class="ordering__number" aria-hidden="true"><?php echo esc_html( $step['number'] ); ?></span>
							<div class="ordering__icon" aria-hidden="true">
								<?php if ( $step['icon_id'] ) : ?>
									<?php echo wp_get_attachment_image( $step['icon_id'], 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="q-graphic-placeholder">IC</span>
								<?php endif; ?>
							</div>
							<p><?php echo esc_html( $step['text'] ); ?></p>
							<?php if ( $index < count( $order_steps ) - 1 ) : ?>
								<span class="ordering__arrow" aria-hidden="true"></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<?php
		$delivery_title = qrichlaty_get_setting( 'delivery_title', 'Livraison & fraîcheur' );
		$delivery_items = array();
		$delivery_defaults = array(
			'Livraison au Maroc',
			'Paiement à la livraison',
			'Emballage soigné',
			'Confirmation par WhatsApp',
		);
		foreach ( $delivery_defaults as $index => $default ) {
			$number           = $index + 1;
			$delivery_items[] = array(
				'text'    => qrichlaty_get_setting( 'delivery_item_' . $number . '_text', $default ),
				'icon_id' => absint( qrichlaty_get_setting( 'delivery_item_' . $number . '_icon_id' ) ),
			);
		}
		?>
		<section class="delivery" id="livraison" aria-labelledby="delivery-title">
			<div class="q-container delivery__inner">
				<div class="delivery__heading">
					<span aria-hidden="true"></span>
					<i aria-hidden="true"></i>
					<h2 id="delivery-title"><?php echo esc_html( $delivery_title ); ?></h2>
					<i aria-hidden="true"></i>
					<span aria-hidden="true"></span>
				</div>

				<div class="delivery__items">
					<?php foreach ( $delivery_items as $item ) : ?>
						<div class="delivery__item">
							<div class="delivery__icon" aria-hidden="true">
								<?php if ( $item['icon_id'] ) : ?>
									<?php echo wp_get_attachment_image( $item['icon_id'], 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="q-graphic-placeholder">IC</span>
								<?php endif; ?>
							</div>
							<p><?php echo esc_html( $item['text'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php
		$testimonials_title = qrichlaty_get_setting( 'testimonials_title', 'Ce que nos clients disent' );
		$testimonials       = array();
		$testimonial_defaults = array(
			array( '', '' ),
			array( '', '' ),
			array( '', '' ),
		);
		foreach ( $testimonial_defaults as $index => $default ) {
			$number         = $index + 1;
			$testimonial = array(
				'quote'  => qrichlaty_get_setting( 'testimonial_' . $number . '_quote', $default[0] ),
				'author' => qrichlaty_get_setting( 'testimonial_' . $number . '_author', $default[1] ),
			);
			if ( $testimonial['quote'] && $testimonial['author'] ) {
				$testimonials[] = $testimonial;
			}
		}
		?>
		<?php if ( $testimonials && qrichlaty_get_setting( 'testimonials_enabled', 0 ) ) : ?>
		<section class="testimonials" aria-labelledby="testimonials-title">
			<?php if ( $page_ornament_id ) : ?>
				<div class="section-ornaments section-ornaments--testimonials" aria-hidden="true">
					<?php foreach ( array( 'left', 'right' ) as $side ) : ?>
						<span class="section-ornament section-ornament--<?php echo esc_attr( $side ); ?>">
							<?php qrichlaty_ornament_image( $page_ornament_id, '', 'side' ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="q-container testimonials__inner">
				<div class="testimonials__heading">
					<span aria-hidden="true"></span>
					<i aria-hidden="true"></i>
					<h2 id="testimonials-title"><?php echo esc_html( $testimonials_title ); ?></h2>
					<i aria-hidden="true"></i>
					<span aria-hidden="true"></span>
				</div>

				<div class="testimonials__grid">
					<?php foreach ( $testimonials as $testimonial ) : ?>
						<figure class="testimonial-card">
							<div class="testimonial-card__stars" aria-label="<?php esc_attr_e( '5 étoiles sur 5', 'qrichlaty' ); ?>">
								<span aria-hidden="true">★★★★★</span>
							</div>
							<blockquote><?php echo esc_html( $testimonial['quote'] ); ?></blockquote>
							<figcaption>— <?php echo esc_html( $testimonial['author'] ); ?></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<?php
		$faq_defaults = array(
			array( 'Dans quelles villes livrez-vous ?', 'Nous livrons partout au Maroc. Choisissez votre zone dans le formulaire pour voir le tarif et le délai estimé.' ),
			array( 'Comment fonctionne le paiement à la livraison ?', 'Vous réglez votre commande à la réception. Nous vous contactons avant l’envoi pour confirmer les détails.' ),
			array( 'Quand vais-je recevoir ma commande ?', 'Le délai estimé apparaît dans le récapitulatif dès que vous choisissez votre zone de livraison.' ),
			array( 'Quels allergènes sont présents ?', 'Consultez les détails de chaque pack. Pour une allergie particulière, contactez-nous avant de commander.' ),
			array( 'Comment conserver les qrichlat ?', 'Les instructions exactes sont indiquées dans les détails du produit et sur son emballage.' ),
			array( 'Que faire si le colis arrive endommagé ?', 'Contactez-nous rapidement sur WhatsApp avec votre référence de commande et une photo du colis.' ),
		);
		$faqs = array();
		foreach ( $faq_defaults as $index => $default ) {
			$number = $index + 1;
			$question = qrichlaty_get_setting( 'faq_' . $number . '_question', $default[0] );
			$answer   = qrichlaty_get_setting( 'faq_' . $number . '_answer', $default[1] );
			if ( $question && $answer ) {
				$faqs[] = array( 'question' => $question, 'answer' => $answer );
			}
		}
		?>
		<?php if ( $faqs ) : ?>
		<section class="faq" aria-labelledby="faq-title">
			<div class="q-container faq__inner">
				<header class="faq__heading">
					<p><?php esc_html_e( 'Avant de commander', 'qrichlaty' ); ?></p>
					<h2 id="faq-title"><?php esc_html_e( 'Questions fréquentes', 'qrichlaty' ); ?></h2>
				</header>
				<div class="faq__list">
					<?php foreach ( $faqs as $faq ) : ?>
						<details class="faq__item">
							<summary><?php echo esc_html( $faq['question'] ); ?></summary>
							<p><?php echo esc_html( $faq['answer'] ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<?php
		$cta_title       = qrichlaty_get_setting( 'cta_title', 'Prêt à goûter Qrichlaty ?' );
		$cta_description = qrichlaty_get_setting( 'cta_description', 'Commandez votre pack maintenant et découvrez une touche marocaine riche avec amour.' );
		$cta_button      = qrichlaty_get_setting( 'cta_button_label', 'Commander maintenant via WhatsApp' );
		$cta_image_id    = absint( qrichlaty_get_setting( 'cta_image_id' ) );
		$cta_image_alt   = qrichlaty_get_setting( 'cta_image_alt', 'Plateau de qrichlat marocains artisanaux' );
		$whatsapp_number = qrichlaty_get_whatsapp_number();
		?>
		<section class="final-cta" aria-labelledby="final-cta-title">
			<div class="q-container final-cta__card">
				<div class="final-cta__content">
					<h2 id="final-cta-title"><?php echo esc_html( $cta_title ); ?></h2>
					<div class="final-cta__separator" aria-hidden="true"><span></span><i></i><span></span></div>
					<p><?php echo esc_html( $cta_description ); ?></p>
				</div>

				<div class="final-cta__action">
					<a class="q-button" href="<?php echo esc_url( qrichlaty_get_whatsapp_url() ); ?>" <?php echo $whatsapp_number ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed safe attributes. ?>>
						<?php qrichlaty_whatsapp_icon( 'q-button__icon' ); ?>
						<span><?php echo esc_html( $cta_button ); ?></span>
					</a>
				</div>

				<div class="final-cta__visual">
					<?php if ( $cta_image_id ) : ?>
						<?php echo wp_get_attachment_image( $cta_image_id, 'large', false, array( 'class' => 'final-cta__image', 'alt' => $cta_image_alt, 'loading' => 'lazy' ) ); ?>
					<?php else : ?>
						<span class="final-cta__image-placeholder" aria-hidden="true"></span>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<div class="mobile-order-bar" data-mobile-order-bar aria-hidden="true">
			<div class="mobile-order-bar__copy">
				<strong data-mobile-order-name><?php esc_html_e( 'Votre pack', 'qrichlaty' ); ?></strong>
				<span data-mobile-order-price>0 DH</span>
			</div>
			<button class="q-button" type="button" data-mobile-order-button><?php esc_html_e( 'Commander', 'qrichlaty' ); ?></button>
		</div>
	</div>
</main>
<?php
get_footer();
