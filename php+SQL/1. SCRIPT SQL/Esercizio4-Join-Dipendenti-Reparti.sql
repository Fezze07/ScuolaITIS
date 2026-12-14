CREATE TABLE Reparti(
	ID_Reparto INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Nome_Reparto VARCHAR(50) NOT NULL
)ENGINE = INNODB;

CREATE TABLE Dipendenti(
	ID_Dipendente INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
	Nome VARCHAR(50) NOT NULL,
	Cognome VARCHAR(50) NOT NULL,
	FK_Reparto INTEGER 
)ENGINE = INNODB;	
	
INSERT INTO Reparti(Nome_Reparto)
VALUES 	("Falegnameria"), -- 1
			("Levigatura"),  	-- 2
			("CNC");				-- 3

INSERT INTO Dipendenti(Nome, Cognome, FK_Reparto)
VALUES 	("Federico", "Cisera", 1),			
			("Clara", "Ortolan", 1),	
			("Gianluca", "Calligaris", 2),	
			("Khadim", "Fall", 2),	
			("Fabio", "Battistuz", 2),	
			("Robert", "Aldea", 3);

ALTER TABLE Dipendenti
ADD FOREIGN KEY (FK_Reparto) REFERENCES Reparti(ID_Reparto)
ON DELETE SET NULL
ON UPDATE CASCADE;

SELECT Nome
FROM Reparti, Dipendenti
WHERE Nome_Reparto LIKE "Levigatura" AND
		Reparti.ID_Reparto = Dipendenti.FK_Reparto;
		
SELECT Nome_Reparto
FROM Reparti, Dipendenti
WHERE Nome LIKE "Federico" AND 
		Reparti.ID_Reparto = Dipendenti.FK_Reparto;		