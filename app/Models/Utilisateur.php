<?php

namespace App\Models;

use PDO;

class Utilisateur {
  private int $id;
  private string $username;
  private string $email;

  public function __construct(string $username, string $email, int $id = 0) {
      $this->id = $id;
      $this->username = $username;
      $this->email = $email;
  }

  public function getId(): int { return $this->id; }
  public function getUsername(): string { return $this->username; }
  public function getEmail(): string { return $this->email; }

  public static function trouverOuCreer(PDO $pdo, string $email, string $username): Utilisateur {
      $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email");
      $stmt->execute(['email' => $email]);
      $data = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($data) {
          return new Utilisateur($data['username'], $data['email'], $data['id']);
      }

      $stmt = $pdo->prepare("INSERT INTO utilisateur (username, email) VALUES (:username, :email)");
      $stmt->execute(['username' => $username, 'email' => $email]);
      $id = $pdo->lastInsertId();

      return new Utilisateur($username, $email, (int)$id);
  }
}