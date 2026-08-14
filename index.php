<?php 
    // Iniciando Sessão
    session_start();

    // Verificação do método utilizado
    if ($_SERVER["REQUEST_METHOD"] == "POST") { //$_SERVER é uma super global
        $_SESSION["usuario"] = $_POST["usuario"];
        header("Location: logado.php");
        exit();
    }
    
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto Exemplo Sessão</title>
</head>
<body>
    <h3>Home</h3>
    <form action="" method="POST">
        <label for="usuario">Usuário:</label>
        <input type="text" name="usuario" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>