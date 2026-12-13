<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../../Compte/Model/CompteRepository.php';
require_once __DIR__ . '/../Model/SignalementRepository.php';
require_once __DIR__ . '/../View/SignalementView.php';

class SignalementController
{
	private const URL_IDEES = 'index.php?module=idee';

	public function __construct(
		private SignalementRepository $repository,
		private CompteRepository $comptes,
		private SignalementView $vue
	) {}

	private function url(string $route, array $params = []): string
	{
		return 'index.php?module=signalement&route=' . $route
			. ($params ? '&' . http_build_query($params) : '');
	}

	private function rediriger(string $url): void
	{
		header('Location: ' . $url);
		exit;
	}

	private function verifierCsrf(): void
	{
		if (!Csrf::verifier($_POST['jeton'] ?? null)) {
			$this->erreur(403, 'Jeton CSRF invalide');
		}
	}

	private function erreur(int $code, string $message): void
	{
		http_response_code($code);
		exit($message);
	}

	/** Exige une connexion + le droit sur l'action du module signalement. */
	private function exiger(string $action): Compte
	{
		$id = $_SESSION['id_compte'] ?? null;
		$compte = is_int($id) ? $this->comptes->findById($id) : null;

		if ($compte === null) {
			$this->erreur(401, 'Connectez-vous pour signaler une idée');
		}
		if (!Autorisations::peut($compte->getRole(), 'signalement', $action)) {
			$this->erreur(403, 'Accès refusé');
		}
		return $compte;
	}

	private function lireInput(int $type, string $nom): ?int
	{
		$id = filter_input($type, $nom, FILTER_VALIDATE_INT);
		return ($id === false || $id === null || $id <= 0) ? null : $id;
	}

	public function formulaire(): void
	{
		$compte = $this->exiger('signaler');

		$idIdee = $this->lireInput(INPUT_GET, 'id');
		if ($idIdee === null) {
			$this->erreur(400, 'Idée invalide');
		}
		$idee = $this->repository->findIdee($idIdee);
		if ($idee === null) {
			$this->erreur(404, 'Idée introuvable');
		}
		if ($this->repository->dejaSignale($compte->getId(), $idIdee)) {
			$this->vue->afficherMessage('Déjà signalée', 'Vous avez déjà signalé cette idée.', self::URL_IDEES);
			return;
		}
		$this->vue->afficherFormulaire($idee);
	}

	/** POST : enregistre le signalement. */
	public function signaler(): void
	{
		$this->verifierCsrf();
		$compte = $this->exiger('signaler');

		$idIdee = $this->lireInput(INPUT_POST, 'id_idee');
		if ($idIdee === null) {
			$this->erreur(400, 'Idée invalide');
		}
		if ($this->repository->findIdee($idIdee) === null) {
			$this->erreur(404, 'Idée introuvable');
		}
		$retour = $this->url('formulaire', ['id' => $idIdee]);

		$motif = $_POST['motif'] ?? '';
		if (!is_string($motif) || !array_key_exists($motif, Signalement::MOTIFS)) {
			$this->erreur(400, 'Motif invalide');
		}

		$details = trim((string) ($_POST['details'] ?? ''));
		if (mb_strlen($details) > 500) {
			$this->erreur(400, 'Les précisions ne doivent pas dépasser ' . 500 . ' caractères',);
		}
		if ($motif === 'autre' && mb_strlen($details) < 10) {
			$this->erreur(400, 'Merci de préciser le motif');
		}

		if ($this->repository->dejaSignale($compte->getId(), $idIdee)) {
			$this->erreur(409, 'Vous avez déjà signalé cette idée');
		}

		$this->vue->afficherMessage('Merci !', 'Votre signalement a bien été envoyé à la modération.', self::URL_IDEES);
	}

	public function liste(): void
	{
		$this->exiger('gerer_signalement');

		$statut = $_GET['statut'] ?? null;
		if (!is_string($statut) || !array_key_exists($statut, Signalement::STATUTS)) {
			$statut = null;
		}

		$this->vue->afficherListe($this->repository->findAll(),$statut,$this->repository->compterParStatut('en_attente')
		);
	}

	/** POST : change le statut d'un signalement. */
	public function changerStatut(): void
	{
		$this->verifierCsrf();
		$this->exiger('traiter');

		$id_compte = $this->lireInput(INPUT_POST, 'id_compte_signalement');
		$id_idee = $this->lireInput(INPUT_POST, 'id_idee_signalement');
		$statut = $_POST['statut'] ?? '';
		$filtre = $_POST['filtre'] ?? '';

		if ($id_compte === null || $id_idee === null || !is_string($statut) || !array_key_exists($statut, Signalement::STATUTS)) {
			$this->erreur(400, 'Requête invalide');
		}

		$this->repository->changerStatut($id_compte, $id_idee, $statut);

		$params = (is_string($filtre) && array_key_exists($filtre, Signalement::STATUTS)) ? ['statut' => $filtre] : [];
		$this->rediriger($this->url('liste', $params));
	}
}
