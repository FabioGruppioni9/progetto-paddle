<?php
    require_once("bootstrap.php");

    if(!isset($_SESSION['ruolo']) || $_SESSION['ruolo'] !== 'admin'){
        header("Location: index.php");
        exit();
    }

    if(isset($_POST['cancella_utente'])){
        $utente_id = $_POST['utente_id'];
        
        if($utente_id == $_SESSION['user_id']){
            $errore = "Non puoi cancellare il tuo stesso account!";
        } else {
            if($dbh->cancellaUtente($utente_id)){
                $successo = "Utente cancellato con successo!";
            } else {
                $errore = "Errore durante la cancellazione dell'utente";
            }
        }
    }

    $utenti = $dbh->getTuttiGliUtenti();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <title>Paddle Life - Gestione Utenti</title>
    <link rel="stylesheet" href="css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
    <header>
        <h1 class="">Gestione Utenti</h1>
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

    <!-- Messaggi di successo o errore -->
    <?php if(isset($successo)): ?>
        <div class="messaggio successo">
            <?php echo $successo; ?>
        </div>
    <?php endif; ?>

    <?php if(isset($errore)): ?>
        <div class="messaggio errore">
            <?php echo $errore; ?>
        </div>
    <?php endif; ?>

    <!-- section Lista Utenti -->
    <section>
        <div class="section-header">
            <h2>Tutti gli Utenti Registrati</h2>
        </div>

        <div style="display:flex; justify-content: center;">
            <div class="recensioni-container" style="max-width: 1200px; padding: 0 20px;">
                <?php foreach($utenti as $utente): ?>
                    <div class="recensioni-container">
                        <div data-aos="fade-up" data-aos-delay="300" style="margin-bottom: 30px">
                            <div class="feature-card card text-center" style="width: 700px; max-width: 100%;">
                                <div class="card-body p-4" style="font-size: 20px">
                                    <h3><?php echo $utente['nome']; ?> <?php echo $utente['cognome']  ?></h3>
                                    
                                    <div class="prenotazione-body">
                                        <p><span class="prenotazione-campo" style="background-color: rgb(72, 94, 155); padding: 5px 10px; border-radius: 5px;">Username:</span> <?php echo $utente['username']; ?></p>
                                        
                                        <p><span class="prenotazione-campo" style="background-color: rgb(72, 94, 155); padding: 5px 10px; border-radius: 5px;">Data di Nascita:</span> <?php echo date('d/m/Y', strtotime($utente['data_nascita'])); ?></p>
                                        
                                        <p><span class="prenotazione-campo" style="background-color: rgb(72, 94, 155); padding: 5px 10px; border-radius: 5px;">Ruolo:</span> 
                                            <span style="color: <?php echo $utente['ruolo'] === 'admin' ? '#e74c3c' : '#27ae60'; ?>; font-weight: bold;">
                                                <?php echo strtoupper($utente['ruolo']); ?>
                                            </span>
                                        </p>
                                    </div>

                                    <?php if($utente['id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" action="gestione_utenti.php" style="margin-top: 15px;">
                                            <input type="hidden" name="utente_id" value="<?php echo $utente['id']; ?>" />
                                            <button type="submit" name="cancella_utente" class="btn-cancella" onclick="return confirm('Sei sicuro di voler cancellare l\'utente <?php echo $utente['nome'] . ' ' . $utente['cognome']; ?>?\n\nVerranno eliminate anche tutte le sue prenotazioni e recensioni!')">
                                                Cancella Utente
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <p style="color: #95a5a6; margin-top: 15px; font-style: italic;">
                                            (Non puoi cancellare il tuo account)
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>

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
</body>
</html>