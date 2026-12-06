<?php
// ShiftParts: wyglad karty produktu wg podgladu (tylko CSS, tylko strona produktu).
// Wylaczenie snippetu w WPCode = powrot do poprzedniego wygladu.
add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	?>
<style id="sp-karta-produktu">
body.single-product h1.product_title{font-size:26px;font-weight:700;color:#14335c;line-height:1.25}
body.single-product .summary p.price,body.single-product .summary p.price .amount{font-size:30px;font-weight:800;color:#14335c}
body.single-product .summary button.single_add_to_cart_button{background:#f58220!important;border-color:#f58220!important;color:#fff!important;font-size:15px;font-weight:700;border-radius:8px;padding-left:28px;padding-right:28px}
body.single-product .summary button.single_add_to_cart_button:hover{background:#d96f12!important;border-color:#d96f12!important}
body.single-product .woocommerce-tabs{border:1px solid #dfe5ec;border-radius:12px;background:#fff;overflow:hidden;margin-top:26px}
body.single-product .woocommerce-tabs ul.tabs{background:#fafbfd;border-bottom:1px solid #dfe5ec;margin:0;padding:0 8px}
body.single-product .woocommerce-tabs ul.tabs li a{font-size:15px;font-weight:600;color:#5b6776}
body.single-product .woocommerce-tabs ul.tabs li.active a{color:#14335c}
body.single-product .woocommerce-Tabs-panel{padding:26px 28px}
body.single-product .woocommerce-Tabs-panel .sp-opis{font-size:15px;line-height:1.65;color:#1d2733}
body.single-product .woocommerce-Tabs-panel .sp-opis p{font-size:15px;line-height:1.65;color:#1d2733}
body.single-product .woocommerce-Tabs-panel .sp-opis h2{font-size:20px;font-weight:700;color:#14335c}
body.single-product .sp-opis .sp-cta h3,body.single-product .sp-opis .sp-cta p{color:#fff}
@media(max-width:760px){body.single-product .woocommerce-Tabs-panel{padding:20px 16px}}
</style>
	<?php
}, 99 );
