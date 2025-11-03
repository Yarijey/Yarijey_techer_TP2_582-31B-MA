<?php
namespace App\Models; 

use PDO;

class Mot {
  private int $id;
  private string $texte;
  private int $categorie_id;
  private ?string $nom_categorie = null;

  public function __construct(int $id, string $texte, int $categorie_id) {
    $this->id = $id;
    $this->texte = $texte;
    $this->categorie_id = $categorie_id;
  }

  // --- Getters
  public function getId(): int {
    return $this->id;
  }

  public function getTexte(): string {
    return $this->texte;
  }

  public function getCategorieId(): int {
    return $this->categorie_id;
  }

  public function getNomCategorie(): ?string {
    return $this->nom_categorie ?? null;
  }

  // --- 40 mots aléatoires
  public static function get40MotsAleatoires(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM mot ORDER BY RAND() LIMIT 40");
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $mots = [];
    foreach ($resultats as $row) {
      $mots[] = new Mot($row['id'], $row['texte'], $row['categorie_id']);
    }
    return $mots;
  }

  // --- 40 mots pour un utilisateur donné
  public static function getMotsPourUtilisateur(PDO $pdo, int $utilisateur_id): array {
    $sql = "
      SELECT mot.id, mot.texte, mot.categorie_id, categorie.nom AS categorie_nom
      FROM mot
      JOIN categorie ON mot.categorie_id = categorie.id
      ORDER BY RAND()
      LIMIT 40
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $mots = [];
    foreach ($resultats as $row) {
      $mot = new Mot($row['id'], $row['texte'], $row['categorie_id']);
      $mot->nom_categorie = $row['categorie_nom']; 
      $mots[] = $mot;
    }
    return $mots;
  }

  // --- Sauvegarder la sélection pour un utilisateur
  public static function sauvegarderSelection(PDO $pdo, int $utilisateur_id, array $mots): void {
    $sql = "INSERT INTO mot_utilisateur (utilisateur_id, mot_id) VALUES (:utilisateur_id, :mot_id)";
    $stmt = $pdo->prepare($sql);
    foreach ($mots as $mot) {
      $stmt->execute([
        ':utilisateur_id' => $utilisateur_id,
        ':mot_id' => $mot->getId()
      ]);
    }
  }
}