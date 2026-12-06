<?php
/**
 * ShiftParts: karta produktu v2, porzadek danych (snippet WPCode, PHP, "Uruchom wszedzie").
 * ZASTEPUJE snippet 31457 "szablon opisu produktu": po wlaczeniu v2 wylacz 31457.
 * Wycofanie: wylacz v2, wlacz 31457, LiteSpeed Purge All. Baza produktow nie jest zmieniana.
 *
 * Co robi:
 *  - opis wg TYPU CZESCI wyznaczanego z poczatku nazwy produktu (nie z kategorii "Zestawy naprawcze"),
 *    wiec filtr/lozysko/tuleja nie dostaja juz tekstu o zestawie naprawczym; brak reguly = brak sekcji, nigdy zly tekst
 *  - brak zdania wstepnego powtarzajacego nazwe i numer, brak naglowka "Opis Opis"
 *  - prawa kolumna: jedna linia netto+VAT, czas wysylki, nr kat (zamiast 3 linii + SKU + kategorii)
 *  - sekcja "Dostawa i zwroty" bez ceny, z linkami do stron dostawy i zwrotow
 *  - podobne produkty: ten sam model skrzyni i typ czesci
 *  - polskie napisy Wishlist / Recently Viewed
 *  - JSON-LD Product bez zmian wzgledem 31457 (opis, mpn, brand, zwroty, dostawa)
 */

