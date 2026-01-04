<?php
    require_once("bootstrap.php");

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    $nome_utente = $_SESSION['nome'];
    $utente_id = $_SESSION['user_id'];

    $messaggio = "";
    $errore = "";

    if(isset($_POST['cancella_prenotazione'])){
    $prenotazione_id = $_POST['prenotazione_id'];
    
    if($dbh->cancellaPrenotazione($prenotazione_id, $utente_id)){
        header("Location: mie_prenotazioni.php?cancellata=success");
        exit();
    } else {
        $errore = "Errore nella cancellazione della prenotazione";
    }
    }

    if(isset($_GET['cancellata']) && $_GET['cancellata'] == 'success'){
        $messaggio = "Prenotazione cancellata con successo!";
    }

    $prenotazioni = $dbh->getPrenotazioniUtente($utente_id);

    $oggi = date('Y-m-d');
    $prenotazioni_future = array();

    foreach($prenotazioni as $prenotazione){
        if($prenotazione['data_prenotazione'] >= $oggi){
            $prenotazioni_future[] = $prenotazione;
        }
    }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <title>Paddle Life - Le Mie Prenotazioni</title>
    <link rel="stylesheet" href="css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
    <header>
        <h1 class="">Le Mie Prenotazioni</h1>
        <p style="color: black; font-size: 1.2em;">Benvenuto, <?php echo $nome_utente; ?>!</p>
    </header>
    
    <!-- navbar -->
    <nav>
        <ul>
            <li><a href="utente.php">Le Mie Recensioni</a></li>
            <li><a href="mie_prenotazioni.php">Le Mie Prenotazioni</a></li>
            <li><a href="prenotazione_campi.php">Prenotazione Campi</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <!-- Main - Prenotazioni -->
    <main id="prenotazioni">

        <!-- Messaggio di successo eliminazione prenotazione -->
        <?php if($messaggio): ?>
            <div class="messaggio successo"><?php echo $messaggio; ?></div>
        <?php endif; ?>
        
        <!-- Messaggio di fallimento eliminazione prenotazione -->
        <?php if($errore): ?>
            <div class="messaggio errore"><?php echo $errore; ?></div>
        <?php endif; ?>
        
        <?php if(!empty($prenotazioni_future)): ?>
            <div class="section-header">
                <h2>Prenotazioni</h2>
            </div>
            <div>
                <?php foreach($prenotazioni_future as $prenotazione): ?>
                    <?php
                        $data_obj = new DateTime($prenotazione['data_prenotazione']);
                        $data_formattata = $data_obj->format('d/m/Y');
                        $giorno_settimana = $data_obj->format('l');
                        
                        $giorni_ita = [
                            'Monday' => 'Lunedì',
                            'Tuesday' => 'Martedì',
                            'Wednesday' => 'Mercoledì',
                            'Thursday' => 'Giovedì',
                            'Friday' => 'Venerdì',
                            'Saturday' => 'Sabato',
                            'Sunday' => 'Domenica'
                        ];
                        $giorno_ita = $giorni_ita[$giorno_settimana];
                        
                        $creazione_obj = new DateTime($prenotazione['data_creazione']);
                        $creazione_formattata = $creazione_obj->format('d/m/Y H:i');
                    ?>
                    
                    <div class="container">
                        <div class="row g-4">
                            <div class="col-4" data-aos="fade-up" data-aos-delay="100">
                                <div class="feature-card card text-center">
                                    <div class="card-body p-8">
                                        <p class="prenotazione-campo"><?php echo $prenotazione['campo_nome']; ?>
                                        <p class="prenotazione-body"><?php echo $giorno_ita . ', ' . $data_formattata; ?></p>
                                        <p class="prenotazione-body"><?php echo $prenotazione['turno']; ?></p>
                                        <?php echo $prenotazione['campo_descrizione']; ?>
                                        <div class="data-creazione">
                                           <p class="prenotazione-body"> Prenotato il: <?php echo $creazione_formattata; ?></p>
                                        </div>

                                        <button class="btn-cancella" 
                                                onclick="mostraConferma(<?php echo $prenotazione['id']; ?>, '<?php echo $prenotazione['campo_nome']; ?>', '<?php echo $giorno_ita . ', ' . $data_formattata; ?>', '<?php echo $prenotazione['turno']; ?>')">
                                            Cancella Prenotazione
                                        </button>
                                    </div>
                                </div>
                            </div>  
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-prenotazioni">
                <h3>Nessuna Prenotazione Attiva</h3>
                <p>Non hai ancora prenotato nessun campo</p>
                <a href="prenotazione_campi.php" class="btn-prenota">Prenota Ora</a>
            </div>
        <?php endif; ?>

    </main>

    <!-- Modal di conferma cancellazione -->
    <div id="modalConferma" class="modal-conferma">
        <div class="modal-conferma-content">
            <h3>Conferma Cancellazione</h3>
            <p id="testoConferma"></p>
            <div class="modal-conferma-buttons">
                <form method="POST" action="mie_prenotazioni.php" style="display: inline;">
                    <input type="hidden" name="prenotazione_id" id="prenotazioneIdInput">
                    <button type="submit" name="cancella_prenotazione" class="btn-conferma">
                        Sì, cancella
                    </button>
                </form>
                <button class="btn-annulla" onclick="chiudiConferma()">Annulla</button>
            </div>
        </div>
    </div>

    <!-- footer -->
    <footer>
        <div class="container">
            <div class="row2">
                <div class="col-lg-4 mb-4">
                    <h5>Campi da Paddle</h5>
                    <p>Il miglior circolo in tutta la Romagna!</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Servizi</h5>
                    <p>5 campi da Paddle<br>5 Istruttori<br>Ristorante</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Orari di Apertura</h5>
                    <p>Infrasettimanali: 8:00 - 20:00<br>Weekend: 8:00 - 18:00<br>Festivi: Chiuso</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/mie_prenotazioni.js"></script>
</body>
</html>