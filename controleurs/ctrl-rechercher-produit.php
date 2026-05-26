<?php
$motcle = $_POST["motcle"] ?? '';
require "modeles/ModeleSBMagazine.php";
$produits = ModeleSBMagazine::rechercherProduits($motcle);
require "vues/vue-recherche-produit.php";
?>