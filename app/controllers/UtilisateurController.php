<?php
namespace App\Controllers;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use App\Models\Poeme;
use App\Models\Utilisateur;
use PDO;

class UtilisateurController {
    private Environment $twig;

    public function __construct() {
        
        $loader = new FilesystemLoader(__DIR__ . '/../views');
        $this->twig = new Environment($loader, [
            'cache' => false,
        ]);
    }

 
    // Affiche les poèmes d’un utilisateur connecté
    // ------------------------------------------------------------
    public function mesPoemes() {
        session_start();
        $pdo = connexion();

        // Si personne n’est connecté, pas d'accès
        if (!isset($_SESSION['utilisateur_id'])) {
            echo "Veuillez vous connecter pour voir vos poèmes.";
            exit;
        }

        // Récupération des infos de l’utilisateur
        $utilisateur_id = $_SESSION['utilisateur_id'];
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id = :id");
        $stmt->execute([':id' => $utilisateur_id]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        // Récupération de ses poèmes modèle
        $poemes = Poeme::afficherTousPourUtilisateur($pdo, $utilisateur_id);

        echo $this->twig->render('utilisateur/mes_poemes.twig', [
            'title' => 'Mes poèmes',
            'poemes' => $poemes,
            'utilisateur' => $utilisateur
        ]);
    }
}