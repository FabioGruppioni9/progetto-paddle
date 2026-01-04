-- Inserimento admin di default
INSERT INTO utenti (nome, cognome, data_nascita, username, password, ruolo) VALUES
('Admin', 'Sistema', '1990-01-01', 'admin', 'password', 'admin'),
('Andrea', 'Montanari', '2003-02-04', 'andrea', 'andrea123', 'utente');

--Esempi Recensioni
INSERT INTO recensioni (utente_id, commento, valutazione) VALUES
(2, 'Ottimi campi da paddle! Staff cordiale e disponibile. Ci tornerò sicuramente!', 5),
(1, 'Bellissima struttura, ben tenuta. I campi sono in perfette condizioni.', 5),
(1, 'Buona esperienza nel complesso, ma gli orari del weekend sono un po limitati.', 4);

-- Esempi Campi da Paddle
INSERT INTO campi (nome, descrizione) VALUES 
('Campo 1', 'Campo principale con illuminazione LED'),
('Campo 2', 'Campo coperto per tutte le stagioni'),
('Campo 3', 'Campo panoramico con vista mare'),
('Campo 4', 'Campo professionale per tornei'),
('Campo 5', 'Campo per principianti con istruttore')
ON DUPLICATE KEY UPDATE nome=nome;