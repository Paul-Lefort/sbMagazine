<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Recherche</title></head>
<body>
<h1>Rechercher un magazine</h1>
<form method="POST" action="/produits/rechercher">
    <input type="text" name="motcle" placeholder="Mot clé...">
    <button type="submit">Rechercher</button>
</form>

<?php if (isset($produits)): ?>
    <?php if (empty($produits)): ?>
        <p>Aucun résultat.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($produits as $p): ?>
                <li>
                    <a href="/produits/<?= $p['id'] ?>"><?= $p['nom'] ?></a>
                    — <?= $p['prix'] ?>€
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endif; ?>
</body>
</html>