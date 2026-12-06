<?php
/**
 * ShiftParts SEO 2: sitemap + canonical (snippet WPCode, PHP, "Uruchom wszędzie")
 * Wyłączenie snippetu = pełne wycofanie zmian.
 *
 * 1) Strony sitemapy (np. wp-sitemap-posts-product-2.xml) zwracały HTTP 404 mimo poprawnej treści.
 *    Wymuszamy status 200 przed renderowaniem sitemapy.
 * 2) Canonical na archiwach sklepu (kategorie produktów, tagi, /sklep/, paginacja).
 *    Adresy z ?typ= obsługuje snippet 31454 (canonical + noindex), więc je pomijamy.
 * 3) Wyłączona sitemapa użytkowników (ujawnia loginy autorów).
 */

// 3) bez sitemapy użytkowników
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return ( 'users' === $name ) ? false : $provider;
}, 10, 2 );

// 1) sitemapy: status 200 dla istniejacych (posts, taxonomies), 404 dla nieistniejacych
//    (po wylaczeniu users jej adres serwowal strone glowna ze statusem 200)
add_action( 'template_redirect', function () {
	$s = get_query_var( 'sitemap' );
	if ( ! $s || 'index' === $s ) {
		return;
	}
	if ( in_array( $s, array( 'posts', 'taxonomies' ), true ) ) {
		status_header( 200 );
		return;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}, 1 );

// 2) canonical archiwów sklepu
add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return;
	}
	if ( isset( $_GET['typ'] ) ) {
		return; // obsługuje snippet 31454
	}
	$base = '';
	if ( is_product_category() || is_product_tag() ) {
		$term = get_queried_object();
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$base = $link;
			}
		}
	} elseif ( is_shop() ) {
		$base = get_permalink( wc_get_page_id( 'shop' ) );
	}
	if ( ! $base ) {
		return;
	}
	$paged = (int) get_query_var( 'paged' );
	if ( $paged > 1 ) {
		$base = trailingslashit( $base ) . 'page/' . $paged . '/';
	}
	echo '<link rel="canonical" href="' . esc_url( $base ) . '" />' . "\n";
}, 1 );
