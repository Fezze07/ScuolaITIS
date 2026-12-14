-- 1. CREAZIONE DELLE TABELLE
DROP TABLE if EXISTS Dettagli_Ordine;
DROP TABLE if EXISTS Ordine;
DROP TABLE if EXISTS Articolo;
DROP TABLE if EXISTS Utente;

CREATE TABLE Utente (
    CodUtente INT AUTO_INCREMENT PRIMARY KEY,
    NomeUtente VARCHAR(100) UNIQUE NOT NULL,
    Nome VARCHAR(100),
    Password VARCHAR(255) NOT NULL
);

CREATE TABLE Articolo (
    CodArticolo INT AUTO_INCREMENT PRIMARY KEY,
    Prezzo DECIMAL(10, 2) NOT NULL,
    Nome VARCHAR(100) NOT NULL,
    Descrizione VARCHAR(100)
);

CREATE TABLE Ordine (
    CodOrdine INT AUTO_INCREMENT PRIMARY KEY,
    Data DATE NOT NULL,
    CodUtente INT,
    FOREIGN KEY (CodUtente) REFERENCES Utente(CodUtente) ON DELETE CASCADE
);

CREATE TABLE Dettagli_Ordine (
    CodOrdine INT,
    CodArticolo INT,
    Quantita INT NOT NULL DEFAULT 1,
    PRIMARY KEY (CodOrdine, CodArticolo),
    FOREIGN KEY (CodOrdine) REFERENCES Ordine(CodOrdine) ON DELETE CASCADE,
    FOREIGN KEY (CodArticolo) REFERENCES Articolo(CodArticolo) ON DELETE CASCADE
);

-- 2. POPOLAMENTO DEI DATI

-- Utenti (usando MD5 per la password come nel precedente esempio)
INSERT INTO Utente (NomeUtente, Nome, Password) VALUES 
('mrossi', 'Mario Rossi', MD5('mrossi')),
('lverdi', 'Luigi Verdi', MD5('lverdi')),
('abianchi', 'Anna Bianchi', MD5('abianchi'));

-- Articoli
INSERT INTO Articolo (Prezzo, Nome, Descrizione) VALUES 
(19.99, 'Mouse Wireless', 'Mouse ergonomico 2.4GHz'),
(45.50, 'Tastiera Meccanica', 'Tastiera RGB con switch blue'),
(120.00, 'Monitor 24"', 'Monitor Full HD IPS');

-- Ordini
-- (Ipotizziamo che gli ID generati siano 1, 2, 3)
INSERT INTO Ordine (Data, CodUtente) VALUES 
('2023-10-01', 1),
('2023-10-05', 2),
('2023-10-10', 1);

-- Dettagli Ordini (Relazione molti-a-molti)
INSERT INTO Dettagli_Ordine (CodOrdine, CodArticolo, Quantita) VALUES 
(1, 1, 2), -- Mario compra 2 mouse
(1, 2, 1), -- Mario compra 1 tastiera
(2, 3, 1), -- Luigi compra 1 monitor
(3, 2, 2); -- Mario fa un altro ordine con 2 tastiere