<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../../Commun/Controller.php';
require_once __DIR__ . '/../Model/AvisRepository.php';
require_once __DIR__ . '/../View/AvisView.php';

class AvisController extends Controller
{
	private const URL_ACCUEIL = 'index.php?module=Accueil#avis';

	public function __construct(private AvisRepository $avisRepository, private AvisView $vue) {}

	protected function module(): string { return 'avis'; }

	protected function vue(): Vue { return $this->vue; }

	public function poster(): void
	{
		$this->verifierCsrf(self::URL_ACCUEIL);
		$compte = $this->exiger('avis', 'poster');

		$idIdee = $this->lireId(INPUT_POST, 'id_idee');
		if ($idIdee === null || !$this->avisRepository->ideePublique($idIdee)) {
			$this->erreur(400, 'Idée invalide', self::URL_ACCUEIL);
		}

		$note = filter_input(INPUT_POST, 'note', FILTER_VALIDATE_INT, ['options' => ['min_range' => Avis::NOTE_MIN, 'max_range' => Avis::NOTE_MAX]]);
		if ($note === false || $note === null) {
			$this->erreur(400, 'La note doit être comprise entre ' . Avis::NOTE_MIN . ' et ' . Avis::NOTE_MAX, self::URL_ACCUEIL);
		}

		$commentaire = trim((string) ($_POST['commentaire'] ?? ''));
		if ($commentaire === '') {
			$this->erreur(400, 'Le commentaire ne peut pas être vide', self::URL_ACCUEIL);
		}
		if (preg_match_all('/./su', $commentaire) > Avis::COMMENTAIRE_MAX) {
			$this->erreur(400, 'Le commentaire ne doit pas dépasser ' . Avis::COMMENTAIRE_MAX . ' caractères', self::URL_ACCUEIL);
		}

		if ($this->avisRepository->dejaPoste($compte->getId(), $idIdee)) {
			$this->erreur(409, 'Vous avez déjà donné votre avis sur cette idée. Supprimez-le pour en publier un nouveau.', self::URL_ACCUEIL);
		}

		$this->avisRepository->creer($compte->getId(), $idIdee, $commentaire, $note);
		$_SESSION['info'] = 'Votre avis a bien été publié.';
		$this->rediriger(self::URL_ACCUEIL);
	}

	public function supprimer(): void
	{
		$this->verifierCsrf(self::URL_ACCUEIL);
		$compte = $this->exiger('avis', 'supprimer');

		$idCompteAvis = $this->lireId(INPUT_POST, 'id_compte_avis');
		$idIdee = $this->lireId(INPUT_POST, 'id_idee_avis');
		if ($idCompteAvis === null || $idIdee === null) {
			$this->erreur(400, 'Requête invalide', self::URL_ACCUEIL);
		}

		// Un utilisateur ne supprime que ses propres avis ; la modération (admin) peut tout supprimer.
		$estProprietaire = $idCompteAvis === $compte->getId();
		if (!$estProprietaire && !Autorisations::peut($compte->getRole(), 'avis', 'moderer')) {
			$this->erreur(403, 'Vous ne pouvez supprimer que vos propres commentaires', self::URL_ACCUEIL);
		}

		if ($this->avisRepository->supprimer($idCompteAvis, $idIdee) === 0) {
			$this->erreur(404, 'Commentaire introuvable', self::URL_ACCUEIL);
		}
		$_SESSION['info'] = 'Le commentaire a été supprimé.';
		$this->rediriger(self::URL_ACCUEIL);
	}
}
