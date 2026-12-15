<?php
require_once __DIR__ . '/Controler/IdeeController.php';

class IdeeRouteur
{
	public function __construct(private IdeeController $controller) {}

    public function router() : void {

		$route = $_GET["route"] ?? "recherche";

		switch ($route) {
            case 'recherche':
                if(isset($_POST['action'])){
                    switch ($_POST['action']){
                        case 'like':
                            $this->controller->like();
                            break;
                        case 'dislike':
                            $this->controller->dislike();
                            break;
                        case 'favori':
                            $this->controller->favori();
                            break;
                    }
                }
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
                break;
            case 'ideeCree':
                $this->controller->ideeCree();
                break;
            default:
				http_response_code(404);
				break;
        }
    }
}