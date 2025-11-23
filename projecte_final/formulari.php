<?php
// Formulari d'exemple per GET/POST i condicions
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulari </title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <h1>Formulari </h1>
        <nav><a href="index.php">Inici</a></nav>
    </header>
    <main>
        <form action="processa.php" method="post">
            <label>Nom:<br>
                <input type="text" name="nom" required>
            </label><br><br>

            <label>Edat:<br>
                <input type="number" name="edat" min="0" max="120">
            </label><br><br>

            <label>País:<br>
                <select name="pais">
                    <option value="España">España</option>
                    <option value="França">França</option>
                    <option value="Alemania">Alemania</option>
                    <option value="Italia">Italia</option>
                    <option value="Portugal">Portugal</option>
                    <option value="altra">Altres</option>
                </select>
            </label><br><br>

            <label><input type="checkbox" name="ETPXAVIER" value="si"> Subscriure a ETPXAVIER</label><br><br>

            <button type="submit">Enviar</button>
        </form>
    </main>
    
</body>
</html>
