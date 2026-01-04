<?php
require_once("bootstrap.php");

$error = "";

if(isset($_POST['submit'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if(empty($username) || empty($password)){
        $error = "Compila tutti i campi";
    } else {
        $user = $dbh->checkLogin($username, $password);
        
        if($user){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['cognome'] = $user['cognome'];
            $_SESSION['ruolo'] = $user['ruolo'];
            
            if($username === 'admin' && $user['ruolo'] === 'admin'){
                header("Location: admin.php");
            } else {
                header("Location: utente.php");
            }
            exit();
        } else {
            $error = "Username o password errati";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <title>Paddle Life - Login</title>
    <link rel="stylesheet" href="css/style.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
    <header>
        <h1 class="">Login</h1>
    </header>
    <!-- navbar -->
    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="logon.php">Registrati</a></li>
        </ul>
    </nav>

    <!-- main -->
    <main class="login">
        <form action="login.php" method="POST">
            <div class="container">
                <div class="col-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card-login card text-center">
                        <div class="main-header">
                            <h2>Login</h2>
                            <?php if($error): ?>
                                <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
                            <?php endif; ?>
                            <ul>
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