<?php
    require_once("bootstrap.php");

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    if($_SESSION['username'] === 'admin' && $_SESSION['ruolo'] === 'admin'){
        header("Location: admin.php");
        exit();
    }

    $id_utente = $_SESSION['user_id'];
    $nome_utente = $_SESSION['nome'];

    $mine_recensioni = $dbh->getMineRecensioni($id_utente);

    if(isset($_POST['submit'])){
        $commento = $_POST['commento'];
        $valutazione = $_POST['valutazione'];
        
        $risultato = $dbh->inserisciRecensione($id_utente, $commento, $valutazione);
        
        if($risultato){
            header("Location: utente.php?success=1");
            exit();
        } else {
            $errore = "Errore nell'inserimento della recensione. Riprova.";
        }
    }

    if(isset($_GET['success'])){
        $successo = "Recensione inserita con successo!";
    }

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <title>Paddle Life - Area Utente</title>
    <link rel="stylesheet" href="css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
    <header>
        <h1 class="">Dashboard Utente</h1>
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

    <!-- Le Mie Recensioni -->
    <section>
        <div class="section-header">
            <h2>Ecco le tue Recensioni <?php echo $nome_utente ?></h2>
        </div>

        <div style="display:flex; justify-content: center;">
            <div class="recensioni-container" style="max-width: 1200px; padding: 0 20px; background-color: rgba(255, 255, 255, 0.526);">
                <?php if(count($mine_recensioni) > 0): ?>
                    <?php foreach($mine_recensioni as $recensione): ?>
                        <div style="margin-bottom: 30px;">
                            <div data-aos="fade-up" data-aos-delay="300">
                                <div class="feature-card card text-center" style="width: 700px; max-width: 100%; background-color: rgba(255, 255, 255, 0.526); border: none;">
                                    <div class="card-body p-4" style="background-color: rgba(255, 255, 255, 0.526); font-size: 28px">

                                        <h3 style="color: black;"><?php echo $recensione['nome']; ?> - <?php echo $recensione['cognome']  ?></h3>
                                        
                                        <div class="valutazione" style="color: #c9810dff;">
                                            <?php
                                                for($i = 1; $i <= 5; $i++){
                                                    if($i <= $recensione['valutazione']){
                                                        echo '★'; 
                                                    } else {
                                                        echo '☆'; 
                                                    }
                                                }
                                            ?>
                                        </div>
                                    </div>
                                    
                                    <div class="recensione-body" style="background-color: white; font-size: 20px">
                                        <p style="color: #333;"><?php echo $recensione['commento'] ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                <?php else: ?>

                    <div class="alert" style="text-align: center; padding: 20px;">
                        <p>Non hai ancora scritto nessuna recensione.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<!-- section Aggiungi Recensione -->
<section class="add-recensione">
    <form action="utente.php" method="POST">
        <div class="container-recensioni">
            <div class="main-header">
                <h2>Aggiungi una recensione</h2>
            </div>
            <div>
                <ul>
                    <li>
                        <label>Valutazione:</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="valutazione" value="5" required />
                            <label for="star5" title="5 stelle">★</label>
                            
                            <input type="radio" id="star4" name="valutazione" value="4" />
                            <label for="star4" title="4 stelle">★</label>
                            
                            <input type="radio" id="star3" name="valutazione" value="3" />
                            <label for="star3" title="3 stelle">★</label>
                            
                            <input type="radio" id="star2" name="valutazione" value="2" />
                            <label for="star2" title="2 stelle">★</label>
                            
                            <input type="radio" id="star1" name="valutazione" value="1" />
                            <label for="star1" title="1 stella">★</label>
                        </div>
                    </li>
                    <li class="commento">
                        <label class="recensioni-label" for="commento">Commento:</label>
                        <textarea id="commento" name="commento" rows="8" required></textarea>
                    </li>
                    <li style="margin-top: 20px;">
                        <input type="submit" name="submit" value="Invia" />
                    </li>
                </ul>
            </div>
        </div>
    </form>  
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