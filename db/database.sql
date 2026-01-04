-- Tabella utenti
CREATE TABLE IF NOT EXISTS utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    cognome VARCHAR(50) NOT NULL,
    data_nascita DATE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    ruolo ENUM('utente', 'admin') DEFAULT 'utente',
    data_registrazione TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabella recensioni
CREATE TABLE IF NOT EXISTS recensioni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utente_id INT NOT NULL,
    commento VARCHAR(255) NOT NULL,
    valutazione INT NOT NULL CHECK (valutazione >= 1 AND valutazione <= 5),
    data_recensione TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE CASCADE
);

-- Tabella campi (i 5 campi da paddle disponibili)
CREATE TABLE IF NOT EXISTS campi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    descrizione TEXT,
    stato ENUM('disponibile', 'manutenzione') DEFAULT 'disponibile'
);

-- Tabella prenotazioni
CREATE TABLE IF NOT EXISTS prenotazioni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utente_id INT NOT NULL,
    campo_id INT NOT NULL,
    data_prenotazione DATE NOT NULL,
    turno VARCHAR(20) NOT NULL, -- Formato: "08:00-10:00"
    stato ENUM('confermata', 'cancellata', 'completata') DEFAULT 'confermata',
    data_creazione TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE CASCADE,
    FOREIGN KEY (campo_id) REFERENCES campi(id) ON DELETE CASCADE,
    -- Vincolo per evitare doppie prenotazioni dello stesso campo nello stesso turno
    UNIQUE KEY unique_prenotazione (campo_id, data_prenotazione, turno)
);