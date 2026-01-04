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

    if(isset($_POST['prenota'])){
        $data = $_POST['data'];
        $turno = $_POST['turno'];
        
        $risultato = $dbh->creaPrenotazioneAutomatica($utente_id, $data, $turno);
        
        if($risultato){
            $messaggio = "Prenotazione effettuata con successo per il " . date('d/m/Y', strtotime($data)) . " alle " . $turno;
        } else {
            $errore = "Nessun campo disponibile per questa data e orario";
        }
    }

    $mese_corrente = new DateTime();
    $mese_prossimo = new DateTime();
    $mese_prossimo->modify('+1 month');

    function generaGiorniMese($data_mese) {
        $primo_giorno = new DateTime($data_mese->format('Y-m-01'));
        $ultimo_giorno = new DateTime($data_mese->format('Y-m-t'));
        
        $giorni = array();
        $data_corrente = clone $primo_giorno;
        
        while($data_corrente <= $ultimo_giorno){
            $giorni[] = clone $data_corrente;
            $data_corrente->modify('+1 day');
        }
        
        return $giorni;
    }

    $giorni_mese1 = generaGiorniMese($mese_corrente);
    $giorni_mese2 = generaGiorniMese($mese_prossimo);

    $turni = array(
        "08:00-10:00",
        "10:00-12:00",
        "14:00-16:00",
        "16:00-18:00",
        "18:00-20:00"
    );
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <title>Paddle Life - Prenotazione Campi</title>
    <link rel="stylesheet" href="css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
    <header>
        <h1 class="">Prenotazione Campo</h1>
        <p style="color: black; font-size: 1.2em;">Prenota subito un campo <?php echo $nome_utente; ?>!</p>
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

    <!-- Main - Calendario Prenotazioni -->
    <main>
        <?php if($messaggio): ?>
            <div class="messaggio successo"><?php echo $messaggio; ?></div>
        <?php endif; ?>
        
        <?php if($errore): ?>
            <div class="messaggio errore"><?php echo $errore; ?></div>
        <?php endif; ?>

        <div class="calendario-container">
            <!-- Primo Mese -->
            <h2 class="mese-titolo"><?php echo $mese_corrente->format('F Y'); ?></h2>
            <div class="calendario-grid">
                <div class="giorno-header">Lun</div>
                <div class="giorno-header">Mar</div>
                <div class="giorno-header">Mer</div>
                <div class="giorno-header">Gio</div>
                <div class="giorno-header">Ven</div>
                <div class="giorno-header">Sab</div>
                <div class="giorno-header">Dom</div>
                
                <?php 
                $oggi = new DateTime();
                foreach($giorni_mese1 as $giorno): 
                    $passato = $giorno < $oggi;
                    $data_formato = $giorno->format('Y-m-d');
                    $giorno_numero = $giorno->format('d');
                ?>
                    <button 
                        class="giorno-btn <?php echo $passato ? 'passato' : ''; ?>" 
                        onclick="<?php echo !$passato ? "mostraTurni('{$data_formato}')" : ''; ?>"
                        <?php echo $passato ? 'disabled' : ''; ?>>
                        <?php echo $giorno_numero; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Secondo Mese -->
            <h2 class="mese-titolo"><?php echo $mese_prossimo->format('F Y'); ?></h2>
            <div class="calendario-grid">
                <div class="giorno-header">Lun</div>
                <div class="giorno-header">Mar</div>
                <div class="giorno-header">Mer</div>
                <div class="giorno-header">Gio</div>
                <div class="giorno-header">Ven</div>
                <div class="giorno-header">Sab</div>
                <div class="giorno-header">Dom</div>
                
                <?php foreach($giorni_mese2 as $giorno): 
                    $data_formato = $giorno->format('Y-m-d');
                    $giorno_numero = $giorno->format('d');
                ?>
                    <button 
                        class="giorno-btn" 
                        onclick="mostraTurni('<?php echo $data_formato; ?>')">
                        <?php echo $giorno_numero; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Modal per selezionare il turno -->
        <div id="modalTurni" class="modal">
            <div class="modal-content">
                <span class="close" onclick="chiudiModal()">&times;</span>
                <h2>Seleziona un turno</h2>
                <p id="dataSelezionata"></p>
                
                <form method="POST" action="prenotazione_campi.php">
                    <input type="hidden" name="data" id="dataInput">
                    <?php foreach($turni as $turno): ?>
                        <button type="submit" name="prenota" value="1" class="turno-btn" 
                                onclick="document.getElementById('turnoInput').value='<?php echo $turno; ?>'">
                            <?php echo $turno; ?>
                        </button>
                    <?php endforeach; ?>
                    <input type="hidden" name="turno" id="turnoInput">
                </form>
            </div>
        </div>
    </main>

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

    <script src="js/prenotazione_campi.js"></script>
</body>
</html>