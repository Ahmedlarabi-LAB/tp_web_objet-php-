<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>TP PHP - Semestre 4</title>
</head>
<body>

<header>
    <h1>TP PHP - Semestre 4</h1>
</header>
<nav>
    <ul>
        <li><a href="index.php">accueil</a></li>
        
        <?php if(isset($_SESSION["user"])): ?>
            <li><a href="lecturejson.php">Produits (json)</a></li>
            <li><a href="lecturexml.php">Produits (xml)</a></li>
            <li><a href="admin.php">Admin</a></li>
            <li><a href="deconnexion.php">Déconnexion</a></li>
        <?php else: ?>
            <li><a href="formulaire.php">connexion</a></li>
        <?php endif; ?>
    </ul>
</nav>
<footer>
    <p>PHP semestre 4 - Hoguin</p>
</footer>

</body>
</html>