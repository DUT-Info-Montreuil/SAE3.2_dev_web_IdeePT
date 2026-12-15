<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../Model/Signalement.php';

class SignalementView extends Vue
{

	public function afficherFormulaire(array $idee, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>Signaler une idée</h1>
				<p>Idée concernée : <strong>' . e($idee['titre']) . '</strong></p>
				<form action="index.php?module=signalement&amp;route=signaler" method="post">
					<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
					<input type="hidden" name="id_idee" value="' . (int) $idee['id_idee'] . '">

					<fieldset>
						<legend>Motif du signalement</legend>
			';
						foreach (Signalement::MOTIFS as $motif => $libelle) {
						echo '<p><label>
							<input type="radio" name="motif" value="' . e($motif) . '" required>
							' . e($libelle) . '
						</label></p>
						';
						}
					echo '</fieldset>
					<p><label for="details">Précisions (facultatif, obligatoire pour « Autre »)</label><br>
					<textarea id="details" name="details" rows="4" cols="50" maxlength="500"></textarea></p>

					<button type="submit">Envoyer le signalement</button>
				</form>
				<p><a href="index.php?module=idee">Annuler</a></p>
		';
		$this->afficherPage('Signaler une idée', $contexte);
	}

	public function afficherMesSignalements(array $signalements, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>Mes signalements</h1>';
		if ($signalements === []) {
			echo '<p>Vous n\'avez signalé aucune idée.</p>';
		}
		foreach ($signalements as $s) {
			$statut = Signalement::STATUTS[$s['statut']] ?? $s['statut'];
			echo '<section class="carte-ligne">
					<div>
						<p><strong>' . e($s['titre'] ?? 'Idée supprimée') . '</strong></p>
						<p>Motif : ' . e($s['motif'] ?? '') . '</p>
						<p class="discret">Signalée le ' . e($s['date_signalement']) . '</p>
					</div>
					<div class="carte-actions"><span class="badge badge-attente">' . e($statut) . '</span></div>
				</section>';
		}
		$this->afficherPage('Mes signalements', $contexte);
	}

	public function afficherListe(array $signalements, ?string $filtre, int $nbEnAttente, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>Signalements</h1>
			<p>Signalements à traiter : ' . $nbEnAttente . '</p>
			<p>Filtrer : <a href="index.php?module=signalement&amp;route=liste">Tous</a>
		';
		foreach (Signalement::STATUTS as $motif => $libelle) {
			echo ' | <a href="index.php?module=signalement&amp;route=liste&amp;statut=' . e($motif) . '">' . e($libelle) . '</a>';
		}
		echo '</p>';

		if ($signalements === []) {
			echo '<p>Aucun signalement.</p>';
		}

		foreach ($signalements as $s) {
			
			echo '<section>
				<h2>Idée n°' . e($s->getIdIdee() ?? 'Idée supprimée') . '</h2>
				<p>
					Motif : ' . e(Signalement::MOTIFS[$s->getMotif()] ?? $s->getMotif()) . '<br>
			';
					if ($s->getMotif() !== null) {
						echo 'Précisions : ' . nl2br(e($s->getMotif())). '<br>
						';
					}
					echo 'Signalé par utlisateur n°' . e($s->getIdCompte() ?? 'compte supprimé') . ' le ' . e($s->getDate()) . '<br>
					Statut : <strong>' . e(Signalement::STATUTS[$s->getStatut()] ?? $s->getStatut()) . '</strong>
				</p>
				<form action="index.php?module=signalement&amp;route=changer_statut" method="post">
					<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
					<input type="hidden" name="id_compte_signalement" value="' . $s->getIdCompte() . '">
					<input type="hidden" name="id_idee_signalement" value="' . $s->getIdIdee() . '">
					<input type="hidden" name="filtre" value="' . e($filtre ?? '') . '">
					<select name="statut">
				';
				foreach (Signalement::STATUTS as $cle => $libelle) {
					echo '<option value="' . e($cle) . '"' . $cle === $s->getStatut() ? ' selected' : '' . '>' . e($libelle) .'</option>
					';
				}
				echo '</select>
					<button type="submit">Changer le statut</button>
				</form>
			</section>
				';
		}
		echo '<p><a href="index.php?module=compte&amp;route=admin">Retour</a></p>';
		$this->afficherPage('Signalements', $contexte);
	}
}
