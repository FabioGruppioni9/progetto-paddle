<?php

    class DatabaseHelper{

        private $db;

        public function __construct($servername, $username, $password, $dbname, $port){
            $this->db = new mysqli($servername, $username, $password, $dbname, $port);
            
            if($this->db->connect_error){
                die("Connessione al db fallita");
            }
        }

        // Funzione per il Login
        public function checkLogin($username, $password){
            $stmt = $this->db->prepare("SELECT id, nome, cognome, password, ruolo 
                                        FROM utenti 
                                        WHERE username = ? AND password = ?");
            $stmt->bind_param('ss', $username, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows === 1){
                return $result->fetch_assoc();
            }
            
            return false;
        }

        // Funzione per la Registrazione
        public function registraUtente($nome, $cognome, $data_nascita, $username, $password){
            $stmt = $this->db->prepare("INSERT INTO utenti (nome, cognome, data_nascita, username, password, ruolo) VALUES (?, ?, ?, ?, ?, 'utente')");
            $stmt->bind_param('sssss', $nome, $cognome, $data_nascita, $username, $password);

            return $stmt->execute();
        }

        // Funzione per inserire una Recensione
        public function inserisciRecensione($utente_id, $commento, $valutazione){
            $stmt = $this->db->prepare("INSERT INTO recensioni (utente_id, commento, valutazione) VALUES (?, ?, ?)");
            $stmt->bind_param('iss',$utente_id, $commento, $valutazione);

            return $stmt->execute();
        }

        // Funzione per controllare Username duplicati
        public function checkUsernameExists($username){
            $stmt = $this->db->prepare("SELECT id 
                                        FROM utenti 
                                        WHERE username = ?");
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();

            return $result->num_rows > 0;
        }

        // Funzione per visualizzare tutte le recensioni
        public function getRecensioni(){
            $query = "SELECT r.id, r.commento, r.valutazione, u.nome, u.cognome 
                    FROM recensioni r 
                    INNER JOIN utenti u ON r.utente_id = u.id 
                    ORDER BY r.id DESC";
            
            $result = $this->db->query($query);
            $recensioni = array();

            if($result && $result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $recensioni[] = $row;
                }
            }
            
            return $recensioni;
        }

        // Funzione per visualizzare tutte le recensioni di un singolo utente
        public function getMineRecensioni($utente_id){
            $stmt = $this->db->prepare("SELECT r.id, r.commento, r.valutazione, u.nome, u.cognome 
                                        FROM recensioni r 
                                        INNER JOIN utenti u ON r.utente_id = u.id 
                                        WHERE u.id = ?
                                        ORDER BY r.id DESC");

            $stmt->bind_param('i',$utente_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $recensioni = array();

            if($result && $result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $recensioni[] = $row;
                }
            }

            return $recensioni;
        }

        // Funzione per cancellare una recensione
        public function cancellaRecensione($recensione_id){
            $stmt = $this->db->prepare("DELETE FROM recensioni WHERE id = ?");
            $stmt->bind_param('i', $recensione_id);

            return $stmt->execute();
        }

        // Funzione per creare una prenotazione di un campo
        public function creaPrenotazioneAutomatica($utente_id, $data, $turno){
            $stmt = $this->db->prepare("SELECT c.id, c.nome, c.descrizione 
                                        FROM campi c 
                                        WHERE c.id NOT IN (
                                            SELECT campo_id 
                                            FROM prenotazioni 
                                            WHERE data_prenotazione = ? 
                                            AND turno = ?
                                        )
                                        ORDER BY c.id ASC
                                        LIMIT 1");
            
            $stmt->bind_param('ss', $data, $turno);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows === 0){
                return false;
            }
            
            $campo = $result->fetch_assoc();
            $campo_id = $campo['id'];
            
            $stmt_insert = $this->db->prepare("
                INSERT INTO prenotazioni (utente_id, campo_id, data_prenotazione, turno) 
                VALUES (?, ?, ?, ?)
            ");
            
            $stmt_insert->bind_param('iiss', $utente_id, $campo_id, $data, $turno);
            
            if($stmt_insert->execute()){
                return [
                    'campo_id' => $campo_id,
                    'campo_nome' => $campo['nome'],
                    'campo_descrizione' => $campo['descrizione'],
                    'data' => $data,
                    'turno' => $turno
                ];
            }
            
            return false;
        }

        // Funzione per visualizzare le prenotazioni di un singolo utente
        public function getPrenotazioniUtente($utente_id){
            $stmt = $this->db->prepare("SELECT p.id, p.data_prenotazione, p.turno, c.nome as campo_nome, c.descrizione as campo_descrizione,p.data_creazione
                                        FROM prenotazioni p
                                        INNER JOIN campi c ON p.campo_id = c.id
                                        WHERE p.utente_id = ?
                                        ORDER BY p.data_prenotazione DESC, p.turno ASC");
            
            $stmt->bind_param('i', $utente_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $prenotazioni = array();
            
            if($result && $result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $prenotazioni[] = $row;
                }
            }
            
            return $prenotazioni;
        }

        // Funzione per cancellare una prenotazione
        public function cancellaPrenotazione($prenotazione_id, $utente_id){
            $stmt = $this->db->prepare("DELETE FROM prenotazioni WHERE id = ? AND utente_id = ?");
            
            $stmt->bind_param('ii', $prenotazione_id, $utente_id);
            $risultato = $stmt->execute();
            
            return $risultato;
        }

        // Funzione per cancellare una prenotazione (Admin)
        public function cancellaPrenotazioneAdmin($prenotazione_id){
            $stmt = $this->db->prepare("DELETE FROM prenotazioni WHERE id = ?");
            $stmt->bind_param('i', $prenotazione_id);
            
            return $stmt->execute();
        }

        // Funzione per visualizzare tutte le prenotazioni
        public function getTutteLePrenotazioni(){
            $query = "SELECT 
                        p.id,
                        u.nome,
                        u.cognome,
                        u.username,
                        c.nome as campo_nome,
                        c.descrizione as campo_descrizione,
                        p.data_prenotazione,
                        p.turno,
                        p.stato,
                        p.data_creazione
                    FROM prenotazioni p
                    INNER JOIN utenti u ON p.utente_id = u.id
                    INNER JOIN campi c ON p.campo_id = c.id
                    ORDER BY p.data_prenotazione DESC, p.turno ASC";
            
            $result = $this->db->query($query);
            $prenotazioni = array();
            
            if($result && $result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $prenotazioni[] = $row;
                }
            }
            
            return $prenotazioni;
        }

        // Funzione per visualizzare tutti gli utenti
        public function getTuttiGliUtenti(){
            $query = "SELECT 
                        id,
                        nome,
                        cognome,
                        data_nascita,
                        username,
                        ruolo,
                        data_registrazione
                    FROM utenti
                    ORDER BY data_registrazione DESC";
            
            $result = $this->db->query($query);
            $utenti = array();
            
            if($result && $result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $utenti[] = $row;
                }
            }
            
            return $utenti;
        }

        // Funzione per cancellare un utente
        public function cancellaUtente($utente_id){
            $stmt = $this->db->prepare("DELETE FROM utenti WHERE id = ?");
            $stmt->bind_param('i', $utente_id);
            
            return $stmt->execute();
        }

    }

?>