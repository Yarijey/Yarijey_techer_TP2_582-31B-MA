<?php
namespace App\Models;

use PDO;

class Mot_Poeme {
    private int $mot_id;
    private int $poeme_id;

    public function __construct(int $mot_id, int $poeme_id) {
        $this->mot_id = $mot_id;
        $this->poeme_id = $poeme_id;
    }

    // Enregistrer la liaison mot <-> poème
    public function enregistrer(PDO $pdo): void {
      // Vérifie si cette combinaison existe déjà
      $check = $pdo->prepare("SELECT COUNT(*) FROM mot_poeme WHERE mot_id = :mot_id AND poeme_id = :poeme_id");
      $check->execute([
          ':mot_id' => $this->mot_id,
          ':poeme_id' => $this->poeme_id
      ]);

      $existe = $check->fetchColumn();

      if (!$existe) {
          $sql = "INSERT INTO mot_poeme (mot_id, poeme_id) VALUES (:mot_id, :poeme_id)";
          $stmt = $pdo->prepare($sql);
          $stmt->execute([
              ':mot_id' => $this->mot_id,
              ':poeme_id' => $this->poeme_id
          ]);
      }
  }

    // Supprimer la liaison mot <-> poème
    public function supprimer(PDO $pdo): void {
        $sql = "DELETE FROM mot_poeme WHERE mot_id = :mot_id AND poeme_id = :poeme_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':mot_id' => $this->mot_id,
            ':poeme_id' => $this->poeme_id
        ]);
    }
}