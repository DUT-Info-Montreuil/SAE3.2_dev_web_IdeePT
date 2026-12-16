<?php

require_once __DIR__ . '/../Model/Liste.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Vue.php';

class ListeView extends Vue
{
	private function urlListe(string $route, int $id): string
	{
		return 'index.php?module=liste&amp;route=' . e($route) . '&amp;id=' . $id;
	}

	private function nbIdees(int $nb): string
	{
		return $nb . ' idée' . ($nb > 1 ? 's' : '');
	}

	public function afficherMesListes(array $listes, array $nombres, int $max, int $longueurMax, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>Mes listes</h1>';

		foreach ($listes as $liste) {
			$nb = $nombres[$liste->getId()] ?? 0;
			$info = $this->nbIdees($nb) . (ListeRepository::estListeParDefaut($liste->getLibelle()) ? ' · liste par défaut' : '');
			echo '<section class="carte-ligne">
					<div>
						<p><a href="' . $this->urlListe('voir', $liste->getId()) . '"><strong>' . e($liste->getLibelle()) . '</strong></a></p>
						<p>' . e($info) . '</p>
					</div>
				</section>';
		}

		if (count($listes) >= $max) {
			echo '<p>Vous avez atteint le maximum de ' . $max . ' listes.</p>';
		} else {
			echo '<h2>Créer une liste</h2>
				<form action="index.php?module=liste&amp;route=creer" method="post">
					<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
					<label for="libelle">Nom de la liste</label>
					<input type="text" id="libelle" name="libelle" maxlength="' . $longueurMax . '" required>
					<button type="submit">Créer la liste</button>
				</form>
			';
		}
		$this->afficherPage('Mes listes', $contexte);
	}

	public function afficherListe(Liste $liste, array $idees, int $longueurMax, bool $protegee, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>' . e($liste->getLibelle()) . '</h1>';

		if ($idees === []) {
			echo '<p>Cette liste est vide.</p>';
		}
		foreach ($idees as $idee) {
			echo '<section class="carte-ligne">
					<div>
						<p><strong>' . e($idee['titre']) . '</strong></p>
						<p>' . e($idee['description'] ?? '') . '</p>
						<p class="discret">Ajoutée le ' . e($idee['ajoute_le']) . '</p>
					</div>
					<form action="index.php?module=liste&amp;route=retirer_idee" method="post">
						<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
						<input type="hidden" name="id_liste" value="' . $liste->getId() . '">
						<input type="hidden" name="id_idee" value="' . (int) $idee['id_idee'] . '">
						<button type="submit">Retirer de la liste</button>
					</form>
				</section>
			';
		}

		if (!$protegee) {
			echo '
			<h2>Renommer la liste</h2>
			<form action="index.php?module=liste&amp;route=renommer" method="post">
				<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
				<input type="hidden" name="id_liste" value="' . $liste->getId() . '">
				<input type="text" name="libelle" value="' . e($liste->getLibelle()) . '" maxlength="' . $longueurMax . '" required>
				<button type="submit">Renommer</button>
			</form>

			<h2>Supprimer la liste</h2>
			<form action="index.php?module=liste&amp;route=supprimer" method="post"
				onsubmit="return confirm(\'Supprimer cette liste ? Les idées ne sont pas supprimées.\');">
				<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
				<input type="hidden" name="id_liste" value="' . $liste->getId() . '">
				<button type="submit">Supprimer la liste</button>
			</form>
			';
		}

		echo '<p><a href="index.php?module=liste&amp;route=mes_listes">Retour à mes listes</a></p>';
		$this->afficherPage($liste->getLibelle(), $contexte);
	}

	public function afficherFormulaireAjout(array $idee, array $listes, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>Ajouter à une liste</h1>';
		echo '<p>Idée : <strong>' . e($idee['titre']) . '</strong></p>';

		if ($listes === []) {
			echo '<p>Aucune liste disponible (elle est déjà dans toutes vos listes, ou vous n\'en avez pas).</p>';
			echo '<p><a href="index.php?module=liste&amp;route=mes_listes">Gérer mes listes</a></p>';
		} else {
			echo '<form action="index.php?module=liste&amp;route=ajouter_idee" method="post">
				<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
				<input type="hidden" name="id_idee" value="' . (int) $idee['id_idee'] . '">
				<p><label for="id_liste">Liste</label>
				<select id="id_liste" name="id_liste" required>
			';
			foreach ($listes as $liste) {
				echo '<option value="' . $liste->getId() . '">' . e($liste->getLibelle()) . '</option>';
			}
			echo '</select></p>
				<button type="submit">Ajouter</button>
			</form>
			';
		}
		echo '<p><a href="index.php?module=idee">Annuler</a></p>';
		$this->afficherPage('Ajouter à une liste', $contexte);
	}
}
