<?php
session_start();
include __DIR__ . '/includes/dades.php';
include __DIR__ . '/includes/funcions.php';

// Si hi ha dades POST -> processa_registre.php
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registre d'usuari</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <h1>Registre d'usuari</h1>
        <nav><a href="index.php">Inici</a></nav>
    </header>

    <main>
        <form action="processa_registre.php" method="post">
            <label>Nom:<br>
                <input type="text" name="nom" required maxlength="100">
            </label><br><br>

            <label>Email:<br>
                <input type="email" name="email" required>
            </label><br><br>

            <label>Tipus d'usuari:<br>
                <select name="tipus" required>
                    <option value="usuari">Usuari</option>
                    <option value="moderador">Moderador</option>
                    <option value="admin">Administrador</option>
                </select>
            </label><br><br>

            <button type="submit">Registrar</button>
        </form>
    </main>

    
</body>
</html>