// ---------- typ czesci ----------
if ( ! function_exists( 'sp2_typ_czesci' ) ) {
	function sp2_typ_czesci( $title, $cat_slugs ) {
		$h   = mb_strtolower( trim( $title ), 'UTF-8' );
		$h   = preg_replace( '/^(ulepszony|nowy|nowa|oryginalny)\s+/u', '', $h );
		$set = (bool) preg_match( '/^(zestaw|komplet)\s+/u', $h );
		$h   = preg_replace( '/^(zestaw|komplet)\s+/u', '', $h );

		$r = array(
			array( '/^naprawcz/u', 'Zestaw naprawczy', 'Zestaw naprawczy zawiera elementy potrzebne do wymiany zużytych części podczas naprawy skrzyni. Zakres zestawu zależy od modelu skrzyni.' ),
			array( '/^uszczelnie/u', 'Zestaw uszczelnień', 'Zestaw uszczelnień zawiera uszczelniacze i o-ringi potrzebne do odtworzenia szczelności układu hydraulicznego skrzyni. Wymienia się go zwykle podczas naprawy lub regeneracji skrzyni.' ),
			array( '/^(łożysk|lozysk)/u', $set ? 'Zestaw łożysk' : 'Łożyska', 'Łożyska umożliwiają obrót wałów i elementów skrzyni z małym oporem. Wymienia się je podczas naprawy skrzyni.' ),
			array( '/^(podkład|podklad)/u', $set ? 'Zestaw podkładek' : 'Podkładki', 'Podkładki oporowe ustalają luz osiowy obracających się elementów skrzyni i przenoszą obciążenia wzdłużne. Wymienia się je zwykle razem z łożyskami podczas naprawy skrzyni.' ),
			array( '/^filtr/u', 'Filtr oleju', 'Filtr zatrzymuje zanieczyszczenia (opiłki, osady) krążące w oleju skrzyni biegów. Zanieczyszczony filtr ogranicza przepływ oleju, dlatego zwykle wymienia się go przy okazji wymiany oleju lub naprawy skrzyni.' ),
			array( '/^konwerter/u', 'Konwerter', 'Konwerter momentu obrotowego przenosi napęd z silnika na skrzynię automatyczną. Konwertery i ich elementy wymienia się zwykle podczas regeneracji lub naprawy skrzyni.' ),
			array( '/^(sprężyn|sprezyn)/u', 'Sprężyna', 'Sprężyny pracują pod obciążeniem w mechanizmach skrzyni i konwertera. Zmęczone lub złamane sprężyny wymienia się podczas naprawy lub regeneracji.' ),
			array( '/^(tulej|tulejk)/u', 'Tuleja', 'Tuleje prowadzą ruchome elementy (zawory, wałki, regulatory) w korpusie skrzyni. Zużycie powoduje przecieki ciśnienia i niestabilną pracę skrzyni, dlatego wymienia się je podczas naprawy.' ),
			array( '/^(pierścień|pierścieni|pierscien)/u', $set ? 'Zestaw pierścieni' : 'Pierścienie', 'Pierścienie uszczelniające zamykają kanały olejowe i komory sprzęgieł, dzięki czemu olej utrzymuje ciśnienie. Wymienia się je zwykle podczas naprawy lub regeneracji skrzyni.' ),
			array( '/^(tarcz|okładzin|okladzin)/u', 'Element cierny', 'Elementy cierne przenoszą moment obrotowy w sprzęgłach i hamulcach skrzyni. Zużywają się z czasem, dlatego wymienia się je podczas regeneracji skrzyni.' ),
			array( '/^(przekład|przeklad)/u', 'Przekładka stalowa', 'Przekładki stalowe współpracują z elementami ciernymi w pakietach sprzęgieł skrzyni. Zwykle wymienia się je razem z elementami ciernymi podczas regeneracji.' ),
			array( '/^(tłok|tlok)/u', 'Tłok', 'Tłoki dociskają pakiety sprzęgieł pod ciśnieniem oleju. Wymienia się je, gdy są uszkodzone lub zużyte, zwykle podczas naprawy skrzyni.' ),
			array( '/^panew/u', 'Panewki', 'Panewki prowadzą obracające się elementy skrzyni, np. wały i bębny. Ich zużycie może powodować spadek ciśnienia oleju w skrzyni.' ),
			array( '/^uszczelk/u', 'Uszczelki', 'Uszczelki uszczelniają połączenia obudowy, miski olejowej i pokryw skrzyni. Wymienia się je zwykle podczas naprawy skrzyni lub wymiany filtra.' ),
			array( '/^(uszczelniacz|o-ring|oring)/u', 'Uszczelniacze', 'Uszczelniacze zapobiegają wyciekom oleju i spadkowi ciśnienia w układzie hydraulicznym skrzyni. Wymienia się je zwykle podczas naprawy lub regeneracji skrzyni.' ),
			array( '/^olej/u', 'Olej', 'Olej do skrzyni automatycznej smaruje, chłodzi i przenosi ciśnienie hydrauliczne. Wymagana specyfikacja oleju zależy od skrzyni.' ),
			array( '/^(elektrozaw|blok elektrozaw)/u', 'Elektrozawór', 'Elektrozawory sterują przepływem oleju w układzie hydraulicznym skrzyni i odpowiadają za zmianę biegów oraz ciśnienie. Uszkodzony elektrozawór objawia się zwykle szarpaniem, opóźnioną zmianą biegów lub trybem awaryjnym.' ),
			array( '/^pomp/u', 'Pompa oleju', 'Pompa oleju wytwarza ciśnienie w układzie hydraulicznym skrzyni automatycznej. Spadek ciśnienia i hałas pompy to częste powody jej wymiany podczas naprawy lub regeneracji skrzyni.' ),
			array( '/^(koło|kolo)\s+(dwumas|zamach)/u', 'Koło dwumasowe', 'Koło dwumasowe tłumi drgania przenoszone z silnika na skrzynię biegów.' ),
			array( '/^kosz/u', 'Kosz sprzęgła', 'Kosz sprzęgła utrzymuje pakiet tarcz sprzęgłowych i przenosi moment obrotowy w skrzyni. Wymienia się go, gdy jest uszkodzony lub zużyty, zwykle podczas regeneracji skrzyni.' ),
			array( '/^(automatyczna skrzynia|skrzynia automat)/u', 'Skrzynia automatyczna', 'Kompletna skrzynia biegów. Przed zakupem podaj kod skrzyni lub numer VIN, sprawdzimy zgodność z Twoim autem.' ),
			array( '/^(sterownik|mechatronik)/u', 'Sterownik', 'Sterownik hydrauliczny kieruje olej do poszczególnych sprzęgieł i zmienia biegi w skrzyni. Jego usterki objawiają się zwykle szarpaniem lub opóźnioną zmianą biegów.' ),
		);
		foreach ( $r as $row ) {
			if ( preg_match( $row[0], $h ) ) {
				return array( 'label' => $row[1], 'opis' => $row[2] );
			}
		}
		if ( false !== mb_strpos( $h, 'konwertera' ) ) {
			return array( 'label' => 'Część konwertera', 'opis' => 'Element konwertera momentu obrotowego, wymieniany podczas jego regeneracji. Dobór części zależy od modelu skrzyni.' );
		}
		// kategoria tylko gdy produkt NIE jest z grupy "zestawy-naprawcze" (ta kategoria bywa zbiorcza)
		$m = array(
			'filtry'                => array( 'Filtr oleju', $r[4][2] ),
			'oleje'                 => array( 'Olej', $r[15][2] ),
			'elementy-cierne'       => array( 'Element cierny', $r[9][2] ),
			'przekladki-stalowe'    => array( 'Przekładka stalowa', $r[10][2] ),
			'tloki'                 => array( 'Tłok', $r[11][2] ),
			'panewki'               => array( 'Panewki', $r[12][2] ),
			'lozyska'               => array( 'Łożyska', $r[2][2] ),
			'uszczelki'             => array( 'Uszczelki', $r[13][2] ),
			'uszczelniacze'         => array( 'Uszczelniacze', $r[14][2] ),
			'sterowniki-hydrauliczne' => array( 'Sterownik', $r[21][2] ),
		);
		foreach ( $cat_slugs as $s ) {
			if ( isset( $m[ $s ] ) ) {
				return array( 'label' => $m[ $s ][0], 'opis' => $m[ $s ][1] );
			}
		}
		if ( $set && in_array( 'zestawy-naprawcze', $cat_slugs, true ) ) {
			return array( 'label' => 'Zestaw naprawczy', 'opis' => $r[0][2] );
		}
		return array( 'label' => '', 'opis' => '' );
	}
}

