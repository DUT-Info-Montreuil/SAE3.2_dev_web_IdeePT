<?php

class Autorisations{

	public static function peut(int $role ,string $module , string $action) : bool {

		$roles = [1,2];
		$modules = ['compte', 'idee'];
		$droit_admin = ['admin','utilisateur','connexion','ajouter','modifier','supprimer','mot_de_passe_oublie','gerer_role','signaler','gerer_signalement','gerer_liste'];
		$droit_utilisateur = ['utilisateur','modifier','supprimer','mot_de_passe_oublie','signaler','gerer_liste'];

		if (!in_array($role, $roles, true)) {
			return false;
		}

		if (!in_array($module, $modules, true)) {
			return false;
		}

		if ($module === 'compte' && $role === 1){
			return true;
		}

		if ($module === 'compte' && in_array($action, $droit_utilisateur, true)){
			return true;
		}

		return false;
	}

	public static function pageConnexion(int $role): string {
		if($role === 1) {
			return 'admin';
		} else if($role === 2) {
			return 'utilisateur';
		} else {
			return 'accueil';
		}
	}
}
