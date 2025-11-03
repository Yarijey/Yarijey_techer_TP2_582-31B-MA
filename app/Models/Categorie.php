<?php
namespace App\Models; 

use PDO;

class Categorie {
  private int $id;
  private string $nom;

  public function __construct(int $id, string $nom) {
    $this->id = $id;
    $this->nom = $nom;
  }

  // --- Getters ---
  public function getId(): int {
    return $this->id;
  }

  public function getNom(): string {
    return $this->nom;
  }

  // --- Récupérer toutes les catégories ---
  public static function getAll(PDO $pdo): array {
    $sql = "SELECT * FROM categorie ORDER BY nom ASC";
    $stmt = $pdo->query($sql);
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $categories = [];
    foreach ($resultats as $row) {
      $categories[] = new Categorie($row['id'], $row['nom']);
    }
    return $categories;
  }

  // --- Compter les utilisations de mots dans une catégorie ---
  public static function compterUtilisationMots(PDO $pdo, string $nomCategorie): int {
    $sql = "
      SELECT COUNT(DISTINCT mp.mot_id) AS total
      FROM mot_poeme mp
      JOIN mot ON mp.mot_id = mot.id
      JOIN categorie ON mot.categorie_id = categorie.id
      WHERE categorie.nom = :nomCategorie
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nomCategorie' => $nomCategorie]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return (int) $row['total'];
  }
}