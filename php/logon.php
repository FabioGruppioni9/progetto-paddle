<?php
    require_once("bootstrap.php");

    $error = "";
    $success = "";

    if(isset($_POST['submit'])){
        $nome = trim($_POST['name']);
        $cognome = trim($_POST['surname']);
        $data_nascita = $_POST['date'];
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        
        if(empty($nome) || empty($cognome) || empty($data_nascita) || empty($username) || empty($password)){
            $error = "Compila tutti i campi";
        } else if(strlen($password) < 6){
            $error = "La password deve essere di almeno 6 caratteri";
        } else if($dbh->checkUsernameExists($username)){
            $error = "Username già esistente, scegline un altro";
        } else {
            if($dbh->registraUtente($nome, $cognome, $data_nascita, $username, $password)){
                $success = "Registrazione completata! Ora puoi effettuare il login.";
            } else {
                $error = "Errore durante la registrazione, riprova";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <title>Paddle Life - Registrazione</title>
    <link rel="stylesheet" href="css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
    <header>
        <h1 class="">Registrati</h1>
    </header>
    <!-- navbar -->
    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="login.php">Accedi</a></li>
        </ul>
    </nav>

    <!-- main -->
    <main class="login">
        <form action="logon.php" method="POST">
            <div class="container">
                <div class="col-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card-login card text-center">
                        <div class="main-header">
                            <h2>Registrati</h2>
                            <?php if($error): ?>
                                <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
                            <?php endif; ?>
                            <?php if($success): ?>
                                <p style="color: green; font-weight: bold;"><?php echo $success; ?></p>
                            <?php endif; ?>
                            <ul>
                                <li>
                                    <label for="name">Nome: </label>
                                    <input type="text" id="name" name="name" required />
                                </li>
                                <li>
                                    <label for="surname">Cognome: </label>
                                    <input type="text" id="surname" name="surname" required />
                                </li>
                                <li>
                                    <label for="date">Data di Nascita: </label>
                                    <input type="date" id="date" name="date" required />
                                </li>
                                <li>
                                    <label for="username">Username: </label>
                                    <input type="text" id="username" name="username" required />
                                </li>
                                <li>
                                    <label for="password">Password: </label>
                                    <input type="password" id="password" name="password" required />
                                </li>
                                <li>
                                    <input type="submit" name="submit" value="Invia" />
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </form>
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
</body>
</html>