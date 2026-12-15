<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../../Commun/Controller.php';
require_once __DIR__ . '/../Model/SignalementRepository.php';
require_once __DIR__ . '/../View/SignalementView.php';

class SignalementController extends Controller
{

	public function __construct(private SignalementRepository $signalementRepository, private SignalementView $vue) {}

	protected function module(): string {return 'signalement';}

	protected function vue(): Vue {return $this->vue;}

	public function formulaire(): void
	{
		$compte = $this->exiger('signalement', 'signaler');

		$idIdee = $this->lireId(INPUT_GET, 'id');
		if ($idIdee === null) {
			$this->erreur(400, 'Idée invalide', self::URL_IDEES);
		}
		$idee = $this->signalementRepository->findIdee($idIdee);
		if ($idee === null) {
			$this->erreur(404, 'Idée introuvable', self::URL_IDEES);
		}
		if ($this->signalementRepository->dejaSignale($compte->getId(), $idIdee)) {
			$this->vue->afficherMessage('Déjà signalée', 'Vous avez déjà signalé cette idée.', self::URL_IDEES, $this->contexte(), 'Retour aux idées');
			return;
		}
		$this->vue->afficherFormulaire($idee, $this->contexte());
	}

	public function signaler(): void
	{
		$this->verifierCsrf(self::URL_IDEES);
		$compte = $this->exiger('signalement', 'signaler');

		$idIdee = $this->lireId(INPUT_POST, 'id_idee');
		if ($idIdee === null) {
			$this->erreur(400, 'Idée invalide', self::URL_IDEES);
		}
		if ($this->signalementRepository->findIdee($idIdee) === null) {
			$this->erreur(404, 'Idée introuvable', self::URL_IDEES);
		}
		$retour = $this->url('formulaire', ['id' => $idIdee]);

		$motif = $_POST['motif'] ?? '';
		if (!is_string($motif) || !array_key_exists($motif, Signalement::MOTIFS)) {
			$this->erreur(400, 'Motif invalide', $retour);
		}

		$details = trim((string) ($_POST['details'] ?? ''));
		if (strlen($details) > 500) {
			$this->erreur(400, 'Les précisions ne doivent pas dépasser ' . 500 . ' caractères', $retour);
		}
		if ($motif === 'autre' && strlen($details) < 10) {
			$this->erreur(400, 'Merci de préciser le motif', $retour);
		}

		if ($this->signalementRepository->dejaSignale($compte->getId(), $idIdee)) {
			$this->erreur(409, 'Vous avez déjà signalé cette idée', self::URL_IDEES);
		}

		$texteMotif = Signalement::MOTIFS[$motif] . ($details !== '' ? ' : ' . $details : '');
		$this->signalementRepository->creer($compte->getId(), $idIdee, $texteMotif);

		$this->vue->afficherMessage('Merci !', 'Votre signalement a bien été envoyé à la modération.', self::URL_IDEES, $this->contexte(), 'Retour aux idées');
	}

	public function mesSignalements(): void
	{
		$compte = $this->exiger('signalement', 'mes_signalements');
		$this->vue->afficherMesSignalements($this->signalementRepository->mesSignalements($compte->getId()), $this->contexte());
	}

	public function liste(): void
	{
		$this->exiger('signalement', 'gerer_signalement');

		$statut = $_GET['statut'] ?? null;
		if (!is_string($statut) || !array_key_exists($statut, Signalement::STATUTS)) {
			$statut = null;
		}

		$this->vue->afficherListe($this->signalementRepository->findAll($statut),$statut,$this->signalementRepository->compterParStatut('en_attente'),$this->contexte());
	}

	public function changerStatut(): void
	{
		$this->verifierCsrf();
		$this->exiger('signalement', 'traiter');
		$retour = $this->url('liste');

		$id_compte = $this->lireId(INPUT_POST, 'id_compte_signalement');
		$id_idee = $this->lireId(INPUT_POST, 'id_idee_signalement');
		$statut = $_POST['statut'] ?? '';
		$filtre = $_POST['filtre'] ?? '';

		if ($id_compte === null || $id_idee === null || !is_string($statut) || !array_key_exists($statut, Signalement::STATUTS)) {
			$this->erreur(400, 'Requête invalide', $retour);
		}

		$this->signalementRepository->changerStatut($id_compte, $id_idee, $statut);

		$params = (is_string($filtre) && array_key_exists($filtre, Signalement::STATUTS)) ? ['statut' => $filtre] : [];
		$this->rediriger($this->url('liste', $params));
	}
}
