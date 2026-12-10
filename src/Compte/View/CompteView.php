<?php
require_once __DIR__ . '/../Model/Compte.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';

class CompteView
{

	private function debutHtml(string $titre): void {
		echo '<!doctype html>
				<html lang="fr">
					<head>
					<meta charset="utf-8">
					<title>' . e($titre) . '</title>
					</head>
					<body>
						<main>
		';
	}

	private function finHtml(): void {
		echo '</main>
			</body>
			</html>
		';
	}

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


	public function afficherFormulaireInscription(): void {
		$this->debutHtml('Inscription');
		echo '<h1>Créer un compte</h1>
				<form action="index.php?module=compte&route=inscrire" method="post" enctype="multipart/form-data">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<label for="pseudo">Pseudo</label>
					<input type="text" id="pseudo" name="pseudo" minlength="3" maxlength="20" required>
					<label for="mail">Mail</label>
					<input type="email" id="mail" name="mail"  maxlength="255" required>
					<label for="mdp">Mot de passe</label>
					<input type="password" id="mdp" name="mdp" minlength="2" autocomplete="mdp" required>
					<button type="submit">Créer mon compte</button>
				</form>
		';
		$this->lien('compte','formulaire_connexion','J\'ai déjà un compte');
		$this->finHtml();
	}

	public function afficherFormulaireConnexion(): void {
		$this->debutHtml('Connexion');
		echo '<h1>Connexion</h1>
				<form action="index.php?module=compte&route=connecter" method="post" enctype="multipart/form-data">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<label for="mail">Mail</label>
					<input type="email" id="mail" name="mail"required>
					<label for="mdp">Mot de passe</label>
					<input type="password" id="mdp" name="mdp"required>
					<button type="submit">Se connecter</button>
				</form>
		';
		$this->lien('compte','formulaire_mot_de_passe_oublie', 'Mot de passe oublié ?');
		$this->lien('compte','formulaire_inscription', 'Créer un compte');
		$this->finHtml();
	}

	public function afficherFormulaireMotDePasseOublie(): void {
		$this->debutHtml('Assistance');
		echo '<h1>Mot de passe oublié</h1>
				<form action="index.php?module=compte&route=mot_de_passe_oublie" method="post" enctype="multipart/form-data">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<label for="mail">Mail</label>
					<input type="email" id="mail" name="mail"required>
					<button type="submit">Envoyer code</button>
				</form>
		';
		$this->lien('compte','formulaire_connexion', 'Retour');
		$this->finHtml();
	}

	public function afficherFormulaireModification(Compte $compte, String $pageRetour): void {
		$this->debutHtml('Compte');
		echo '<h1>Modifier un compte</h1>
				<form action="index.php?module=compte&amp;route=modifier" method="post">
					<input type="hidden" name="jeton" value="' . e($_SESSION["jeton"]) . '">
					<input type="hidden" name="id" value="' . $compte->getId() . '">
					<label for="pseudo">Pseudo :</label>
					<input type="text" id="pseudo" name="pseudo" value="' . $compte->getPseudo() . '" minlength="3" required>
					<label for="mail">Mail :</label>
					<input type="email" id="mail" name="mail" value=" ' . $compte->getMail() . '" maxlength="255" required>
					<label for="mdp">Nouveau mot de passe :</label>
					<input type="password" id="mdp" name="mdp" minlength="2" required>
					<button type="submit">Enregistrer</button>
				</form>
		';
		$this->lien('compte',$pageRetour, 'Retour');

		echo '<h2>Supprimer le compte</h2>
				<form action="index.php?module=compte&amp;route=supprimer" method="post" onsubmit="return confirm(\'Supprimer définitivement ce compte ?\');">
					<input type="hidden" name="jeton" value="' . e($_SESSION['jeton']) . '?>">
					<input type="hidden" name="id" value="' . $compte->getId() . '">
					<button type="submit">Supprimer compte</button>
				</form>
		';
		$this->finHtml();
	}

	public function afficherGestionRoles(array $comptes, Compte $admin): void {
		$libelles = [1 => 'Administrateur', 2 => 'Utilisateur'];
		$this->debutHtml('Gestion compte');
		echo '<h1>Gestion des comptes</h1>
		';
		foreach ($comptes as $compte) {
			echo '<section>
					<p>Compte ' . e($compte->getId()) . ' : ' . e($compte->getPseudo()) . '</p>
					<p>Mail : ' . e($compte->getMail()) . '</p>
					<p>Rôle actuel : ' . e($compte->getRole()) . '</p>
			';
			if ($compte->getId() === (int) $_SESSION['id_compte']) {
				echo '<p>Vous ne pouvez pas modifier votre role</p>';
			} else {
				echo '<form action="index.php?module=compte&amp;route=changer_role" method="post">
					<input type="hidden" name="jeton" value="' . e($_SESSION['jeton']) . '">
					<input type="hidden" name="id" value="' . $compte->getId() . '">
					<select name="role" required>
				';
				foreach ($libelles as $role => $libelle) {
					$selectionne = $role === $compte->getRole() ? ' selected' : '';
					echo '<option value="' . e($role) . '"' . $selectionne . '>' . e($libelle) . '</option>
					';
				}
				echo '</select>
					<button type="submit">Changer le rôle</button>
					</form>
				';
				$this->lien('compte','formulaire_modification&id=' . $compte->getId(), 'Modifier / supprimer');
			}
			echo '</section>';
			$this->lien('compte',Autorisations::pageConnexion($compte->getRole()), 'Retour');
		$this->finHtml();
		}
	}

	public function afficherPageAccueil(): void {
		$this->debutHtml('IdeePT');
		echo '<h1>Bienvenue sur IdéePT</h1>
		';
		$this->lien('compte','formulaire_inscription', 'Créer un compte');
		$this->lien('compte','formulaire_connexion', 'Se connecter');
		$this->finHtml();
	}

	public function afficherPageUtilisateur($compte): void {
		$this->debutHtml($compte->getPseudo());
		echo '<h1>Bienvenue, utilisateur ' . e($compte->getPseudo()) . '</h1>
		';
		$this->lien('compte','formulaire_modification', 'Modifier son compte');
		$this->boutonPost('compte', 'deconnecter', 'Se déconnecter');
		$this->finHtml();
	}

	public function afficherPageAdmin($compte): void {
		$this->debutHtml($compte->getPseudo());
		echo '<h1>Bienvenue, utilisateur ' . e($compte->getPseudo()) . '</h1>
		';
		$this->lien('compte','gerer_roles', 'Gérer role');
		$this->lien('compte','formulaire_modification', 'Modifier son compte');
		$this->boutonPost('compte', 'deconnecter', 'Se déconnecter');
		$this->finHtml();
	}
}
