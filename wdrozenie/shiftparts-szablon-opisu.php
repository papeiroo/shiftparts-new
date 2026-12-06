<?php
/**
 * ShiftParts: szablon opisu produktu (snippet WPCode, PHP, "Uruchom wszędzie").
 * Wyłączenie snippetu = powrót do starego opisu (baza produktów nie jest zmieniana).
 * Działa tylko na opisach zaimportowanych od dostawcy (zaczynają się od "Oferujemy Państwu").
 * Czyta pola: Referencja, Symbol, Producent, Typ skrzyni, Numery OE z opisu oraz kategorie produktu.
 */
if ( ! function_exists( 'sp_opis_tekst_kategorii' ) ) {
	function sp_opis_tekst_kategorii( $slug ) {
		if ( 0 === strpos( $slug, 'konwertery' ) ) {
			return 'Konwerter momentu obrotowego przenosi napęd z silnika na skrzynię automatyczną. Konwertery i ich elementy wymienia się zwykle podczas regeneracji lub naprawy skrzyni.';
		}
		$m = array(
			'filtry'                   => 'Filtr zatrzymuje zanieczyszczenia (opiłki, osady) krążące w oleju skrzyni biegów. Zanieczyszczony filtr ogranicza przepływ oleju, dlatego zwykle wymienia się go przy okazji wymiany oleju lub naprawy skrzyni.',
			'uszczelniacze'            => 'Uszczelniacze zapobiegają wyciekom oleju i spadkowi ciśnienia w układzie hydraulicznym skrzyni. Wymienia się je zwykle podczas naprawy lub regeneracji skrzyni.',
			'uszczelki'                => 'Uszczelki uszczelniają połączenia obudowy, miski olejowej i pokryw skrzyni. Wymienia się je zwykle podczas naprawy skrzyni lub wymiany filtra.',
			'pierscienie-uszczelniajace' => 'Pierścienie uszczelniające zamykają kanały olejowe i komory sprzęgieł, dzięki czemu olej utrzymuje ciśnienie. Wymienia się je zwykle podczas naprawy lub regeneracji skrzyni.',
			'zestawy-naprawcze'        => 'Zestaw naprawczy zawiera komplet elementów potrzebnych do wymiany zużytych części podczas naprawy skrzyni. Zakres zestawu zależy od modelu skrzyni.',
			'elementy-cierne'          => 'Elementy cierne przenoszą moment obrotowy w sprzęgłach i hamulcach skrzyni. Zużywają się z czasem, dlatego wymienia się je podczas regeneracji skrzyni.',
			'przekladki-stalowe'       => 'Przekładki stalowe współpracują z elementami ciernymi w pakietach sprzęgieł skrzyni. Zwykle wymienia się je razem z elementami ciernymi podczas regeneracji.',
			'tloki'                    => 'Tłoki dociskają pakiety sprzęgieł pod ciśnieniem oleju. Wymienia się je, gdy są uszkodzone lub zużyte, zwykle podczas naprawy skrzyni.',
			'panewki'                  => 'Panewki prowadzą obracające się elementy skrzyni, np. wały i bębny. Ich zużycie może powodować spadek ciśnienia oleju w skrzyni.',
			'lozyska'                  => 'Łożyska umożliwiają obrót wałów i elementów skrzyni z małym oporem. Wymienia się je podczas naprawy skrzyni.',
			'oleje'                    => 'Olej do skrzyni automatycznej smaruje, chłodzi i przenosi ciśnienie hydrauliczne. Wymagana specyfikacja oleju zależy od skrzyni.',
			'sterowniki-hydrauliczne'  => 'Sterownik hydrauliczny kieruje olej do poszczególnych sprzęgieł i zmienia biegi w skrzyni. Jego usterki objawiają się zwykle szarpaniem lub opóźnioną zmianą biegów.',
			'sprzegla'                 => 'Sprzęgła w skrzyni automatycznej przenoszą moment obrotowy między elementami skrzyni. Wymienia się je podczas regeneracji skrzyni.',
			'kola-dwumasowe'           => 'Koło dwumasowe tłumi drgania przenoszone z silnika na skrzynię biegów.',
		);
		return isset( $m[ $slug ] ) ? $m[ $slug ] : '';
	}
}

