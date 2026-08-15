<?php
session_start();

session_destroy();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sessão Encerrada</title>
</head>
<body>

    <h1>Sessão encerrada!</h1>

    <p>A sessão foi encerrada com sucesso.</p>

    <a href="index.php">Iniciar uma nova sessão</a>

</body>
</html>