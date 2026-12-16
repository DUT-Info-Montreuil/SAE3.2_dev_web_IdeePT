<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../Model/Signalement.php';

class SignalementView extends Vue
{
	public function champsMotif(int $idIdee): string
	{
		$html = '<fieldset class="motifs">
			<legend>Motif du signalement</legend>';
		foreach (Signalement::MOTIFS as $cle => $libelle) {
			$html .= '
			<label><input type="radio" name="motif" value="' . e($cle) . '" required> ' . e($libelle) . '</label>';
		}
		$html .= '
			<div class="motif-autre">
				<label for="details-' . $idIdee . '">Précisez le motif</label>
				<textarea id="details-' . $idIdee . '" name="details" rows="4" minlength="10" maxlength="500" placeholder="Décrivez le problème (10 caractères minimum)"></textarea>
			</div>
		</fieldset>
		<script>
		(function (f) {
			var zone = f.querySelector(".motif-autre"), texte = f.querySelector("textarea");
			function maj() {
				var autre = f.querySelector("input[value=autre]").checked;
				zone.hidden = !autre;
				texte.required = autre;
				if (!autre) { texte.value = ""; }
			}
			f.addEventListener("change", maj);
			maj();
		})(document.currentScript.previousElementSibling);
		</script>';
		return $html;
	}

	public function blocSignalement(int $idIdee, string $titreIdee, int $emplacement): string
	{
		return '<dialog id="dialogSignaler" class="dialog-signaler" aria-labelledby="titreSignaler">
			<form action="index.php?module=signalement&amp;route=signaler" method="post">
				<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
				<input type="hidden" name="id_idee" value="' . $idIdee . '">
				<input type="hidden" name="emplacement" value="' . $emplacement . '">
				<h2 id="titreSignaler">Signaler cette idée</h2>
				<p class="discret">' . e($titreIdee) . '</p>
				' . $this->champsMotif($idIdee) . '
				<div class="dialog-actions">
					<button type="button" class="secondaire" onclick="this.closest(\'dialog\').close()">Annuler</button>
					<button type="submit">Envoyer</button>
				</div>
			</form>
		</dialog>';
	}

	
	public function afficherFormulaire(array $idee, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>Signaler cette idée</h1>
				<p>Idée concernée : <strong>' . e($idee['titre']) . '</strong></p>
				<form action="index.php?module=signalement&amp;route=signaler" method="post">
					<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
					<input type="hidden" name="id_idee" value="' . (int) $idee['id_idee'] . '">
					' . $this->champsMotif((int) $idee['id_idee']) . '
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
			$statut = Signalement::STATUTS[$s->getStatut()] ?? $s->getStatut();
			echo '<section class="carte-ligne">
					<div>
						<p><strong>' . e($s->getTitreIdee() ?? 'Idée supprimée') . '</strong></p>
						<p>Motif : ' . e($s->getMotif()) . '</p>
						<p class="discret">Signalée le ' . e($s->getDate()) . '</p>
					</div>
					<div class="carte-actions"><span class="badge badge-attente">' . e($statut) . '</span></div>
				</section>';
		}
		$this->afficherPage('Mes signalements', $contexte);
	}

	private function urlListe(?string $filtre, string $tri, string $ordre): string
	{
		$params = ['module' => 'signalement', 'route' => 'liste', 'tri' => $tri, 'ordre' => $ordre];
		if ($filtre !== null) {
			$params['statut'] = $filtre;
		}
		return 'index.php?' . e(http_build_query($params, '', '&'));
	}

	private function enteteTri(string $cle, ?string $filtre, string $tri, string $ordre): string
	{
		$actif = $cle === $tri;
		// 1er clic : plus récent d'abord pour la date, A→Z / en attente d'abord sinon ; clic suivant : inverse
		$prochain = $actif ? ($ordre === 'asc' ? 'desc' : 'asc') : ($cle === 'date' ? 'desc' : 'asc');
		$fleche = $actif ? ($ordre === 'asc' ? ' ▲' : ' ▼') : '';
		$aria = $actif ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none';
		return '<th scope="col" aria-sort="' . $aria . '"><a href="' . $this->urlListe($filtre, $cle, $prochain) . '"'
			. ($actif ? ' class="actif"' : '') . '>' . e(SignalementRepository::TRIS[$cle]) . $fleche . '</a></th>';
	}

	private function badgeStatut(string $statut): string
	{
		$classe = match ($statut) {
			'traite' => 'badge-public',
			'rejete' => 'badge-prive',
			default => 'badge-attente',
		};
		return '<span class="badge ' . $classe . '">' . e(Signalement::STATUTS[$statut] ?? $statut) . '</span>';
	}

	
	public function afficherListe(array $signalements, ?string $filtre, string $tri, string $ordre, int $nbEnAttente, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>Gérer les signalements</h1>
			<p>Signalements à traiter : <strong>' . $nbEnAttente . '</strong> · Affichés : ' . count($signalements) . '</p>
			<p class="filtres">Statut :
				<a href="' . $this->urlListe(null, $tri, $ordre) . '"' . ($filtre === null ? ' class="actif"' : '') . '>Tous</a>';
		foreach (Signalement::STATUTS as $cle => $libelle) {
			echo ' <a href="' . $this->urlListe($cle, $tri, $ordre) . '"' . ($filtre === $cle ? ' class="actif"' : '') . '>' . e($libelle) . '</a>';
		}
		echo '</p>';

		if ($signalements === []) {
			echo '<p>Aucun signalement.</p>';
		} else {
			echo '<div class="tableau-defilant"><table class="table-signalements">
				<thead><tr>
					<th scope="col">Idée</th>
					' . $this->enteteTri('motif', $filtre, $tri, $ordre) . '
					<th scope="col">Signalé par</th>
					' . $this->enteteTri('date', $filtre, $tri, $ordre) . '
					' . $this->enteteTri('statut', $filtre, $tri, $ordre) . '
					<th scope="col">Action</th>
				</tr></thead>
				<tbody>';
			foreach ($signalements as $s) {
				echo '<tr data-idee="' . $s->getIdIdee() . '" data-compte="' . $s->getIdCompte() . '">
					<td>' . e($s->getTitreIdee() ?? 'Idée supprimée') . '</td>
					<td>' . e($s->getMotif()) . '</td>
					<td>' . e($s->getPseudo() ?? 'compte supprimé') . '</td>
					<td>' . e($s->getDate()) . '</td>
					<td>' . $this->badgeStatut($s->getStatut()) . '</td>
					<td>
						<form action="index.php?module=signalement&amp;route=changer_statut" method="post">
							<input type="hidden" name="jeton" value="' . e($_SESSION['jeton'] ?? '') . '">
							<input type="hidden" name="id_compte_signalement" value="' . $s->getIdCompte() . '">
							<input type="hidden" name="id_idee_signalement" value="' . $s->getIdIdee() . '">
							<input type="hidden" name="filtre" value="' . e($filtre ?? '') . '">
							<input type="hidden" name="tri" value="' . e($tri) . '">
							<input type="hidden" name="ordre" value="' . e($ordre) . '">
							<select name="statut" aria-label="Nouveau statut">';
				foreach (Signalement::STATUTS as $cle => $libelle) {
					echo '<option value="' . e($cle) . '"' . ($cle === $s->getStatut() ? ' selected' : '') . '>' . e($libelle) . '</option>';
				}
				echo '</select>
							<button type="submit">Valider</button>
						</form>
					</td>
				</tr>';
			}
			echo '</tbody></table></div>';
		}
		$this->afficherPage('Gérer les signalements', $contexte);
	}
}
