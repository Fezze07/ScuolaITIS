USE federicocisera_db;

/*
CREATE TABLE Utenti(
	CF VARCHAR(16) NOT NULL PRIMARY KEY,
	Nome NVARCHAR(100) NOT NULL,
	Cognome NVARCHAR(100) NOT NULL,
	Eta INTEGER NOT NULL DEFAULT 18
)ENGINE = INNODB;

INSERT INTO Utenti(CF, Nome, Cognome, Eta)
VALUES 	("Nome1", "Cognome1", "1111111111111111", 17),
			("Nome2", "Cognome2", "1111111111111112", 18),
			("Nome3", "Cognome3", "1111111111111113", 19);
*/	

CREATE TABLE Corso(
	ID_Corso INTEGER NOT NULL PRIMARY KEY AUTO_INCREMENT,
	Nome NVARCHAR(100) NOT NULL,
	Posti TINYINT UNSIGNED NOT NULL,
	Materia NVARCHAR(100) NOT NULL
)ENGINE = INNODB;

INSERT INTO Corso(Nome, Posti, Materia)
	VALUES 	("Fisica1", 100, "Fisica"),
				("Inglese1", 100, "Inglese"),
				("Fisica2", 120, "Fisica"),
	 			("Analisi1", 150, "Matematica");
	 			
SELECT Nome FROM Corso 
WHERE Posti=150;	 			
/*
	TRUNCATE TABLE = elimina le righe nelle tabelle e resetta l'autoincremento
	DELETE = elimina una o più righe
*/