# Temat: Adopcja zwierząt

## Uwagi wstępne

- Oceniane 0/max
- Możesz korzystać tylko z:
  - dokumentacji w3schools lub mozilla
  - terminala mysql (pracuj na root hasło ServBay.dev)
    `/Applications/ServBay/bin/mysql`
- Inne strony / Niesamodzielność => dziękuję, 0p

Na lokalnym serwerze `/Applications/ServBay/www/servbay/TWOJ_FOLDER`:

- utwórz folder postaci `KlasaGrupa_Nazwisko_Imie_Sprawdzian` np. `4Ia1_Kulka_Alojzy_Sprawdzian`
- w nim umieszczasz pliki
- w przeglądarce "localhost" to -> `https://servbay.host/TWOJ_FOLDER`

**WSZYSTKIE POLECENIA SQL (zad. 1,2,3) ZAPISUJ W PLIKU TEKSTOWYM `polecenia.sql`**

---

## Treść zadania

### [0.5p] 1. Utwórz bazę danych `schronisko`.

### [1p] 2. W bazie utwórz dwie tabele

**a) `gatunki`:**

- `id` – int, klucz główny, AUTO_INCREMENT
- `nazwa` – tekst (np. Pies, Kot, Królik, Inne)

**b) `zwierzeta`:**

- `id` – int, klucz główny, AUTO_INCREMENT
- `imie` – varchar (max 50 znaków)
- `wiek` – liczba całkowita (w latach)
- `id_gatunku` – liczba całkowita (klucz obcy, wskazuje na `gatunki.id` -> patrz uwaga poniżej)
- `data_przyjecia` – date (data przyjęcia do schroniska)
- `opis` – tekst (max 255 znaków)
- `status` – enum ("nowe", "zarezerwowane", "adoptowane")

> **Uwaga:** Klucz obcy można dodać np. tak:
>
> ```sql
> ALTER TABLE zwierzeta
> ADD CONSTRAINT fk_gatunek FOREIGN KEY (id_gatunek) REFERENCES gatunki(id);
> ```
>
> `fk_gatunek` to tylko przykładowa nazwa ograniczenia (constraint).
> Możesz użyć dowolnej własnej nazwy, np. `fk_zwierzeta_gatunek`.

### [1p] 3. Wstaw dane testowe

- minimum 4 gatunki,
- minimum 10 zwierząt (z różnymi gatunkami i różnymi statusami),
- użyć co najmniej jednej funkcji tekstowej (np. `UPPER()`, `CONCAT()`) oraz jednej funkcji daty (np. `CURDATE()`).

### [max 1.5p] 4. Utwórz stronę `index.php`, która:

- łączy się z bazą danych,
- pobiera dane z tabel `zwierzeta` i `gatunki`
- wyświetla dane w tabeli HTML o kolumnach:
  `Imię | Gatunek | Wiek | Data przyjęcia | Opis | Status`

> uwaga: nazwa gatunku pobrana "z relacji" (0.5p)

### [1p] 5. Dodaj możliwość filtrowania po imieniu lub opisie (tekstowo)

Na górze strony umieść formularz z polem tekstowym.
Po wpisaniu fragmentu tekstu (np. "biały") i kliknięciu "Szukaj" wyświetl tylko te rekordy, w których imię lub opis zawiera podany tekst (nawet w środku).

### [1p] 6. Dodaj możliwość sortowania po kolumnie "Data przyjęcia"

- Po kliknięciu w nagłówek kolumny "Data przyjęcia" zmieniaj sposób sortowania:
  - pierwszy klik – rosnąco (najstarsze → najnowsze)
  - drugi klik – malejąco (najnowsze → najstarsze)
  - itd. (naprzemiennie)
- Sortowanie ma działać razem z filtrowaniem (o ile zrobione).

### [1p] 7. Dodaj formularz umożliwiający dodanie nowego gatunku do tabeli gatunki

- formularz z jednym polem tekstowym "Nazwa gatunku" i przyciskiem "Dodaj",
- po wysłaniu formularza wstaw nowy rekord do tabeli gatunki,
- po dodaniu wyświetl komunikat "Dodano nowy gatunek!"

> uwaga: nie przejmuj się bezpieczeństwem wysłanych danych specialchars/binding/inne (chyba, że chcesz - czas)

### [1p] 8. Dodaj możliwość zmiany statusu zwierzęcia

- przy każdym wierszu, który ma status "nowe" lub "zarezerwowane", dodaj przycisk:
  - "Zarezerwuj" – zmienia status z "nowe" na "zarezerwowane"
  - "Adoptuj" – zmienia status z "zarezerwowane" na "adoptowane"
- zmiana odbywa się poprzez UPDATE w bazie danych
- po odświeżeniu strony widoczny jest nowy status.

### [1p] 9. Dodaj możliwość grupowego usuwania zwierząt

- przy każdym wierszu umieść checkbox,
- nad tabelą umieść przycisk "Usuń zaznaczone",
- po zatwierdzeniu usuń wszystkie zaznaczone rekordy z bazy.

---

## Czynności "po"

Utwórz dump bazy schronisko (tu na Pulpicie):

```bash
/Applications/ServBay/bin/mysqldump schronisko -u root -p > /Users/xxxx/Desktop/dump.sql
```

W folderze powinny być pliki:

- `index.php`,
- `polecenia.sql`,
- `dump.sql`

Następnie:

- spakuj folder zip'em (RMB -> kompresuj)
- wejdź na stronę mendela.pl/upload
  - hasło: {podane_na_ekranie}
- "upuść" zip
- potwierdź odebranie, po czym możesz iść odpocząć
