<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title><?= $produit['nom'] ?></title></head>
<body>
<h1><?= $produit['nom'] ?></h1>
<p><?= $produit['description'] ?></p>
<p><strong>Prix :</strong> <?= $produit['prix'] ?>€</p>
<p><strong>Catégorie :</strong> <?= $produit['categorie'] ?></p>

<h2>Avis</h2>
<?php if (empty($avis)): ?>
    <p>Aucun avis pour le moment.</p>
<?php else: ?>
    <?php foreach ($avis as $a): ?>
        <div>
            <strong><?= $a['prenom'] ?> <?= $a['nom'] ?></strong>
            — Note : <?= $a['note'] ?>/5
            <p><?= $a['commentaire'] ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (isset($_SESSION["id"])): ?>
    <h2>Laisser un avis</h2>
    <form method="POST" action="/produits/<?= $produit['id'] ?>/avis/enregistrer">
        <label>Note (1-5) : <input type="number" name="note" min="1" max="5"></label><br>
        <label>Commentaire : <textarea name="commentaire"></textarea></label><br>
        <button type="submit">Envoyer</button>
    </form>
<?php else: ?>
    <p><a href="/clients/connexion">Connectez-vous</a> pour laisser un avis.</p>
<?php endif; ?>

<br><a href="/produits/recherche">← Retour à la recherche</a>
</body>
</html>