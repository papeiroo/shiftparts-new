# Karta produktu v2 (porządek danych)

Snippet WPCode **31459** "ShiftParts - karta produktu v2" (PHP, uruchom wszędzie). Kod: `shiftparts-karta-porzadek.php` (commit e00f24b).
Zastępuje **31457** (wyłączony, nie usunięty).

Wycofanie: wyłącz 31459, włącz 31457, LiteSpeed Purge All.

Zmiany: opis wg typu części z nazwy produktu (brak reguły = brak sekcji, nigdy zły tekst), bez zdania wstępnego i nagłówka "Opis Opis",
prawa kolumna: netto + VAT, czas wysyłki, nr kat. w 3 liniach (bez SKU i kategorii), sekcja "Dostawa i zwroty" bez ceny, podobne produkty po modelu skrzyni i typie części,
JSON-LD Product bez zmian względem 31457.

Weryfikacja 2026-12-06 (60 produktów z 3 stron sitemapy, wylogowany): status 200 x60, canonical x60, JSON-LD x60, mpn 57/60, zwroty x60, 0 błędów PHP, 0 złych opisów, podobne produkty x60.
Bez opisu typu (celowo): support z wałkiem, świeca żarowa, zestaw narzędzi.
