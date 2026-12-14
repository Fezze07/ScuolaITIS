DROP TABLE IF EXISTS prodotti;

CREATE TABLE prodotti (
    id INTEGER NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nome NVARCHAR(100) NOT NULL,
    descrizione NVARCHAR(1000) ,
    categoria VARCHAR(50),
    prezzo DECIMAL(10, 2) NOT NULL,
    quantita_disponibile INTEGER DEFAULT 0,
    marca VARCHAR(50),
    colore VARCHAR(30),
    peso_kg DECIMAL(5, 2),
    data_inserimento DATE,
    in_offerta BOOLEAN DEFAULT FALSE,
    sconto_percentuale TINYINT DEFAULT 0,
    valutazione_media DECIMAL(3, 2),
    numero_recensioni INTEGER DEFAULT 0
);

INSERT INTO prodotti (nome, descrizione, categoria, prezzo, quantita_disponibile, marca, colore, peso_kg, data_inserimento, in_offerta, sconto_percentuale, valutazione_media, numero_recensioni)
VALUES	('Smartphone Galaxy X12', 'Smartphone di ultima generazione con fotocamera da 108MP e batteria da 5000mAh', 'Elettronica', 699.99, 45, 'Samsung', 'Nero', 0.19, '2024-01-15', TRUE, 15, 4.5, 1247),
			('Laptop Pro 15"', 'Laptop professionale con processore Intel i7, 16GB RAM e SSD 512GB', 'Elettronica', 1299.00, 23, 'Dell', 'Argento', 1.8, '2024-02-01', FALSE, 0, 4.7, 892),
			('Cuffie Wireless Premium', 'Cuffie over-ear con cancellazione del rumore attiva', 'Audio', 249.99, 78, 'Sony', 'Blu', 0.25, '2024-01-20', TRUE, 20, 4.6, 2341),
			('Smartwatch Fitness', 'Smartwatch con monitoraggio frequenza cardiaca e GPS integrato', 'Wearable', 179.99, 134, 'Fitbit', 'Rosa', 0.05, '2023-12-10', FALSE, 0, 4.3, 567),
			('Tastiera Meccanica RGB', 'Tastiera gaming con switch meccanici e illuminazione RGB personalizzabile', 'Accessori', 89.99, 56, 'Corsair', 'Nero', 0.95, '2024-02-05', TRUE, 10, 4.8, 1876),
			('Mouse Wireless Ergonomico', 'Mouse wireless ergonomico con 6 pulsanti programmabili', 'Accessori', 39.99, 167, 'Logitech', 'Grigio', 0.12, '2024-01-28', FALSE, 0, 4.4, 923),
			('Monitor 27" 4K', 'Monitor 4K UHD da 27 pollici con tecnologia IPS', 'Elettronica', 449.99, 34, 'LG', 'Nero', 5.2, '2024-01-12', TRUE, 25, 4.6, 445),
			('Webcam Full HD', 'Webcam 1080p con microfono stereo integrato', 'Accessori', 79.99, 89, 'Logitech', 'Nero', 0.18, '2024-02-03', FALSE, 0, 4.2, 678),
			('Tablet 10.5"', 'Tablet Android con display OLED e penna inclusa', 'Elettronica', 399.99, 67, 'Samsung', 'Bianco', 0.47, '2023-11-25', TRUE, 18, 4.5, 1123),
			('Power Bank 20000mAh', 'Caricabatterie portatile con ricarica rapida e doppia USB', 'Accessori', 34.99, 234, 'Anker', 'Nero', 0.35, '2024-01-18', FALSE, 0, 4.7, 3456),
			('Altoparlante Bluetooth', 'Speaker portatile waterproof con 12 ore di autonomia', 'Audio', 59.99, 145, 'JBL', 'Rosso', 0.54, '2024-02-08', TRUE, 15, 4.5, 2109),
			('Router WiFi 6', 'Router dual-band con WiFi 6 e 4 antenne esterne', 'Networking', 129.99, 42, 'TP-Link', 'Bianco', 0.68, '2024-01-22', FALSE, 0, 4.4, 734),
			('SSD Esterno 1TB', 'Hard disk SSD esterno USB 3.2 con velocità fino a 1050MB/s', 'Storage', 119.99, 98, 'Samsung', 'Blu', 0.09, '2024-02-01', TRUE, 12, 4.8, 1567),
			('Microfono USB Streaming', 'Microfono a condensatore USB per streaming e podcast', 'Audio', 99.99, 76, 'Blue Yeti', 'Nero', 0.55, '2024-01-30', FALSE, 0, 4.6, 891),
			('Lampada LED Smart', 'Lampada LED intelligente con controllo app e compatibilità Alexa', 'Smart Home', 29.99, 198, 'Philips Hue', 'Bianco', 0.21, '2024-02-10', TRUE, 20, 4.3, 2876);

-- Nome prodotti in offerta
SELECT nome 
FROM prodotti 
WHERE in_offerta=TRUE;

-- Nome prodotti di elettronica che costano più di 100
SELECT nome 
FROM prodotti
WHERE categoria LIKE "Elettronica" AND prezzo>100;
 			
-- Categorie che hanno un prodotto nero
SELECT DISTINCT categoria
FROM prodotti
WHERE colore LIKE "Nero";	

-- Nome e categoia degli articoli che hanno una "i" nel nome
SELECT nome, categoria 
FROM prodotti
WHERE nome LIKE "%i%" OR nome LIKE "%I%";

-- Nome dei prodotti ordinati per numero di recensioni
SELECT nome, numero_recensioni
FROM prodotti
ORDER BY numero_recensioni ASC;

-- Nome e il prezzo finale (con sconto) dei prodotti in offerta
SELECT nome, prezzo*(100-sconto_percentuale)/100 AS prezzo_scontato
FROM prodotti
WHERE in_offerta=TRUE

-- Numero di prodotti in offerta
SELECT COUNT(*) AS num_prodotti_offerta
FROM prodotti
WHERE in_offerta=TRUE