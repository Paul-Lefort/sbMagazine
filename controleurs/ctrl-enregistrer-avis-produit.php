<?php
if (!isset($_SESSION["id"])) {
    header("Location: /clients/connexion");
    exit;
}

$note           = $_POST["note"];
$commentaire    = $_POST["commentaire"];

require "modeles/ModeleSBMagazine.php";
ModeleSBMagazine::enregistrerAvis($idProduit, $_SESSION["id"], $note, $commentaire);
header("Location: /produits/" . $idProduit);
?>