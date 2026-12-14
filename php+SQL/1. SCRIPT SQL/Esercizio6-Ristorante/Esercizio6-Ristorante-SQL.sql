-- CREAZIONE
CREATE TABLE Ristoranti (
	ID_Ristorante INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(30) NOT NULL,
	Indirizzo NVARCHAR(100) NOT NULL,
	Citta NVARCHAR(30) NOT NULL,
	Tipo_Cucina ENUM("Brasiliana", "Cinese", "Indiana")
)ENGINE=INNODB;

CREATE TABLE Clienti (
	ID_Cliente INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(30) NOT NULL,
	Cognome NVARCHAR(30) NOT NULL,
	Data_Nascita DATE NOT NULL
)ENGINE=INNODB;

CREATE TABLE Tavoli (
	ID_Tavolo INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Numero INTEGER NOT NULL,
	Capienza INTEGER NOT NULL,
	FK_Ristorante INTEGER NOT NULL
)ENGINE=INNODB;

ALTER TABLE Tavoli
	ADD FOREIGN KEY (FK_Ristorante) REFERENCES Ristoranti(ID_Ristorante);

CREATE TABLE Prenotazioni (
	ID_Prenotazione INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Data_Prenotazione DATE NOT NULL,
	FK_Tavolo INTEGER NOT NULL,
	FK_Cliente INTEGER NOT NULL
)ENGINE=INNODB;

ALTER TABLE Prenotazioni 
	ADD FOREIGN KEY (FK_Tavolo) REFERENCES Tavoli(ID_Tavolo),
	ADD FOREIGN KEY (FK_Cliente) REFERENCES Clienti(ID_Cliente);

-- INSERIMENTO DATI
INSERT INTO Ristoranti (Nome, Indirizzo, Citta, Tipo_Cucina) VALUES
	('Samba Rio', 'Via Roma 10', 'Milano', 'Brasiliana'),
	('Dragone d\'Oro', 'Via Torino 45', 'Torino', 'Cinese'),
	('Taj Mahal', 'Corso Vittorio 102', 'Roma', 'Indiana'),
	('Copacabana Sud', 'Viale Mare 5', 'Napoli', 'Brasiliana'),
	('La Grande Muraglia', 'Via Bologna 12', 'Firenze', 'Cinese');

INSERT INTO Clienti (Nome, Cognome, Data_Nascita) VALUES
	('Mario', 'Rossi', '1985-05-12'),
	('Giulia', 'Bianchi', '1992-11-23'),
	('Luca', 'Verdi', '1978-02-15'),
	('Elena', 'Neri', '2000-08-30'),
	('Marco', 'Gialli', '1995-04-10');

INSERT INTO Tavoli (Numero, Capienza, FK_Ristorante) VALUES
	(1, 4, 1),
	(2, 2, 1),
	(1, 6, 2),
	(10, 4, 3),
	(5, 8, 4);

INSERT INTO Prenotazioni (Data_Prenotazione, FK_Tavolo, FK_Cliente) VALUES
	('2023-12-12', 1, 5),
	('2024-03-15', 1, 1),
	('2024-03-16', 3, 2),
	('2024-03-16', 4, 3),
	('2024-03-17', 2, 4),
	('2024-03-18', 5, 5);
	
-- SELECT
SELECT Nome
FROM Ristoranti
WHERE Citta LIKE "Milano";

SELECT r.Indirizzo
FROM Ristoranti AS r, Tavoli AS t
WHERE t.Capienza>=6
	AND t.FK_Ristorante=r.ID_Ristorante;
	
SELECT c.Nome
FROM Clienti AS c, Ristoranti AS r, Tavoli AS t, Prenotazioni AS p
WHERE p.Data_Prenotazione="2023-12-12"
	AND r.Tipo_Cucina LIKE "Brasiliana"
	AND t.FK_Ristorante=r.ID_Ristorante
	AND p.FK_Cliente=c.ID_Cliente
	AND p.FK_Tavolo=t.ID_Tavolo;