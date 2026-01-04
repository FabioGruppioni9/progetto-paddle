<?php
    session_start();

    require_once("db/config.php");
    $dbh = new DatabaseHelper("localhost", "root", "Tokyunibo1975!", "progetto_paddle", 3306);
?>