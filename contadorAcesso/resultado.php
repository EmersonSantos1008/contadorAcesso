<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contador de Visitas</title>
</head>
<body>

    <h1>Contador de Visitas</h1>
    <hr>

    <p>
        A página anterior foi visitada
        <strong><?php echo $_SESSION['visitas']; ?></strong>
        vez(es) nesta sessão.
    </p>

    <a href="index.php">Voltar e continuar contando</a>

    <br><br>

    <a href="encerra.php">Sair</a>

</body>
</html>