# Baza samochodów

Aplikacja webowa w PHP i MySQL do przeglądania i uzupełniania bazy samochodów. Pozwala filtrować i sortować modele według marki, segmentu, silnika, skrzyni biegów, paliwa i rocznika oraz dodawać nowe dane krok po kroku: od koncernu po gotowy model.

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-InnoDB-4479A1?logo=mysql&logoColor=white)

## Funkcje

- **Wyszukiwarka aut** (`index.php`) – filtry: marka, segment, skrzynia biegów, rodzaj paliwa, zakres pojemności silnika (cm³) i zakres rocznika.
- **Sortowanie** – marka A → Z / Z → A, moc rosnąco / malejąco, najnowsze / najstarsze.
- **Kreator dodawania danych w 5 krokach** – koncern → marka → platforma → silnik → auto. Każdy krok wyświetla aktualną zawartość tabeli i podpowiada, co dodać dalej.
- **Walidacja i komunikaty** – kontrola wymaganych pól oraz czytelne komunikaty o powodzeniu lub błędzie zapisu.
- **Bezpieczne zapytania** – wszystkie zapytania z danymi od użytkownika korzystają z przygotowanych zapytań (`mysqli_prepare`), a wyjście jest escapowane (`htmlspecialchars`).
- **Responsywny interfejs** – własny arkusz stylów, tabele przewijane w poziomie na małych ekranach.

## Model danych

Baza `auto` składa się z 9 tabel połączonych kluczami obcymi.

```mermaid
erDiagram
    KONCERN  ||--o{ MARKA     : "jest właścicielem"
    KONCERN  ||--o{ PLATFORMA : "tworzy"
    KONCERN  ||--o{ SILNIK    : "produkuje"
    KLASA    ||--o{ MARKA     : "klasyfikuje"
    KLASA    ||--o{ PLATFORMA : "klasyfikuje"
    KLASA    ||--o{ MODEL     : "klasyfikuje"
    PALIWO   ||--o{ SILNIK    : "zasila"
    MARKA    ||--o{ MODEL     : "ma"
    SEGMENT  ||--o{ MODEL     : "określa"
    SILNIK   ||--o{ MODEL     : "napędza"
    SKRZYNIA_BIEGOW ||--o{ MODEL : "stosowana w"
    PLATFORMA ||--o{ MODEL    : "bazuje na"
```

Dołączony zrzut (`baza/auto.sql`) zawiera dane startowe: 13 koncernów, 30 marek, 26 platform, 27 silników, 28 modeli oraz słowniki (4 klasy, 7 segmentów, 4 rodzaje paliwa, 2 typy skrzyni biegów).

## Wymagania

- PHP 7.4 lub nowszy (kod używa funkcji strzałkowych i operatora spread)
- MySQL lub MariaDB (zrzut wygenerowano na MariaDB 10.4)
- Serwer WWW, np. [XAMPP](https://www.apachefriends.org/)

## Instalacja

1. Uruchom Apache i MySQL (np. w panelu XAMPP).
2. W phpMyAdmin utwórz bazę `auto` i zaimportuj do niej plik `baza/auto.sql`.
3. Skopiuj folder projektu do katalogu `htdocs`.
4. Sprawdź dane połączenia w `includes/db.php`. Domyślnie: host `127.0.0.1`, użytkownik `root`, puste hasło, baza `auto`.
5. Otwórz w przeglądarce `http://localhost/<nazwa-folderu>/index.php`.
6. *(opcjonalnie)* Dodaj plik `logo.png` do głównego folderu, aby pokazać logo w nagłówku.

> Konfiguracja z użytkownikiem `root` bez hasła jest przeznaczona wyłącznie do pracy lokalnej. Na serwerze publicznym utwórz dedykowanego użytkownika bazy z ograniczonymi uprawnieniami.

## Struktura projektu

```
.
├── index.php                      # wyszukiwarka: filtry, sortowanie, tabela wyników
├── baza/
│   └── auto.sql                   # schemat i dane startowe
├── includes/
│   ├── db.php                     # połączenie z bazą i funkcje pomocnicze (zapytania, selecty, tabele)
│   ├── header.php                 # wspólny nagłówek i nawigacja
│   └── footer.php                 # wspólna stopka
├── podstrony/
│   ├── dodaj_auto_koncern.php     # krok 1 z 5
│   ├── dodaj_auto_marka.php       # krok 2 z 5
│   ├── dodaj_auto_platforma.php   # krok 3 z 5
│   ├── dodaj_auto_silnik.php      # krok 4 z 5
│   └── dodaj_auto_auto.php        # krok 5 z 5
└── style/
    └── styl1.css                  # style aplikacji
```

## Autor

Adrian Węglarz
