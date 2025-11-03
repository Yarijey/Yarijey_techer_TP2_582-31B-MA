<?php
namespace App\Models;

use PDO;

class Mot_Utilisateur {
    private int $mot_id;
    private int $utilisateur_id;

    public function __construct(int $mot_id, int $utilisateur_id) {
        $this->mot_id = $mot_id;
        $this->utilisateur_id = $utilisateur_id;
    }

    // Enregistrer la liaison mot <-> utilisateur
    public function enregistrer(PDO $pdo): void {
        $sql = "INSERT INTO mot_utilisateur (mot_id, utilisateur_id)
                VALUES (:mot_id, :utilisateur_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':mot_id' => $this->mot_id,
            ':utilisateur_id' => $this->utilisateur_id
        ]);
    }

    // Supprimer la liaison
    public function supprimer(PDO $pdo): void {
        $sql = "DELETE FROM mot_utilisateur WHERE mot_id = :mot_id AND utilisateur_id = :utilisateur_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':mot_id' => $this->mot_id,
            ':utilisateur_id' => $this->utilisateur_id
        ]);
    }

    // Récupérer tous les mots liés à un utilisateur
    public static function afficherPourUtilisateur(PDO $pdo, int $utilisateur_id): array {
        $sql = "SELECT mot.* 
                FROM mot_utilisateur 
                JOIN mot ON mot.id = mot_utilisateur.mot_id 
                WHERE mot_utilisateur.utilisateur_id = :utilisateur_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':utilisateur_id' => $utilisateur_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}