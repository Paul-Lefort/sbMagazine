<?php
require "modeles/ModeleSBMagazine.php";
$produit = ModeleSBMagazine::getProduit($idProduit);
$avis    = ModeleSBMagazine::getAvisProduit($idProduit);
require "vues/vue-produit.php";
?>