<?php
require_once __DIR__ . '/../Model/IdeeRepository.php';
require_once __DIR__ . '/../View/IdeeView.php';



class IdeeController extends Controller
{
    public function __construct(private IdeeRepository $repository, private IdeeView $vue) {}

	protected function module(): string {return 'idee';}

	protected function vue(): Vue {return $this->vue;}

    public function afficherRecherche(){
        $emplacement = isset($_GET['emplacement'])? $_GET['emplacement'] : 0;
        if (isset($_POST['theme']) && ($_POST['action'] ?? '') !== 'like') {
            $this->repository->findByThemeAndTag($_POST['theme'], []);
        }
        $info = $_SESSION['info'] ?? null;
        unset($_SESSION['info']);
        $this->vue->afficherRecherche($this->repository->getThemeTag(), $this->repository->pacourirTheme($emplacement) ?? [], $emplacement, $this->contexte(), $info);
    }

    public function detaille(){
        if (isset($_POST['id'])){
            $idee = $this->repository->findById((int) $_POST['id']);
            if ($idee === null) {
                $this->erreur(404, 'Idée introuvable', 'index.php?module=idee');
            }
            $this->vue->ficheDetailleIdee($idee, []);
        }
        else{
            echo 'idée non trouver';
        }
    }

    public function like() {

     if (!isset($_SESSION['id_compte'])) {
			header('Location: index.php?module=compte&route=formulaire_connexion');
            exit();
		}
        if (isset($_POST['id'])) {
            if ($this->repository->pressentDansListe($_POST['id'], 'Dislike')) {
                $this->repository->ajouterDansListe($_POST['id'], 'Dislike');
            }
            $this->repository->ajouterDansListe($_POST['id'], 'Like');
        }
    }

    public function favori() {
        if (!isset($_SESSION['id_compte'])) {
			header('Location: index.php?module=compte&route=formulaire_connexion');
            exit();
		}

        if (isset($_POST['id'])) {

            $this->repository->ajouterDansListe($_POST['id'], 'Favori');

        }
    }

    public function dislike() {

        if (!isset($_SESSION['id_compte'])) {
			header('Location: index.php?module=compte&route=formulaire_connexion');
            exit();
		}

        if (isset($_POST['id'])) {
            if ($this->repository->pressentDansListe($_POST['id'], 'Like')) {
                $this->repository->ajouterDansListe($_POST['id'], 'Like');
            }
            $this->repository->ajouterDansListe($_POST['id'], 'Dislike');
        }
    }


    public function formulaireAjout(){
        $id_compte = isset($_SESSION['id_compte']) ? $_SESSION['id_compte'] : null;
        if ( $id_compte === null) {
			http_response_code(401);
			die('Authentification requise');
		}
        $this->vue->ajouterIdee($id_compte,$this->repository->getThemeTag());
    }

    public function ajout(){
        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
			http_response_code(403);
			exit('Jeton CSRF invalide');
		}
        $titre = isset($_POST['titre'])? $_POST['titre'] : null;
        $description = isset($_POST['description'])? $_POST['description'] : null;
        $theme = isset($_POST['theme'])? $_POST['theme'] : null;
        $theme = $this->repository->findIdTheme($theme);
        $createur = isset($_POST['createur'])? $_POST['createur'] : null;
        if ($titre === null || $description === null || $theme === null || $createur === null){
            http_response_code(400);
			die('Données du formulaire incorrectes');
        }
        $this->repository->ajout($titre, $description, $createur, $theme);
        header('Location: index.php?module=idee&route=ideeCree');
        exit();

    }

    public function ideeCree(){
        $compte = $this->exiger('idee', 'mes_idees');
        $this->vue->ideeCree($this->repository->ideesDuCreateur($compte->getId()), $this->contexte());
    }
    


    public function proposer(): void
    {
        $retour = $this->url('ideeCree');
        $this->verifierCsrf($retour);
        $compte = $this->exiger('idee', 'proposer');

        $id = $this->lireId(INPUT_POST, 'id_idee');
        if ($id === null) {
            $this->erreur(400, 'Idée invalide', $retour);
        }
        $idee = $this->repository->estCreateur($id, $compte->getId());
        if ($idee === null) {
            $this->erreur(404, 'Idée introuvable', $retour);
        }
        if ((int) $idee['est_public'] === 1) {
            $this->erreur(409, 'Cette idée est déjà publique', $retour);
        }
        if ($this->repository->proposer($id) === 0) {
            $this->erreur(409, 'Aucun administrateur disponible pour examiner votre proposition', $retour);
        }
        $this->rediriger($retour);
    }


    
    public function gererIdees(): void
    {
        $this->exiger('idee', 'gerer');
        $this->vue->afficherGestionIdees($this->repository->ideesPubliques(), $this->contexte());
    }

    public function propositions(): void
    {
        $this->exiger('idee', 'propositions');
        $this->vue->afficherPropositions($this->repository->propositions(), $this->contexte());
    }

    /** Lit et vérifie l'identifiant d'idée envoyé par un formulaire d'administration. */
    private function idIdeeAdmin(string $retour): int
    {
        $id = $this->lireId(INPUT_POST, 'id_idee');
        if ($id === null) {
            $this->erreur(400, 'Idée invalide', $retour);
        }
        if ($this->repository->ideeExiste($id) === null) {
            $this->erreur(404, 'Idée introuvable', $retour);
        }
        return $id;
    }

    public function accepter(): void
    {
        $retour = $this->url('propositions');
        $this->verifierCsrf($retour);
        $this->exiger('idee', 'accepter');
        $id = $this->idIdeeAdmin($retour);
        if (!$this->repository->estProposee($id)) {
            $this->erreur(409, "Cette idée n'est plus une proposition en attente", $retour);
        }
        $this->repository->accepterProposition($id);
        $this->rediriger($retour);
    }

    public function refuser(): void
    {
        $retour = $this->url('propositions');
        $this->verifierCsrf($retour);
        $this->exiger('idee', 'refuser');
        $id = $this->idIdeeAdmin($retour);
        $this->repository->refuserProposition($id);
        $this->rediriger($retour);
    }

    public function supprimerIdee(): void
    {
        $retour = $this->url('gerer');
        $this->verifierCsrf($retour);
        $this->exiger('idee', 'supprimer');
        $id = $this->idIdeeAdmin($retour);
        $this->repository->supprimerIdee($id);
        $this->rediriger($retour);
    }

    public function rendrePrivee(): void
    {
        $retour = $this->url('gerer');
        $this->verifierCsrf($retour);
        $this->exiger('idee', 'rendre_privee');
        $id = $this->idIdeeAdmin($retour);
        $this->repository->rendrePrivee($id);
        $this->rediriger($retour);
    }
}