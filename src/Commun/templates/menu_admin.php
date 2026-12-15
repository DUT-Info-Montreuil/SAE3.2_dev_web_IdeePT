<?php
$idConnecte = (int) ($_SESSION['id_compte'] ?? 0);
$idCible = isset($_GET['id']) ? (int) $_GET['id'] : $idConnecte;

$actif = match (true) {
	$route === 'gerer_roles' => 'roles',
	$route === 'formulaire_modification' && $idCible !== $idConnecte => 'roles',
	$route === 'formulaire_modification' => 'compte',
	default => 'accueil',
};

$entrees = [
	'accueil' => ['Tableau de bord', 'admin'],
	'roles' => ['Gérer les rôles', 'gerer_roles'],
	'compte' => ['Modifier mon compte', 'formulaire_modification'],
];
?>
<aside class="admin-menu">
	<h2>Administration</h2>
	<nav aria-label="Menu administrateur">
		<ul>
			<?php foreach ($entrees as $cle => [$libelle, $routeLien]): ?>
				<li>
					<a href="index.php?module=compte&amp;route=<?= e($routeLien) ?>"
					   class="<?= $cle === $actif ? 'actif' : '' ?>"
					   <?= $cle === $actif ? 'aria-current="page"' : '' ?>><?= e($libelle) ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<form action="index.php?module=compte&amp;route=deconnecter" method="post">
		<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton'] ?? '') ?>">
		<button type="submit">Se déconnecter</button>
	</form>
</aside>
