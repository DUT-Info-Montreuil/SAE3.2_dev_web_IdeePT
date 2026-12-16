<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../../Commun/Controller.php';
require_once __DIR__ . '/../../Compte/Model/CompteRepository.php';
require_once __DIR__ . '/../Model/ListeRepository.php';
require_once __DIR__ . '/../View/ListeView.php';

class ListeController extends Controller
{
	private const LIBELLE_MAX = 50;
	private const LISTES_MAX = 30;

	public function __construct(private ListeRepository $listeRepository,private ListeView $vue) {}

	protected function module(): string {return 'liste';}

	protected function vue(): Vue {return $this->vue;}

	private function listeDe(Compte $compte, ?int $idListe): Liste
	{
		if ($idListe === null) {
			$this->erreur(400, 'Liste invalide', $this->url('mes_listes'));
		}
		$liste = $this->listeRepository->verifierProprietaire($idListe, $compte->getId());
		if ($liste === null) {
			$this->erreur(404, 'Liste introuvable', $this->url('mes_listes'));
		}
		return $liste;
	}

	private function lireLibelle(): ?string
	{
		$libelle = trim((string) ($_POST['libelle'] ?? ''));
		$longueur = strlen($libelle);
		return ($longueur < 1 || $longueur > self::LIBELLE_MAX) ? null : $libelle;
	}

	public function mesListes(): void
	{
		$compte = $this->exiger('liste', 'gerer_liste');
		$this->listeRepository->creerListesParDefaut($compte->getId());
		if ($compte->getRole() === 1) {
			$this->listeRepository->creerListePropositions($compte->getId());
		}
		$this->vue->afficherMesListes(
			$this->listeRepository->listesDuCompte($compte->getId()),
			$this->listeRepository->compterIdeesParListe($compte->getId()),
			self::LISTES_MAX,
			self::LIBELLE_MAX,
			$this->contexte()
		);
	}

	/** Raccourci vers la liste « Favori » du compte connecté. */
	public function favoris(): void
	{
		$compte = $this->exiger('liste', 'gerer_liste');
		$this->listeRepository->creerListesParDefaut($compte->getId());
		$liste = $this->listeRepository->findByLibelle($compte->getId(), 'Favori');
		if ($liste === null) {
			$this->erreur(404, 'Liste introuvable', $this->url('mes_listes'));
		}
		$this->vue->afficherListe($liste, $this->listeRepository->idees($liste->getId()), self::LIBELLE_MAX, true, $this->contexte());
	}

	public function voir(): void
	{
		$compte = $this->exiger('liste', 'gerer_liste');
		$liste = $this->listeDe($compte, $this->lireId(INPUT_GET, 'id'));
		$this->vue->afficherListe(
			$liste,
			$this->listeRepository->idees($liste->getId()),
			self::LIBELLE_MAX,
			ListeRepository::estListeParDefaut($liste->getLibelle()),
			$this->contexte()
		);
	}

	public function formulaireAjout(): void
	{
		$compte = $this->exiger('liste', 'gerer_liste');
		$this->listeRepository->creerListesParDefaut($compte->getId());

		$idIdee = $this->lireId(INPUT_GET, 'id_idee');
		if ($idIdee === null) {
			$this->erreur(400, 'Idée invalide', self::URL_IDEES);
		}
		$idee = $this->listeRepository->findIdee($idIdee);
		if ($idee === null) {
			$this->erreur(404, 'Idée introuvable', self::URL_IDEES);
		}
		$this->vue->afficherFormulaireAjout($idee, $this->listeRepository->listesNePossedantPasIdee($compte->getId(), $idIdee), $this->contexte());
	}

