<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../Model/Avis.php';

class AvisView extends Vue
{
	/**
	 * Zone « Avis » affichée sous l'accueil (retourne du HTML, n'affiche rien).
	 *
	 * @param Avis[] $avis
	 * @param array  $ideesDisponibles lignes [id_idee, titre]
	 */
	public function zoneAvis(array $avis, array $ideesDisponibles, array $contexte, ?int $idCompteConnecte): string
	{
		$jeton = e($_SESSION['jeton'] ?? '');
		$html = '<section id="avis" class="zone-avis" aria-labelledby="titreAvis">
			<h2 id="titreAvis">Avis des utilisateurs</h2>';

		if (!($contexte['connecte'] ?? false)) {
			$html .= '<p class="discret"><a href="index.php?module=compte&amp;route=formulaire_connexion">Connectez-vous</a> pour poster un avis.</p>';
		} elseif ($ideesDisponibles === []) {
			$html .= '<p class="discret">Vous avez déjà donné votre avis sur toutes les idées disponibles.</p>';
		} else {
			$html .= '<form class="form-avis" action="index.php?module=avis&amp;route=poster" method="post">
				<input type="hidden" name="jeton" value="' . $jeton . '">
				<label for="avis-idee">Idée concernée</label>
				<select id="avis-idee" name="id_idee" required>
					<option value="" disabled selected>Choisissez une idée…</option>';
			foreach ($ideesDisponibles as $idee) {
				$html .= '<option value="' . (int) $idee['id_idee'] . '">' . e($idee['titre']) . '</option>';
			}
			$html .= '</select>
				<label for="avis-note">Note</label>
				<select id="avis-note" name="note" required>
					<option value="" disabled selected>Note sur ' . Avis::NOTE_MAX . '</option>';
			for ($n = Avis::NOTE_MIN; $n <= Avis::NOTE_MAX; $n++) {
				$html .= '<option value="' . $n . '">' . $n . ' / ' . Avis::NOTE_MAX . '</option>';
			}
			$html .= '</select>
				<label for="avis-commentaire">Commentaire</label>
				<textarea id="avis-commentaire" name="commentaire" rows="4" maxlength="' . Avis::COMMENTAIRE_MAX . '" required placeholder="Votre avis (' . Avis::COMMENTAIRE_MAX . ' caractères maximum)"></textarea>
				<button type="submit">Publier l\'avis</button>
			</form>';
		}

		if ($avis === []) {
			$html .= '<p class="discret">Aucun avis pour le moment. Soyez le premier à en poster un !</p>';
		}
		$peutModerer = $contexte['peutModererAvis'] ?? false;
		foreach ($avis as $a) {
			$html .= '<article class="avis">
				<header class="avis-entete">
					<strong>' . e($a->getPseudo() ?? 'Compte supprimé') . '</strong>
					<span class="discret">sur « ' . e($a->getTitreIdee() ?? 'idée supprimée') . ' »</span>
					<span class="badge avis-note">' . $a->getNote() . ' / ' . Avis::NOTE_MAX . '</span>
				</header>
				<p class="avis-texte">' . nl2br(e($a->getCommentaire())) . '</p>';
			if ($peutModerer || $idCompteConnecte === $a->getIdCompte()) {
				$html .= '<form action="index.php?module=avis&amp;route=supprimer" method="post" onsubmit="return confirm(\'Supprimer ce commentaire ?\');">
					<input type="hidden" name="jeton" value="' . $jeton . '">
					<input type="hidden" name="id_compte_avis" value="' . $a->getIdCompte() . '">
					<input type="hidden" name="id_idee_avis" value="' . $a->getIdIdee() . '">
					<button type="submit" class="btn-supprimer-avis">Supprimer</button>
				</form>';
			}
			$html .= '</article>';
		}
		return $html . '</section>';
	}
}