// ---------- opis produktu ----------
if ( ! function_exists( 'sp2_opis_render' ) ) {
	function sp2_opis_render( $content ) {
		if ( ! is_singular( 'product' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		if ( false === strpos( $content, 'Oferujemy' ) || false !== strpos( $content, 'sp-opis' ) ) {
			return $content;
		}
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;
		if ( ! $product ) {
			return $content;
		}

		$text = html_entity_decode( wp_strip_all_tags( str_ireplace( array( '<br />', '<br>', '<br/>', '</p>' ), "\n", $content ) ), ENT_QUOTES, 'UTF-8' );
		$f    = array();
		foreach ( array( 'Referencja', 'Symbol', 'Numer katalogowy', 'Producent', 'Typ skrzyni', 'Numery OE' ) as $label ) {
			if ( preg_match( '/' . preg_quote( $label, '/' ) . ':\s*([^\n]+)/u', $text, $m ) ) {
				$f[ $label ] = trim( $m[1] );
			}
		}
		$nr = isset( $f['Symbol'] ) ? $f['Symbol'] : ( isset( $f['Numer katalogowy'] ) ? $f['Numer katalogowy'] : $product->get_sku() );
		if ( ! $nr && ! $f ) {
			return $content;
		}
		$typ = isset( $f['Typ skrzyni'] ) ? $f['Typ skrzyni'] : '';
		$oe  = isset( $f['Numery OE'] ) ? preg_split( '/\s+/', $f['Numery OE'] ) : array();

		$terms     = get_the_terms( $product->get_id(), 'product_cat' );
		$modele    = array();
		$cat_slugs = array();
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$p = $t->parent ? get_term( $t->parent, 'product_cat' ) : null;
				if ( ! $p || is_wp_error( $p ) ) {
					continue;
				}
				if ( 'grupy-produktow' === $p->slug ) {
					$cat_slugs[] = $t->slug;
				} elseif ( 0 === (int) $p->parent && ! in_array( $p->slug, array( 'zestawy-do-wymiany-oleju', 'skrzynie-automatyczne' ), true ) ) {
					$link = get_term_link( $t );
					if ( ! is_wp_error( $link ) ) {
						$modele[] = '<a href="' . esc_url( $link ) . '">' . esc_html( $p->name . ': ' . $t->name ) . '</a>';
					}
				}
			}
		}
		$tc = sp2_typ_czesci( get_the_title(), $cat_slugs );

		$wysylka = '';
		if ( preg_match( '/Czas wysy[łl]ki:\s*([^<|]+)/u', (string) $product->get_short_description(), $m ) ) {
			$wysylka = trim( $m[1] );
		}

		$css = '<style>.sp-opis h2{font-size:20px;color:#14335c;margin:26px 0 10px}.sp-opis .sp-lead{font-size:16px}.sp-opis table{border-collapse:collapse;width:100%;max-width:640px;margin:8px 0}.sp-opis th,.sp-opis td{text-align:left;padding:10px 14px;border:1px solid #dfe5ec;font-size:15px}.sp-opis th{background:#f3f6fa;width:210px;color:#14335c;font-weight:600}.sp-opis .sp-tags a{display:inline-block;margin:0 8px 8px 0;padding:7px 13px;border:1px solid #14335c;border-radius:999px;color:#14335c;text-decoration:none;font-size:14px;font-weight:600}.sp-opis .sp-dostawa{margin:6px 0 0;padding-left:20px}.sp-opis .sp-dostawa li{margin:0 0 6px}.sp-opis .sp-dostawa a{color:#14335c;text-decoration:underline}.sp-opis .sp-cta{margin-top:26px;background:#14335c;color:#fff;border-radius:12px;padding:22px 26px;display:flex;gap:22px;align-items:center;justify-content:space-between;flex-wrap:wrap}.sp-opis .sp-cta h3{margin:0 0 4px;font-size:18px;color:#fff}.sp-opis .sp-cta p{margin:0;opacity:.9;font-size:15px;color:#fff}.sp-opis .sp-cta a{font-size:20px;font-weight:800;color:#fff;white-space:nowrap;text-decoration:none}</style>';

		$h = $css . '<div class="sp-opis">';
		if ( $tc['opis'] ) {
			$h .= '<p class="sp-lead">' . esc_html( $tc['opis'] ) . '</p>';
		}

		$prod = isset( $f['Producent'] ) && ! preg_match( '/^(n\/?a|brak)$/iu', $f['Producent'] ) ? $f['Producent'] : '';
		$rows = array(
			'Numer katalogowy' => $nr,
			'Typ części'       => $tc['label'],
			'Producent'        => $prod,
			'Typ skrzyni'      => $typ,
			'Numery OE'        => $oe ? implode( ', ', $oe ) : '',
		);
		$h .= '<h2>Dane produktu</h2><table>';
		foreach ( $rows as $k => $v ) {
			if ( '' !== $v ) {
				$h .= '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>';
			}
		}
		$h .= '</table>';

		if ( $modele ) {
			$h .= '<h2>Pasuje do skrzyń</h2><div class="sp-tags">' . implode( '', array_slice( $modele, 0, 6 ) ) . '</div>';
		} elseif ( $typ ) {
			$h .= '<h2>Inne części do tej skrzyni</h2><div class="sp-tags"><a href="' . esc_url( add_query_arg( array( 's' => $typ, 'post_type' => 'product' ), home_url( '/' ) ) ) . '">Szukaj części do skrzyni ' . esc_html( $typ ) . '</a></div>';
		}

		$h .= '<h2>Dostawa i zwroty</h2><ul class="sp-dostawa">';
		$h .= '<li>' . ( $wysylka ? 'Czas wysyłki: ' . esc_html( $wysylka ) . '. ' : '' ) . 'Zamówienia złożone do 13:00 wysyłamy tego samego dnia.</li>';
		$h .= '<li>Kurier lub Paczkomat, dostawa 1–2 dni robocze. <a href="' . esc_url( home_url( '/dostawa-i-platnosc/' ) ) . '">Koszty dostawy i płatności</a></li>';
		$h .= '<li>Zwrot w ciągu 14 dni, koszt odesłania ponosi kupujący. <a href="' . esc_url( home_url( '/zwroty-i-reklamacje/' ) ) . '">Zwroty i reklamacje</a></li>';
		$h .= '</ul>';
		$h .= '<div class="sp-cta"><div><h3>Nie masz pewności, czy ta część pasuje?</h3><p>Podaj kod skrzyni lub numer VIN, sprawdzimy to dla Ciebie przed zakupem.</p></div><a href="tel:+48572844966">+48 572 844 966</a></div>';
		$h .= '</div>';

		$rest = preg_replace( '/(<div class="FormatEdytor">).*?(<\/div>)/su', '$1$2', $content, 1, $n_fe );
		if ( ! $n_fe ) {
			$rest = preg_replace( '/<p>\s*Oferujemy.*?<\/p>/su', '', $content, 1 );
		}
		$rest = preg_replace( '/<p>\s*<strong>\s*(?:Referencja|Symbol|Numer katalogowy|Producent|Typ skrzyni|Numery OE):.*?<\/p>/su', '', $rest, 1 );
		$rest = preg_replace( '/<p>\s*<\/p>/u', '', $rest );
		$rest = str_replace( ' itemprop="description"', '', $rest );
		return $h . $rest;
	}
}

