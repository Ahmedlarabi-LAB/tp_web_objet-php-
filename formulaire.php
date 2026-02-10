 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Connexion</title>
</head>
<body>
    <header>
        <h1>TP PHP - semestre 4</h1>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">accueil</a></li>
            <li><a href="formulaire.php">connexion</a></li>
        </ul>
    </nav>

    <main>
        <form action="action.php" method="post">
            <fieldset>
                <legend>Authentification</legend>
                
                <label for="login">Login</label>
                <input type="text" name="login" id="login" required>

                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" required>

                <button type="submit">Envoyer</button>
            </fieldset>
        </form>
    </main>

    <footer>
        <p>PHP semestre 4 - Hoguin</p>
    </footer>
</body>
</html>