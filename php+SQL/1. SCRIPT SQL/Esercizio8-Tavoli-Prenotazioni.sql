-- Cisera Federico 5DIT 24/03/2026
-- MODELLO LOGICO = 
	-- Clienti(CodCliente, Nome, Cognome, Telefono, Email)
	-- Tavoli(CodTavolo, Numero, PostiDisponibili, Aperto)
	-- Prenotazioni(CodCliente, CodTavolo, DataPrenotazione)

-- Creazione del database
DROP DATABASE IF EXISTS PrenotazioniRistorante;
CREATE DATABASE PrenotazioniRistorante;
USE PrenotazioniRistorante;

DROP TABLE IF EXISTS Prenotazioni;
DROP TABLE IF EXISTS Clienti;
DROP TABLE IF EXISTS Tavoli;

-- Creazione della tabella Clienti
CREATE TABLE Clienti (
  CodCliente INTEGER NOT NULL PRIMARY KEY AUTO_INCREMENT,
  Nome VARCHAR(100) NOT NULL,
  Cognome VARCHAR(100) NOT NULL,
  Telefono VARCHAR(20) NOT NULL,
  Email VARCHAR(100)
) ENGINE = InnoDB;

-- Creazione della tabella Tavoli
CREATE TABLE Tavoli (
  CodTavolo INTEGER NOT NULL PRIMARY KEY AUTO_INCREMENT,
  Numero INTEGER NOT NULL,
  PostiDisponibili INTEGER NOT NULL,
  Aperto ENUM("Si", "No") NOT NULL
) ENGINE = InnoDB;

-- Creazione della tabella Prenotazioni
CREATE TABLE Prenotazioni (
  CodCliente INTEGER NOT NULL,
  CodTavolo INTEGER NOT NULL,
  DataPrenotazione INTEGER
) ENGINE = InnoDB;

ALTER TABLE Clienti
ADD UNIQUE(Nome, Cognome);

ALTER TABLE Prenotazioni
ADD PRIMARY KEY (CodCliente, CodTavolo, DataPrenotazione);

ALTER TABLE Prenotazioni
ADD FOREIGN KEY (CodCliente) REFERENCES Clienti(CodCliente)
ON DELETE NO ACTION
ON UPDATE CASCADE;

ALTER TABLE Prenotazioni
ADD FOREIGN KEY (CodTavolo) REFERENCES Tavoli(CodTavolo)
ON DELETE NO ACTION
ON UPDATE CASCADE;

