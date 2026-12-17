<?php
require_once __DIR__ . '/../Model/Compte.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../../Commun/Vue.php';

class CompteView extends Vue
{
	private function lien(string $module, string $route, string $texte): void
	{
		echo '<a href="index.php?module=' . e($module) . '&amp;route=' . e($route) . '">' . e($texte) . '</a> ';
	}

	private function boutonPost(string $module, string $route, string $texte): void {
		echo '<form action="index.php?module=' . e($module) . '&amp;route=' . e($route) . '" method="post">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<button type="submit">' . e($texte) . '</button>
				</form>
		';
	}


	private function messageErreur(array $flash): void
	{
		if (!empty($flash['erreur'])) {
			echo '<p class="message-erreur" role="alert">' . e($flash['erreur']) . '</p>';
		}
	}

	public function afficherFormulaireInscription(array $contexte = [], array $flash = []): void {
		$anciens = $flash['anciens'] ?? [];
		$this->debutContenu();
		echo '<div class="auth-carte"><h1>Créer un compte</h1>';
		$this->messageErreur($flash);
		echo '<form action="index.php?module=compte&route=inscrire" method="post" enctype="multipart/form-data">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<label for="pseudo">Pseudo</label>
					<input type="text" id="pseudo" name="pseudo" value="' . e($anciens['pseudo'] ?? '') . '" minlength="3" maxlength="30" required>
					<label for="mail">Mail</label>
					<input type="email" id="mail" name="mail" value="' . e($anciens['mail'] ?? '') . '" maxlength="255" required>
					<label for="mdp">Mot de passe</label>
					<input type="password" id="mdp" name="mdp" minlength="8" autocomplete="new-password" required>
					<button type="submit">Créer mon compte</button>
				</form>
		';
		echo '<div class="auth-liens">';
		$this->lien('compte','formulaire_connexion','J\'ai déjà un compte');
		echo '</div></div>';
		$this->afficherPage('Créer un compte',$contexte);
	}

	public function afficherFormulaireConnexion(array $contexte = [], array $flash = []): void {
		$anciens = $flash['anciens'] ?? [];
		$this->debutContenu();
		echo '<div class="auth-carte"><h1>Connexion</h1>';
		$this->messageErreur($flash);
		echo '<form action="index.php?module=compte&route=connecter" method="post" enctype="multipart/form-data">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<label for="mail">Mail</label>
					<input type="email" id="mail" name="mail" value="' . e($anciens['mail'] ?? '') . '" required>
					<label for="mdp">Mot de passe</label>
					<input type="password" id="mdp" name="mdp"required>
					<button type="submit">Se connecter</button>
				</form>
		';
		echo '<div class="auth-liens">';
		$this->lien('compte','formulaire_mot_de_passe_oublie', 'Mot de passe oublié ?');
		$this->lien('compte','formulaire_inscription', 'Créer un compte');
		echo '</div></div>';
		$this->afficherPage('Connexion', $contexte);
	}

	public function afficherFormulaireMotDePasseOublie(array $contexte = []): void {
		$this->debutContenu();
		echo '<div class="auth-carte"><h1>Mot de passe oublié</h1>
				<form action="index.php?module=compte&route=mot_de_passe_oublie" method="post" enctype="multipart/form-data">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<label for="mail">Mail</label>
					<input type="email" id="mail" name="mail"required>
					<button type="submit">Envoyer code</button>
				</form>
		';
		echo '<div class="auth-liens">';
		$this->lien('compte','formulaire_connexion', 'Retour');
		echo '</div></div>';
		$this->afficherPage('Mot de passe oublié',$contexte);
	}

	public function afficherFormulaireReinitialisation(string $jeton, array $contexte = []): void
	{
		$this->debutContenu();
		echo '<h1>Nouveau mot de passe</h1>
		<form action="index.php?module=compte&amp;route=reinitialiser" method="post">
			<?php $this->champJeton(); ?>
			<input type="hidden" name="reset" value="' . e($jeton) . '">
			<p><label for="mdp">Nouveau mot de passe (8 caractères minimum)</label>
			<input type="password" id="mdp" name="mdp" minlength="8" autocomplete="new-password" required></p>
			<p><label for="mdp_confirmation">Confirmer le mot de passe</label>
			<input type="password" id="mdp_confirmation" name="mdp_confirmation" minlength="8" autocomplete="new-password" required></p>
			<button type="submit">Changer le mot de passe</button>
		</form>
		';
		$this->afficherPage('Nouveau mot de passe', $contexte);
	}

