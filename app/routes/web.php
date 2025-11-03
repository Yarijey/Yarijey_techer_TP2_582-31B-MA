<?php


// RELIE LES CONTRÔLEURS AU ROUTEUR
// ------------------------------------------------------------
require_once __DIR__ . '/../controllers/PoemeController.php';
require_once __DIR__ . '/../controllers/MotController.php';
require_once __DIR__ . '/../controllers/UtilisateurController.php';
require_once __DIR__ . '/../controllers/CategorieController.php';
require_once __DIR__ . '/Route.php';

//  ROUTES

// Page d’accueil affiche tous les poèmes récents ou le mode anonyme
Route::get('/', 'PoemeController@index');
Route::get('/poeme', 'PoemeController@index');

// Créer un nouveau poème
// (affiche la page de création avec les 40 mots aléatoires)
Route::get('/poeme/create', 'PoemeController@create');

// Sauvegarder un poème après création
// (quand l’utilisateur entre son username et email et clique sur “Sauvegarder”)
Route::post('/poeme/store', 'PoemeController@store');

// Voir un poème précis
Route::get('/poeme/show', 'PoemeController@show');

// Modifier un poème existant
Route::get('/poeme/edit', 'PoemeController@edit');
Route::post('/poeme/update', 'PoemeController@update');

// Supprimer un poème
Route::post('/poeme/delete', 'PoemeController@delete');

//  Récupérer 40 mots aléatoires pour un utilisateur
// (partie “création” du poème)
Route::get('/mot/aleatoires', 'MotController@aleatoires');

// Créer utilisateurice (quand poème est sauvegardé)
Route::post('/utilisateur/create', 'UtilisateurController@create');

// Afficher la liste des poèmes enregistrés
Route::get('/utilisateur/poemes', 'UtilisateurController@mesPoemes');


// Afficher les mots d’une catégorie (optionel)
Route::get('/mot/categorie', 'MotController@parCategorie');


// SI RIEN NE CORRESPOND 404

Route::get('/error', 'ErrorController@index');