if ( ! function_exists( 'sp_opis_render' ) ) {
function sp_opis_render( $content ) {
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

	// pola z opisu dostawcy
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

	// kategorie: modele skrzyn i typ części
	$terms    = get_the_terms( $product->get_id(), 'product_cat' );
	$modele   = array();
	$czesc_tx = '';
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$p = $t->parent ? get_term( $t->parent, 'product_cat' ) : null;
			if ( ! $p || is_wp_error( $p ) ) {
				continue;
			}
			if ( 'grupy-produktow' === $p->slug ) {
				if ( ! $czesc_tx ) {
					$czesc_tx = sp_opis_tekst_kategorii( $t->slug );
				}
			} elseif ( 0 === (int) $p->parent && ! in_array( $p->slug, array( 'zestawy-do-wymiany-oleju', 'skrzynie-automatyczne' ), true ) ) {
				$link = get_term_link( $t );
				if ( ! is_wp_error( $link ) ) {
					$modele[] = '<a href="' . esc_url( $link ) . '">' . esc_html( $p->name . ': ' . $t->name ) . '</a>';
				}
			}
		}
	}

	// cena i dostawa
	$brutto  = (float) $product->get_price();
	$netto   = $brutto / 1.23;
	$fmt     = function ( $v ) { return number_format( $v, 2, ',', ' ' ); };
	$wysylka = '';
	if ( preg_match( '/Czas wysy[łl]ki:\s*([^<|]+)/u', (string) $product->get_short_description(), $m ) ) {
		$wysylka = trim( $m[1] );
	}

	$css = '<style>.sp-opis h2{font-size:20px;color:#14335c;margin:26px 0 10px}.sp-opis table{border-collapse:collapse;width:100%;max-width:640px;margin:8px 0}.sp-opis th,.sp-opis td{text-align:left;padding:10px 14px;border:1px solid #dfe5ec;font-size:15px}.sp-opis th{background:#f3f6fa;width:210px;color:#14335c;font-weight:600}.sp-opis .sp-tags a{display:inline-block;margin:0 8px 8px 0;padding:7px 13px;border:1px solid #14335c;border-radius:999px;color:#14335c;text-decoration:none;font-size:14px;font-weight:600}.sp-opis .sp-cta{margin-top:26px;background:#14335c;color:#fff;border-radius:12px;padding:22px 26px;display:flex;gap:22px;align-items:center;justify-content:space-between;flex-wrap:wrap}.sp-opis .sp-cta h3{margin:0 0 4px;font-size:18px;color:#fff}.sp-opis .sp-cta p{margin:0;opacity:.9;font-size:15px;color:#fff}.sp-opis .sp-cta a{font-size:20px;font-weight:800;color:#fff;white-space:nowrap;text-decoration:none}</style>';

	$h  = $css . '<div class="sp-opis">';
	$h .= '<p><strong>' . esc_html( get_the_title() ) . '</strong> to część do automatycznej skrzyni biegów' . ( $typ ? ' typu ' . esc_html( $typ ) : '' ) . '.';
	if ( $nr ) {
		$h .= ' Numer katalogowy ' . esc_html( $nr ) . ( $oe ? ', numer OE ' . esc_html( $oe[0] ) : '' ) . '.';
	}
	$h .= '</p>';

	$rows = array(
		'Numer katalogowy' => $nr,
		'Referencja'       => isset( $f['Referencja'] ) ? $f['Referencja'] : '',
		'Producent'        => isset( $f['Producent'] ) ? $f['Producent'] : '',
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

	if ( $czesc_tx ) {
		$h .= '<h2>Do czego służy</h2><p>' . esc_html( $czesc_tx ) . '</p>';
	}
	if ( $modele ) {
		$h .= '<h2>Pasuje do skrzyń</h2><div class="sp-tags">' . implode( '', array_slice( $modele, 0, 6 ) ) . '</div>';
	} elseif ( $typ ) {
		$h .= '<h2>Inne części do tej skrzyni</h2><div class="sp-tags"><a href="' . esc_url( add_query_arg( array( 's' => $typ, 'post_type' => 'product' ), home_url( '/' ) ) ) . '">Szukaj części do skrzyni ' . esc_html( $typ ) . '</a></div>';
	}
	$h .= '<h2>Dostawa</h2><p>' . ( $wysylka ? 'Czas wysyłki: ' . esc_html( $wysylka ) . '. ' : '' ) . ( $brutto > 0 ? 'Cena zawiera 23% VAT (brutto ' . $fmt( $brutto ) . ' zł, netto ' . $fmt( $netto ) . ' zł).' : '' ) . '</p>';
	$h .= '<div class="sp-cta"><div><h3>Nie masz pewności, czy ta część pasuje?</h3><p>Podaj kod skrzyni lub numer VIN, sprawdzimy to dla Ciebie przed zakupem.</p></div><a href="tel:+48572844966">+48 572 844 966</a></div>';
	$h .= '</div>';

	// zostaw resztę treści (np. przycisk listy życzeń), usuń tylko stary blok od dostawcy
	// opisy w kontenerze FormatEdytor: usun cala jego zawartosc (zostaje otoczka)
	$rest = preg_replace( '/(<div class="FormatEdytor">).*?(<\/div>)/su', '$1$2', $content, 1, $n_fe );
	if ( ! $n_fe ) {
		$rest = preg_replace( '/<p>\s*Oferujemy.*?<\/p>/su', '', $content, 1 );
	}
	$rest = preg_replace( '/<p>\s*<strong>\s*(?:Referencja|Symbol|Numer katalogowy|Producent|Typ skrzyni|Numery OE):.*?<\/p>/su', '', $rest, 1 );
	$rest = preg_replace( '/<p>\s*<\/p>/u', '', $rest );
	// pusta otoczka nie ma juz tekstu: usun mikrodane itemprop (opis idzie z JSON-LD)
	$rest = str_replace( ' itemprop="description"', '', $rest );
	return $h . $rest;
}
}

add_filter( 'the_content', function ( $content ) {
	try {
		return sp_opis_render( $content );
	} catch ( \Throwable $e ) {
		return $content; // w razie błędu zostaje stary opis
	}
}, 6 );

// Dane strukturalne (JSON-LD Product): czysty opis, mpn i marka z danych dostawcy.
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
		// zwroty i dostawa wg stron /zwroty-i-reklamacje/ oraz /dostawa-i-platnosc/ (stawki dostawy zmienne, wiec bez shippingRate)
		if ( ! empty( $markup['offers'] ) && is_array( $markup['offers'] ) ) {
			$zwrot = array(
				'@type'                   => 'MerchantReturnPolicy',
				'applicableCountry'       => 'PL',
				'returnPolicyCategory'    => 'https://schema.org/MerchantReturnFiniteReturnWindow',
				'merchantReturnDays'      => 14,
				'returnMethod'            => 'https://schema.org/ReturnByMail',
				'returnFees'              => 'https://schema.org/ReturnFeesCustomerResponsibility',
				'merchantReturnLink'      => home_url( '/zwroty-i-reklamacje/' ),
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
