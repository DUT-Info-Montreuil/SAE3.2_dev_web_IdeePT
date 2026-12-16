<?php

class Autorisations{

	private const DROITS = [
		1 => [
			'compte' => ['*'],
			'idee' => ['*'],
			'liste' => ['*'],
			'signalement' => ['*'],
			'avis' => ['*'],
		],
		2 => [
			'compte' => ['utilisateur', 'modifier', 'supprimer', 'mot_de_passe_oublie'],
			'idee' => ['mes_idees', 'proposer'],
			'liste' => ['gerer_liste'],
			'signalement' => ['signaler', 'mes_signalements'],
			'avis' => ['poster', 'supprimer'],
		],
	];

	public static function peut(int $role ,string $module , string $action) : bool {
		$actions = self::DROITS[$role][$module] ?? null;
		if ($actions === null) {
			return false;
		}
		return in_array('*', $actions, true) || in_array($action, $actions, true);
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
