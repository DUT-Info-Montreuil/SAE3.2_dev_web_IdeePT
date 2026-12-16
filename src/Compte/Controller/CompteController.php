<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../../Commun/Controller.php';
require_once __DIR__ . '/../Model/CompteRepository.php';
require_once __DIR__ . '/../View/CompteView.php';
require_once __DIR__ . '/../../Liste/Model/ListeRepository.php';


class CompteController extends Controller
{
	public function __construct(private CompteRepository $compteRepository, private CompteView $vue) {}

	protected function module(): string {return 'compte';}

	protected function vue(): Vue {return $this->vue;}

	private function urlEspacePerso(Compte $compte): string {return $this->url(Autorisations::pageConnexion($compte->getRole()));}

	private function compteSelectionne(Compte $compteConnecte, ?int $id): Compte
	{
		$id ??= $compteConnecte->getId();
		if ($id !== $compteConnecte->getId() && $compteConnecte->getRole() !== 1) {
			$this->erreur(403, 'Accès refusé', $this->urlEspacePerso($compteConnecte));
		}
		$compteSelectionne = $this->compteRepository->findById($id);
		if ($compteSelectionne === null) {
			$this->erreur(404, 'Compte introuvable', $this->urlEspacePerso($compteConnecte));
		}
		return $compteSelectionne;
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

	private function validerChamps(string $pseudo, string $mail, ?string $mdp): ?string
	{
		$longueur = strlen($pseudo);
		if ($longueur < 3 || $longueur > 30) {
			return 'Le pseudo doit faire entre 3 et 30 caractères';
		}
		if (!filter_var($mail, FILTER_VALIDATE_EMAIL) || strlen($mail) > 255) {
			return 'Adresse e-mail invalide';
		}
		if ($mdp !== null && strlen($mdp) < 8) {
			return 'Le mot de passe doit faire au moins ' . 8 . ' caractères';
		}
		return null;
	}


	private function erreurFormulaire(string $message, string $urlFormulaire, array $anciens = []): void
	{
		$_SESSION['flash'] = ['erreur' => $message, 'anciens' => $anciens];
		$this->rediriger($urlFormulaire);
	}

	private function lireFlash(): array
	{
		$flash = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);
		return $flash;
	}

	


	public function formulaireInscription(): void { $this->vue->afficherFormulaireInscription($this->contexte(), $this->lireFlash()); }
	public function formulaireConnexion(){ $this->vue->afficherFormulaireConnexion($this->contexte(), $this->lireFlash()); }
	public function formulaireMotDePasseOublie(): void { $this->vue->afficherFormulaireMotDePasseOublie($this->contexte()); }

	public function formulaireModification(?int $id): void {
		$compte = $this->exiger('compte', 'modifier');
		$id = null;
		if (isset($_GET['id'])) {
			$id = $this->lireId(INPUT_GET, 'id');
			if ($id === null) {
				$this->erreur(400, 'Identifiant invalide', $this->urlEspacePerso($compte));
			}
		}
		$compteSelectionne = $this->compteSelectionne($compte, $id);
		$this->vue->afficherFormulaireModification($compteSelectionne,$this->urlEspacePerso($compte), $this->contexte());
	}

	public function gerer_roles(): void {
		$admin = $this->exiger('compte', 'gerer_role');
		$this->vue->afficherGestionRoles($this->compteRepository->findAll(), $admin, $this->contexte());
	}
	public function pageUtilisateur(): void {$this->vue->afficherPageUtilisateur($this->exiger('compte', 'utilisateur'),$this->contexte()); }
	public function pageAdmin(): void { $this->vue->afficherPageAdmin($this->exiger('compte', 'admin'),$this->contexte()); }






	public function inscrire(): void {
		$this->verifierCsrf();
		$urlRetour = $this->url('formulaire_inscription');
     
		$pseudo = trim($_POST['pseudo'] ?? '');
		$mail = trim($_POST['mail'] ?? '');
		$mdp = trim($_POST['mdp'] ?? '');

		$anciens = ['pseudo' => $pseudo, 'mail' => $mail];

		$probleme = $this->validerChamps($pseudo, $mail, $mdp);
		if ($probleme !== null) {
			$this->erreurFormulaire($probleme, $urlRetour, $anciens);
		}
		if ($this->compteRepository->findByPseudo($pseudo) !== null) {
			$this->erreurFormulaire('Pseudo déjà pris', $urlRetour, $anciens);
		}

		if ($this->compteRepository->findByMail($mail) !== null) {
			$this->erreurFormulaire('Adresse e-mail déjà prise', $urlRetour, $anciens);
		}

		$idCompte = $this->compteRepository->inscrire(new Compte(0,$pseudo,$mail, $mdp,2));
		(new ListeRepository())->creerListesParDefaut($idCompte);
		$this->rediriger($this->url('formulaire_connexion'));
	}

