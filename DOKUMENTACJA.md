## 1. Nazwa projektu
Moja Biblioteka — aplikacja internetowa do ewidencji książek.

## 2. Opis projektu
Projekt przedstawia prostą aplikację internetową stworzoną w frameworku Laravel. Aplikacja służy do prowadzenia ewidencji książek oraz przypisywania ich do kategorii.
Użytkownik może dodawać książki, edytować ich dane, usuwać wpisy, przeglądać szczegóły książek oraz wyszukiwać książki po tytule lub autorze. System posiada również obsługę kategorii, dzięki czemu książki mogą być uporządkowane według wybranych grup.
Aplikacja może być wykorzystana jako prosty katalog domowej biblioteki lub jako podstawowy system ewidencji książek.

## 3. Opis problemu
Wiele osób posiada książki, które trudno uporządkować bez prostego systemu ewidencji. Ręczne zapisywanie informacji o książkach może być niewygodne, szczególnie gdy kolekcja staje się większa.
Problemem jest brak jednego miejsca, w którym można szybko sprawdzić tytuł książki, autora, kategorię, status czytania, ocenę oraz dodatkowy opis.
Projektowana aplikacja rozwiązuje ten problem przez umożliwienie zapisywania i zarządzania informacjami o książkach w bazie danych.

## 4. Cel projektu
Celem projektu było stworzenie aplikacji internetowej umożliwiającej prowadzenie prostej ewidencji książek.
Projekt miał również na celu wykorzystanie technologii omawianych w ramach przedmiotu, takich jak PHP, Laravel, baza danych, widoki Blade, routing, kontrolery, modele oraz walidacja danych.
Aplikacja pokazuje praktyczne zastosowanie architektury MVC oraz podstawowych operacji CRUD.

## 5. Odbiorcy systemu
Potencjalnymi odbiorcami systemu są osoby prywatne posiadające własną kolekcję książek.
Drugą grupą odbiorców mogą być małe biblioteki, czytelnie lub pracownie, które potrzebują prostego katalogu książek bez rozbudowanego systemu bibliotecznego.

## 6. Korzyści biznesowe
System ułatwia porządkowanie informacji o książkach i pozwala szybciej odnaleźć konkretną pozycję w kolekcji.
Aplikacja ogranicza potrzebę prowadzenia ręcznych notatek lub arkuszy kalkulacyjnych, ponieważ dane są przechowywane w jednej bazie danych.
Dodatkową korzyścią jest możliwość łatwego rozwijania systemu w przyszłości, na przykład o logowanie użytkowników, wypożyczenia albo raporty.

## 7. Uzasadnienie wyboru technologii internetowej
Aplikacja internetowa działa w przeglądarce, dlatego użytkownik nie musi instalować osobnego programu komputerowego.
Technologia internetowa pozwala na wygodne tworzenie formularzy, tabel, wyszukiwania oraz prostego panelu zarządzania danymi.
Laravel ułatwia obsługę routingu, kontrolerów, modeli, migracji, walidacji i komunikacji z bazą danych.
Aplikacja internetowa może być w przyszłości łatwo przeniesiona na serwer i udostępniona większej liczbie użytkowników.

## 8. Dlaczego inna technologia mogłaby być mniej odpowiednia
Aplikacja desktopowa wymagałaby instalacji na konkretnym komputerze, co ogranicza wygodę korzystania z systemu.
Arkusz kalkulacyjny nie zapewnia wygodnej walidacji danych, relacji między tabelami oraz kontroli nad strukturą danych.
Aplikacja mobilna byłaby mniej uniwersalna, ponieważ wymagałaby przygotowania osobnej wersji na konkretny system operacyjny.
Prosty plik tekstowy lub dokument nie zapewnia wyszukiwania, relacji danych i operacji CRUD w wygodnej formie.

## 9. Wymagania funkcjonalne
System umożliwia dodawanie nowych książek.
System umożliwia edycję zapisanych książek.
System umożliwia usuwanie książek.
System umożliwia wyświetlanie listy książek.
System umożliwia wyświetlanie szczegółów pojedynczej książki.
System umożliwia wyszukiwanie książek po tytule lub autorze.
System umożliwia dodawanie kategorii książek.
System umożliwia edycję kategorii.
System umożliwia usuwanie kategorii.
System umożliwia wyświetlanie listy kategorii.
System umożliwia wyświetlanie szczegółów kategorii.
System umożliwia przypisanie książki do wybranej kategorii.
System sprawdza poprawność danych wpisywanych w formularzach.

## 10. Wymagania pozafunkcjonalne
Aplikacja powinna być prosta w obsłudze.
Interfejs użytkownika powinien być czytelny.
Aplikacja powinna działać w przeglądarce internetowej.
Dane powinny być przechowywane w relacyjnej bazie danych.
Kod aplikacji powinien być podzielony zgodnie z architekturą MVC.
Aplikacja powinna posiadać podstawową walidację danych.
Interfejs powinien być responsywny na podstawowym poziomie.

