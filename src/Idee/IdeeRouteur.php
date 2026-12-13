<?php
require_once __DIR__ . '/Controler/IdeeController.php';

class IdeeRouteur
{
	public function __construct(private IdeeController $controller) {}

    public function router() : void {

		$route = $_GET["route"] ?? "recherche";

		switch ($route) {
            case 'recherche':
                $this->controller->afficherRecherche();
                break;
            case 'detaille':
                $this->controller->detaille();
                break;
            case 'formulaireAjout':
                $this->controller->formulaireAjout();
                break;
            case 'ajouter':
                $this->controller->ajout();
            default:
				http_response_code(404);
				break;
        }
    }
}