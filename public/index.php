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
require_once __DIR__ . '/../src/Compte/CompteRouteur.php';
require_once __DIR__ . '/../src/Idee/IdeeRouteur.php';
require_once __DIR__ . '/../src/Signalement/SignalementRouteur.php';
require_once __DIR__ . '/../src/Liste/ListeRouteur.php';
require_once __DIR__ . '/../src/Avis/AvisRouteur.php';
require_once __DIR__ . '/../src/Accueil/Controler/AccueilController.php';

Csrf::jeton();

$module = isset($_GET['module']) ? $_GET['module'] : 'idee';

if ($module === 'compte') {
	$Routeur = new CompteRouteur(new CompteController(new CompteRepository(), new CompteView()));
	$Routeur->router();
}
elseif ($module=== 'idee') {
    $Routeur = new IdeeRouteur(new IdeeController(new IdeeRepository(), new IdeeView()));
	$Routeur->router();
}
elseif ($module === 'signalement') {
	$signalementRouteur = new SignalementRouteur(
		new SignalementController(new SignalementRepository(), new SignalementView())
	);
	$signalementRouteur->router();
}
elseif ($module === 'liste') {
	$listeRouteur = new ListeRouteur(
		new ListeController(new ListeRepository(), new ListeView())
	);
	$listeRouteur->router();
}
elseif ($module === 'avis') {
	$avisRouteur = new AvisRouteur(
		new AvisController(new AvisRepository(), new AvisView())
	);
	$avisRouteur->router();
}
elseif ($module=== 'Accueil') {
    $controler = new AccueilController(new AccueilView(), new AvisRepository());
    $controler->afficher();
}
else {
	echo 'Module inconnue';
}