INSERT INTO Clienti (Nome, Cognome, Telefono, Email)
VALUES
	('Mario', 'Rossi', '5551234567', 'mario@example.com'),
	('Laura', 'Bianchi', '5559876543', 'laura@example.com'),
	('Luigi', 'Verdi', '5554567890', 'luigi@example.com'),
	('Anna', 'Giallo', '5552345678', 'anna@example.com'),
	('Sara', 'Neri', '5558765432', 'sara@example.com'),
	('Marco', 'Viola', '5553456789', 'marco@example.com'),
	('Elena', 'Marrone', '5557654321', 'elena@example.com'),
	('Giovanni', 'Rosa', '5554321098', 'giovanni@example.com'),
	('Chiara', 'Blu', '5556789012', 'chiara@example.com'),
	('Paolo', 'Arancio', '5552109876', 'paolo@example.com'),
	('Simona', 'Rosso', '5555432109', 'simona@example.com'),
	('Paolo', 'Verde', '5556789456', 'paolo@example.com'),
	('Giovanna', 'Gialli', '5559876543', 'giovanna@example.com'),
	('Francesco', 'Bianchi', '5552345678', 'francesco@example.com'),
	('Carla', 'Nera', '5558765432', 'carla@example.com'),
	('Antonio', 'Viola', '5554567890', 'antonio@example.com'),
	('Roberto', 'Rosa', '5553210987', 'roberto@example.com'),
	('Elisa', 'Blu', '5557890123', 'elisa@example.com'),
	('Fabio', 'Arancio', '5552109876', 'fabio@example.com'),
	('Valeria', 'Marrone', '5556543210', 'valeria@example.com'),
	('Alessandro', 'Rosa', '5554321098', 'alessandro@example.com'),
	('Silvia', 'Blu', '5558901234', 'silvia@example.com'),
	('Federico', 'Arancio', '5551098765', 'federico@example.com'),
	('Veronica', 'Gialli', '5555432109', 'veronica@example.com'),
	('Stefano', 'Verde', '5556789456', 'stefano@example.com'),
	('Martina', 'Rossa', '5559876543', 'martina@example.com'),
	('Andrea', 'Bianchi', '5552345678', 'andrea@example.com'),
	('Giulia', 'Nera', '5558765432', 'giulia@example.com'),
	('Luca', 'Viola', '5554567890', 'luca@example.com'),
	('Lorenzo', 'Marrone', '5553210987', 'lorenzo@example.com'),
	('Camilla', 'Rosa', '5556789012', 'camilla@example.com'),
	('Davide', 'Blu', '5558901234', 'davide@example.com'),
	('Valentina', 'Arancio', '5554321098', 'valentina@example.com'),
	('Riccardo', 'Verde', '5555678901', 'riccardo@example.com'),
	('Eleonora', 'Rossa', '5557890123', 'eleonora@example.com'),
	('Gabriele', 'Gialli', '5559012345', 'gabriele@example.com'),
	('Beatrice', 'Nera', '5551234567', 'beatrice@example.com'),
	('Filippo', 'Viola', '5554567890', 'filippo@example.com'),
	('Cristina', 'Marrone', '5557890123', 'cristina@example.com'),
	('Fabrizio', 'Rosa', '5550987654', 'fabrizio@example.com'),
	('Serena', 'Blu', '5554321098', 'serena@example.com'),
	('Simone', 'Arancio', '5557654321', 'simone@example.com'),
	('Giorgia', 'Gialli', '5559012345', 'giorgia@example.com'),
	('Tommaso', 'Bianchi', '5550987654', 'tommaso@example.com'),
	('Matilde', 'Nera', '5554321098', 'matilde@example.com'),
	('Samuele', 'Viola', '5557654321', 'samuele@example.com'),
	('Stefania', 'Marrone', '5550987654', 'stefania@example.com'),
	('Ludovica', 'Rosa', '5554321098', 'ludovica@example.com'),
	('Daniele', 'Blu', '5557654321', 'daniele@example.com'),
	('Marta', 'Arancio', '5550987654', 'marta@example.com'),
	('Pietro', 'Gialli', '5554321098', 'pietro@example.com'),
	('Valerio', 'Verde', '5555678901', 'valerio@example.com'),
	('Sofia', 'Bianchi', '5552345678', 'sofia@example.com'),
	('Alice', 'Nera', '5558765432', 'alice@example.com'),
	('Giacomo', 'Viola', '5554567890', 'giacomo@example.com'),
	('Martina', 'Marrone', '5553210987', 'martina@example.com'),
	('Alessia', 'Rosa', '5556789012', 'alessia@example.com'),
	('Gabriel', 'Blu', '5558901234', 'gabriel@example.com'),
	('Nicole', 'Arancio', '5554321098', 'nicole@example.com'),
	('Leonardo', 'Verde', '5555678901', 'leonardo@example.com'),
	('Aurora', 'Bianchi', '5552345678', 'aurora@example.com');
	
INSERT INTO Tavoli (Numero, PostiDisponibili, Aperto)
VALUES
	(1, 4, "Si"),
	(2, 2, "Si"),
	(3, 6, "Si"),
	(4, 4, "Si"),
	(5, 8, "Si"),
	(6, 2, "Si"),
	(7, 6, "Si"),
	(8, 4, "Si"),
	(9, 4, "Si"),
	(10, 6, "Si"),
	(11, 4, "Si"),
	(12, 2, "Si"),
	(13, 6, "Si"),
	(14, 4, "Si"),
	(15, 8, "Si"),
	(16, 2, "Si"),
	(17, 6, "Si"),
	(18, 4, "Si"),
	(19, 4, "Si"),
	(20, 6, "Si"),
	(21, 2, "Si"),
	(22, 4, "Si"),
	(23, 6, "Si"),
	(24, 8, "Si"),
	(25, 4, "Si"),
	(26, 4, "Si"),
	(27, 6, "Si"),
	(28, 2, "Si"),
	(29, 4, "Si"),
	(30, 6, "Si"),
	(31, 4, "Si"),
	(32, 2, "Si"),
	(33, 6, "Si"),
	(34, 4, "Si"),
	(35, 8, "Si"),
	(36, 2, "Si"),
	(37, 6, "Si"),
	(38, 4, "Si"),
	(39, 4, "Si"),
	(40, 6, "Si"),
	(41, 2, "Si"),
	(42, 4, "Si"),
	(43, 6, "Si"),
	(44, 8, "Si"),
	(45, 4, "Si"),
	(46, 4, "Si"),
	(47, 6, "Si"),
	(48, 2, "Si"),
	(49, 4, "Si"),
	(50, 6, "Si"),
	(51, 4, "Si"),
	(52, 8, "Si"),
	(53, 2, "Si"),
	(54, 6, "Si"),
	(55, 4, "Si"),
	(56, 4, "Si"),
	(57, 6, "Si"),
	(58, 2, "Si"),
	(59, 4, "Si"),
	(60, 6, "Si");

