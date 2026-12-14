-- Cisera Federico 5DIT - 07/04/2026
-- MODELLO LOGICO
-- Utenti (CodUtente, NomeUtente, Password, Tipo(Cliente, Admin) )
-- Prodotti (CodProdotto, NomeProdotto, Prezzo, Categoria(Hardware, Software, Accessori) )
-- Ordini (CodOrdine, FK_Utente, FK_Prodotto, Quantita, Sconto, Data, Stato(Attivo, Concluso) )

CREATE DATABASE IF NOT EXISTS Scuola;
USE Scuola;

DROP TABLE IF EXISTS Ordini;
DROP TABLE IF EXISTS Utenti;
DROP TABLE IF EXISTS Prodotti;

-- Creazione Tabelle
CREATE TABLE Utenti (
	CodUtente INTEGER AUTO_INCREMENT PRIMARY KEY,
	NomeUtente NVARCHAR(20) UNIQUE NOT NULL,
	Password NVARCHAR(50) NOT NULL,
	Tipo ENUM("Cliente", "Admin") DEFAULT "Cliente"
)ENGINE= INNODB;

CREATE TABLE Prodotti (
	CodProdotto INTEGER AUTO_INCREMENT PRIMARY KEY,
	NomeProdotto NVARCHAR(50) UNIQUE NOT NULL,
	Prezzo DECIMAL(7,2) NOT NULL,
	Categoria ENUM("Hardware", "Software", "Accessori") NOT NULL
)ENGINE=INNODB;

CREATE TABLE Ordini (
	CodOrdine INTEGER AUTO_INCREMENT PRIMARY KEY,
	FK_Utente INTEGER NOT NULL,
	FK_Prodotto INTEGER NOT NULL,
	Quantita TINYINT UNSIGNED DEFAULT 1,
	Sconto TINYINT UNSIGNED DEFAULT 0 CHECK (Sconto < 100),
	Data TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
	Stato ENUM("Attivo", "Concluso") DEFAULT "Attivo"
)ENGINE=INNODB;

-- Vincoli di Integrita
ALTER TABLE Ordini
	ADD FOREIGN KEY (FK_Utente) REFERENCES Utenti(CodUtente),
	ADD FOREIGN KEY (FK_Prodotto) REFERENCES Prodotti(CodProdotto);
	
-- Inserimento dati di prova
INSERT INTO Utenti (NomeUtente, Password, Tipo) VALUES
	("a", "0cc175b9c0f1b6a831c399e269772661", "Cliente"),
	("b", "92eb5ffee6ae2fec3ad71c777531578f", "Admin");
	
INSERT INTO Prodotti (NomeProdotto, Prezzo, Categoria) VALUES
 	("prova", 1.50, "Hardware");
	 
INSERT INTO Ordini (FK_Utente, FK_Prodotto, Quantita, Sconto) VALUES
	(1, 1, 10, 5);		 		