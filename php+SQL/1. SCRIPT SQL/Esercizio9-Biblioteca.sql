CREATE DATABASE IF NOT EXISTS PROVA_5DIT;
USE PROVA_5DIT;

DROP TABLE IF EXISTS Libri;
DROP TABLE IF EXISTS Soci;

CREATE TABLE Soci (
    CodSocio INTEGER PRIMARY KEY AUTO_INCREMENT,
    Nome NVARCHAR(50) NOT NULL,
    Cognome NVARCHAR(50) NOT NULL,
    Telefono NVARCHAR(20),
    Email NVARCHAR(100) UNIQUE
) ENGINE = InnoDB;

CREATE TABLE Libri (
    CodLibro INTEGER PRIMARY KEY AUTO_INCREMENT,
    Titolo NVARCHAR(100) NOT NULL,
    Genere ENUM("Fantasy", "Giallo", "Fantascienza"),
    CopieDisponibili INTEGER CHECK (CopieDisponibili >= 0),
    Ebook BOOLEAN,
    CodSocio INTEGER, -- Quale socio ha attualmente in possesso il libro
    FOREIGN KEY (CodSocio) REFERENCES Soci(CodSocio) ON DELETE NO ACTION ON UPDATE CASCADE
) ENGINE = InnoDB;

INSERT INTO Soci (Nome, Cognome, Telefono, Email) VALUES 
('Mario', 'Rossi', '3331234567', 'mario.rossi@email.it'),     
('Laura', 'Bianchi', '3349876543', 'laura.b@provider.com'),   
('Luca', 'Verdi', '3351112223', 'l.verdi@posta.it'),          
('Giulia', 'Neri', '3384445556', 'giulia.neri@service.com'),  
('Marco', 'Gialli', '3397778889', 'marco.g@web.it'),          
('Anna', 'Verde', '3401234567', 'anna.v@mail.com');           

INSERT INTO Libri (Titolo, Genere, CopieDisponibili, Ebook, CodSocio) VALUES 
('Harry Potter e la Pietra Filosofale', 'Fantasy', 5, 1, 1),
('Harry Potter e la Camera dei Segreti', 'Fantasy', 2, 0, 1),
('Harry Potter e il Prigioniero di Azkaban', 'Fantasy', 3, 1, 2),
('Lo Hobbit', 'Fantasy', 10, 0, 4),
('Assassinio sull\'Orient Express', 'Giallo', 1, 1, 1),
('Il nome della Rosa', 'Giallo', 4, 0, 1),
('Sherlock Holmes', 'Giallo', 7, 0, 1),
('Dune', 'Fantascienza', 8, 1, 1),
('Blade Runner', 'Fantascienza', 2, 1, 3),
('Fondazione', 'Fantascienza', 0, 1, 5),
('Neuromante', 'Fantascienza', 4, 0, NULL),
('Dracula', 'Fantasy', 6, 0, NULL);

-- 1. Determinare il numero totale di soci registrati.
SELECT COUNT(*) AS NSoci
FROM Soci;

-- 2. Determinare il numero di libri disponibili in formato Ebook e quelli solo cartacei.
SELECT Ebook AS IsEbook, COUNT(*) AS Tot
FROM Libri
GROUP BY Ebook;

-- 3. Determinare il numero medio di copie disponibili per i libri di genere "Giallo".
SELECT AVG(l.CopieDisponibili)
FROM Libri AS l
WHERE l.Genere LIKE "Giallo";

-- 4. Determinare il numero di prestiti effettuati da ogni socio (mostrare CodSocio e conteggio).
SELECT CodSocio, COUNT(*) AS NPrestiti
FROM Libri AS l
WHERE CodSocio IS NOT NULL
GROUP BY l.CodSocio;

-- 5. Determinare quante volte sono stati presi in prestito i libri di Harry Potter.
SELECT COUNT(*) AS NPrestito
FROM Libri AS l
WHERE l.Titolo LIKE "Harry Potter %";

-- 6. Determinare i titoli dei libri che sono stati richiesti in prestito almeno una volta.
SELECT Titolo
FROM Libri
WHERE CodSocio IS NOT NULL;

-- 7. Determinare il numero di soci che hanno effettuato più di cinque prestiti in totale.
SELECT COUNT(CodSocio) as NSoci
FROM (
	SELECT CodSocio, COUNT(*) AS NPrestiti
	FROM Libri
	WHERE CodSocio IS NOT NULL
	GROUP BY CodSocio
	HAVING NPrestiti > 5 
) AS t;

-- 8. Soci che hanno più libri della media dei soci attivi
SELECT CodSocio, NPrestiti
FROM (
	SELECT CodSocio, COUNT(*) AS NPrestiti
	FROM Libri
	WHERE CodSocio IS NOT NULL
	GROUP BY CodSocio
) AS t
HAVING NPrestiti >= AVG(NPrestiti);

-- 9. Determinare i titoli dei libri che sono stati presi in prestito da almeno quattro soci diversi.
SELECT CodLibro, NClienti
FROM (
	SELECT CodLibro, COUNT(*) AS NClienti
	FROM Libri
	WHERE CodLibro IS NOT NULL
	GROUP BY CodLibro
) AS t
HAVING NClienti >= 4;

-- 10. Prendere una copia del libro che è più presente (ovvero decrementare CopieDisponibili)
UPDATE Libri
SET CopieDisponibili = (CopieDisponibili-1)
WHERE Titolo LIKE "Lo Hobbit";