	public function afficherFormulaireModification(Compte $compte, string $urlRetour, array $contexte = []): void {
		$this->debutContenu();
		echo '<h1>Modifier un compte</h1>
				<form action="index.php?module=compte&amp;route=modifier" method="post">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<input type="hidden" name="id" value="' . $compte->getId() . '">
					<label for="pseudo">Pseudo :</label>
					<input type="text" id="pseudo" name="pseudo" value="' . e($compte->getPseudo()) . '" minlength="3" maxlength="30" required>
					<label for="mail">Mail :</label>
					<input type="email" id="mail" name="mail" value="' . e($compte->getMail()) . '" maxlength="255" required>
					<label for="mdp">Nouveau mot de passe (laisser vide pour le conserver) :</label>
					<input type="password" id="mdp" name="mdp" minlength="8" autocomplete="new-password">
					<button type="submit">Enregistrer</button>
				</form>
		';
		echo '<p><a href="' . e($urlRetour) . '">Retour</a></p>';

		echo '<h2>Supprimer le compte</h2>
				<form action="index.php?module=compte&amp;route=supprimer" method="post" onsubmit="return confirm(\'Supprimer définitivement ce compte ?\');">
					<input type="hidden" name="jeton" value="' . e($_SESSION['jeton']) . '">
					<input type="hidden" name="id" value="' . $compte->getId() . '">
					<button type="submit">Supprimer compte</button>
				</form>
		';
		$this->afficherPage('Modifier le compte', $contexte);
	}

	public function afficherGestionRoles(array $comptes, Compte $admin, array $contexte = []): void {
		$libelles = [1 => 'Administrateur', 2 => 'Utilisateur'];
		$this->debutContenu();
		echo '<h1>Gestion des comptes</h1>
		';
		foreach ($comptes as $compte) {
			echo '<section class="compte-carte">
					<div>
						<p><strong>' . e($compte->getPseudo()) . '</strong> (compte ' . $compte->getId() . ')</p>
						<p>' . e($compte->getMail()) . ' · ' . e($libelles[$compte->getRole()] ?? 'Rôle inconnu') . '</p>
					</div>
					<div class="compte-actions">
			';
			if ($compte->getId() === $admin->getId()) {
				echo '<p>Vous ne pouvez pas modifier votre rôle</p>';
			} else {
				echo '<form action="index.php?module=compte&amp;route=changer_role" method="post">
						<input type="hidden" name="jeton" value="' . e($_SESSION['jeton']) . '">
						<input type="hidden" name="id" value="' . $compte->getId() . '">
						<select name="role" aria-label="Rôle de ' . e($compte->getPseudo()) . '" required>
				';
				foreach ($libelles as $role => $libelle) {
					$selectionne = $role === $compte->getRole() ? ' selected' : '';
					echo '<option value="' . $role . '"' . $selectionne . '>' . e($libelle) . '</option>
					';
				}
				echo '</select>
						<button type="submit">Changer le rôle</button>
					</form>
					<a href="index.php?module=compte&amp;route=formulaire_modification&amp;id=' . $compte->getId() . '">Modifier / supprimer</a>
				';
			}
			echo '</div>
				</section>';
		}
		$this->afficherPage('Gestion des comptes', $contexte);
	}

	private function afficherPageCompte(Compte $compte, array $contexte, string $titrePage): void {
		$roles = [1 => 'Administrateur', 2 => 'Utilisateur'];
		$this->debutContenu();
		echo '<h1>Mon profil</h1>
			<dl class="profil">
				<dt>Pseudo</dt>
				<dd>' . e($compte->getPseudo()) . '</dd>
				<dt>Mail</dt>
				<dd>' . e($compte->getMail()) . '</dd>
				<dt>Rôle</dt>
				<dd>' . e($roles[$compte->getRole()] ?? 'Inconnu') . '</dd>
			</dl>
			<p><a class="bouton" href="index.php?module=compte&amp;route=formulaire_modification">Modifier mon compte</a></p>
		';
		$this->afficherPage($titrePage, $contexte);
	}

	public function afficherPageUtilisateur(Compte $compte, array $contexte = []): void {
		$this->afficherPageCompte($compte, $contexte, 'Mon profil : ' . $compte->getPseudo());
	}

	public function afficherPageAdmin(Compte $compte, array $contexte = []): void {
		$this->afficherPageCompte($compte, $contexte, 'Mon profil : ' . $compte->getPseudo());
	}
}
