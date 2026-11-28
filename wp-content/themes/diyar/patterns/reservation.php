<?php
/**
 * Title: Contact band with form
 * Slug: diyar/reservation
 * Categories: diyar
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"section","className":"dy-section","anchor":"contact","layout":{"type":"default"}} -->
<section class="wp-block-group dy-section" id="contact">
	<!-- wp:group {"className":"dy-wrap"} -->
	<div class="wp-block-group dy-wrap">
		<!-- wp:group {"className":"dy-contact"} -->
		<div class="wp-block-group dy-contact">

			<!-- wp:group -->
			<div class="wp-block-group">
				<!-- wp:heading -->
				<h2 class="wp-block-heading">احجز معاينة مجانية</h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>سيب بياناتك والمستشار العقاري هيكلمك في أقرب وقت. المعاينة مجانية ومن غير أي التزام، وهنجاوبك على أي سؤال عن الأسعار وأنظمة السداد.</p>
				<!-- /wp:paragraph -->
				<!-- wp:group {"className":"dy-contact__phones"} -->
				<div class="wp-block-group dy-contact__phones">
					<p><a href="tel:+201001234567">01001234567</a></p>
					<p><a href="tel:+201112345678">01112345678</a></p>
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:contact-form-7/contact-form-selector {"id":0,"title":"استفسار عن عقار","className":"dy-form"} -->
			<div class="wp-block-contact-form-7-contact-form-selector dy-form">
				<h3>بياناتك</h3>
				<div class="dy-form__row">
					<input type="text" placeholder="الاسم بالكامل" disabled/>
					<input type="tel" placeholder="رقم الموبايل" disabled/>
				</div>
				<div class="dy-form__row">
					<select disabled><option>نوع العقار المطلوب</option></select>
					<select disabled><option>الميزانية التقريبية</option></select>
				</div>
				<textarea rows="3" placeholder="عايز تعرف إيه؟ (اختياري)" disabled></textarea>
				<!-- wp:button {"className":"dy-btn dy-btn--accent"} -->
				<div class="wp-block-button dy-btn dy-btn--accent"><a class="wp-block-button__link wp-element-button">ابعت الطلب</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:contact-form-7/contact-form-selector -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
