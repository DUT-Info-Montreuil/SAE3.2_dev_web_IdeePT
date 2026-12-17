<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($titre) ?></title>
	<link rel="stylesheet" href="../CSS/header.css" />
    <link rel="stylesheet" href="../CSS/body.css" />
    <link rel="stylesheet" href="../CSS/recherche.css" />
    <link rel="stylesheet" href="../CSS/main.css" />
    <link rel="stylesheet" href="../CSS/espacePerso.css" />
    <link rel="stylesheet" href="../CSS/signalement.css" />
    <link rel="stylesheet" href="../CSS/auth.css" />
    <link rel="stylesheet" href="../JavaScript/scrolleur.js" />
</head>
<body>
	<?php
	require __DIR__ . '/entete.php';
	$module = $_GET['module'] ?? '';
	$route = $_GET['route'] ?? '';
	$pagesEspace = [
		'compte' => ['utilisateur', 'admin', 'formulaire_modification', 'gerer_roles'],
		'liste' => ['', 'mes_listes', 'voir', 'favoris'],
		'idee' => ['ideeCree', 'gerer', 'propositions'],
		'signalement' => ['mes_signalements', 'liste'],
	];
	$layoutEspace = ($contexte['connecte'] ?? false)
		&& in_array($route, $pagesEspace[$module] ?? [], true);
	$pageAuth = $module === 'compte'
		&& in_array($route, ['', 'formulaire_connexion', 'formulaire_inscription', 'formulaire_mot_de_passe_oublie'], true);
	?>
	<main<?= $pageAuth ? ' class="main-centre"' : '' ?>>
	<?php if ($layoutEspace): ?>
		<div class="espace-layout">
			<?php require __DIR__ . '/menu_espace_perso.php'; ?>
			<section class="espace-contenu">
				<?= $contenu ?>
			</section>
		</div>
	<?php else: ?>
		<?= $contenu ?>
	<?php endif; ?>
	</main>
	<?php require __DIR__ . '/pied.php'; ?>
</body>
</html>
