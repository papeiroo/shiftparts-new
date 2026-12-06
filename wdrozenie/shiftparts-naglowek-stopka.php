/* ShiftParts naglowek A + stopka A (wdrozone 2026-12-06). Wylaczenie snippetu przywraca stary wyglad. */
if ( ! function_exists( 'sp_hf_css' ) && ! is_admin() ) {

	function sp_hf_css() {
		return '
.sp-trust{background:#14335c;color:#dbe6f5;font:500 13px/1.4 Montserrat,system-ui,sans-serif}
.sp-trust .sp-in{max-width:1200px;margin:0 auto;padding:9px 20px;display:flex;flex-wrap:wrap;gap:6px 26px;justify-content:space-between}
.sp-trust .sp-l,.sp-trust .sp-r{display:flex;flex-wrap:wrap;gap:6px 22px}
.sp-trust a{color:#dbe6f5}.sp-trust a:hover{color:#f58220}
.sp-hsearch{display:none}
@media(max-width:991px){.sp-trust{display:none}}
@media(min-width:992px){
.topbar{display:none!important}
#masthead .woostify-container{display:flex!important;flex-wrap:wrap;align-items:center;gap:10px 28px}
#masthead .site-branding{order:1;flex:0 0 auto}
#masthead .sp-hsearch{order:2;flex:1 1 380px;display:flex;border:2px solid #14335c;border-radius:8px;overflow:hidden;background:#fff;margin:0}
#masthead .sp-hsearch input[type=search]{flex:1;border:0;padding:13px 16px;font:500 14px Montserrat,system-ui,sans-serif;outline:0;min-width:0;box-shadow:none;border-radius:0;background:#fff}
#masthead .sp-hsearch button{border:0;background:#14335c;color:#fff;padding:0 24px;font:700 14px Montserrat,system-ui,sans-serif;cursor:pointer;border-radius:0}
#masthead .sp-hsearch button:hover{background:#f58220}
#masthead .site-tools{order:3;flex:0 0 auto}
#masthead .header-search-icon{display:none!important}
#masthead .site-navigation{order:4;flex:0 0 100%;background:#14335c;box-shadow:0 0 0 100vmax #14335c;clip-path:inset(0 -100vmax);margin:6px 0 0}
#masthead .site-navigation .primary-navigation{margin:0;display:flex;flex-wrap:wrap}
#masthead .site-navigation .primary-navigation>li>a{color:#fff!important;font-weight:600;font-size:14px;padding:15px 18px}
#masthead .site-navigation .primary-navigation>li:hover>a{background:#1c4373}
#masthead .site-navigation .sub-menu{background:#fff;box-shadow:0 8px 24px rgba(20,51,92,.18);border-radius:0 0 8px 8px}
#masthead .site-navigation .sub-menu a{color:#14213a!important}
#masthead .site-navigation .sub-menu a:hover{color:#f58220!important}
}
#colophon{display:none!important}
.sp-f{font:400 14px/1.5 Montserrat,system-ui,sans-serif;color:#c3d0e4}
.sp-f a{color:inherit}.sp-f a:hover{color:#f58220}
.sp-f .sp-tr{background:#fff;border-top:1px solid #d9dfe8;color:#14213a}
.sp-f .sp-tr .sp-in{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;padding:22px 20px}
.sp-f .sp-tr b{display:block;font-size:14px}.sp-f .sp-tr span{font-size:13px;color:#5b6a85}
.sp-f .sp-main{background:#0f2a4a}
.sp-f .sp-main .sp-in{display:grid;grid-template-columns:1.4fr 1fr 1fr 1.2fr;gap:30px;padding:42px 20px 30px}
.sp-f .sp-in{max-width:1200px;margin:0 auto}
.sp-f h4{margin:0 0 14px;color:#fff;font-size:15px;font-weight:700}
.sp-f ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:9px}
.sp-f .sp-logo{height:60px;width:auto;background:#fff;border-radius:8px;padding:4px;margin-bottom:12px;display:block}
.sp-f .sp-bot{background:#0f2a4a;border-top:1px solid #254a75;font-size:12px;color:#8fa4c4}
.sp-f .sp-bot .sp-in{display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;padding:16px 20px}
@media(max-width:860px){.sp-f .sp-tr .sp-in,.sp-f .sp-main .sp-in{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:520px){.sp-f .sp-tr .sp-in,.sp-f .sp-main .sp-in{grid-template-columns:1fr}}
';
	}

	add_action( 'wp_head', function () {
		echo '<style id="sp-hf-css">' . sp_hf_css() . '</style>' . "\n";
	}, 50 );

	add_action( 'wp_body_open', function () {
		echo '<div class="sp-trust"><div class="sp-in"><div class="sp-l"><span>Wysyłka tego samego dnia do 13:00</span><span>Gwarancja na części</span><span>Doradztwo techniczne</span></div>';
		echo '<div class="sp-r"><a href="/zwroty-i-reklamacje/">Zwroty i reklamacje</a><a href="/dostawa-i-platnosc/">Dostawa i płatność</a><a href="/kontakt/">Kontakt</a><a href="tel:+48572844966"><b>+48 572 844 966</b></a></div></div></div>';
	}, 1 );

	add_action( 'wp_footer', function () {
		$logo = '';
		$lid  = get_theme_mod( 'custom_logo' );
		if ( $lid ) {
			$logo = wp_get_attachment_image_url( $lid, 'medium' );
		}
		$g = '/product-category/grupy-produktow/';
		echo '<div class="sp-f"><div class="sp-tr"><div class="sp-in">';
		echo '<div><b>Szybka wysyłka</b><span>Zamówienia do 13:00 wysyłamy tego samego dnia roboczego</span></div>';
		echo '<div><b>Gwarancja</b><span>Części objęte gwarancją, pewne źródło</span></div>';
		echo '<div><b>Doradztwo</b><span>Dobierzemy część do Twojej skrzyni</span></div>';
		echo '<div><b>Zwroty</b><span>Procedura zwrotów i reklamacji</span></div></div></div>';
		echo '<div class="sp-main"><div class="sp-in"><div>';
		if ( $logo ) {
			echo '<img class="sp-logo" src="' . esc_url( $logo ) . '" alt="Shift Parts">';
		}
		echo '<p style="margin:0">Części do automatycznych skrzyń biegów. Mechatronika, sprzęgła, uszczelniacze, filtry i oleje ATF.</p></div>';
		echo '<div><h4>Sklep</h4><ul><li><a href="' . $g . 'sterowniki-hydrauliczne/">Sterowniki hydrauliczne</a></li><li><a href="' . $g . 'zestawy-naprawcze/">Zestawy naprawcze</a></li><li><a href="' . $g . 'konwertery-hard-parts/">Konwertery</a></li><li><a href="' . $g . 'filtry/">Filtry</a></li><li><a href="' . $g . 'oleje/">Oleje</a></li><li><a href="' . $g . '">Grupy produktów</a></li></ul></div>';
		echo '<div><h4>Informacje</h4><ul><li><a href="/dostawa-i-platnosc/">Dostawa i płatność</a></li><li><a href="/zwroty-i-reklamacje/">Zwroty i reklamacje</a></li><li><a href="/regulamin-sklepu">Regulamin sklepu</a></li><li><a href="/polityka-prywatnosci">Polityka prywatności</a></li><li><a href="/o-nas-2/">O nas</a></li><li><a href="/blog/">Blog</a></li></ul></div>';
		echo '<div><h4>Kontakt</h4><ul><li><a href="tel:+48572844966">+48 572 844 966</a></li><li><a href="tel:+48578220084">+48 578 220 084</a></li><li><a href="mailto:sklep@shiftparts.pl">sklep@shiftparts.pl</a></li><li><a href="https://www.facebook.com/shiftpartspl" rel="noopener" target="_blank">Facebook</a></li></ul></div>';
		echo '</div></div><div class="sp-bot"><div class="sp-in"><span>© ' . esc_html( gmdate( 'Y' ) ) . ' Shift Parts. Wszystkie prawa zastrzeżone.</span><span>www.shiftparts.pl</span></div></div></div>';

		echo '<script>document.addEventListener("DOMContentLoaded",function(){var c=document.querySelector("#masthead .woostify-container"),t=c&&c.querySelector(".site-tools");if(!c||!t||c.querySelector(".sp-hsearch"))return;var f=document.createElement("form");f.className="sp-hsearch";f.setAttribute("role","search");f.method="get";f.action="/";f.innerHTML="<input type=\"hidden\" name=\"post_type\" value=\"product\"><input type=\"search\" name=\"s\" placeholder=\"Wpisz nazwę części, kod skrzyni lub numer OE…\" aria-label=\"Szukaj części\"><button type=\"submit\">Szukaj</button>";c.insertBefore(f,t);});</script>' . "\n";
	}, 5 );
}
