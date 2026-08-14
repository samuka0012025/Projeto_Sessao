<?php
    // Inicio sessão 
    session_start();

    // Encerro sessão
    session_destroy();

    header("Location: index.php");
?>