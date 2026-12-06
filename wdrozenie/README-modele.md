# Strona modelu skrzyni (np. /product-category/zf/6hp19-.../)

Wdrożone jako snippet WPCode PHP **ID 31454** "ShiftParts strona modelu skrzyni (chipy, karty, cena brutto/netto)".

## Co robi
- Chipy typów części (Wszystkie, Filtry, Panewki, Oleje...) z licznikami. Kliknięcie filtruje listę przez `?typ=slug`.
- 24 produkty na stronę (zamiast 9) tylko na stronach modeli.
- Karty: znaczki OE/AM, pomarańczowy przycisk "Dodaj do koszyka" zawsze widoczny, cena brutto i netto (netto = brutto/1.23).
- Blok "Nie możesz znaleźć części?" pod listą.
- URL z `?typ=` ma `noindex, follow` i canonical na stronę modelu (SEO bez duplikatów).

## Uwaga techniczna
Snippet ładuje się po zbudowaniu głównego zapytania, dlatego filtr przebudowuje `$wp_query` bezpośrednio (nie przez `pre_get_posts`).

## Wycofanie
WPCode > Fragmenty kodu > wyłącz snippet 31454 > LiteSpeed > Purge All.
