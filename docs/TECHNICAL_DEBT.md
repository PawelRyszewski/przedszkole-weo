# Otwarte kwestie przed wdrożeniem

- Stopka zachowanej strony głównej podaje ul. Nadarzyńską 15 i telefon +48 22 755 30 20. Podstrona Kontakt w serwisie źródłowym podaje ul. Kopernika 15a i telefon 22 724 05 75. Różnią się również adresy e-mail. Właściwe dane do jednej, spójnej publikacji wymagają potwierdzenia przez właściciela.
- Szablon zawiera komunikaty historyczne, m.in. rekrutację 2025/2026. Pozostawiono je zgodnie z ustaleniem o zachowaniu treści strony głównej. Ważne informacje można zaktualizować w panelu.
- Weryfikacja importu obejmuje publiczne adresy osiągalne z odnośników na stronie, ponieważ źródło nie udostępnia mapy. Niedostępnych publicznie stron ani rekordów pozostawionych poza nawigacją nie można ustalić ze źródła HTML.
- Formularz kontaktowy starego serwisu miał własny mechanizm dostarczania. Nowa podstrona Kontakt zawiera przeniesione dane i odnośniki do telefonu i poczty. Wysyłka i odzyskiwanie hasła wymagające SMTP nie były testowane.
- Dołączony Smarty działa z PHP 8.4, które raportuje ostrzeżenia o przestarzałych deklaracjach. Pakiet korzysta z istniejącego mechanizmu logowania i nie ingeruje w bibliotekę.
