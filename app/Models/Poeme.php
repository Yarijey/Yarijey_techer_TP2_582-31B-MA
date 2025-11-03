<?php
namespace App\Models;
use PDO;

class Poeme {
    private ?int $id;
    private string $contenu;
    private int $utilisateur_id;

    public function __construct(string $contenu, int $utilisateur_id, ?int $id = null) {
        $this->contenu = $contenu;
        $this->utilisateur_id = $utilisateur_id;
        $this->id = $id;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getContenu(): string {
        return $this->contenu;
    }

    public function getUtilisateurId(): int {
        return $this->utilisateur_id;
    }

    public function enregistrer(PDO $pdo): void {
        $sql = "INSERT INTO poeme (contenu, utilisateur_id) VALUES (:contenu, :utilisateur_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':contenu' => $this->contenu,
            ':utilisateur_id' => $this->utilisateur_id
        ]);
        $this->id = (int)$pdo->lastInsertId();
    }


    public static function afficherTousPourUtilisateur(PDO $pdo, int $utilisateur_id): array {
      $sql = "
          SELECT poeme.id, poeme.contenu, utilisateur.username, utilisateur.email
          FROM poeme
          JOIN utilisateur ON poeme.utilisateur_id = utilisateur.id
          WHERE utilisateur.id = :id
          ORDER BY poeme.id DESC
      ";
      $stmt = $pdo->prepare($sql);
      $stmt->execute([':id' => $utilisateur_id]);
      return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }



    public static function supprimerParId(PDO $pdo, int $id): void {
        $sql = "DELETE FROM poeme WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }


}