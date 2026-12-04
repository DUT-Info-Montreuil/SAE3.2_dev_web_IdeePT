<?php
require_once __DIR__ . '/../Model/Compte.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../../Commun/CommunView.php';

class CompteView
{




	public function afficherFormulaireInscription(): void {
		$this->debutHtml('Inscription');
		?>

		<form action="index.php?module=compte&route=inscrire" method="post" enctype="multipart/form-data">
			<input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
			<label for="pseudo">Pseudo</label>
			<input type="text" id="pseudo" name="pseudo"required>
			<label for="mail">Mail</label>
			<input type="email" id="mail" name="mail"required>
			<label for="mdp">Mot de passe</label>
			<input type="password" id="mdp" name="mdp"required>
			<button type="submit">Envoyer</button>
		</form>
		<a href="index.php?module=compte&amp;route=formulaire_connexion">Se connecter</a>
		
		<?php
		$this->finHtml();
	}

	public function afficherFormulaireConnexion(): void {
		$this->debutHtml('Connexion');
?>
		<form action="index.php?module=compte&route=connecter" method="post" enctype="multipart/form-data">
			<input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
			<label for="mail">Mail</label>
			<input type="email" id="mail" name="mail"required>
			<label for="mdp">Mot de passe</label>
			<input type="password" id="mdp" name="mdp"required>
 			<button type="submit">Envoyer</button>
		</form>
		<a href="index.php?module=compte&amp;route=formulaire_mot_de_passe_oublie">Mot de passe oublié ?</a>
		<a href="index.php?module=compte&amp;route=formulaire_inscription">Créer un compte</a>
<?php
		$this->finHtml();
	}

	public function afficherFormulaireMotDePasseOublie(): void {
		$this->debutHtml('Mot de passe oublié');
?>
		<form action="index.php?module=compte&route=mot_de_passe_oublie" method="post" enctype="multipart/form-data">
			<input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
			<label for="mail">Mail</label>
			<input type="email" id="mail" name="mail"required>
 			<button type="submit">Envoyer code</button>
		</form>
		<a href="index.php?module=compte&amp;route=formulaire_connexion">Retour</a>
<?php
		$this->finHtml();
	}

	public function afficherFormulaireModification(Compte $compte, String $pageRetour): void {
		$this->debutHtml('Modifier un compte');
?>
		<form action="index.php?module=compte&amp;route=modifier" method="post">
			<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
			<input type="hidden" name="id" value="<?= $compte->getId() ?>">
			<label for="pseudo">Pseudo :</label>
			<input type="text" id="pseudo" name="pseudo" value="<?= e($compte->getPseudo()) ?>" required>
			<label for="mail">Mail :</label>
			<input type="email" id="mail" name="mail" value="<?= e($compte->getMail()) ?>" required>
			<label for="mdp">Nouveau mot de passe :</label>
			<input type="password" id="mdp" name="mdp" required>
			<button type="submit">Enregistrer</button>
		</form>
		<form action="index.php?module=compte&amp;route=supprimer" method="post">
			<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
			<input type="hidden" name="id" value="<?= $compte->getId() ?>">
			<button type="submit">Supprimer compte</button>
		</form>
		<p><a href="index.php?module=compte&amp;route=<?= e($pageRetour) ?>">Retour</a></p>
<?php
		$this->finHtml();
	}

	public function afficherGestionRoles(array $comptes): void {
		$this->debutHtml('Gestion rôles');
		foreach ($comptes as $compte) {
?>
		<section>
			<p><?= 'Compte ' . e($compte->getId()) . ' : ' . e($compte->getPseudo()) ?></p>
			<p><?= e($compte->getMail()) ?></p>
			<p>Rôle actuel : <?= e($compte->getRole()) ?></p>
			<?php
				if ($compte->getId() === (int) $_SESSION['id_compte']) {
			?>
			<p>Vous ne pouvez pas modifier votre role</p>
			<?php
				} else {
			?>
			<form method="post" action="index.php?module=compte&amp;route=changer_role">
				<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
				<input type="hidden" name="id" value="<?= $compte->getId() ?>">
				<select name="role" required>
				<?php
					foreach ([1, 2] as $role) {
						$selectionne = $role === $compte->getRole() ? ' selected' : '';
				?>
				<option value="<?= e($role) ?>"<?= $selectionne ?>>
					<?= e($role) ?>
				</option>
				<?php
					}
				?>
				</select>
				<button type="submit">Changer le rôle</button>
			</form>
			<?php
				}
			?>
		</section>
		<?php
			}
		?>
		<p><a href="index.php?module=compte&amp;route=<?= Autorisations::pageConnexion($compte->getRole()) ?>">Retour</a></p>
<?php
		$this->finHtml();
	}

	public function afficherPageAccueil(): void {
		$this->debutHtml('Bienvenue');
		?>
		<a href="index.php?module=compte&amp;route=formulaire_inscription">Créer un compte</a>
		<a href="index.php?module=compte&amp;route=formulaire_connexion">Se connecter</a>
		<?php
		$this->finHtml();
	}

	public function afficherPageUtilisateur($compte): void {
		$this->debutHtml('Bienvenue, utilisateur '. $compte->getPseudo());
		?>
		<form method="post" action="index.php?module=compte&amp;route=changer_role">
			<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
			<input type="hidden" name="id" value="<?= $compte->getId() ?>">
		</form>
		<a href="index.php?module=compte&amp;route=formulaire_modification">Modifier son compte</a>
		<a href="index.php?module=compte&amp;route=deconnecter">Se déconnecter</a>
		<a href="index.php?module=compte&amp;route=supprimer">Supprimer son compte</a>
		<?php
		$this->finHtml();
	}

	public function afficherPageAdmin($compte): void {
		$this->debutHtml('Bienvenue, admin '. $compte->getPseudo());
		?>
		<a href="index.php?module=compte&amp;route=deconnecter">Se déconnecter</a>
		<a href="index.php?module=compte&amp;route=gerer_roles">Gérer role</a>
		<?php
		$this->finHtml();
	}
}
