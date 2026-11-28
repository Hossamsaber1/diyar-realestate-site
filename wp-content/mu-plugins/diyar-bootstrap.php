<?php
/**
 * Bootstrap for the Diyar demo: loads Contact Form 7 and seeds the
 * property-inquiry form on first run, so the site works right after
 * `docker compose up` with zero manual steps.
 *
 * @package Diyar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load Contact Form 7 if it is bundled with the image but not yet activated
 * (fresh container). On shared hosting the client activates it normally.
 */
add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WPCF7' ) && file_exists( WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php' ) ) {
			require_once WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php';
		}
	},
	1
);

/**
 * Seed the property-inquiry form once.
 */
add_action(
	'init',
	function () {
		if ( ! class_exists( 'WPCF7_ContactForm' ) || get_option( 'diyar_inquiry_form' ) ) {
			return;
		}

		$form_markup = implode(
			"\n",
			array(
				'<div class="dy-form">',
				'  <div class="dy-form__row">',
				'    [text* your-name placeholder "الاسم بالكامل"]',
				'    [tel* your-phone placeholder "رقم الموبايل"]',
				'  </div>',
				'  <div class="dy-form__row">',
				'    [select* property-type "شقة" "فيلا" "تاون هاوس" "بنتهاوس" "محل تجاري"]',
				'    [select* budget "حتى ٢ مليون ج.م" "٢ - ٥ مليون ج.م" "٥ - ١٠ مليون ج.م" "أكتر من ١٠ مليون ج.م"]',
				'  </div>',
				'  [textarea your-message x3 placeholder "عايز تعرف إيه؟ (اختياري)"]',
				'  [submit class:dy-btn "ابعت الطلب"]',
				'</div>',
			)
		);

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'wpcf7_contact_form',
				'post_title'   => 'استفسار عن عقار',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return;
		}

		update_post_meta( $post_id, '_form', $form_markup );
		update_post_meta(
			$post_id,
			'_mail',
			array(
				'active'    => true,
				'subject'   => 'استفسار عقاري جديد من الموقع: [your-name]',
				'sender'    => '[your-name] <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
				'recipient' => get_option( 'admin_email' ),
				'body'      => "الاسم: [your-name]\nالموبايل: [your-phone]\nنوع العقار: [property-type]\nالميزانية: [budget]\nرسالته: [your-message]",
			)
		);

		update_option( 'diyar_inquiry_form', $post_id );
	},
	20
);
