/* ShiftParts SEO – tytuły, meta description, dane strukturalne, H1 i opis kategorii.
   Fragment do WPCode (PHP, "Wszędzie"). Wyłączenie snippetu cofa wszystko. */

if ( ! function_exists( 'sp_seo_title' ) ) {

	function sp_seo_title() {
		if ( is_front_page() ) {
			return 'Części do automatycznych skrzyń biegów – sklep | Shift Parts';
		}
		if ( function_exists( 'is_product_category' ) && is_product_category() ) {
			$t = get_queried_object();
			if ( $t && ! empty( $t->name ) ) {
				return $t->name . ' – części do skrzyń automatycznych | Shift Parts';
			}
		}
		if ( function_exists( 'is_product' ) && is_product() ) {
			return get_the_title() . ' | Shift Parts';
		}
		return '';
	}

	function sp_seo_desc() {
		if ( is_front_page() ) {
			return 'Sklep z częściami do automatycznych skrzyń biegów: mechatronika, sterowniki TCM, sprzęgła, tarcze cierne, uszczelniacze, oleje ATF. Doradztwo i wysyłka tego samego dnia do 13:00.';
		}
		if ( function_exists( 'is_product_category' ) && is_product_category() ) {
			$t = get_queried_object();
			if ( $t && ! empty( $t->name ) ) {
				return 'Części do skrzyń automatycznych ' . $t->name . '. Doradztwo techniczne i wysyłka tego samego dnia przy zamówieniu do 13:00. Sprawdź ofertę Shift Parts.';
			}
		}
		if ( function_exists( 'is_product' ) && is_product() ) {
			$d = get_the_title() . ' – część do skrzyni automatycznej w sklepie Shift Parts. Doradztwo techniczne, wysyłka tego samego dnia przy zamówieniu do 13:00.';
			if ( mb_strlen( $d ) > 160 ) {
				$d = rtrim( mb_substr( $d, 0, 157 ) ) . '…';
			}
			return $d;
		}
		return '';
	}

	add_filter(
		'pre_get_document_title',
		function ( $title ) {
			$t = sp_seo_title();
			return '' !== $t ? $t : $title;
		},
		20
	);

	add_action(
		'wp_head',
		function () {
			$d = sp_seo_desc();
			if ( '' !== $d ) {
				echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
			}
			$is_cat = function_exists( 'is_product_category' ) && is_product_category();
			if ( ( is_front_page() || $is_cat ) && '' !== $d ) {
				$url = is_front_page() ? home_url( '/' ) : get_term_link( get_queried_object() );
				if ( ! is_wp_error( $url ) ) {
					echo '<meta property="og:type" content="website">' . "\n";
					echo '<meta property="og:locale" content="pl_PL">' . "\n";
					echo '<meta property="og:site_name" content="Shift Parts">' . "\n";
					echo '<meta property="og:title" content="' . esc_attr( sp_seo_title() ) . '">' . "\n";
					echo '<meta property="og:description" content="' . esc_attr( $d ) . '">' . "\n";
					echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
				}
			}
			if ( is_front_page() ) {
				$logo = '';
				$lid  = get_theme_mod( 'custom_logo' );
				if ( $lid ) {
					$logo = wp_get_attachment_image_url( $lid, 'full' );
				}
				$org = array(
					'@context'  => 'https://schema.org',
					'@graph'    => array(
						array(
							'@type'     => 'Organization',
							'@id'       => home_url( '/#organization' ),
							'name'      => 'Shift Parts',
							'url'       => home_url( '/' ),
							'logo'      => $logo ? $logo : null,
							'telephone' => '+48572844966',
							'email'     => 'sklep@shiftparts.pl',
						),
						array(
							'@type'           => 'WebSite',
							'@id'             => home_url( '/#website' ),
							'url'             => home_url( '/' ),
							'name'            => 'Shift Parts',
							'inLanguage'      => 'pl-PL',
							'publisher'       => array( '@id' => home_url( '/#organization' ) ),
							'potentialAction' => array(
								'@type'       => 'SearchAction',
								'target'      => home_url( '/?post_type=product&s={search_term_string}' ),
								'query-input' => 'required name=search_term_string',
							),
						),
					),
				);
				$org['@graph'][0] = array_filter( $org['@graph'][0] );
				echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
			}
		},
		5
	);

	// H1 i krótki opis na stronach kategorii (motyw ukrywa tytuł kategorii).
	add_action(
		'woocommerce_archive_description',
		function () {
			if ( ! function_exists( 'is_product_category' ) || ! is_product_category() || is_paged() ) {
				return;
			}
			$t = get_queried_object();
			if ( ! $t || empty( $t->name ) ) {
				return;
			}
			echo '<div class="sp-cat-intro" style="margin:0 0 18px">';
			echo '<h1 style="font-size:28px;font-weight:800;margin:0 0 10px;line-height:1.25">Części do skrzyń automatycznych ' . esc_html( $t->name ) . '</h1>';
			$kids = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'parent'     => $t->term_id,
					'hide_empty' => true,
					'number'     => 12,
					'orderby'    => 'count',
					'order'      => 'DESC',
				)
			);
			$txt = 'W ofercie Shift Parts znajdziesz części do skrzyń automatycznych ' . esc_html( $t->name );
			if ( ! is_wp_error( $kids ) && $kids ) {
				$names = array();
				foreach ( $kids as $k ) {
					$names[] = esc_html( $k->name );
				}
				$txt .= ', m.in. do skrzyń: ' . implode( '; ', $names );
			}
			$txt .= '. Nie wiesz, którą część wybrać? Zadzwoń: +48 572 844 966, doradzimy. Zamówienia złożone do 13:00 wysyłamy tego samego dnia roboczego.';
			echo '<p style="margin:0;font-size:14px;line-height:1.6;color:#4a5872">' . $txt . '</p>';
			if ( term_description() ) {
				echo '<div class="term-description" style="margin-top:12px">' . wp_kses_post( term_description() ) . '</div>';
			}
			echo '</div>';
		},
		5
	);
}
