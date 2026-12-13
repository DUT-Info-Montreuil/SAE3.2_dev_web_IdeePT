<?php

require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/BDD.php';
require_once __DIR__ . '/Vue.php';

abstract class Controller
{
	private const URL_CONNEXION = 'index.php?module=compte&route=formulaire_connexion';
	protected const URL_IDEES = 'index.php?module=idee';
	private ?Compte $compteConnecte = null;


	public function __construct(protected CompteRepository $compteRepository = new CompteRepository()) {}

	abstract protected function module(): string;

	protected function url(string $route = '', array $params = []): string
	{
		$url = 'index.php?module=' . $this->module();
		if ($route !== '') {
			$url .= '&route=' . $route;
		}
		if ($params !== []) {
			$url .= '&' . http_build_query($params);
		}
		return $url;
	}

	abstract protected function vue(): Vue;
	
	protected function erreur(int $code, string $message, ?string $urlRetour = null): void
	{
		http_response_code($code);
		$this->vue()->afficherErreur($message, $urlRetour ?? $this->url(), $this->contexte());
		exit;
	}
	protected function rediriger(string $url): void
	{
		header('Location: ' . $url);
		exit;
	}
	protected function verifierCsrf(?string $urlRetour = null): void
	{
		if (!Csrf::verifier($_POST['jeton'] ?? null)) {
			$this->erreur(403, 'Jeton CSRF invalide',$urlRetour);
		}
	}
	protected function compteConnecte(): ?Compte
	{
		if (!$this->compteConnecte == null) {
			$id = $_SESSION['id_compte'] ?? null;
			$this->compteConnecte = is_int($id) ? $this->compteRepository->findById($id) : null;
		}
		return $this->compteConnecte;
	}

	protected function contexte(): array
	{
		$compte = $this->compteConnecte();
		if ($compte === null) {
			return ['connecte' => false, 'nom' => '', 'peutGererRoles' => false, 'peutModerer' => false];
		}
		$role = $compte->getRole();
		return [
			'connecte' => true,
			'nom' => $compte->getPseudo(),
			'peutGererRoles' => Autorisations::peut($role, 'compte', 'gerer_roles'),
			'peutModerer' => Autorisations::peut($role, 'signalement', 'lister'),
		];
	}

	protected function exiger(string $module, string $action): Compte
	{
		$compte = $this->compteConnecte();
		if ($compte === null) {
			$this->erreur(401, 'Connectez-vous pour accéder à cette page', self::URL_CONNEXION);
		}
		if (!Autorisations::peut($compte->getRole(), $module, $action)) {
			$this->erreur(403,'Accès refusé','index.php?module=compte&route=' . Autorisations::pageConnexion($compte->getRole()));
		}
		return $compte;
	}

	protected function lireId(int $type, string $nom): ?int
	{
		$id = filter_input($type, $nom, FILTER_VALIDATE_INT);
		return ($id === false || $id === null || $id <= 0) ? null : $id;
	}
}