add_filter( 'the_content', function ( $content ) {
	try {
		return sp2_opis_render( $content );
	} catch ( \Throwable $e ) {
		return $content;
	}
}, 6 );

// ---------- prawa kolumna: krotki opis zamiast 3 linii (brutto/netto/nr kat/wysylka) ----------
add_filter( 'woocommerce_short_description', function ( $sd ) {
	try {
		if ( ! function_exists( 'is_product' ) || ! is_product() || false === strpos( $sd, 'Cena brutto' ) ) {
			return $sd;
		}
		global $product;
		if ( ! $product || $product->get_id() !== get_queried_object_id() ) {
			return $sd;
		}
		$brutto = (float) $product->get_price();
		if ( $brutto <= 0 ) {
			return $sd;
		}
		$netto   = $brutto / 1.23;
		$wysylka = preg_match( '/Czas wysy[łl]ki:\s*([^<|]+)/u', $sd, $m ) ? trim( $m[1] ) : '';
		$nr      = preg_match( '/Nr kat:\s*([^|<]+?)\s*(?:\||<|$)/u', $sd, $m2 ) ? trim( $m2[1] ) : $product->get_sku();
		$o       = '<div class="sp-kupno"><p class="sp-netto">Cena netto: ' . number_format( $netto, 2, ',', ' ' ) . ' zł</p>';
		if ( $wysylka ) {
			$o .= '<p class="sp-wysylka"><span aria-hidden="true">✓</span> Czas wysyłki: ' . esc_html( $wysylka ) . '</p>';
		}
		if ( $nr ) {
			$o .= '<p class="sp-nr">Nr kat.: ' . esc_html( $nr ) . '</p>';
		}
		return $o . '</div>';
	} catch ( \Throwable $e ) {
		return $sd;
	}
}, 20 );

