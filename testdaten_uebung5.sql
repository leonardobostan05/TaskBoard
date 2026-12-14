
INSERT INTO `boards` (`board`) VALUES
('Allgemeine Todos'),
('Schwerwiegende Porta Todos'),
('Haushalt Todos');

INSERT INTO `spalten` (`boardsid`, `sortid`, `spalte`, `spaltenbeschreibung`) VALUES
(1, 1, 'Offen', 'Noch nicht begonnen'),
(1, 2, 'In Arbeit', 'Wird gerade bearbeitet'),
(1, 3, 'Erledigt', 'Fertig'),
(2, 1, 'Offen', 'Noch nicht begonnen'),
(3, 1, 'Offen', 'Noch nicht begonnen');

INSERT INTO `taskarten` (`taskart`, `taskartenicon`) VALUES
('Aufgabe', 'fa-solid fa-list-check'),
('Termin', 'fa-solid fa-calendar'),
('Einkauf', 'fa-solid fa-cart-shopping');

INSERT INTO `tasks` (`personenid`, `taskartenid`, `spaltenid`, `sortid`, `tasks`, `erstelldatum`, `erinnerungsdatum`, `erinnerung`, `notizen`, `erledigt`, `geloescht`) VALUES
(1, 1, 1, 1, 'Übung 5 abgeben', '2026-12-14', '2027-01-18 12:00:00', 1, 'ZIP in StudIP hochladen', 0, 0),
(2, 2, 2, 1, 'Zahnarzt', '2026-12-14', '2026-12-20 09:30:00', 1, 'Karte nicht vergessen', 0, 0),
(1, 1, 4, 1, 'Porta reparieren', '2026-12-14', '2026-12-31 18:00:00', 0, 'Viel Glück!', 0, 0),
(2, 3, 5, 1, 'Milch kaufen', '2026-12-14', '2026-12-15 17:00:00', 0, '', 0, 0),
(1, 1, 3, 1, 'Datenbank anlegen', '2026-12-01', '2026-12-02 10:00:00', 0, '', 1, 0);
