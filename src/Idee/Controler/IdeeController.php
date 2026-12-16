<?php
require_once __DIR__ . '/../Model/IdeeRepository.php';
require_once __DIR__ . '/../View/IdeeView.php';



class IdeeController extends Controller
{
    public function __construct(private IdeeRepository $repository, private IdeeView $vue) {}

	protected function module(): string {return 'compte';}

	protected function vue(): Vue {return $this->vue;}

    public function afficherRecherche(){
        $emplacement = isset($_GET['emplacement'])? $_GET['emplacement'] : 0;
        if (isset($_POST['theme']) && ($_POST['action'] ?? '') !== 'like') {
            $this->repository->findByThemeAndTag($_POST['theme'], []);
        }

        $this->vue->afficherRecherche(
            $this->repository->getThemeTag(),
            $this->repository->pacourirTheme() ?? [],
            $emplacement
        );
    }

    public function detaille(){
        if (isset($_POST['id'])){
            $this->vue->ficheDetailleIdee($this->repository->findById($_POST['id']), []);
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
            if (!$this->repository->pressentDansListe($_POST['id'], 'Dislike')) {
                $this->repository->ajouterDansListe($_POST['id'], 'Like');
            }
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
            if (!$this->repository->pressentDansListe($_POST['id'], 'Like')) {
                $this->repository->ajouterDansListe($_POST['id'], 'Dislike');
            }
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
        $id_compte = isset($_SESSION['id_compte']) ? $_SESSION['id_compte'] : null;
        if ( $id_compte === null) {
			http_response_code(401);
			die('Authentification requise');
		}
        $this->vue->ideeCree($this->repository->findByCreateur($id_compte));
    }
}