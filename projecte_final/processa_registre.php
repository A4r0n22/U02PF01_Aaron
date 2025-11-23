<?php
session_start();
include __DIR__ . '/includes/dades.php';
include __DIR__ . '/includes/funcions.php';

// Rebre dades POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registre.php');
    exit;
}

$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$tipus = isset($_POST['tipus']) ? trim($_POST['tipus']) : '';

$dades = ['nom' => $nom, 'email' => $email, 'tipus' => $tipus];

$errors = validar_registre($dades);

?><!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <title>Processament de registre</title>
    <link rel="stylesheet" href="css/styles.css">
    </head>
<body>
    <header>
        <h1>Processament de registre</h1>
        <nav><a href="index.php">Inici</a> | <a href="registre.php">Tornar al registre</a></nav>
    </header>
    <main>
    <?php
    if (!empty($errors)) {
        echo "<section class=\"errors\"><h2>S'han trobat errors</h2><ul>";
        foreach ($errors as $err) {
            echo '<li>' . htmlspecialchars($err) . '</li>';
        }
        echo '</ul></section>';
        echo "<p><a href=\"registre.php\">Tornar enrere</a></p>";
    } else {
        // Afegim l'usuari a la sessió (simulant BD)
        if (!isset($_SESSION['usuaris'])) {
            $_SESSION['usuaris'] = $usuaris_inicials;
        }
        $nou_id = count($_SESSION['usuaris']) + 1;
        $usuari = ['id' => $nou_id, 'nom' => $nom, 'email' => $email, 'tipus' => $tipus];
        $_SESSION['usuaris'][] = $usuari;

        echo '<section class="ok"><h2>Registre correcte</h2>';
        echo '<p>Usuari ' . htmlspecialchars($nom) . ' registrat amb èxit.</p>';
        echo "<p><a href=\"index.php\">Veure llistat d'usuaris</a></p>";
        echo '</section>';
    }
    ?>
    </main>
    <footer>
        <p>Processament del formulari de registre.</p>
    </footer>
</body>
</html>
