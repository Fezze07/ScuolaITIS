CREATE TABLE Citta (
	Id_Citta INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(10) NOT NULL,
	NumeroAbitanti INTEGER NOT NULL 
)ENGINE=INNODB;

CREATE TABLE Tratta(
	Id_Autobus INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	FK_Partenza INTEGER NOT NULL,
	FK_Arrivo INTEGER NOT NULL,
	Durata INTEGER NOT null
)ENGINE=INNODB;

ALTER TABLE Tratta
	ADD FOREIGN KEY (FK_Partenza) REFERENCES Citta(Id_Citta),
	ADD FOREIGN KEY (FK_Arrivo) REFERENCES Citta(Id_Citta);

INSERT INTO Citta (Nome, NumeroAbitanti) VALUES 
	('Roma', 2873000),
	('Milano', 1366000),
	('Napoli', 967000),
	('Torino', 870000),
	('Firenze', 382000);

INSERT INTO Tratta (FK_Partenza, FK_Arrivo, Durata) VALUES  
    (1, 2, 360), -- Tratta: Roma -> Milano | Durata: 6 ore
    (2, 4, 120), -- Tratta: Milano -> Torino | Durata: 2 ore
    (3, 1, 150), -- Tratta: Napoli -> Roma | Durata: 2 ore e 30 min
    (5, 1, 210), -- Tratta: Firenze -> Roma | Durata: 3 ore e 30 min
    (2, 5, 240); -- Tratta: Milano -> Firenze | Durata: 4 ore
    
-- Durat Milano - Torino
SELECT Tratta.Durata
FROM Citta AS CittaPartenza, Citta AS CittaArrivo, Tratta
WHERE Tratta.FK_Partenza = CittaPartenza.Id_Citta 
	AND Tratta.FK_Arrivo = CittaArrivo.Id_Citta
	AND CittaPartenza.Nome LIKE "Milano"
	AND CittaArrivo.Nome LIKE "Torino"
		  
    