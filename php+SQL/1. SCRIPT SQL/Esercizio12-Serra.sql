Scuola-- Cisera Federico 5DIT - 07/04/2026
-- MODELLO LOGICO
-- Utenti (CodUtente, Nome, Cognome, Mail, Password, Stipendio, Tipo(Cliente, Admin) )
-- Piante (CodPianta, FK_Dipendente, Nome_Comune, Nome_Scientifico, Costo, Quantita_Disponibile, Tipo(Interno, Esterno) )
-- Ordini (CodOrdine, FK_Cliente, Data )
-- DettagliOrdini (CodDettaglio, FK_Ordine, FK_Piante, Quantita )

CREATE DATABASE IF NOT EXISTS Scuola;
USE Scuola;

DROP TABLE IF EXISTS DettagliOrdini;
DROP TABLE IF EXISTS Ordini;
DROP TABLE IF EXISTS Piante;
DROP TABLE IF EXISTS Utenti;

-- Creazione Tabelle
CREATE TABLE Utenti (
	CodUtente INTEGER AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(20) NOT NULL,
	Cognome NVARCHAR(20) NOT NULL,
	Email NVARCHAR(50) NOT NULL,
	Password NVARCHAR(100) NOT NULL,
	Stipendio DECIMAL(7,2) CHECK (Stipendio > 0),
	Tipo ENUM("Cliente", "Dipendente") DEFAULT "Cliente" NOT NULL
)ENGINE=INNODB;

CREATE TABLE Piante (
	CodPianta INTEGER AUTO_INCREMENT PRIMARY KEY,
	FK_Dipendente INTEGER NOT NULL,
	Nome_Comune NVARCHAR(50) NOT NULL,
	Nome_Scientifico NVARCHAR(50) NOT NULL,
	Costo DECIMAL(7,2) CHECK (Costo > 0) NOT NULL,
	Quantita_Disponibile SMALLINT UNSIGNED CHECK (Quantita_Disponibile > 0) DEFAULT 1,
	Tipo ENUM("Interno", "Esterno") NOT NULL
)ENGINE=INNODB;

ALTER TABLE Piante
	ADD FOREIGN KEY (FK_Dipendente) REFERENCES Utenti(CodUtente);

CREATE TABLE Ordini (
	CodOrdine INTEGER AUTO_INCREMENT PRIMARY KEY,
	FK_Cliente INTEGER NOT NULL,
	Data TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
)ENGINE=INNODB;

ALTER TABLE Ordini
	ADD FOREIGN KEY (FK_Cliente) REFERENCES Utenti(CodUtente);
	
CREATE TABLE DettagliOrdini (
	CodDettaglio INTEGER AUTO_INCREMENT PRIMARY KEY,
	FK_Ordine INTEGER NOT NULL,
	FK_Piante INTEGER NOT NULL,
	Quantita SMALLINT UNSIGNED CHECK (Quantita > 0) DEFAULT 1 NOT NULL
)ENGINE=INNODB;

ALTER TABLE DettagliOrdini
	ADD FOREIGN KEY (FK_Ordine) REFERENCES Ordini(CodOrdine),
	ADD FOREIGN KEY (FK_Piante) REFERENCES Piante(CodPianta);

-- Inserimento dati di prova
-- 3 Clienti
INSERT INTO Utenti (Nome, Cognome, Email, Password, Stipendio, Tipo) VALUES 
	('Luigi', 'Bianchi', 'luigi.b@mail.com', 'pwd123', 1500.00, 'Cliente'),
	('Marco', 'Verdi', 'marco.v@mail.com', 'pwd456', 1800.00, 'Cliente'),
	('Sara', 'Neri', 'sara.n@mail.com', 'pwd789', 2000.00, 'Cliente');

-- 3 Dipendenti
INSERT INTO Utenti (Nome, Cognome, Email, Password, Stipendio, Tipo) VALUES 
	('Paolo', 'Rossi', 'p.rossi@vivaio.it', 'admin01', 2500.00, 'Dipendente'),
	('Anna', 'Gialli', 'a.gialli@vivaio.it', 'admin02', 2400.00, 'Dipendente'),
	('Luca', 'Viola', 'l.viola@vivaio.it', 'admin03', 2350.00, 'Dipendente');

-- 5 Piante
INSERT INTO Piante (FK_Dipendente, Nome_Comune, Nome_Scientifico, Costo, Quantita_Disponibile, Tipo) VALUES 
	(4, 'Orchidea Phalaenopsis', 'Phalaenopsis amabilis', 25.50, 10, 'Interno'),
	(4, 'Orchidea Cymbidium', 'Cymbidium spp', 35.00, 5, 'Interno'),
	(5, 'Ficus', 'Ficus benjamina', 45.00, 12, 'Interno'),
	(6, 'Lavanda', 'Lavandula angustifolia', 12.00, 50, 'Esterno'),
	(6, 'Ulivo', 'Olea europaea', 85.00, 8, 'Esterno');

