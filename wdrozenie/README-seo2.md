# SEO 2: sitemap + canonical (2026-12-06)
Snippet WPCode (PHP, uruchom wszędzie): `shiftparts-seo2-sitemap-canonical.php`.
Wycofanie: wyłącz snippet w WPCode + LiteSpeed Purge All.

Zmiany:
1. Sitemapa produktów str. 2 i 3 zwracała HTTP 404 (treść poprawna, cache LiteSpeed). Teraz status 200.
2. Canonical na kategoriach produktów, tagach, /sklep/ i paginacji (wcześniej brak). Adresy z `?typ=` bez zmian (snippet 31454).
3. Wyłączona sitemapa użytkowników.

Weryfikacja (wylogowany, bez cache): status wp-sitemap-posts-product-1/2/3.xml = 200, liczba tagów canonical = 1, brak wp-sitemap-users-1.xml w indeksie.

WPCode: snippet ID 31455 ("ShiftParts SEO 2 - sitemap i canonical"), aktywny od 2026-12-06.
Uwaga z wdrożenia: próba użycia `wp_sitemaps_get_server()->registry` dała błąd 500 na sitemapach (cofnięte w minutę), dlatego status 200 jest oparty o stałą listę typów (posts, taxonomies). Jeśli kiedyś włączysz inny provider sitemap, dopisz go do listy.
Znalezione przy okazji: /blog/ (strona wpisów) nie ma canonical.
