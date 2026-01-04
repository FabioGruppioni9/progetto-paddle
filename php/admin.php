<?php
    require_once("bootstrap.php");

    if(!isset($_SESSION['user_id']) || $_SESSION['ruolo'] !== 'admin' || $_SESSION['username'] !== 'admin'){
        header("Location: login.php");
        exit();
    }

    $nome_admin = $_SESSION['nome'];

    $messaggio = "";
    $errore = "";

    if(isset($_POST['cancella_prenotazione_admin'])){
        $prenotazione_id = $_POST['prenotazione_id'];
        
        if($dbh->cancellaPrenotazioneAdmin($prenotazione_id)){
            header("Location: admin.php?cancellata=success");
            exit();
        } else {
            $errore = "Errore nella cancellazione della prenotazione";
        }
    }

    if(isset($_GET['cancellata']) && $_GET['cancellata'] == 'success'){
        $messaggio = "Prenotazione cancellata con successo!";
    }

    $prenotazioni = $dbh->getTutteLePrenotazioni();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <title>Paddle Life - Admin</title>
    <link rel="stylesheet" href="css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
    <header>
        <h1 class="">Dashboard Admin</h1>
        <p style="color: black; font-size: 1.2em;">Benvenuto, <?php echo $nome_admin; ?>!</p>
    </header>
    <!-- navbar -->
    <nav>
        <ul>
            <li><a href="admin.php">Prenotazioni</a></li>
            <li><a href="recensioni.php">Recensioni</a></li>
            <li><a href="gestione_utenti.php">Gestione Utenti</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <!-- Main -->
    <main>
        <div class="prenotazioni-container">
            
            <!-- Messaggio di successo -->
            <?php if($messaggio): ?>
                <div class="messaggio successo"><?php echo $messaggio; ?></div>
            <?php endif; ?>
            
            <!-- Messaggio di errore -->
            <?php if($errore): ?>
                <div class="messaggio errore"><?php echo $errore; ?></div>
            <?php endif; ?>
            
            <?php if(count($prenotazioni) > 0): ?>
                <div class="totale-prenotazioni">
                    <strong>Totale Prenotazioni: <?php echo count($prenotazioni); ?></strong>
                </div>

                <?php foreach($prenotazioni as $prenotazione): ?>
                    <div class="prenotazione-card">
                        <div class="prenotazione-header">
                            <div class="utente-info">
                                <?php echo $prenotazione['nome'] . ' ' . $prenotazione['cognome']; ?>
                            </div>
                        </div>

                        <div class="prenotazione-dettagli">
                            <div class="dettaglio-item">
                                <span class="dettaglio-label">Data Prenotazione</span>
                                <span class="dettaglio-valore">
                                    <?php echo date('d/m/Y', strtotime($prenotazione['data_prenotazione'])); ?>
                                </span>
                            </div>

                            <div class="dettaglio-item">
                                <span class="dettaglio-label"> Turno</span>
                                <span class="dettaglio-valore"><?php echo $prenotazione['turno']; ?></span>
                            </div>

                            <div class="dettaglio-item">
                                <span class="dettaglio-label">Campo</span>
                                <span class="dettaglio-valore">
                                    <?php echo $prenotazione['campo_nome']; ?>
                                </span>
                            </div>

                            <div class="dettaglio-item">
                                <span class="dettaglio-label">Descrizione Campo</span>
                                <span class="dettaglio-valore">
                                    <?php echo $prenotazione['campo_descrizione']; ?>
                                </span>
                            </div>

                            <div class="dettaglio-item">
                                <span class="dettaglio-label">ID Prenotazione</span>
                                <span class="dettaglio-valore">#<?php echo $prenotazione['id']; ?></span>
                            </div>

                            <div class="dettaglio-item">
                                <span class="dettaglio-label">Data Creazione</span>
                                <span class="dettaglio-valore">
                                    <?php echo date('d/m/Y H:i', strtotime($prenotazione['data_creazione'])); ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Pulsante di cancellazione -->
                        <div style="text-align: right;">
                            <button class="btn-cancella-admin" 
                                    onclick="mostraConferma(<?php echo $prenotazione['id']; ?>, '<?php echo $prenotazione['nome'] . ' ' . $prenotazione['cognome']; ?>', '<?php echo $prenotazione['campo_nome']; ?>', '<?php echo date('d/m/Y', strtotime($prenotazione['data_prenotazione'])); ?>', '<?php echo $prenotazione['turno']; ?>')">
                                 Cancella Prenotazione
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <div class="nessuna-prenotazione">
                    <h2> Nessuna prenotazione presente</h2>
                    <p>Non ci sono ancora prenotazioni nel sistema.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal di conferma cancellazione -->
    <div id="modalConferma" class="modal-conferma">
        <div class="modal-conferma-content">
            <h3>Conferma Cancellazione</h3>
            <p id="testoConferma"></p>
            <div class="modal-conferma-buttons">
                <form method="POST" action="admin.php" style="display: inline;">
                    <input type="hidden" name="prenotazione_id" id="prenotazioneIdInput">
                    <button type="submit" name="cancella_prenotazione_admin" class="btn-conferma">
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

    <script src="js/admin.js"></script>
</body>
</html>