## 11. Stos technologiczny
W projekcie wykorzystano następujące technologie:
PHP - język programowania użyty po stronie backendu.
Laravel - framework PHP wykorzystany do budowy aplikacji internetowej.
SQLite - relacyjna baza danych użyta do przechowywania informacji o książkach i kategoriach.
Blade - system szablonów Laravela użyty do tworzenia widoków.
HTML - język znaczników użyty do budowy struktury stron.
CSS - arkusz stylów użyty do przygotowania wyglądu aplikacji.
Composer - narzędzie do zarządzania zależnościami PHP.

## 12. Architektura aplikacji
Projekt został wykonany zgodnie z architekturą MVC.
Model odpowiada za reprezentację danych oraz relacje z bazą danych.
Kontroler odpowiada za obsługę żądań użytkownika, walidację danych, zapis danych oraz przekazywanie informacji do widoków.
Widok odpowiada za prezentację danych użytkownikowi.

W projekcie zastosowano modele:
* Book
* Category

W projekcie zastosowano kontrolery:
* BookController
* CategoryController

Widoki znajdują się w katalogach:
* resources/views/books
* resources/views/categories
* resources/views/layouts

## 13. Struktura bazy danych
Aplikacja wykorzystuje relacyjną bazę danych SQLite.

W projekcie występują dwie główne tabele:
* categories
* books

## 14. Tabela categories
Tabela `categories` przechowuje kategorie książek.

Pola tabeli:
* id — klucz główny
* nazwa — nazwa kategorii
* opis — opis kategorii
* created_at — data utworzenia rekordu
* updated_at — data ostatniej aktualizacji rekordu

## 15. Tabela books
Tabela `books` przechowuje informacje o książkach.

Pola tabeli:
* id — klucz główny
* category_id — klucz obcy do tabeli categories
* tytul — tytuł książki
* autor — autor książki
* rok_wydania — rok wydania książki
* status — status czytania książki
* ocena — ocena książki
* opis — dodatkowy opis książki
* created_at — data utworzenia rekordu
* updated_at — data ostatniej aktualizacji rekordu

## 16. Relacje w bazie danych
W projekcie zastosowano relację jeden do wielu.
Jedna kategoria może posiadać wiele książek.
Jedna książka należy do jednej kategorii.
Relacja została wykonana przez pole `category_id` w tabeli `books`, które odwołuje się do pola `id` w tabeli `categories`.

## 17. Operacje CRUD
Aplikacja wykorzystuje podstawowe operacje CRUD.

Dla książek dostępne są następujące operacje:
* dodawanie książki,
* wyświetlanie listy książek,
* wyświetlanie szczegółów książki,
* edycja książki,
* usuwanie książki.

Dla kategorii dostępne są następujące operacje:
* dodawanie kategorii,
* wyświetlanie listy kategorii,
* wyświetlanie szczegółów kategorii,
* edycja kategorii,
* usuwanie kategorii.

## 18. Walidacja danych
Aplikacja posiada walidację danych wpisywanych w formularzach.
Dla kategorii wymagana jest nazwa kategorii.

Dla książki wymagane są:
* kategoria,
* tytuł,
* autor,
* status.

Ocena książki może mieć wartość od 1 do 10.
Rok wydania musi być liczbą i nie może być większy niż 2100.
Status książki musi mieć jedną z określonych wartości:
* nieprzeczytana,
* w trakcie,
* przeczytana.

## 19. Warstwa widoku
Widoki aplikacji zostały wykonane z wykorzystaniem systemu szablonów Blade.
Aplikacja posiada wspólny layout znajdujący się w katalogu `resources/views/layouts`.
Dzięki wspólnemu layoutowi wszystkie strony posiadają jednolite menu oraz wspólną strukturę.
Wygląd aplikacji został przygotowany przy użyciu własnego pliku CSS znajdującego się w katalogu `public/css`.

Interfejs zawiera:
* menu nawigacyjne,
* tabele z danymi,
* formularze dodawania,
* formularze edycji,
* widoki szczegółów,
* komunikaty po wykonaniu akcji,
* przyciski akcji.

## 20. Opis działania aplikacji
Po wejściu do aplikacji użytkownik trafia na listę książek.
Z poziomu menu użytkownik może przejść do listy książek albo listy kategorii.
Na liście książek użytkownik może dodać nową książkę, wyszukać książkę po tytule lub autorze, zobaczyć szczegóły książki, edytować dane albo usunąć wpis.
Podczas dodawania książki użytkownik wybiera kategorię, wpisuje tytuł, autora, rok wydania, status, ocenę oraz opis.
Na liście kategorii użytkownik może dodawać, przeglądać, edytować oraz usuwać kategorie.

## 21. Podsumowanie
Projekt spełnia założenia prostej aplikacji internetowej opartej o framework Laravel.
Aplikacja wykorzystuje relacyjną bazę danych, migracje, modele, kontrolery, widoki Blade, formularze, walidację danych, relacje między tabelami oraz operacje CRUD.
Projekt może być dalej rozwijany o dodatkowe funkcje, takie jak logowanie użytkowników, wypożyczenia książek, raporty lub filtrowanie danych.