INSERT INTO Prenotazioni (CodCliente, CodTavolo, DataPrenotazione)
VALUES
    (37, 36, FLOOR(RAND() * 1000000)),
    (24, 15, FLOOR(RAND() * 1000000)),
    (8, 2, FLOOR(RAND() * 1000000)),
    (16, 11, FLOOR(RAND() * 1000000)),
    (30, 29, FLOOR(RAND() * 1000000)),
    (13, 9, FLOOR(RAND() * 1000000)),
    (21, 17, FLOOR(RAND() * 1000000)),
    (27, 23, FLOOR(RAND() * 1000000)),
    (33, 35, FLOOR(RAND() * 1000000)),
    (10, 18, FLOOR(RAND() * 1000000)),
    (20, 34, FLOOR(RAND() * 1000000)),
    (5, 25, FLOOR(RAND() * 1000000)),
    (32, 31, FLOOR(RAND() * 1000000)),
    (3, 7, FLOOR(RAND() * 1000000)),
    (14, 12, FLOOR(RAND() * 1000000)),
    (28, 19, FLOOR(RAND() * 1000000)),
    (4, 26, FLOOR(RAND() * 1000000)),
    (22, 6, FLOOR(RAND() * 1000000)),
    (1, 4, FLOOR(RAND() * 1000000)),
    (9, 14, FLOOR(RAND() * 1000000)),
    (25, 30, FLOOR(RAND() * 1000000)),
    (11, 32, FLOOR(RAND() * 1000000)),
    (35, 21, FLOOR(RAND() * 1000000)),
    (17, 13, FLOOR(RAND() * 1000000)),
    (6, 5, FLOOR(RAND() * 1000000)),
    (2, 27, FLOOR(RAND() * 1000000)),
    (19, 33, FLOOR(RAND() * 1000000)),
    (26, 3, FLOOR(RAND() * 1000000)),
    (12, 10, FLOOR(RAND() * 1000000)),
    (31, 22, FLOOR(RAND() * 1000000)),
    (7, 8, FLOOR(RAND() * 1000000)),
    (23, 16, FLOOR(RAND() * 1000000)),
    (15, 24, FLOOR(RAND() * 1000000)),
    (36, 37, FLOOR(RAND() * 1000000)),
    (18, 1, FLOOR(RAND() * 1000000)),
    (34, 20, FLOOR(RAND() * 1000000)),
	(37, 36, FLOOR(RAND() * 1000000)),
    (24, 15, FLOOR(RAND() * 1000000)),
    (8, 2, FLOOR(RAND() * 1000000)),
    (16, 11, FLOOR(RAND() * 1000000)),
    (30, 29, FLOOR(RAND() * 1000000)),
    (13, 9, FLOOR(RAND() * 1000000)),
    (21, 17, FLOOR(RAND() * 1000000)),
    (27, 23, FLOOR(RAND() * 1000000)),
    (33, 35, FLOOR(RAND() * 1000000)),
    (10, 18, FLOOR(RAND() * 1000000)),
    (20, 34, FLOOR(RAND() * 1000000)),
    (5, 25, FLOOR(RAND() * 1000000)),
    (32, 31, FLOOR(RAND() * 1000000)),
    (3, 7, FLOOR(RAND() * 1000000)),
    (14, 12, FLOOR(RAND() * 1000000)),
    (28, 19, FLOOR(RAND() * 1000000)),
    (4, 26, FLOOR(RAND() * 1000000)),
    (22, 6, FLOOR(RAND() * 1000000)),
    (1, 4, FLOOR(RAND() * 1000000)),
    (9, 14, FLOOR(RAND() * 1000000)),
    (25, 30, FLOOR(RAND() * 1000000)),
    (11, 32, FLOOR(RAND() * 1000000)),
    (35, 21, FLOOR(RAND() * 1000000)),
    (17, 13, FLOOR(RAND() * 1000000)),
    (6, 5, FLOOR(RAND() * 1000000)),
    (2, 27, FLOOR(RAND() * 1000000)),
    (19, 33, FLOOR(RAND() * 1000000)),
    (26, 3, FLOOR(RAND() * 1000000)),
    (12, 10, FLOOR(RAND() * 1000000)),
    (31, 22, FLOOR(RAND() * 1000000)),
    (7, 8, FLOOR(RAND() * 1000000)),
    (23, 16, FLOOR(RAND() * 1000000)),
    (15, 24, FLOOR(RAND() * 1000000)),
    (36, 37, FLOOR(RAND() * 1000000)),
    (18, 1, FLOOR(RAND() * 1000000)),
    (34, 20, FLOOR(RAND() * 1000000)),
    (29, 28, FLOOR(RAND() * 1000000));
    
