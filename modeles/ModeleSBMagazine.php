<?php
require 'vendor/autoload.php';
use Laminas\Escaper\Escaper;

class ModeleSBMagazine {
    private static $connexion = null;

    private function __construct() {
        self::$connexion = new PDO(
            'mysql:host=db;dbname=sbmagazin',
            'user',
            'password'
        );
    }

    private static function getConnexion() {
        if (self::$connexion == null) {
            new ModeleSBMagazine();
        }
        return self::$connexion;
    }

    public static function getClient($email, $mdp) {
        $bd = self::getConnexion();
        $sql = "SELECT id, nom, prenom FROM client WHERE email = :email AND mdp = :mdp";
        $st = $bd->prepare($sql);
        $st->execute([':email' => $email, ':mdp' => $mdp]);
        $client = $st->fetch(PDO::FETCH_ASSOC);
        $st->closeCursor();
        return $client;
    }

    public static function rechercherProduits($motcle) {
        $bd = self::getConnexion();
        $sql = "SELECT * FROM produit WHERE nom LIKE :motcle OR description LIKE :motcle";
        $st = $bd->prepare($sql);
        $st->execute([':motcle' => '%' . $motcle . '%']);
        $produits = $st->fetchAll(PDO::FETCH_ASSOC);
        $st->closeCursor();
        return $produits;
    }

    public static function getProduit($id) {
        $bd = self::getConnexion();
        $sql = "SELECT * FROM produit WHERE id = :id";
        $st = $bd->prepare($sql);
        $st->execute([':id' => $id]);
        $produit = $st->fetch(PDO::FETCH_ASSOC);
        $st->closeCursor();
        return $produit;
    }

    public static function getAvisProduit($idProduit) {
        $bd = self::getConnexion();
        $sql = "SELECT a.*, c.nom, c.prenom FROM avis a 
                JOIN client c ON a.id_client = c.id 
                WHERE a.id_produit = :id";
        $st = $bd->prepare($sql);
        $st->execute([':id' => $idProduit]);
        $avis = $st->fetchAll(PDO::FETCH_ASSOC);
        $st->closeCursor();
        return $avis;
    }

    public static function enregistrerAvis($idProduit, $idClient, $note, $commentaire) {
        $bd = self::getConnexion();
        $sql = "INSERT INTO avis (id_produit, id_client, note, commentaire) 
                VALUES (:idProduit, :idClient, :note, :commentaire)";
        $st = $bd->prepare($sql);
        $st->execute([
            ':idProduit'    => $idProduit,
            ':idClient'     => $idClient,
            ':note'         => $note,
            ':commentaire'  => $commentaire
        ]);
        $st->closeCursor();
    }
}
?>