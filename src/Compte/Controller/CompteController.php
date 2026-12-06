<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../Model/CompteRepository.php';
require_once __DIR__ . '/../View/CompteView.php';

class CompteController
{
	public function __construct(private CompteRepository $repository, private CompteView $vue) {}

	private function verifierCsrf(): void {
		if (!Csrf::verifier($_POST['jeton'] ?? null)) {
			http_response_code(403);
			exit('Jeton CSRF invalide');
		}
	}

	private function compteConnecte(): ?Compte
	{
		$id = $_SESSION['id_compte'] ?? null;
		return is_int($id) ? $this->repository->findById($id) : null;
	}

	private function exiger(string $module, string $action): Compte
	{
		$compte = $this->compteConnecte();
		if ($compte === null) {
			http_response_code(401);
			die('Authentification requise');
		}
		if (!Autorisations::peut($compte->getRole(), $module, $action)) {
			http_response_code(403);
			die('Accès refusé');
		}
		return $compte;
	}

	private function compteSelectionne(Compte $compteConnecte, ?int $id): Compte
	{
		$id ??= $compteConnecte->getId();
		if ($id !== $compteConnecte->getId() && $compteConnecte->getRole() !== 1) {
			http_response_code(403);
			die('Accès refusé');
		}
		$cible = $this->repository->findById($id);
		if ($cible === null) {
			http_response_code(404);
			die('Compte introuvable');
		}
		return $cible;
	}

	private function detruireSession(): void {
		$_SESSION = [];
		setcookie(session_name(), '', [
			'expires' => time() - 3600,
			'path' => '/',
			'secure' => true,
			'httponly' => true,
			'samesite' => 'Lax',
		]);
		session_destroy();
	}

	

	

	


	public function formulaireInscription(): void { $this->vue->afficherFormulaireInscription(); }
	public function formulaireConnexion(){ $this->vue->afficherFormulaireConnexion(); }
	public function formulaireMotDePasseOublie(): void { $this->vue->afficherFormulaireMotDePasseOublie(); }

	public function formulaireModification(?int $id): void {
		$compte = $this->exiger('compte', 'modifier');
		$compteSelectionne = $this->compteSelectionne($compte, $id);
		$this->vue->afficherFormulaireModification($compteSelectionne,Autorisations::pageConnexion($compte->getRole()));
	}

	public function gerer_roles(): void {
		$admin = $this->exiger('compte', 'gerer_role');
		$this->vue->afficherGestionRoles($this->repository->findAll(), $admin);
	}

	public function pageAccueil(): void { $this->vue->afficherPageAccueil(); }
	public function pageUtilisateur(): void {$this->vue->afficherPageUtilisateur($this->exiger('compte', 'utilisateur')); }
	public function pageAdmin(): void { $this->vue->afficherPageAdmin($this->exiger('compte', 'admin')); }






	public function inscrire(): void {
		$this->verifierCsrf();
     
		$pseudo = trim($_POST['pseudo'] ?? '');
		$mail = trim($_POST['mail'] ?? '');
		$mdp = trim($_POST['mdp'] ?? '');
		if ($pseudo == null ||$mail == null ||$mdp == null) {
			http_response_code(400);
			die('Données du formulaire incorrectes');
		}

		if ($this->repository->findByPseudo($pseudo) !== null) {
			die('Pseudo déjà pris');
		}

		if ($this->repository->findByMail($mail) !== null) {
			die('Adresse mail déjà prise');
		}

		$this->repository->inscrire(new Compte(0,$pseudo,$mail, $mdp,2));

		header('Location: index.php?module=compte&route=formulaire_connexion');
		exit;
	}

	public function connexion(): void{
		$this->verifierCsrf();

		$mail = trim($_POST['mail'] ?? '');
		$mdp = trim($_POST['mdp'] ?? '');
		$compte = $this->repository->findByMail($mail);

		if($compte === null || !password_verify($mdp,$compte->getMDP())){
			die("Identifiant ou mot de passe incorrect");
		}

		session_regenerate_id(true);
		$_SESSION["id_compte"]= $compte->getId();
		header('Location: index.php?module=compte&route='.Autorisations::pageConnexion($compte->getRole()));
		exit;
	}

	public function deconnecter() {
		$this->verifierCsrf();
		$this->detruireSession();
		header('Location: index.php?module=compte&route=formulaire_connexion');
		exit;
	}

	public function motDePasseOublie() {
		$this->verifierCsrf();
		$mail = trim($_POST['mail'] ?? '');
	}

	public function modifier(): void {
		$this->verifierCsrf();

		$compte = $this->exiger('compte', 'modifier');
		$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
		$compteSelectionne = $this->compteSelectionne($compte, $id);

		$pseudo = trim($_POST['pseudo'] ?? '');
		$mail = trim($_POST['mail'] ?? '');
		$mdp = $_POST['mdp'] ?? '';

		if ($id == null || $pseudo == null || $mail == null) {
			http_response_code(400);
			die('Données invalides');
		}

		if ($compte == null) {
			http_response_code(404);
			die('Compte introuvable');
		}

		$this->repository->modifier($compteSelectionne->getId(),$pseudo,$mail,$mdp);
		header('Location: index.php?module=compte&route='.Autorisations::pageConnexion($compte->getRole()));
		exit;
	}

	public function supprimer(): void {
		$this->verifierCsrf();
		$compte = $this->exiger('compte', 'supprimer');
		$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
		if ($id === false || $id === null || $id <= 0) {
			http_response_code(400);
			exit('Identifiant invalide');
		}
		$compteSelectionne = $this->compteSelectionne($compte, $id);

		$this->repository->supprimer($compteSelectionne->getId());

		if ($compteSelectionne->getId() === $compteSelectionne->getId()) {
			$this->detruireSession();
			header('Location: index.php?module=compte&route=formulaire_connexion');
		}

		header('Location: index.php?module=compte&route=gerer_roles');
		exit;
	}

	public function changer_role(): void {
		$this->verifierCsrf();
		$admin = $this->exiger('compte', 'gerer_role');
		$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

		if ($id === false || $id === null || $id <= 0) {
			http_response_code(400);
			die('Identifiant compte invalide');
		}
		if ($id === $admin->getId()) {
			http_response_code(403);
			die('Vous ne pouvez pas modifier votre role');
		}
		if ($this->repository->findById($id) === null) {
			http_response_code(404);
			die('Compte introuvable');
		}

		$role = filter_input(INPUT_POST, 'role', FILTER_VALIDATE_INT);
		$rolesAutorises = [1, 2];

		if ($role === false || $role === null || !in_array($role, $rolesAutorises, true)) {
			http_response_code(400);
			die("Ce rôle n'existe pas");
		}

		$this->repository->changerRole($id, $role);
		header('Location: index.php?module=compte&route=gerer_roles');
		exit;
	}
	
}
