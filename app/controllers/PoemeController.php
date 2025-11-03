<?php
namespace App\Controllers;
use PDO;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use App\Models\Poeme;
use App\Models\Mot;
use App\Models\Utilisateur;

class PoemeController {
    private Environment $twig;

    public function __construct() {
        // vues Twig
        $loader = new FilesystemLoader(__DIR__ . '/../views');
        $this->twig = new Environment($loader, [
            'cache' => false,
        ]);
    }

   
    // Affiche la page de création de poème
    // ------------------------------------------------------------
    public function create() {
        $pdo = connexion();
        $mots = Mot::get40MotsAleatoires($pdo);

        echo $this->twig->render('poeme/create.twig', [
            'title' => 'Créer un poème',
            'mots' => $mots
        ]);
    }

   
    // Enregistre un nouveau poème (création)
    // ------------------------------------------------------------
    public function store($data) {
        $pdo = connexion();
    
        // Récupére les données du formulaire
        $username = $data['username'] ?? null;
        $email = $data['email'] ?? null;
        $contenu = $data['contenu_poeme'] ?? '';
        $mots_selectionnes = explode(',', $data['mots_selectionnes'] ?? '');
    
        if (!$username || !$email || !$contenu) {
            echo "Tous les champs sont requis.";
            exit;
        }
    
        // Créer ou trouver l’utilisateur
        $utilisateur = Utilisateur::trouverOuCreer($pdo, $email, $username);
        $utilisateur_id = $utilisateur->getId();
    
        // Créer le poème
        $poeme = new Poeme($contenu, $utilisateur_id);
        $poeme->enregistrer($pdo);
        $poeme_id = $poeme->getId();
    
        // Lie les mots sélectionnés à l’utilisateur et au poème
        foreach ($mots_selectionnes as $texteMot) {
            $stmt = $pdo->prepare("SELECT id FROM mot WHERE texte = :texte");
            $stmt->execute([':texte' => trim($texteMot)]);
            $mot = $stmt->fetch(PDO::FETCH_ASSOC);
    
            if ($mot) {
            // Créer l’objet Mot_Utilisateur
            $motUtilisateur = new \App\Models\Mot_Utilisateur($mot['id'], $utilisateur_id);
            $motUtilisateur->enregistrer($pdo);

            // Créer l’objet Mot_Poeme
            $motPoeme = new \App\Models\Mot_Poeme($mot['id'], $poeme_id);
            $motPoeme->enregistrer($pdo);
            }
        }
    
        // 5. Initialise la session
        session_start();
        $_SESSION['utilisateur_id'] = $utilisateur_id;
    
        // 6. Rediriger vers la liste des poèmes
        header("Location: /utilisateur/poemes");
        exit;
    }

    // Supprime un poème à partir de son ID
    // ------------------------------------------------------------
    public function delete($data) {
        $pdo = connexion();
        $poeme_id = $data['poeme_id'] ?? null;

        if (!$poeme_id) {
            echo "Aucun identifiant de poème fourni.";
            exit;
        }

        Poeme::supprimerParId($pdo, (int)$poeme_id);

        
        header("Location: /utilisateur/poemes");
        exit;
    }

    public function edit($data) {
        session_start();
        $pdo = connexion();
    
        if (!isset($_SESSION['utilisateur_id'])) {
            echo "Veuillez vous connecter.";
            exit;
        }
    
        $utilisateur_id = $_SESSION['utilisateur_id'];
        $poeme_id = $data['id'] ?? null;
    
        if (!$poeme_id) {
            echo "Poème non spécifié.";
            exit;
        }
    
        // récupérer le poème de cet utilisateur
        $stmt = $pdo->prepare("SELECT * FROM poeme WHERE id = :id AND utilisateur_id = :utilisateur_id");
        $stmt->execute([
            ':id' => $poeme_id,
            ':utilisateur_id' => $utilisateur_id
        ]);
        $poeme = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if (!$poeme) {
            echo "Poème introuvable ou vous n'avez pas la permission.";
            exit;
        }
    
        // récupérer les mots autorisés pour l’utilisateur
        $mots = \App\Models\Mot::getMotsPourUtilisateur($pdo, $utilisateur_id);
    
        echo $this->twig->render('poeme/edit.twig', [
            'title' => 'Modifier votre poème',
            'poeme' => $poeme,
            'mots' => $mots
        ]);
    }
    
    public function update($data) {
        $pdo = connexion();
        $poeme_id = $data['poeme_id'] ?? null;
        $nouveau_contenu = $data['nouveau_contenu'] ?? '';
    
        if (!$poeme_id || !$nouveau_contenu) {
            echo "Les champs sont incomplets.";
            exit;
        }
    
        $sql = "UPDATE poeme SET contenu = :contenu WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':contenu' => $nouveau_contenu,
            ':id' => $poeme_id
        ]);
    
        header("Location: /utilisateur/poemes");
        exit;
    }


}