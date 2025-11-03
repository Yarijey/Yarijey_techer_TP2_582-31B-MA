<?php
namespace App\Controllers;

use App\Models\Mot;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class MotController {
    private Environment $twig;

    public function __construct() {
        // fichiers twig
        $loader = new FilesystemLoader('app/views');
        $this->twig = new Environment($loader, [
            'cache' => false
        ]);
    }

    // méthode qui renvoie les 40 mots aléatoires
    public function aleatoires() {
        $pdo = connexion(); 
        $mots = Mot::get40MotsAleatoires($pdo);

        echo $this->twig->render('mot/aleatoires.twig', [
            'mots' => $mots
        ]);
    }
}