// ---------- bez duplikatow: naglowek "Opis", SKU w meta ----------
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'wc_product_sku_enabled', function ( $enabled ) {
	return ( function_exists( 'is_product' ) && is_product() ) ? false : $enabled;
} );

add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	echo '<style id="sp-karta-porzadek">body.single-product .summary .product_meta .posted_in{display:none}body.single-product .summary p.price::after{content:" brutto";font-size:14px;font-weight:500;color:#6b7684;margin-left:6px}body.single-product .sp-kupno p{margin:0 0 6px;font-size:14px;line-height:1.5;color:#4a5563}body.single-product .sp-kupno .sp-wysylka{color:#1a7f37;font-weight:600}body.single-product .sp-kupno .sp-nr{font-size:13px;color:#6b7684}</style>';
}, 100 );

// ---------- polskie napisy ----------
add_filter( 'gettext', function ( $translated, $original ) {
	static $map = array(
		'Add to Wishlist'          => 'Dodaj do ulubionych',
		'Add to wishlist'          => 'Dodaj do ulubionych',
		'Recently Viewed Products' => 'Ostatnio oglądane',
	);
	return isset( $map[ $original ] ) ? $map[ $original ] : $translated;
}, 20, 2 );

// ---------- podobne produkty: ten sam model skrzyni i typ czesci ----------
add_filter( 'woocommerce_related_products', function ( $ids, $pid, $args = array() ) {
	try {
		$cache = 'sp_rel_' . (int) $pid;
		$hit   = get_transient( $cache );
		if ( is_array( $hit ) && $hit ) {
			return $hit;
		}
		$limit = ! empty( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 4;
		$terms = get_the_terms( $pid, 'product_cat' );
		if ( ! $terms || is_wp_error( $terms ) ) {
			return $ids;
		}
		$typ_ids = array();
		$mod_ids = array();
		foreach ( $terms as $t ) {
			$p = $t->parent ? get_term( $t->parent, 'product_cat' ) : null;
			if ( ! $p || is_wp_error( $p ) ) {
				continue;
			}
			if ( 'grupy-produktow' === $p->slug ) {
				$typ_ids[] = $t->term_id;
			} elseif ( 0 === (int) $p->parent ) {
				$mod_ids[] = $t->term_id;
			}
		}
		$tiers = array();
		if ( $mod_ids && $typ_ids ) {
			$tiers[] = array( 'relation' => 'AND', array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $mod_ids ), array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $typ_ids ) );
		}
		if ( $mod_ids ) {
			$tiers[] = array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $mod_ids ) );
		}
		if ( $typ_ids ) {
			$tiers[] = array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $typ_ids ) );
		}
		$out = array();
		foreach ( $tiers as $tq ) {
			if ( count( $out ) >= $limit ) {
				break;
			}
			$q = get_posts( array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'fields'         => 'ids',
				'posts_per_page' => $limit - count( $out ),
				'post__not_in'   => array_merge( array( (int) $pid ), $out ),
				'tax_query'      => $tq,
				'meta_query'     => array( array( 'key' => '_stock_status', 'value' => 'instock' ) ),
				'orderby'        => 'date',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			) );
			$out = array_merge( $out, array_map( 'intval', $q ) );
		}
		if ( $out ) {
			set_transient( $cache, $out, 6 * HOUR_IN_SECONDS );
			return $out;
		}
	} catch ( \Throwable $e ) {
		return $ids;
	}
	return $ids;
}, 20, 3 );

