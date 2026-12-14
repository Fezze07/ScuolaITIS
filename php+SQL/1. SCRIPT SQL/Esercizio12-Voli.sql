-- CISERA FEDERICO 5DIT 22/04/2026
-- MODELLO LOGICO
-- Utenti (Mail, Nome, Cognome, Tel)
-- Voli (CodVolo, Posti, Durata, DataP)
-- Acquista (Email_Cliente, FK_Volo, Data)
-- Aeroporti (CodAeroporto, Citta, Stato, Fuso_orario)
-- Tipo (FK_Volo, FK_Aeroporto, Tipo_Aeroporto)

DROP TABLE if EXISTS Tipo;
DROP TABLE if EXISTS Acquista;
DROP TABLE if EXISTS Aeroporti;
DROP TABLE if EXISTS Voli;
DROP TABLE if EXISTS Utenti;

CREATE TABLE Utenti (
	Mail NVARCHAR(100) PRIMARY KEY NOT NULL,
	Nome NVARCHAR(50) NOT NULL,
	Cognome NVARCHAR(50) NOT NULL,
	Tel NVARCHAR(15) NOT NULL
)ENGINE=INNODB;

CREATE TABLE Voli (
	CodVolo INTEGER AUTO_INCREMENT PRIMARY KEY,
	Posti SMALLINT UNSIGNED NOT NULL,
	Durata SMALLINT UNSIGNED NOT NULL,
	Data DATE NOT NULL
)ENGINE=INNODB;

CREATE TABLE Acquista (
	Mail_Cliente NVARCHAR(100) NOT NULL,
	FK_Volo INTEGER NOT NULL,
	Data TIMESTAMP default CURRENT_TIMESTAMP NOT NULL,
	PostiAcquistati SMALLINT UNSIGNED NOT NULL
)ENGINE=INNODB;

ALTER TABLE Acquista 
	ADD FOREIGN KEY (Mail_Cliente) REFERENCES Utenti(Mail),
	ADD FOREIGN KEY (FK_Volo) REFERENCES Voli(CodVolo),
	ADD PRIMARY KEY (Mail_Cliente, FK_Volo, Data);
	
CREATE TABLE Aeroporti (
	CodAeroporto INTEGER AUTO_INCREMENT PRIMARY KEY,
	Citta NVARCHAR(100) NOT NULL,
	Stato NVARCHAR(50) NOT NULL,
	Fuso_Orario TINYINT NOT NULL
)ENGINE=INNODB;

CREATE TABLE Tipo (
	FK_Aeroporto INTEGER NOT NULL,
	FK_Volo INTEGER NOT NULL,
	Tipo_Aeroporto ENUM("Partenza", "Arrivo") NOT NULL
)ENGINE=INNODB;

ALTER TABLE Tipo 
	ADD FOREIGN KEY (FK_Aeroporto) REFERENCES Aeroporti(CodAeroporto),
	ADD FOREIGN KEY (FK_Volo) REFERENCES Voli(CodVolo),
	ADD PRIMARY KEY (FK_Aeroporto, FK_Volo, Tipo_Aeroporto);
	
-- Inserisco i dati
INSERT INTO Utenti (Mail, Nome, Cognome, Tel) VALUES 
	("a@gmail.com", "a", "a", 3256984561),
	("b@gmail.com", "b", "b", 3256954561);
	
INSERT INTO Voli (Posti, Durata, Data) VALUES 
    (200, 6, "2026-07-10"),
    (150, 3, "2026-07-13");
	
INSERT INTO Aeroporti (Citta, Stato, Fuso_Orario) VALUES 
	("Milano", "Italia", 2),
	("Roma", "Italia", 2),
	("Londra", "Inghilterra", 0),
	("Parigi", "Francia", 1);

INSERT INTO Tipo (FK_Aeroporto, FK_Volo, Tipo_Aeroporto) VALUES
	(1,1,"Partenza"),
	(2,1,"Arrivo"),
	(3,2,"Partenza"),
	(4,2,"Arrivo"); 	