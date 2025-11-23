<?php
// Processa el formulari  (formulari.php)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulari.php');
    exit;
}

$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$edat = isset($_POST['edat']) ? (int) $_POST['edat'] : null;
$pais = isset($_POST['pais']) ? $_POST['pais'] : '';
$ETPXAVIER = isset($_POST['ETPXAVIER']) ? true : false;

?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <title>Resultat formulari</title>
    <link rel="stylesheet" href="css/styles.css">
    </head>
<body>
    <header>
        <h1>Resultat del formulari</h1>
        <nav><a href="formulari.php">Tornar</a> | <a href="index.php">Inici</a></nav>
    </header>
    <main>
        <section>
            <h2>Missatge personalitzat</h2>
            <?php
            if ($nom === '') {
                echo '<p>Cal indicar un nom.</p>';
            } else {
                echo '<p>Hola, ' . htmlspecialchars($nom) . '.</p>';
                if ($edat !== null && $edat !== 0) {
                    if ($edat < 18) {
                        echo '<p>Sembles menor d\'edat (' . $edat . ' anys).</p>';
                    } else {
                        echo '<p>Tens ' . $edat . ' anys. Accés normal.</p>';
                    }
                }
                echo '<p>País: ' . htmlspecialchars($pais) . '</p>';
                echo '<p>ETPXAVIER: ' . ($ETPXAVIER ? 'Subscriu' : 'No subscriu') . '</p>';
            }

            //  var_dump 
            echo '<h3>Tipus de dades (var_dump)</h3><pre>';
            var_dump($nom, $edat, $pais, $ETPXAVIER);
            echo '</pre>';
            ?>
        </section>
    </main>
    
</body>
</html>