// ---------- JSON-LD Product (bez zmian wzgledem 31457) ----------
add_filter( 'woocommerce_structured_data_product', function ( $markup, $product ) {
	try {
		$raw  = (string) $product->get_description();
		$text = html_entity_decode( wp_strip_all_tags( str_ireplace( array( '<br />', '<br>', '<br/>', '</p>' ), "\n", $raw ) ), ENT_QUOTES, 'UTF-8' );
		$f    = array();
		foreach ( array( 'Symbol', 'Numer katalogowy', 'Producent', 'Typ skrzyni' ) as $label ) {
			if ( preg_match( '/' . preg_quote( $label, '/' ) . ':\s*([^\n]+)/u', $text, $m ) ) {
				$f[ $label ] = trim( $m[1] );
			}
		}
		$nr   = isset( $f['Symbol'] ) ? $f['Symbol'] : ( isset( $f['Numer katalogowy'] ) ? $f['Numer katalogowy'] : '' );
		$typ  = isset( $f['Typ skrzyni'] ) ? $f['Typ skrzyni'] : '';
		$desc = $product->get_name() . ' to część do automatycznej skrzyni biegów' . ( $typ ? ' typu ' . $typ : '' ) . '.';
		if ( $nr ) {
			$desc .= ' Numer katalogowy ' . $nr . '.';
		}
		$desc .= ' Wysyłka w 24 godziny, gwarancja na części.';
		$markup['description'] = $desc;
		if ( $nr ) {
			$markup['mpn'] = $nr;
		}
		if ( ! empty( $f['Producent'] ) && ! preg_match( '/aftermarket|^n\/?a$|^brak/i', $f['Producent'] ) ) {
			$markup['brand'] = array( '@type' => 'Brand', 'name' => $f['Producent'] );
		}
		if ( ! empty( $markup['offers'] ) && is_array( $markup['offers'] ) ) {
			$zwrot   = array(
				'@type'                => 'MerchantReturnPolicy',
				'applicableCountry'    => 'PL',
				'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
				'merchantReturnDays'   => 14,
				'returnMethod'         => 'https://schema.org/ReturnByMail',
				'returnFees'           => 'https://schema.org/ReturnFeesCustomerResponsibility',
				'merchantReturnLink'   => home_url( '/zwroty-i-reklamacje/' ),
			);
			$dostawa = array(
				'@type'               => 'OfferShippingDetails',
				'shippingDestination' => array( '@type' => 'DefinedRegion', 'addressCountry' => 'PL' ),
				'deliveryTime'        => array(
					'@type'        => 'ShippingDeliveryTime',
					'handlingTime' => array( '@type' => 'QuantitativeValue', 'minValue' => 0, 'maxValue' => 1, 'unitCode' => 'DAY' ),
					'transitTime'  => array( '@type' => 'QuantitativeValue', 'minValue' => 1, 'maxValue' => 2, 'unitCode' => 'DAY' ),
				),
			);
			foreach ( $markup['offers'] as $k => $offer ) {
				if ( is_array( $offer ) ) {
					$markup['offers'][ $k ]['hasMerchantReturnPolicy'] = $zwrot;
					$markup['offers'][ $k ]['shippingDetails']         = $dostawa;
				}
			}
		}
	} catch ( \Throwable $e ) {
		return $markup;
	}
	return $markup;
}, 20, 2 );
