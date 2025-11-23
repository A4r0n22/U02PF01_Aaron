<?php
// Funcions compartides per validar, afegir i mostrar dades

function validar_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validar_registre($data) {
    $errors = [];
    if (empty($data['nom'])) {
        $errors[] = 'El camp nom no pot estar buit.';
    } elseif (strlen($data['nom']) < 2) {
        $errors[] = 'El nom ha de tenir almenys 2 caràcters.';
    }

    if (empty($data['email'])) {
        $errors[] = 'El camp email no pot estar buit.';
    } elseif (!validar_email($data['email'])) {
        $errors[] = 'El correu no té un format vàlid.';
    }

    $valid_types = ['usuari', 'moderador', 'admin'];
    if (empty($data['tipus']) || !in_array($data['tipus'], $valid_types)) {
        $errors[] = 'Tipus d\'usuari no vàlid.';
    }

    return $errors;
}

function afegir_usuari($usuari) {
    if (!isset($_SESSION)) session_start();
    if (!isset($_SESSION['usuaris'])) {
        global $usuaris_inicials;
        $_SESSION['usuaris'] = $usuaris_inicials ?? [];
    }
    $_SESSION['usuaris'][] = $usuari;
}

function mostrar_usuaris_table($usuaris) {
    if (empty($usuaris)) {
        echo '<p>No hi ha usuaris registrats.</p>';
        return;
    }
    echo '<table class="taula-usuaris"><thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Tipus</th></tr></thead><tbody>';
    foreach ($usuaris as $u) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($u['id'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($u['nom'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($u['email'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($u['tipus'] ?? '') . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
}

function mostrar_productes_table($productes) {
    if (empty($productes)) {
        echo '<p>No hi ha productes disponibles.</p>';
        return;
    }
    echo '<table class="taula-productes"><thead><tr><th>ID</th><th>Nom</th><th>Descripció</th><th>Preu</th><th>Categoria</th></tr></thead><tbody>';
    foreach ($productes as $p) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($p['id'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($p['nom'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($p['descripcio'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars(number_format($p['preu'] ?? 0, 2)) . ' €</td>';
        echo '<td>' . htmlspecialchars($p['categoria'] ?? '') . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
}

?>
