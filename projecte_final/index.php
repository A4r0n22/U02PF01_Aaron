<?php
session_start();
include __DIR__ . '/includes/dades.php';
include __DIR__ . '/includes/funcions.php';

// Assegurem que l'array d'usuaris de la sessió existeixi
if (!isset($_SESSION['usuaris'])) {
    $_SESSION['usuaris'] = $usuaris_inicials;
}

$usuaris_actuals = $_SESSION['usuaris'];
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projecte U02PF01 - Portal</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <h1>Projecte U02PF01: Portal d'usuaris i productes</h1>
        <nav>
            <a href="index.php">Inici</a> |
            <a href="registre.php">Registre d'usuari</a> |
            <a href="formulari.php">Formulari </a> |
            <a href="productes.php">Catàleg de productes</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Llistat d'usuaris registrats</h2>
            <?php mostrar_usuaris_table($usuaris_actuals); ?>
        </section>

        
    </main>

</body>
</html>
