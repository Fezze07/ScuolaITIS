-- Cisera Federico 5DIT 27/02/2026
-- Modello LOGICO 
	-- Film (COD_Film, Nome, Genere, Anno, Oscar_Vinti)
	-- Attori (COD_Attore, Nome, Cognome, Data_Nascita)
	-- Recitazioni (ID_Recitazione, Attore_Principale, FK_Attore, FK_Film)

DROP TABLE Recitazioni;
DROP TABLE Attori;
DROP TABLE Film;
	 
--  Creazione
CREATE TABLE Film (
	COD_Film INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(30) NOT NULL,
	Genere ENUM("Azione", "Avventura", "Fantasy") NOT NULL,
	Anno SMALLINT NOT NULL, 
	Oscar_Vinti TINYINT NOT NULL DEFAULT 0
)ENGINE=INNODB;

CREATE TABLE Attori (
	COD_Attore INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(30) NOT NULL,
	Cognome NVARCHAR(30) NOT NULL,
	Data_Nascita DATE
)ENGINE=INNODB;

CREATE TABLE Recitazioni (
	FK_Film INTEGER NOT NULL,
	FK_Attore INTEGER NOT NULL,
	Attore_Principale BOOLEAN NOT NULL DEFAULT FALSE
)ENGINE=INNODB;

ALTER TABLE Recitazioni 
	ADD FOREIGN KEY (FK_Film) REFERENCES Film(COD_Film),
	ADD FOREIGN KEY (FK_Attore) REFERENCES Attori(COD_Attore),
	ADD PRIMARY KEY (FK_Film, FK_Attore);
		
-- Inserimento 
INSERT INTO Film (Nome, Genere, Anno, Oscar_Vinti) VALUES 
('Il Signore degli Anelli', 'Fantasy', 2001, 4),
('Pulp Fiction', 'Avventura', 1994, 1),
('Inception', 'Avventura', 2010, 4),
('Il Gladiatore', 'Azione', 2000, 5),
('The Matrix', 'Azione', 1999, 4);

INSERT INTO Attori (Nome, Cognome, Data_Nascita) VALUES 
('Orlando', 'Bloom', '1977-01-13'),
('Viggo', 'Mortensen', '1958-10-20'),
('Leonardo', 'DiCaprio', '1974-11-11'),
('Brad', 'Pitt', '1963-12-18'),
('Uma', 'Thurman', '1970-04-29');

INSERT INTO Recitazioni (Attore_Principale, FK_Film, FK_Attore) VALUES 
(FALSE, 1, 1), -- Orlando Bloom ne Il Signore degli Anelli
(TRUE, 1, 2), -- Viggo Mortensen ne Il Signore degli Anelli
(TRUE, 3, 3), -- Leonardo DiCaprio in Inception
(TRUE, 2, 5), -- Uma Thurman in Pulp Fiction
(TRUE, 5, 4); -- Brad Pitt (Esempio generico)

-- Select
-- Seleziona i nomi dei film che hanno vinto almeno 5 oscar
SELECT Nome 
FROM Film
WHERE Oscar_Vinti >= 5;

-- Seleziona il nome degli attori che hanno recitato in un film che ha vinto almeno 5 oscar
SELECT DISTINCT a.Nome
FROM Attori AS a, Film AS f, Recitazioni AS r
WHERE f.Oscar_Vinti>=5
	AND r.FK_Film=f.COD_Film
	AND r.FK_Attore=a.COD_Attore;
	
-- Contare il numero di attori nel signore degli anelli	
SELECT COUNT(*) NumeroAttori
FROM Film AS f, Recitazioni AS r
WHERE f.Nome LIKE "Il Signore degli Anelli"
	AND r.FK_Film=f.COD_Film;	

-- Delete
-- Elimina i dati relativi a Orlando Bloom	
DELETE FROM Recitazioni
WHERE FK_Attore IN (
    SELECT COD_Attore
    FROM Attori
    WHERE Nome LIKE "Orlando" AND Cognome LIKE "Bloom"
);
	
DELETE FROM Attori
WHERE Nome LIKE "Orlando" AND Cognome LIKE "Bloom";

-- Elimino tutti i dati degli attori con una o nel cognome
DELETE FROM Recitazioni
WHERE FK_Attore IN (
	SELECT COD_Attore
	FROM Attori
	WHERE Cognome LIKE "%O%"
);	

-- Elimino la data di nascita (setto a NULL) dove il nome o il cognome contengono una G o una R
UPDATE Attori
SET Data_Nascita = NULL
WHERE lower(Nome) LIKE "%g%" OR lower(Cognome) LIKE "%r%";		