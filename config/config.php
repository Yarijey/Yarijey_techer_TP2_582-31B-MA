<?php
define('BASE', ''); // racine valet/laravel (mon host interne)
define('ASSET', '/public/');


// CONNEXION À LA BASE DE DONNÉES
// ============================================================
function connexion(): PDO {
  try {
      // (base de donnée)
      $pdo = new PDO(
          'mysql:host=127.0.0.1;dbname=MotsPoeme;charset=utf8',
          'root',
          '' 
      );

      //  "erreur" pour PDO 
      $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      return $pdo;

  } catch (PDOException $e) {
      // En cas d'erreur de connexion, on affiche un message clair
      die(' Erreur de connexion à la base : ' . $e->getMessage());
  }
}