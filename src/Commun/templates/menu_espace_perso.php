<?php
// Barre latérale de l'espace personnel (incluse par page.php) : variables $module, $route, $contexte
$estAdmin = $contexte['estAdmin'] ?? false;
$idConnecte = (int) ($_SESSION['id_compte'] ?? 0);
$idCible = isset($_GET['id']) ? (int) $_GET['id'] : $idConnecte;

// Rubrique active selon la page affichée
$actif = match (true) {
	$module === 'compte' && $route === 'gerer_roles' => 'roles',
	$module === 'compte' && $route === 'formulaire_modification' && $idCible !== $idConnecte => 'roles',
	$module === 'compte' => 'profil',
	$module === 'liste' && $route === 'favoris' => 'favoris',
	$module === 'liste' => 'listes',
	$module === 'idee' && $route === 'ideeCree' => 'mes_idees',
	$module === 'idee' && $route === 'gerer' => 'gerer_idees',
	$module === 'idee' && $route === 'propositions' => 'propositions',
	$module === 'signalement' && $route === 'liste' => 'gerer_signalements',
	$module === 'signalement' => 'signalements',
	default => '',
};

// [libellé, module, route]
$rubriques = [
	'profil' => ['Profil', 'compte', $estAdmin ? 'admin' : 'utilisateur'],
	'favoris' => ['Favoris', 'liste', 'favoris'],
	'listes' => ['Listes', 'liste', 'mes_listes'],
	'mes_idees' => ['Mes idées créées', 'idee', 'ideeCree'],
	'signalements' => ['Mes signalements', 'signalement', 'mes_signalements'],
];
$rubriquesAdmin = [
	'roles' => ['Gérer les rôles', 'compte', 'gerer_roles'],
	'gerer_idees' => ['Gérer les idées', 'idee', 'gerer'],
	'propositions' => ['Propositions d\'idées', 'idee', 'propositions'],
	'gerer_signalements' => ['Gérer les signalements', 'signalement', 'liste'],
];

$afficherRubriques = function (array $rubriques) use ($actif): void {
	echo '<ul>';
	foreach ($rubriques as $cle => [$libelle, $moduleLien, $routeLien]) {
		$estActif = $cle === $actif;
		echo '<li><a href="index.php?module=' . e($moduleLien) . '&amp;route=' . e($routeLien) . '"'
			. ($estActif ? ' class="actif" aria-current="page"' : '') . '>' . e($libelle) . '</a></li>';
	}
	echo '</ul>';
};
?>
<aside class="espace-menu">
	<nav aria-label="Menu de l'espace personnel">
		<h2>Mon espace</h2>
		<?php $afficherRubriques($rubriques); ?>
		<?php if ($estAdmin): ?>
			<h2 class="menu-titre">Administration</h2>
			<?php $afficherRubriques($rubriquesAdmin); ?>
		<?php endif; ?>
	</nav>
	<form action="index.php?module=compte&amp;route=deconnecter" method="post">
		<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton'] ?? '') ?>">
		<button type="submit">Se déconnecter</button>
	</form>
</aside>
