<?php
include __DIR__ . '/includes/dades.php';
include __DIR__ . '/includes/funcions.php';

$productes = $productes_inicials;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catàleg de productes</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <h1>Catàleg de productes</h1>
        <nav><a href="index.php">Inici</a></nav>
    </header>
    <main>
        <?php mostrar_productes_table($productes); ?>
    </main>
    
</body>
</html>
