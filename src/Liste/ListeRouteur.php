<?php

require_once __DIR__ . '/Controller/ListeController.php';

class ListeRouteur
{
	public function __construct(private ListeController $controller) {}

	private function methode(string $methode): void
	{
		if ($_SERVER['REQUEST_METHOD'] !== $methode) {
			http_response_code(405);
			header('Allow: ' . $methode);
			exit('Méthode non autorisée');
		}
	}

	public function router(): void
	{
		$route = $_GET['route'] ?? 'mes_listes';

		switch ($route) {
			case 'mes_listes':
				$this->controller->mesListes();
				break;
			case 'favoris':
				$this->controller->favoris();
				break;
			case 'voir':
				$this->controller->voir();
				break;
			case 'formulaire_ajout':
				$this->controller->formulaireAjout();
				break;

				
			case 'creer':
				$this->methode('POST');
				$this->controller->creer();
				break;
			case 'renommer':
				$this->methode('POST');
				$this->controller->renommer();
				break;
			case 'supprimer':
				$this->methode('POST');
				$this->controller->supprimer();
				break;
			case 'ajouter_idee':
				$this->methode('POST');
				$this->controller->ajouterIdee();
				break;
			case 'retirer_idee':
				$this->methode('POST');
				$this->controller->retirerIdee();
				break;

			default:
				http_response_code(404);
				echo 'Page introuvable';
				break;
		}
	}
}
