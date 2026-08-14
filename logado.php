<?php
    session_start();

    if (!isset($_SESSION["usuario"])) {
        echo "Usuário não logado!";
        exit();
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logado</title>
</head>
<body>
    <h4>Bem-vindo!</h4>
    <p>
        Usuário logado: <?php echo $_SESSION["usuario"];?>
    </p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>