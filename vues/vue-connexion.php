<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Connexion</title></head>
<body>
<h1>Connexion</h1>
<?php if (isset($erreur)): ?>
    <p style="color:red"><?= $erreur ?></p>
<?php endif; ?>
<form method="POST" action="/clients/connecter">
    <label>Email : <input type="email" name="email"></label><br>
    <label>Mot de passe : <input type="password" name="mdp"></label><br>
    <button type="submit">Se connecter</button>
</form>
</body>
</html>