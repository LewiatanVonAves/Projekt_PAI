# Moja Biblioteka

Aplikacja internetowa do ewidencji książek wykonana w Laravelu.

## Opis projektu

Projekt przedstawia prostą aplikację internetową służącą do prowadzenia ewidencji książek. Użytkownik może dodawać książki, edytować je, usuwać, przeglądać szczegóły oraz przypisywać książki do kategorii.

Aplikacja posiada również wyszukiwarkę książek po tytule lub autorze.

## Technologie

W projekcie wykorzystano:
- PHP
- Laravel
- SQLite
- Blade
- HTML
- CSS
- Composer

## Funkcje aplikacji

Aplikacja umożliwia:
- dodawanie książek,
- edycję książek,
- usuwanie książek,
- wyświetlanie listy książek,
- wyświetlanie szczegółów książki,
- wyszukiwanie książek po tytule lub autorze,
- dodawanie kategorii,
- edycję kategorii,
- usuwanie kategorii,
- wyświetlanie listy kategorii,
- wyświetlanie szczegółów kategorii,
- przypisanie książki do kategorii,
- walidację danych w formularzach.

## Struktura bazy danych

Projekt wykorzystuje relacyjną bazę danych SQLite.
Główne tabele:

### categories

Tabela przechowuje kategorie książek.
Pola:
- id
- nazwa
- opis
- created_at
- updated_at

### books

Tabela przechowuje książki.
Pola:
- id
- category_id
- tytul
- autor
- rok_wydania
- status
- ocena
- opis
- created_at
- updated_at

Relacja:
Jedna kategoria może mieć wiele książek.  
Jedna książka należy do jednej kategorii.

## Wymagania

Do uruchomienia projektu potrzebne są:
- PHP
- Composer
- SQLite
- przeglądarka internetowa

W pliku `.env` ustawić bazę danych:

```env
DB_CONNECTION=sqlite