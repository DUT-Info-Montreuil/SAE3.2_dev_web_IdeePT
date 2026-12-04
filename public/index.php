<?php

session_set_cookie_params([
	'lifetime' => 0,
	'path' => '/',
	'secure' => true,
	'httponly' => true,
	'samesite' => 'Lax',
]);

session_start();

require_once __DIR__ . '/../src/Commun/Csrf.php';
require_once __DIR__ . '/../src/Compte/Model/CompteRepository.php';
require_once __DIR__ . '/../src/Compte/View/CompteView.php';
require_once __DIR__ . '/../src/Compte/Controller/CompteController.php';
require_once __DIR__ . '/../src/Compte/CompteRouteur.php';
require_once __DIR__ . '/../src/Idee/Controler/IdeeController.php';
require_once __DIR__ . '/../src/Accueil/Controler/AccueilController.php';

Csrf::jeton();

$module = isset($_GET['module']) ? $_GET['module'] : 'idee';

if ($module === 'compte') {
    $compteRouteur = new CompteRouteur(new CompteController(new CompteRepository(), new CompteView()));
    $compteRouteur->router();
}
elseif ($module=== 'idee') {
    $controler = new IdeeController(new IdeeRepository(), new IdeeView());
    $controler->afficher();
}
elseif ($module=== 'Accueil') {
    $controler = new AccueilController(new AccueilView());
    $controler->afficher();
}
else {
	echo 'Module inconnue';
}

