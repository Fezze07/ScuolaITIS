-- Cisera Federico 5DIT 15/04/2026

DROP TABLE IF EXISTS Ricetta;
DROP TABLE IF EXISTS Acquisti;
DROP TABLE IF EXISTS Clienti;
DROP TABLE IF EXISTS Ingredienti;
DROP TABLE IF EXISTS Farmaci;

-- Creazione
CREATE TABLE Clienti (
	CodCliente INTEGER AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(20) NOT NULL,
	Cognome NVARCHAR(20) NOT NULL,
	CF CHAR(16) NOT NULL,
	Numero NVARCHAR(20) NOT NULL
)ENGINE=INNODB;

CREATE TABLE Farmaci (
	CodFarmaco INTEGER AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(50) NOT NULL,
	Principio_Attivo NVARCHAR(50) NOT NULL,
	Categoria ENUM("Antibiotico", "Antidolorifico", "Antistaminico", "Sciroppo") NOT NULL,
	Prezzo DECIMAL(7,2) NOT NULL,
	Quantita SMALLINT UNSIGNED DEFAULT 1 NOT NULL
)ENGINE=INNODB;

CREATE TABLE Ingredienti (
	CodIngrediente INTEGER AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(50) NOT NULL
)ENGINE=INNODB;

CREATE TABLE Acquisti (
	FK_Cliente INTEGER NOT NULL,
	FK_Farmaco INTEGER NOT NULL,
	Data TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
	Quantita SMALLINT UNSIGNED DEFAULT 1 NOT NULL
)ENGINE=INNODB;

ALTER TABLE Acquisti
	ADD FOREIGN KEY (FK_Cliente) REFERENCES Clienti(CodCliente),
	ADD FOREIGN KEY (FK_Farmaco) REFERENCES Farmaci(CodFarmaco),
	ADD PRIMARY KEY(FK_Cliente, FK_Farmaco, Data);
	
CREATE TABLE Ricetta (
	FK_Ingrediente INTEGER NOT NULL,
	FK_Farmaco INTEGER NOT NULL,
	Quantita SMALLINT UNSIGNED DEFAULT 1 NOT NULL
)ENGINE=INNODB;

ALTER TABLE Ricetta
	ADD FOREIGN KEY (FK_Ingrediente) REFERENCES Ingredienti(CodIngrediente),
	ADD FOREIGN KEY (FK_Farmaco) REFERENCES Farmaci(CodFarmaco),
	ADD PRIMARY KEY(FK_Ingrediente, FK_Farmaco);
	
-- Inserimento
INSERT INTO Clienti(Nome, Cognome, CF, Numero) VALUES
	("a", "a", "dfsfsfds", 345),
	("b", "b", "fdgsgdsgs", 595),
	("c", "c", "gfgsgfdsfds", 123);	
	
INSERT INTO Farmaci(Nome, Principio_Attivo, Categoria, Quantita, Prezzo) VALUES
	("a", "a", "Antidolorifico", 10, 20),
	("b", "b", "Sciroppo", 20, 10),
	("c", "c", "Antidolorifico", 30, 30),
	("d", "d", "Antidolorifico", 4, 30);
	
INSERT INTO Acquisti(FK_Cliente, FK_Farmaco, Quantita) VALUES
	(1,1,2),
	(1,2,1),	
	(2,3,2),	
	(3,3,3);
	
INSERT INTO Ingredienti(Nome) VALUES
	("a"),		
	("b"),
	("c");

INSERT INTO Ricetta(FK_Farmaco, FK_Ingrediente) VALUES
	(3,1),
	(3,2),
	(2,1);
	
INSERT INTO Acquisti(FK_Cliente, FK_Farmaco, Data, Quantita) VALUES
	(2,3, "2026-05-15 09:02:54", 2),		
	(2,3, "2026-05-15 09:02:21", 2);	
	
-- Select

-- I nomi dei farmaci la cui categoria contiene la parola anti
SELECT Nome
FROM Farmaci
WHERE Categoria LIKE "%anti%";	

-- Il numero totale di confezioni vendute per farmaco
SELECT f.Nome, SUM(a.Quantita) AS Totale
FROM Acquisti AS a
JOIN Farmaci AS f ON f.CodFarmaco = a.FK_Farmaco
GROUP BY FK_Farmaco;

-- Il numero di clienti che hanno acquistato ciascun farmaco
SELECT FK_Farmaco, COUNT(DISTINCT FK_Cliente) AS NClienti
FROM Acquisti AS a
GROUP BY FK_Farmaco;

-- Il nome dei farmaci il cui prezzo è superiore al prezzo massimo di quelli senza ricetta
SELECT Nome, Prezzo 
FROM Farmaci
WHERE Prezzo > (
	SELECT AVG(Prezzo)
	FROM (
		SELECT Prezzo
		FROM Farmaci AS f
		WHERE CodFarmaco NOT IN (
			SELECT DISTINCT FK_Farmaco
			FROM Ricetta
		)
	) AS t		
);

-- Aumentare del 10% il prezzo dei farmaci senza ricetta mai acquistati
UPDATE Farmaci
SET Prezzo = Prezzo*1.1
WHERE CodFarmaco NOT IN (
	SELECT DISTINCT FK_Farmaco
	FROM Acquisti AS a
);

-- Il nome dei clienti che hanno acquistato lo stesso farmarco in almeno tre date diverse
SELECT c.Nome, COUNT(*) AS NAcquisti
FROM Acquisti AS a
JOIN Clienti AS c ON a.FK_Cliente = c.CodCliente
GROUP BY FK_Cliente, FK_Farmaco
HAVING NAcquisti >=3;