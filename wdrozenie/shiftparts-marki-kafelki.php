<?php
/**
 * ShiftParts: kafelki modeli skrzyn na WSZYSTKICH kategoriach marek (snippet WPCode, PHP, "Uruchom wszedzie").
 * Przyczyna: Honda i Hyundai-Kia mialy w ustawieniach kategorii "Typ wyswietlania" = domyslny (lista produktow),
 * pozostale marki = "Podkategorie". Snippet wymusza "Podkategorie" dla kazdej kategorii glownej, ktora ma dzieci,
 * o ile nie ustawiono tam swojej wartosci. Baza nie jest zmieniana. Wylaczenie snippetu = stan poprzedni.
 */
add_filter( 'get_term_metadata', function ( $value, $term_id, $meta_key, $single ) {
	if ( 'display_type' !== $meta_key || null !== $value || is_admin() ) {
		return $value;
	}
	try {
		$t = get_term( (int) $term_id, 'product_cat' );
		if ( ! $t || is_wp_error( $t ) || 0 !== (int) $t->parent || 'grupy-produktow' === $t->slug ) {
			return $value;
		}
		$raw = get_metadata_raw( 'term', (int) $term_id, 'display_type', true );
		if ( '' !== $raw && null !== $raw ) {
			return $value;
		}
		// bezposrednie zapytanie: cache get_term_children (product_cat_children) bywa nieaktualny dla nowszych kategorii
		global $wpdb;
		$n = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'product_cat' AND parent = %d", (int) $term_id ) );
		if ( $n < 1 ) {
			return $value;
		}
		return $single ? 'subcategories' : array( 'subcategories' );
	} catch ( \Throwable $e ) {
		return $value;
	}
}, 10, 4 );