-- QUERY
-- Determinare il numero di clienti registrati
   SELECT COUNT(*) AS NClienti
   FROM Clienti;
    
-- Determinare il numero di tavoli all’aperto e al chiuso
-- Uso delle funzioni di aggregazione (GROUP BY)
	SELECT Aperto, COUNT(*) AS NTavoli
   FROM Tavoli 
   GROUP BY Aperto;

-- Determinare il numero medio di posti disponibili nei tavoli all’aperto
	SELECT FLOOR(AVG(PostiDisponibili)) AS NMedioPosti
   FROM Tavoli
   WHERE Aperto="Si";
    
-- Determinare il numero di prenotazioni effettuate da ogni cliente
	SELECT CodCliente, COUNT(*) as NPrenotazioni
   FROM Prenotazioni
   GROUP BY CodCliente;
    
-- Determinare quante volte è stato prenotato il tavolo 98
	SELECT COUNT(*) AS NPrenotazioni
   FROM Prenotazioni AS p
   JOIN Tavoli AS t 
	 	ON t.CodTavolo = p.CodTavolo
	WHERE t.Numero = 98;
    
-- Determinare i tavoli che sono stati prenotati almeno una volta
	SELECT DISTINCT t.Numero
   FROM Prenotazioni AS p
	JOIN Tavoli AS t
		ON t.CodTavolo = p.CodTavolo;
    
-- Determinare il numero di clienti hanno effettuato più di due prenotazioni
	SELECT COUNT(*) AS NClienti
   FROM (
		SELECT CodCliente, COUNT(*) AS NPrenotazioni
		FROM Prenotazioni
		GROUP BY CodCliente
		HAVING NPrenotazioni > 2 
	) AS t;
	
-- Determinare il nome dei clienti che hanno effettuato almeno due prenotazioni
	SELECT c.Nome, c.Cognome
	FROM (
		SELECT CodCliente, COUNT(*) AS NPrenotazioni
		FROM Prenotazioni
		GROUP BY CodCliente
		HAVING NPrenotazioni >= 2	
	) AS t
	JOIN Clienti AS c
		ON c.CodCliente = t.CodCliente;
    
-- Determinare il nome e cognome di clienti che hanno effettuato il maggior numero di prenotazioni al tavolo 7
	SELECT c.Nome, c.Cognome, t1.NPrenotazioni
   FROM (
		SELECT CodCliente, COUNT(*) AS NPrenotazioni 
		FROM Prenotazioni AS p
		JOIN Tavoli AS t
			ON t.CodTavolo = p.CodTavolo
		WHERE t.Numero = 7
      GROUP BY CodCliente
    ) AS t1
    JOIN Clienti AS c
		ON c.CodCliente = t1.CodCliente
	WHERE t1.NPrenotazioni = (
		SELECT MAX(NPrenotazioni) AS NMaxPrenotazioni
      FROM (
			SELECT COUNT(*) AS NPrenotazioni
			FROM Prenotazioni AS p
			JOIN Tavoli AS t 
				ON t.CodTavolo = p.CodTavolo
			WHERE t.Numero = 7
			GROUP BY CodCliente
        ) AS t2
    );

-- Determinare i tavoli che sono stati prenotati da almeno tre clienti diversi
SELECT Numero 
FROM Tavoli
WHERE CodTavolo IN (
	SELECT CodTavolo
	FROM Prenotazioni
	GROUP BY CodTavolo
	HAVING COUNT(DISTINCT CodCliente) >= 3 
);
	
-- Sostituire la data della prenotazione più recente con la data della prenotazione meno recente
UPDATE Prenotazioni
SET DataPrenotazione = (
		SELECT MIN(DataPrenotazione)
		FROM Prenotazioni 
	) AS t1
WHERE DataPrenotazione = (
		SELECT MAX(DataPrenotazione)
		FROM Prenotazioni 
);
    