<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Mon espace</title></head>
<body>
<h1>Bonjour <?= $_SESSION["prenom"] ?> <?= $_SESSION["nom"] ?> !</h1>
<a href="/produits/recherche">Rechercher un magazine</a> |
<a href="/clients/deconnecter">Se déconnecter</a>
</body>
</html>