	public function connexion(): void{
		$this->verifierCsrf();

		$mail = trim($_POST['mail'] ?? '');
		$mdp = trim($_POST['mdp'] ?? '');
		$compte = $this->compteRepository->findByMail($mail);

		if($compte === null || !password_verify($mdp,$compte->getMDP())){
			$this->erreurFormulaire('Identifiant ou mot de passe incorrect', $this->url('formulaire_connexion'), ['mail' => $mail]);
		}

		(new ListeRepository())->creerListesParDefaut($compte->getId());

		session_regenerate_id(true);
		$_SESSION["id_compte"]= $compte->getId();
		$this->rediriger($this->urlEspacePerso($compte));
	}

	public function deconnecter() {
		$this->verifierCsrf();
		$this->detruireSession();
		$this->rediriger($this->url('formulaire_connexion'));
	}

	/*public function motDePasseOublie() {
		$this->verifierCsrf();
		$mail = trim($_POST['mail'] ?? '');
		if (filter_var($mail, FILTER_VALIDATE_EMAIL)) {
			$compte = $this->compteRepository->findByMail($mail);
		}

		// Même réponse que le compte existe ou non
		$this->vue->afficherMessage(
			'Mot de passe oublié',
			"Si un compte existe pour cette adresse, un e-mail vient d'être envoyé.",
			$this->url('formulaire_connexion'),
			$this->contexte()
		);
	}*/

	public function modifier(): void {
		$this->verifierCsrf();
		$compte = $this->exiger('compte', 'modifier');
		$id = $this->lireId(INPUT_POST, 'id');
		if ($id === null) {
			$this->erreur(400, 'Identifiant invalide', $this->urlEspacePerso($compte));
		}
		$compteSelectionne = $this->compteSelectionne($compte, $id);

		$pseudo = trim($_POST['pseudo'] ?? '');
		$mail = trim($_POST['mail'] ?? '');
		$mdp = ($_POST['mdp'] ?? '') === '' ? null : $_POST['mdp'];

		$retour = $this->url('formulaire_modification', ['id' => $id]);
		$probleme = $this->validerChamps($pseudo, $mail, $mdp);
		if ($probleme !== null) {
			$this->erreur(400, $probleme, $retour);
		}
		$recherchePseudo = $this->compteRepository->findByPseudo($pseudo);
		if ($recherchePseudo !== null && $recherchePseudo->getId() !== $id) {
			$this->erreur(409, 'Pseudo déjà pris', $retour);
		}
		$rechercheMail = $this->compteRepository->findByMail($mail);
		if ($rechercheMail !== null && $rechercheMail->getId() !== $id) {
			$this->erreur(409, 'Adresse e-mail déjà utilisée', $retour);
		}
		$this->compteRepository->modifier($compteSelectionne->getId(),$pseudo,$mail,$mdp);
		$this->rediriger($this->urlEspacePerso($compte));
	}

	public function supprimer(): void {
		$this->verifierCsrf();
		$compte = $this->exiger('compte', 'supprimer');
		$id = $this->lireId(INPUT_POST, 'id');
		if ($id === null) {
			$this->erreur(400, 'Identifiant invalide', $this->urlEspacePerso($compte));
		}
		$compteSelectionne = $this->compteSelectionne($compte, $id);

		$this->compteRepository->supprimer($compteSelectionne->getId());

		if ($compteSelectionne->getId() === $compte->getId()) {
			$this->detruireSession();
			$this->rediriger($this->url('formulaire_connexion'));
		}
		$this->rediriger($this->url('gerer_roles'));
	}

	public function changer_role(): void {
		$this->verifierCsrf();
		$admin = $this->exiger('compte', 'gerer_role');
		$retour = $this->url('gerer_roles');

		$id = $this->lireId(INPUT_POST, 'id');
		if ($id === null) {
			$this->erreur(400, 'Identifiant compte invalide', $retour);
		}
		if ($id === $admin->getId()) {
			$this->erreur(403, 'Vous ne pouvez pas modifier votre propre rôle', $retour);
		}
		if ($this->compteRepository->findById($id) === null) {
			$this->erreur(404, 'Compte introuvable', $retour);
		}

		$role = filter_input(INPUT_POST, 'role', FILTER_VALIDATE_INT);
		$rolesAutorises = [1, 2];
		if ($role === false || $role === null || !in_array($role, $rolesAutorises, true)) {
			http_response_code(400);
			$this->erreur(400, "Ce rôle n'existe pas", $retour);
		}
		$this->compteRepository->changerRole($id, $role);
		if ($role === 1) {
			(new ListeRepository())->creerListePropositions($id);
		}
		$this->rediriger($retour);
	}
	
}
