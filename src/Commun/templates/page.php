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
    <link rel="stylesheet" href="../JavaScript/scrolleur.js" />
</head>
<body>
	<?php require __DIR__ . '/entete.php'; ?>
	<main>
		<?= $contenu ?>
	</main>
	<?php require __DIR__ . '/pied.php'; ?>
</body>
</html>
