<?php

require_once __DIR__ . '/../Model/Signalement.php';
require_once __DIR__ . '/../../Commun/Xss.php';

class SignalementView
{

	private function debutHtml(string $titre): void {
		echo '<!doctype html>
				<html lang="fr">
					<head>
					<meta charset="utf-8">
					<title>' . e($titre) . '</title>
					</head>
					<body>
		';
	}

	private function finHtml(): void {
		echo '</main>
			</body>
			</html>
		';
	}

	public function afficherErreur(string $message, string $urlRetour): void
	{
		$this->debutHtml('Erreur');
		echo '<p>' . e($message) . '</p>';
		echo '<p><a href="' . e($urlRetour) . '">Retour</a></p>';
		$this->finHtml();
	}

	public function afficherMessage(string $titre, string $message, string $urlRetour): void
	{
		$this->debutHtml($titre);
		echo '<p>' . e($message) . '</p>';
		echo '<p><a href="' . e($urlRetour) . '">Retour aux idées</a></p>';
		$this->finHtml();
	}

	/** @param array{id_idee: int|string, titre: string} $idee */
	public function afficherFormulaire(array $idee): void
	{
		$this->debutHtml('Signaler une idée');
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
	}

	/** @param Signalement[] $signalements */
	public function afficherListe(array $signalements, ?string $filtre, int $nbEnAttente): void
	{
		$this->debutHtml('Signalements');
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
			echo '<p><a href="index.php?module=compte&amp;route=admin">Retour</a></p>';
			$this->finHtml();
		}
	}
}
