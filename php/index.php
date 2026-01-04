<?php
    require_once("bootstrap.php");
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
        <h1 class="">Paddle Life</h1>
    </header>
    <!-- navbar -->
    <nav>
        <ul>
            <li><a href="login.php">Accedi</a></li>
            <li><a href="logon.php">Registrati</a></li>
            <li><a href="recensioni.php">Recensioni</a></li>
        </ul>
    </nav>

    <!-- Sezione immagini -->
    <section class="py-5" id="servizi">
        <div class="section-header">
            <h2>Le Nostre Immagini</h2>
        </div>
        
        <div class="container">
            <div class="row g-4">
                <!-- 1 -->
                <div class="col-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card card text-center">
                        <div class="card-body p-8">
                            <h4>Foto 1</h4>
                            <img src="img/campo1.jpg" alt="">
                        </div>
                    </div>
                </div>
                
                <!-- 2 -->
                <div class="col-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card card text-center">
                        <div class="card-body p-4">
                            <h4>Foto 2</h4>
                            <img clas="imm" src="img/racchetta.jpg" alt="">
                        </div>
                    </div>
                </div>
                
                <!-- 3 -->
                <div class="col-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card card text-center">
                        <div class="card-body p-4">
                            <h4>Foto 3</h4>
                            <img src="img/campo2.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- sezione informazioni -->
    <section class="py-5" id="servizi">
        <div class="section-header">
            <h2>Contatti e informazioni</h2>
            <h3>Siamo qui per aiutarti ad organizzare la tua partita perfetta</h3>
        </div>
        
        <div class="container">
            <div class="row g-4">
                <!-- 1 -->
                <div class="col-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card card text-center">
                        <div class="card-body p-8">
                            <h4>Dove Siamo</h4>
                            <p>Via del Prato, 321<br>54321 Cesena (FC)</p>
                        </div>
                    </div>
                </div>
                
                <!-- 2 -->
                <div class="col-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card card text-center">
                        <div class="card-body p-4">
                            <h4>Telefono</h4>
                            <a href="tel:+39 345 6784321" class="info">+39 345 6784321</a>
                            <p>Lun-Dom: 8:00 - 20:00</p>
                        </div>
                    </div>
                </div>
                
                <!-- 3 -->
                <div class="col-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card card text-center">
                        <div class="card-body p-4">
                            <h4>Email</h4>
                            <a href="mailto:info@paddle.it" class="info">info@paddle.it</a>
                            <p>Risposta entro 24h</p>
                        </div>
                    </div>
                </div>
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
                    <p>3 campi da Paddle<br>5 Istruttori<br>Ristorante</p>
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