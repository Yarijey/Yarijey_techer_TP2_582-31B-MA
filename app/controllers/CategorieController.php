<?php

namespace App\Controllers;

use App\Models\Categorie;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class CategorieController {
    private Environment $twig;

    public function __construct() {
        $loader = new FilesystemLoader('app/views');
        $this->twig = new Environment($loader, ['cache' => false]);
    }

    public function index() {
        $pdo = connexion();
        $categories = Categorie::getAll($pdo);

        echo $this->twig->render('categorie/index.twig', [
            'categories' => $categories,
            'title' => 'Liste des catégories'
        ]);
    }
}