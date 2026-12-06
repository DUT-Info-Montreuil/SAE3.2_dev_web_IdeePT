<?php
require_once __DIR__ . '/Controller/CompteController.php';

class CompteRouteur
{
	public function __construct(private CompteController $controller) {}

	public function methode(string $methode){
		if ($_SERVER['REQUEST_METHOD'] !== $methode) {
			http_response_code(405);
			die('Méthode non autorisée');
		}
	}
    
	public function router() : void {

		$route = $_GET["route"] ?? "formulaire_connexion";

		switch ($route) {
			case 'formulaire_connexion':
				$this->controller->formulaireconnexion();
				break;
			case 'formulaire_inscription':
				$this->controller->formulaireInscription();
				break;
			case 'formulaire_mot_de_passe_oublie':
				$this->controller->formulaireMotDePasseOublie();
				break;
			case 'formulaire_modification':
				$id = isset($_GET['id']) ? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) : null;
				if ($id === false || (is_int($id) && $id <= 0)) {
					http_response_code(400);
					die('Identifiant incorrect');
				}
				$this->controller->formulaireModification($id);
				break;
			case 'gerer_roles':
				$this->controller->gerer_roles();
				break;
			case 'admin':
				$this->controller->pageAdmin();
				break;
			case 'utilisateur':
				$this->controller->pageUtilisateur();
				break;
			case 'accueil':
				$this->controller->pageAccueil();
				break;

				
			case 'inscrire':
				$this->methode('POST');
				$this->controller->inscrire();
				break;
			case 'connecter':
				$this->methode('POST');
				$this->controller->connexion();
				break;
			case 'mot_de_passe_oublie':
				$this->methode('POST');
				$this->controller->motDePasseOublie();
				break;
			case 'modifier':
				$this->methode('POST');
				$this->controller->modifier();
				break;
			case 'supprimer':
				$this->controller->supprimer();
				break;
			case 'deconnecter':
				$this->controller->deconnecter();
				break;
			case 'changer_role':
				$this->methode('POST');
				$this->controller->changer_role();
				break;
			default:
				http_response_code(404);
				break;
		}
	}
}


