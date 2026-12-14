-- Cisera Federico 5DIT 10/04/2026

DROP TABLE IF EXISTS Ordini;
DROP TABLE IF EXISTS Strumenti;
DROP TABLE IF EXISTS Clienti;

-- Creazione Tabelle
CREATE TABLE Clienti (
	CodCliente INTEGER AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(20) NOT NULL,
	Cognome NVARCHAR(20) NOT NULL,
	Email NVARCHAR(50) UNIQUE NOT NULL,
	Numero NVARCHAR(20) UNIQUE NOT NULL
)ENGINE=INNODB;

CREATE TABLE Strumenti (
	CodStrumento INTEGER AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(50) NOT NULL,
	Marca NVARCHAR(50) NOT NULL,
	Quantita SMALLINT UNSIGNED DEFAULT 1 NOT NULL,
	Prezzo DECIMAL(7,2) NOT NULL,
	Categoria ENUM('Chitarra', 'Pianoforte', 'Batteria') NOT NULL
)ENGINE=INNODB;

CREATE TABLE Ordini (
	FK_Cliente INTEGER NOT NULL,
	FK_Strumento INTEGER NOT NULL,
	Data TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	Quantita SMALLINT UNSIGNED DEFAULT 1 NOT NULL,
	Metodo ENUM('Contanti', 'Carta', 'Bonifico') NOT NULL
)ENGINE=INNODB;

ALTER TABLE Ordini
	ADD PRIMARY KEY (FK_Cliente, FK_Strumento, Data),
	ADD FOREIGN KEY (FK_Cliente) REFERENCES Clienti(CodCliente),
	ADD FOREIGN KEY (FK_Strumento) REFERENCES Strumenti(CodStrumento);

-- Inserimento Valori
INSERT INTO Clienti(Nome, Cognome, Email, Numero) VALUES 
	('Federico', 'Cisera', 'cisera.federico@gmail.com', '333895678888'),
	('Clara', 'Ortolan', 'ortolan.clara@gmail.com', '3338956788569'),
	('Luca', 'Campion', 'campion.luca@libero.it', '333895678812');
	
INSERT INTO Strumenti(Nome, Marca, Quantita, Prezzo, Categoria) VALUES 
	('Banjo', 'a', 10, 25.50, 'Chitarra'),
	('Pianoforte libero', 'b', 20, 150, 'Pianoforte'),
	('Batteria blu', 'c', 10, 100, 'Batteria'),
	('Batteria verde', 'c', 10, 150, 'Batteria');

INSERT INTO Ordini(FK_Cliente, FK_Strumento, Quantita, Metodo) VALUES 
	(1, 1, 2, 'Carta'),
	(1, 4, 1, 'Bonifico'),
	(2, 1, 4, 'Carta'),
	(3, 1, 5, 'Bonifico'),
	(3, 2, 2, 'Carta');
	
-- Nome dei clienti registrati con GMAIL
SELECT Nome
FROM Clienti
WHERE Email LIKE "%gmail.com";

-- Determinare la spesa totale per ogni cliente
SELECT FK_Cliente, SUM(Prezzo*o.Quantita) AS TotaleSpesa
FROM Ordini AS o
JOIN Strumenti AS s ON s.CodStrumento = o.FK_Strumento
GROUP BY FK_Cliente;

-- Determinare quante volte è stato venduto ogni strumento
SELECT FK_Strumento, COUNT(FK_Strumento) AS NVolte
FROM Ordini
GROUP BY FK_Strumento;	

-- Determinare il nome dei clienti che hanno speso più della media generale
SELECT c.Nome, SUM(Prezzo*o.Quantita) AS TotaleSpesa
FROM Ordini AS o
JOIN Strumenti AS s ON s.CodStrumento = o.FK_Strumento
JOIN Clienti AS c ON c.CodCliente = o.FK_Cliente
HAVING TotaleSpesa > AVG(TotaleSpesa);

-- Applica uno sconto del 20% agli strumenti mai venduti
UPDATE Strumenti
SET Prezzo = Prezzo*0.8
WHERE CodStrumento NOT IN  (
	SELECT DISTINCT CodStrumento
	FROM Strumenti AS s
	JOIN Ordini AS o ON o.FK_Strumento = s.CodStrumento
);

-- Determinare il nome dei clienti che hanno acquistato almeno due categorie diverse di strumenti
SELECT c.Nome, COUNT(DISTINCT Categoria) AS NCategorie
FROM Ordini AS o
JOIN Strumenti AS s ON o.FK_Strumento = s.CodStrumento
JOIN Clienti AS c ON o.FK_Cliente = c.CodCliente
GROUP BY FK_Cliente
HAVING NCategorie>1;

		