-- 5 Finti Ordini
INSERT INTO Ordini (FK_Cliente, Data) VALUES 
	(1, '2024-05-20 10:30:00'), -- Ordine Luigi Bianchi
	(2, '2026-03-14 15:45:00'), -- Ordine per Query 4
	(3, '2026-03-14 09:00:00'), -- Ordine per Query 10
	(1, '2024-12-12 18:20:00'), -- Ordine costoso 2024
	(2, '2026-04-01 11:00:00');

-- Dettagli casuali
INSERT INTO DettagliOrdini (FK_Ordine, FK_Piante, Quantita) VALUES 
	(1, 1, 2),
	(2, 1, 1), -- Comprata da Paolo Rossi il 14/03
	(2, 3, 1),
	(3, 4, 10),
	(4, 5, 2); -- Ordine costoso 2024

-- Select
-- 1		Determinare il nome comune di tutte le piante da interno
SELECT Nome_Comune
FROM Piante
WHERE Tipo LIKE "Interno";

-- 2    Determinare il nome e il cognome dei dipendenti che seguono tutti i tipi di "Orchidea"
SELECT Nome, Cognome
FROM Utenti AS u
JOIN Piante AS p ON p.FK_Dipendente = u.CodUtente
WHERE p.Nome_Comune LIKE "%Orchidea%"
GROUP BY p.FK_Dipendente;

-- 3    Determinare il numero di dipendenti che seguono piante da esterno
SELECT COUNT(DISTINCT FK_Dipendente) AS TotaleDipendentiEsterno
FROM Piante
WHERE Tipo LIKE "Esterno";

-- 4    [*] Determinare il nome e il cognome dei clienti e la relativa pianta (NomeComune) 
--				che hanno comprato il 14/03/2026 da "Paolo Rossi".
SELECT Nome, Cognome, Nome_Scientifico
FROM Ordini AS o
JOIN Utenti AS u ON u.CodUtente = o.FK_Cliente
JOIN Piante AS p ON p.CodPianta IN (
		SELECT DISTINCT CodPianta
	   	FROM DettagliOrdini AS d
		JOIN Piante AS p ON p.CodPianta = d.FK_Piante
		WHERE p.FK_Dipendente = (	
		  	SELECT CodUtente
			FROM Utenti
			WHERE Nome LIKE "Paolo" AND Cognome LIKE "Rossi"
		)
	)
WHERE Data LIKE "2026-03-14%" AND o.CodOrdine IN (
	SELECT FK_Ordine
	FROM DettagliOrdini AS d
	JOIN Piante AS p ON p.CodPianta = d.FK_Piante
	WHERE p.FK_Dipendente = (	
		SELECT CodUtente
		FROM Utenti
		WHERE Nome LIKE "Paolo" AND Cognome LIKE "Rossi"
	)
)

-- 5    Determinare la data dell'ordine più costoso effettuato nel 2024.
SELECT Data
FROM Ordini AS o
WHERE Data LIKE "2024%" AND o.CodOrdine = (
	SELECT FK_Ordine
	FROM DettagliOrdini AS d
	JOIN Piante AS p ON p.CodPianta = d.FK_Piante
	GROUP BY FK_Ordine
	ORDER BY SUM(d.Quantita * p.Costo) DESC
	LIMIT 1
);

-- 6    Determinare la media dei costi delle piante da interno e da esterno.
SELECT FLOOR(AVG(Costo)) AS MediaCosto, Tipo
FROM Piante AS p
GROUP BY Tipo; 

-- 7    [*] Determinare la lista degli ordini, indicando nome e cognome del cliente, costo totale dell'ordine e data.
SELECT u.Nome, u.Cognome, o.Data, SUM(d.Quantita * p.Costo) AS CostoTotaleOrdine
FROM Utenti AS u
JOIN Ordini AS o ON o.FK_Cliente = u.CodUtente
JOIN DettagliOrdini AS d ON d.FK_Ordine = o.CodOrdine
JOIN Piante p ON p.CodPianta = d.FK_Piante
GROUP BY u.Nome, u.Cognome, o.Data, o.CodOrdine;

-- 8    [*] Determinare la lista dei dipendenti, ordinata in base al numero di dipendenti che hanno assistito
--          nell'acquisto in senso decrescente.
-- 9    Rimuovere i dati di tutti gli ordini effettuati da "Luigi Bianchi".
-- 10   [*] Effettuare un restock degli ordini effettuati in data 14/03/2026 (Per ogni pianta ordinata,
--          aumentare la quantità di un valore pari al numero di piante uguali ordinate).	 		