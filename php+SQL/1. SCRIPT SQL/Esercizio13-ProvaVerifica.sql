USE Scuola;

DROP TABLE if EXISTS Iscrizioni;
DROP TABLE if EXISTS Utenti;
DROP TABLE if EXISTS Corsi;

CREATE TABLE Utenti (
	Id INTEGER AUTO_INCREMENT PRIMARY KEY,
	Username NVARCHAR(50) UNIQUE NOT NULL,
	Password NVARCHAR(50) NOT NULL,
	Ruolo ENUM("Cliente", "Admin") DEFAULT "Cliente" NOT NULL
)ENGINE = INNODB;

CREATE TABLE Corsi (
	Id INTEGER AUTO_INCREMENT PRIMARY KEY,
	Nome NVARCHAR(50) UNIQUE NOT NULL,
	Descrizione NVARCHAR(50) NOT NULL,
	Posti_Disponibili SMALLINT UNSIGNED
)ENGINE = INNODB;

CREATE TABLE Iscrizioni (
	FK_Utente INTEGER NOT NULL,
	FK_Corso INTEGER NOT NULL,
	Data TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
)ENGINE = INNODB;

ALTER TABLE Iscrizioni
	ADD FOREIGN KEY (FK_Utente) REFERENCES Utenti(Id),
	ADD FOREIGN KEY (FK_Corso) REFERENCES Corsi(Id),
	ADD PRIMARY KEY (FK_Utente, FK_Corso);
	
INSERT INTO Utenti (Username, Password, Ruolo) VALUES 
	("a", MD5("a"), "Admin"),
	("b", MD5("b"), "Cliente");
	
INSERT INTO Corsi (Nome, Descrizione, Posti_Disponibili) VALUES 
	("corso1", "descrizione corso1", 25),
	("corso2", "descrizione corso2", 20);
	
INSERT INTO Iscrizioni (FK_Utente, FK_Corso) VALUES 
	(1, 1),
	(1, 2);