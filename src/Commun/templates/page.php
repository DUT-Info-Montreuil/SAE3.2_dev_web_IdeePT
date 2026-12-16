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
    <link rel="stylesheet" href="../CSS/admin.css" />
    <link rel="stylesheet" href="../CSS/auth.css" />
    <link rel="stylesheet" href="../JavaScript/scrolleur.js" />
</head>
<body>
	<?php
	require __DIR__ . '/entete.php';
	$module = $_GET['module'] ?? '';
	$route = $_GET['route'] ?? '';
	$layoutAdmin = ($contexte['estAdmin'] ?? false)
		&& $module === 'compte'
		&& in_array($route, ['admin', 'gerer_roles', 'formulaire_modification'], true);
	$pageAuth = $module === 'compte'
		&& in_array($route, ['', 'formulaire_connexion', 'formulaire_inscription', 'formulaire_mot_de_passe_oublie'], true);
	?>
	<main>
	<?php if ($layoutAdmin): ?>
		<div class="admin-layout">
			<?php require __DIR__ . '/menu_admin.php'; ?>
			<section class="admin-contenu">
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
