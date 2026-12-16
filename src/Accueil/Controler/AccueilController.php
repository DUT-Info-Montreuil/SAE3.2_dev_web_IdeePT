<?php
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../../Commun/Controller.php';
require_once __DIR__ . '/../../Compte/Model/CompteRepository.php';
require_once __DIR__ . '/../../Avis/Model/AvisRepository.php';
require_once __DIR__ . '/../../Avis/View/AvisView.php';
require_once __DIR__ . '/../../Avis/Controller/AvisController.php';
require_once __DIR__ . '/../View/AccueilView.php';

class AccueilController extends Controller
{
    private AvisView $avisView;

    public function __construct(private AccueilView $vue, private AvisRepository $avisRepository)
    {
        $this->avisView = new AvisView();
    }

    protected function module(): string { return 'Accueil'; }

    protected function vue(): Vue { return $this->vue; }

    public function afficher(): void
    {
        $contexte = $this->contexte();
        $compte = $this->compteConnecte();
        $idCompte = $compte?->getId();

        $info = $_SESSION['info'] ?? null;
        unset($_SESSION['info']);

        $zoneAvis = $this->avisView->zoneAvis(
            $this->avisRepository->findAll(),
            $idCompte !== null ? $this->avisRepository->ideesDisponibles($idCompte) : [],
            $contexte,
            $idCompte
        );
        $this->vue->afficher($zoneAvis, $contexte, $info);
    }
}
