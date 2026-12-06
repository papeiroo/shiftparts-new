<?php
// ShiftParts: usuniecie zdania "Mozliwy montaz w naszym serwisie" (tekst od dostawcy) z opisow produktow.
// WPCode snippet 31456. Wylaczenie snippetu = przywrocenie zdania.
add_filter( 'the_content', function ( $content ) {
	if ( is_singular( 'product' ) ) {
		$content = preg_replace( '/\s*Możliwy montaż w naszym serwisie\.?/u', '', $content );
		// wariant z opisów "Oferujemy nową...": dwa zdania o serwisie
		$content = preg_replace( '/\s*Istnieje możliwość montażu w naszym serwisie\.?(\s*Zajmujemy się naprawami skrzyń automatycznych[^.<]*\.?)?/u', '', $content );
	}
	return $content;
}, 5 );