	public function creer(): void
	{
		$this->verifierCsrf();
		$compte = $this->exiger('liste', 'gerer_liste');
		$retour = $this->url('mes_listes');

		$libelle = $this->lireLibelle();
		if ($libelle === null) {
			$this->erreur(400, 'Le nom doit faire entre 1 et ' . self::LIBELLE_MAX . ' caractères', $retour);
		}
		if (ListeRepository::estListeParDefaut($libelle)) {
			$this->erreur(409, 'Ce nom est réservé à une liste créée automatiquement', $retour);
		}
		if ($this->listeRepository->compterListes($compte->getId()) >= self::LISTES_MAX) {
			$this->erreur(409, 'Vous avez atteint le maximum de ' . self::LISTES_MAX . ' listes', $retour);
		}
		if ($this->listeRepository->findByLibelle($compte->getId(), $libelle) !== null) {
			$this->erreur(409, 'Vous avez déjà une liste avec ce nom', $retour);
		}
		$id = $this->listeRepository->creer($compte->getId(), $libelle);
		$this->rediriger($this->url('voir', ['id' => $id]));
	}

	public function renommer(): void
	{
		$this->verifierCsrf();
		$compte = $this->exiger('liste', 'gerer_liste');
		$liste = $this->listeDe($compte, $this->lireId(INPUT_POST, 'id_liste'));
		$retour = $this->url('voir', ['id' => $liste->getId()]);

		if (ListeRepository::estListeParDefaut($liste->getLibelle())) {
			$this->erreur(403, 'Cette liste ne peut pas être renommée', $retour);
		}
		$libelle = $this->lireLibelle();
		if ($libelle === null) {
			$this->erreur(400, 'Le nom doit faire entre 1 et ' . self::LIBELLE_MAX . ' caractères', $retour);
		}
		if (ListeRepository::estListeParDefaut($libelle)) {
			$this->erreur(409, 'Ce nom est réservé à une liste créée automatiquement', $retour);
		}
		$existante = $this->listeRepository->findByLibelle($compte->getId(), $libelle);
		if ($existante !== null && $existante->getId() !== $liste->getId()) {
			$this->erreur(409, 'Vous avez déjà une liste avec ce nom', $retour);
		}
		$this->listeRepository->renommer($liste->getId(), $libelle);
		$this->rediriger($retour);
	}

	public function supprimer(): void
	{
		$this->verifierCsrf();
		$compte = $this->exiger('liste', 'gerer_liste');
		$liste = $this->listeDe($compte, $this->lireId(INPUT_POST, 'id_liste'));

		if (ListeRepository::estListeParDefaut($liste->getLibelle())) {
			$this->erreur(403, 'Cette liste ne peut pas être supprimée', $this->url('voir', ['id' => $liste->getId()]));
		}
		$this->listeRepository->supprimer($liste->getId());
		$this->rediriger($this->url('mes_listes'));
	}

	public function ajouterIdee(): void
	{
		$this->verifierCsrf();
		$compte = $this->exiger('liste', 'gerer_liste');
		$liste = $this->listeDe($compte, $this->lireId(INPUT_POST, 'id_liste'));

		$idIdee = $this->lireId(INPUT_POST, 'id_idee');
		if ($idIdee === null) {
			$this->erreur(400, 'Idée invalide', self::URL_IDEES);
		}
		if ($this->listeRepository->findIdee($idIdee) === null) {
			$this->erreur(404, 'Idée introuvable', self::URL_IDEES);
		}

		if (!$this->listeRepository->contientIdee($liste->getId(), $idIdee)) {
			$this->listeRepository->ajouterIdee($liste->getId(), $idIdee);
		}
		$this->rediriger($this->url('voir', ['id' => $liste->getId()]));
	}

	public function retirerIdee(): void
	{
		$this->verifierCsrf();
		$compte = $this->exiger('liste', 'gerer_liste');
		$liste = $this->listeDe($compte, $this->lireId(INPUT_POST, 'id_liste'));
		$retour = $this->url('voir', ['id' => $liste->getId()]);

		$idIdee = $this->lireId(INPUT_POST, 'id_idee');
		if ($idIdee === null) {
			$this->erreur(400, 'Idée invalide', $retour);
		}

		$this->listeRepository->retirerIdee($liste->getId(), $idIdee);
		$this->rediriger($retour);
	}
}
