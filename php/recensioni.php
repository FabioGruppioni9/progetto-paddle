<?php
    require_once("bootstrap.php");

    if(isset($_POST['cancella_recensione']) && isset($_SESSION['ruolo']) && ($_SESSION['ruolo']) === 'admin'){
        $recensione_id = $_POST['recensione_id'];

        if($dbh->cancellaRecensione($recensione_id)){
            header("Location: recensioni.php");
            exit();
        } else {
            $errore = "Errore durante la cancellazione della recensione";
        }
    }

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

    $recensioni = $dbh->getRecensioni();
?>

<!DOCTYPE html>
<html lang="it">
    <head>
    <title>Paddle Life</title>
    <link rel="stylesheet" href="css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
    <header>
    <h1 class="">Recensioni</h1>
    </header>
    <!-- navbar -->
        <nav>
        <ul>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if(isset($_SESSION['ruolo']) && $_SESSION['ruolo'] === 'admin'): ?>
                    <li><a href="logout.php">Dashboard</a></li>
                <?php endif; ?>
            <?php else: ?>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="login.php">Accedi</a></li>
                <li><a href="logon.php">Registrati</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- section Le Mie Recensioni -->
    <section>
        <div class="section-header">
            <h2>Le Recensioni dei nostri Utenti</h2>
        </div>

        <div style="display:flex; justify-content: center;">
        <div class="recensioni-container" style="max-width: 1200px; padding: 0 20px;">

            <?php foreach($recensioni as $recensione): ?>
                <div class="recensioni-container">
                    <div data-aos="fade-up" data-aos-delay="300" style="margin-bottom: 30px">
                        <div class="feature-card card text-center" style="width: 700px; max-width: 100%;">
                            <div class="card-body p-4" style="font-size: 20px">

                                <h3><?php echo $recensione['nome']; ?> - <?php echo $recensione['cognome']  ?></h3>
                                
                                <div class="valutazione" style="color: #f39c12; font-size: 30px">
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

                                <div class="recensione-body" style="font-size: 20px">
                                    <p><?php echo $recensione['commento'] ?></p>
                                </div>

                                <?php if(isset($_SESSION['ruolo']) && $_SESSION['ruolo'] === 'admin'): ?>
                                    <form method="POST" action="recensioni.php" onsubmit="return confirm('Sei sicuro di voler cancellare questa recensione?')">
                                        <input type="hidden" name="recensione_id" value="<?php echo $recensione['id']; ?>" />
                                        <input type="submit" name="cancella_recensione" value="Cancella" />
                                    </form>
                                <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
        </div>
    </section>

    <!-- section Aggiungi Recensione -->
    <?php if(isset($_SESSION['ruolo']) && $_SESSION['ruolo'] === 'admin'): ?>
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
    <?php endif; ?>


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